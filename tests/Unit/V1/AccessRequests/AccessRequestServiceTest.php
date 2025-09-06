<?php

namespace Tests\Unit\V1\AccessRequests;

use App\Features\AccessRequests\Enums\AccessRequestDecisionEnum;
use App\Features\AccessRequests\Enums\AccessRequestStatusEnum;
use App\Features\AccessRequests\Events\AccessRequestSubmittedEvent;
use App\Features\AccessRequests\Events\ApprovedAccessRequestEvent;
use App\Features\AccessRequests\Jobs\SendAccessRequestRejectedMailJob;
use App\Features\AccessRequests\Models\AccessRequest;
use App\Features\AccessRequests\Services\AccessRequestService;
use App\Features\Organizations\Models\Organization;
use App\Features\Users\Enums\UserStatus;
use App\Features\Users\Models\User;
use App\Http\Helpers\SearchModelHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Event;
use Mockery;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AccessRequestServiceTest extends TestCase
{
    use RefreshDatabase;

    private AccessRequestService $accessRequestService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->accessRequestService = new AccessRequestService();
    }

    public function test_list_should_return_paginated_access_requests(): void
    {
        // Create test data
        $user = User::factory()->create();
        $organization = Organization::factory()->create();

        $accessRequest = AccessRequest::create([
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'status' => AccessRequestStatusEnum::Pending->value,
        ]);

        // Mock the SearchModelHelper
        $mockPaginator = new LengthAwarePaginator(
            [$accessRequest],
            1,
            15,
            1
        );

        $mockHelper = Mockery::mock('alias:' . SearchModelHelper::class);
        $mockHelper->shouldReceive('getResults')
            ->once()
            ->andReturn($mockPaginator);

        // Test the list method
        $result = $this->accessRequestService->list([]);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(1, $result->count());
    }

    public function test_get_organizations_should_return_paginated_organizations(): void
    {
        // Create test data
        $organization = Organization::factory()->create();

        // Mock the SearchModelHelper
        $mockPaginator = new LengthAwarePaginator(
            [$organization],
            1,
            15,
            1
        );

        $mockHelper = Mockery::mock('alias:' . SearchModelHelper::class);
        $mockHelper->shouldReceive('getResults')
            ->once()
            ->andReturn($mockPaginator);

        // Test the getOrganizations method
        $result = $this->accessRequestService->getOrganizations([]);

        $this->assertInstanceOf(LengthAwarePaginator::class, $result);
        $this->assertEquals(1, $result->count());
    }

    public function test_handle_should_be_able_to_create_a_new_user_and_access_request(): void
    {
        Event::fake();

        $organization = Organization::factory()->create();

        $payload = [
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'email' => fake()->safeEmail,
            'organization_id' => $organization->id,
            'message' => 'Test access request message',
        ];

        $user = $this->accessRequestService->handle($payload);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $payload['email'],
            'status' => UserStatus::REQUESTED->value,
        ]);

        $this->assertDatabaseHas('access_requests', [
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'message' => $payload['message'],
            'status' => AccessRequestStatusEnum::Pending->value,
        ]);

        Event::assertDispatched(AccessRequestSubmittedEvent::class, function ($event) use ($user, $organization) {
            return $event->user->id === $user->id && $event->organization->id === $organization->id;
        });
    }

    public function test_handle_should_create_access_request_without_organization(): void
    {
        Event::fake();

        $payload = [
            'first_name' => fake()->firstName,
            'last_name' => fake()->lastName,
            'email' => fake()->safeEmail,
        ];

        $user = $this->accessRequestService->handle($payload);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $payload['email'],
            'status' => UserStatus::REQUESTED->value,
        ]);

        $this->assertDatabaseHas('access_requests', [
            'user_id' => $user->id,
            'organization_id' => null,
            'status' => AccessRequestStatusEnum::Pending->value,
        ]);

        Event::assertDispatched(AccessRequestSubmittedEvent::class, function ($event) use ($user) {
            return $event->user->id === $user->id && $event->organization === null;
        });
    }

    public function test_decision_should_be_able_to_approve_access_requests(): void
    {
        Event::fake();
        Bus::fake();

        $organization = Organization::factory()->create();

        $user = User::factory()->create([
            'status' => UserStatus::REQUESTED->value,
        ]);

        AccessRequest::create([
            'user_id' => $user->id,
            'organization_id' => null,
        ]);

        $decision = AccessRequestDecisionEnum::Approve->value;
        $payload = [
            'approved_organization_id' => $organization->id,
        ];

        $this->accessRequestService->decision($user, $decision, $payload);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => UserStatus::APPROVED->value,
        ]);

        $this->assertDatabaseHas('access_requests', [
            'user_id' => $user->id,
            'status' => AccessRequestStatusEnum::Approved->value,
            'approved_organization_id' => $organization->id,
        ]);

        $this->assertDatabaseHas('organizations_users', [
            'user_id' => $user->id,
            'organization_id' => $organization->id,
            'is_admin' => false,
        ]);

        Event::assertDispatched(ApprovedAccessRequestEvent::class);
        Bus::assertNotDispatched(SendAccessRequestRejectedMailJob::class);
    }

    public function test_decision_should_be_able_to_reject_access_requests(): void
    {
        Event::fake();
        Bus::fake();

        $user = User::factory()->create([
            'status' => UserStatus::REQUESTED->value,
        ]);

        AccessRequest::create([
            'user_id' => $user->id,
            'status' => 'pending',
        ]);

        $decision = AccessRequestDecisionEnum::Reject->value;
        $payload = [
            'reject_reason' => 'Test rejection reason',
            'subject' => 'Access Request Rejected',
            'message' => 'Your access request has been rejected.',
        ];

        $this->accessRequestService->decision($user, $decision, $payload);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'status' => UserStatus::REJECTED->value,
        ]);

        $this->assertDatabaseHas('access_requests', [
            'user_id' => $user->id,
            'status' => AccessRequestStatusEnum::Rejected->value,
            'reject_reason' => $payload['reject_reason'],
        ]);

        Event::assertNotDispatched(ApprovedAccessRequestEvent::class);
        Bus::assertDispatched(SendAccessRequestRejectedMailJob::class);
    }

    public function test_decision_should_throw_exception_for_invalid_decisions(): void
    {
        $invalidDecision = 'invalid';

        $user = User::factory()->create([
            'status' => UserStatus::REQUESTED->value,
        ]);

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage(__('exceptions.access-requests.invalid'));

        $this->accessRequestService->decision($user, $invalidDecision, []);
    }

    public function test_decision_should_throw_exception_for_already_processed_requests(): void
    {
        $user = User::factory()->create([
            'status' => UserStatus::APPROVED->value,
        ]);

        AccessRequest::create([
            'user_id' => $user->id,
            'organization_id' => null,
            'status' => AccessRequestStatusEnum::Pending->value,
        ]);

        AccessRequest::create([
            'user_id' => $user->id,
            'status' => AccessRequestStatusEnum::Approved->value,
        ]);

        $decision = AccessRequestDecisionEnum::Approve->value;

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage(__('exceptions.access-requests.already-processed'));

        $this->accessRequestService->decision($user, $decision, []);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}

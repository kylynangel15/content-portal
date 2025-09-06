<?php

namespace Tests\Unit\V1\Publications;

use App\Constants\SyncActions;
use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\AssociatePublicationService;
use App\Features\Users\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AssociatePublicationServiceTest extends TestCase
{
    use RefreshDatabase;

    // protected User $admin;

    protected DocType $docTypes;

    protected Publication $publication;

    protected EloquentCollection $publications;

    protected function setUp(): void
    {
        parent::setUp();

        // $this->admin = $this->actingAsAdminUser();

        $this->docTypes = DocType::factory()->create();
        $this->publication = Publication::factory()->create();
        $this->publications = Publication::factory()->count(3)->create();
    }

    private function service()
    {
        return new AssociatePublicationService();
    }

    public function test_sync_with_valid_action_sync()
    {
        $result = app()->call([$this->service(), 'sync'], [
            'publication' => $this->publication,
            'action' => 'sync',
            'parameters' => [
                'publication_ids' => $this->publications->pluck('id')->toArray(),
            ]
        ]);

        $this->assertInstanceOf(Publication::class, $result);
        $this->assertEquals($this->publication->id, $result->id);
        $this->assertCount(3, $result->associatedPublications);
    }

    public function test_sync_with_invalid_action()
    {
        $invalidAction = 'invalid_action';
        $validActions = SyncActions::VALID_ACTIONS;

        $message = __('exceptions.invalid-sync-action', [
            'action' => $invalidAction, 
            'actions' => implode(', ', $validActions)
        ]);
        $this->expectException(HttpException::class);
        $this->expectExceptionMessage($message);

        app()->call([$this->service(), 'sync'], [
            'publication' => $this->publication,
            'action' => $invalidAction,
            'parameters' => [
                'publication_ids' => $this->publications->pluck('id')->toArray(),
            ]
        ]);
    }

    public function test_sync_with_single_publication_instance()
    {
        $publication = Publication::factory()->create();

        $result = app()->call([$this->service(), 'sync'], [
            'publication' => $this->publication,
            'action' => 'attach',
            'parameters' => [
                'publication_ids' => [$publication->id],
            ]
        ]);

        $this->assertCount(1, $result->associatedPublications);
        $this->assertTrue($result->associatedPublications->contains($publication));
    }
}

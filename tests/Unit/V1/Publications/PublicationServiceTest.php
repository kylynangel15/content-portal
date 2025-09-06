<?php

namespace Tests\Unit\V1\Publications;

use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Enums\PublicationStatusEnum;
use App\Features\Publications\Models\Publication;
use App\Features\Publications\Services\PublicationAccessService;
use App\Features\Publications\Services\PublicationService;
use App\Features\Watermarks\Services\WatermarkPublicationService;
use App\Features\Watermarks\Services\WatermarkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class PublicationServiceTest extends TestCase
{
    use RefreshDatabase;

    // protected User $admin;

    protected DocType $docTypes;

    protected Publication $publication;

    protected function setUp(): void
    {
        parent::setUp();

        // $this->admin = $this->actingAsAdminUser();

        $this->docTypes = DocType::factory()->create();
        $this->publication = Publication::factory()->create();
    }

    private function service()
    {
        $publicationAccessService = new PublicationAccessService;
        $watermarkPublicationService = new WatermarkPublicationService;
        $watermarkService = new WatermarkService($watermarkPublicationService);
        return new PublicationService($publicationAccessService, $watermarkService);
    }

    public function test_it_should_be_able_to_set_publication_status()
    {
        $result = app()->call([$this->service(), 'setStatus'], [
            'status' => 'draft',
            'publication' => $this->publication,
        ]);

        $this->assertInstanceOf(Publication::class, $result);
        $this->assertEquals($this->publication->id, $result->id);
        $this->assertEquals('draft', $result->status);

        $result = app()->call([$this->service(), 'setStatus'], [
            'status' => 'published',
            'publication' => $this->publication,
        ]);

        $this->assertEquals('published', $result->status);
    }

    public function test_set_invalid_publication_status_given()
    {
        $invalidStatus = 'invalid_status';
        $validStatuses = PublicationStatusEnum::values();

        $message = __('exceptions.invalid-publication-status', [
            'status' => $invalidStatus, 
            'statuses' => implode(', ', $validStatuses)
        ]);

        $this->expectException(HttpException::class);
        $this->expectExceptionMessage($message);

        app()->call([$this->service(), 'setStatus'], [
            'status' => $invalidStatus,
            'publication' => $this->publication,
        ]);
    }
}

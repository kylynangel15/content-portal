<?php

namespace Tests\Unit\V1\Watermarks;

use App\Constants\SyncActions;
use App\Features\DocTypes\Models\DocType;
use App\Features\Publications\Models\Publication;
use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Services\WatermarkPublicationService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class WatermarkPublicationServiceTest extends TestCase
{
    protected DocType $docTypes;

    protected Watermark $watermark;

    protected Collection $publications;

    protected function setUp(): void
    {
        parent::setUp();

        $this->docTypes = DocType::factory()->create();
        $this->watermark = Watermark::factory()->create();
        $this->publications = Publication::factory()->count(3)->create();
    }

    private function service()
    {
        return new WatermarkPublicationService();
    }

    public function test_sync_with_valid_action_sync()
    {
        $result = app()->call([$this->service(), 'sync'], [
            'watermark' => $this->watermark,
            'publications' => $this->publications->pluck('id')->toArray(),
            'action' => 'sync',
        ]);

        $this->assertInstanceOf(Watermark::class, $result);
        $this->assertEquals($this->watermark->id, $result->id);
        $this->assertCount(3, $result->publications);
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
            'watermark' => $this->watermark,
            'publications' => $this->publications->pluck('id')->toArray(),
            'action' => 'invalid_action',
        ]);
    }

    public function test_sync_with_single_publication_instance()
    {
        $publication = Publication::factory()->create();

        $result = app()->call([$this->service(), 'sync'], [
            'watermark' => $this->watermark,
            'publications' => $publication,
            'action' => 'attach',
        ]);

        $this->assertCount(1, $result->publications);
        $this->assertTrue($result->publications->contains($publication));
    }
}

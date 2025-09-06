<?php

namespace Tests\Unit\V1\Watermarks;

use App\Features\Watermarks\Models\Watermark;
use App\Features\Watermarks\Services\WatermarkPublicationService;
use App\Features\Watermarks\Services\WatermarkService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class WatermarkServiceTest extends TestCase
{
    public function test_should_be_able_to_create_a_new_watermark_with_generated_code(): void
    {
        $payload = [
            'value' => 'Test Watermark'
        ];

        $watermarkPublicationService = new WatermarkPublicationService();
        $watermarkService = new WatermarkService($watermarkPublicationService);
        $watermark = $watermarkService->store($payload);

        $this->assertDatabaseHas('watermarks', [
            'value' => $watermark->value,
        ]);

        $this->assertNotNull($watermark->code);
        $this->assertEquals('test-watermark', $watermark->code);
    }

    public function test_should_be_able_to_update_an_existing_watermark(): void
    {
        $initialValue = 'Initial Value';
        $watermark = Watermark::factory()->create([
            'value' => $initialValue
        ]);

        $this->assertDatabaseHas('watermarks', [
            'value' => $initialValue,
        ]);

        $payload = [
            'value' => 'Updated Watermark'
        ];

        $watermarkPublicationService = new WatermarkPublicationService();
        $watermarkService = new WatermarkService($watermarkPublicationService);
        $watermark = $watermarkService->update($payload, $watermark);

        $this->assertDatabaseMissing('watermarks', [
            'value' => $initialValue,
        ]);

        $this->assertDatabaseHas('watermarks', [
            'value' => $payload['value'],
        ]);
    }
}

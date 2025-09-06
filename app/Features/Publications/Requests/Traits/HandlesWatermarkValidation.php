<?php

namespace App\Features\Publications\Requests\Traits;

use App\Features\Watermarks\Enums\WatermarkTypeEnum;
use Illuminate\Contracts\Validation\Validator;

trait HandlesWatermarkValidation
{
    protected function validateWatermark(Validator $validator): void
    {
        $apply = $this->boolean('apply_watermark');
        $watermarkId = $this->input('watermark_id');
        $watermarkName = $this->input('watermark_name');
        $watermarkType = $this->input('watermark_type');

        if (! $apply) {
            return;
        }

        if (! $watermarkId && ! $watermarkName) {
            $validator->errors()->add('watermark_id', 'Either an existing watermark ID or new watermark must be provided when applying a watermark.');
            $validator->errors()->add('watermark_name', 'Either an existing watermark ID or new watermark must be provided when applying a watermark.');
        }

        if (! $watermarkId) {
            if (! $this->filled('watermark_name')) {
                $validator->errors()->add('watermark_name', 'The watermark name field is required when creating a new watermark.');
            }

            if (! $this->filled('watermark_type')) {
                $validator->errors()->add('watermark_type', 'The watermark type field is required when creating a new watermark.');
            }

            if ($watermarkType === WatermarkTypeEnum::Text->value && ! $this->filled('watermark_text')) {
                $validator->errors()->add('watermark_text', 'The watermark text field is required for text type watermark.');
            }

            if ($watermarkType === WatermarkTypeEnum::Image->value && ! $this->hasFile('watermark_image')) {
                $validator->errors()->add('watermark_image', 'The watermark image field is required for image type watermark.');
            }
        }
    }
}

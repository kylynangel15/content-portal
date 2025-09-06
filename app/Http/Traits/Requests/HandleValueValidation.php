<?php

namespace App\Http\Traits\Requests;

use App\Helpers\ConvertHelper;
use App\Helpers\IdentifierHelper;

trait HandleValueValidation
{
 
    public function prepareForValidation()
    {
        $fields = array_keys($this->rules());
        $fields = array_filter($fields, function ($field) {
            // Return fields that do not contain '*'
            return strpos($field, '*') === false;
        });
        foreach($fields as $field) {
            $this->convertNull($this->{$field}, $field);
            $this->convertBoolean($this->{$field}, $field);
        }
    }

    protected function convertNull($field, $name)
    {
        if ($field === 'null') {
            $this->merge([
                $name => null,
            ]);
        }
    }

    protected function convertBoolean($field, $name)
    {
       if (IdentifierHelper::isBoolean($field)) {
            $this->merge([
                $name => ConvertHelper::convertToBoolean($field),
            ]);
       }
    }
   
}

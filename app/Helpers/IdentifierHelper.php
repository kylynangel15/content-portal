<?php

namespace App\Helpers;

use App\Enums\MSNEnum;
use Carbon\Carbon;

class IdentifierHelper
{

    public static function isBoolean($value) 
    {
        return  $value === 'true' || 
                $value === 'false' || 
                $value === '1' || 
                $value === '0' || 
                $value === true || 
                $value === false || 
                $value === 1 ||
                $value === 0;
    }
    

}

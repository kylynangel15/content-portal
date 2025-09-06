<?php

namespace App\Helpers;

use App\Enums\MSNEnum;
use Carbon\Carbon;

class ConvertHelper
{
    /**
     * Summary of convertToDate
     * @param string $stringDate 
     * @param string $format You have to identify the string date format you are converting
     * @param boolean $returnNowIfNull
     * @return Carbon|null
     */
    public static function convertToDate($stringDate, $format, $returnNowIfNull = false) 
    {
        if (!$stringDate && $returnNowIfNull) {
            return Carbon::now();
        }

        if (!$stringDate && !$returnNowIfNull) {
            return;
        }
        
        return Carbon::createFromFormat($format,$stringDate); 
    }

    /**
     * Summary of convertToSingleSpace
     * @param string $string converting all string with delimiters to single space
     * @return array|string|null ex. SampleSample-Sample_Sample.sample to Sample Sample Sample Sample Sample
     */
    public static function convertToSingleSpace($string) 
    {
        $string = preg_replace('/(?<!^)([A-Z])/', ' $1', $string);
        $convertedString = preg_replace('/[_\-. ]+/', ' ', $string);
        return $convertedString;
    }


     /**
     * use this if value is 'true', '1', '0', 'false'
     * string and want to convert to valid boolean
     */
    public static function convertToBoolean($value) 
    {

        if ($value === 'true' || $value === '1' || $value === true || $value === 1) {
            return true;
        }

        return false;
    }
    
    /**
     * $value must be string
     * $delimiter can be customise 
     * use this if you want to convert string to sluggable 
     * ex. Sample Test 1 -> sample-test-1
     */
    public static function convertToStrDelimiter($value, $currentDelimiter = ' ',  $delimiter = '-') 
    {

        if ($value == trim($value) && str_contains($value, $currentDelimiter)) {
            return strtolower(trim(preg_replace('/[\s-]+/', $delimiter, preg_replace('/[^A-Za-z0-9-]+/', $delimiter, preg_replace('/[&]/', 'and', preg_replace('/[\']/', '', iconv('UTF-8', 'ASCII//TRANSLIT', $value))))), $delimiter));
        }

        return strtolower($value);
    }

    public static function sanitizeName($name)
    {
        $name = preg_replace('/[^\x20-\x7E]/u', '', $name); 
        $name = str_replace(' ', '_', $name);
        $name = preg_replace('/[^A-Za-z0-9._-]/', '', $name);
    
        $name = rawurlencode($name);

        return $name;
    }

}

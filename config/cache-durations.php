<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cache Duration Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains cache duration settings for various components
    | to ensure proper expiration alignment and prevent 404 errors.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | S3 Temporary URL Duration
    |--------------------------------------------------------------------------
    |
    | Duration (in hours) for S3 temporary URLs. This should be LONGER
    | than internal cache durations to prevent 404 errors.
    |
    */
    's3_temporary_url_hours' => 8,

    /*
    |--------------------------------------------------------------------------
    | Internal Cache Durations
    |--------------------------------------------------------------------------
    |
    | Duration (in hours) for internal application cache. These should be
    | SHORTER than S3 temporary URL duration to ensure cache refreshes
    | before S3 URLs expire.
    |
    */
    'internal_cache_hours' => 6,
    'resource_cache_hours' => 6,

    /*
    |--------------------------------------------------------------------------
    | Cache Safety Buffer
    |--------------------------------------------------------------------------
    |
    | Safety buffer (in hours) between internal cache expiration and
    | S3 URL expiration to prevent race conditions.
    |
    */
    'safety_buffer_hours' => 2,

];

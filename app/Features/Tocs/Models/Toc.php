<?php

namespace App\Features\Tocs\Models;

use App\Features\Tocs\Models\Traits\TocRelationTrait;
use App\Http\Traits\Models\BaseModel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Toc extends BaseModel
{
    use HasUuids,
        TocRelationTrait;

    protected $table = 'tocs';

    protected $fillable = [
        'rendition_id',
        'name',
        'parent_id',
        'page_no',
        'order',
        'description',
    ];

    protected $casts = [
        'page_no' => 'integer',
        'order' => 'integer',
    ];
}

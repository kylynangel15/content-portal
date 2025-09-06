<?php

namespace App\Features\Favorites\Models;

use App\Http\Traits\Models\BaseModel;
use App\Http\Traits\Models\ModelFillableTrait;
use App\Http\Traits\Models\SpatieLogsActivityTrait;
use Database\Factories\FavoriteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Activitylog\Traits\LogsActivity;

class Favorite extends Model
{
    use HasFactory,
        ModelFillableTrait,
        LogsActivity,
        SpatieLogsActivityTrait;

    protected $guarded = ['id'];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    protected static function newFactory()
    {
        return FavoriteFactory::new();
    }

    public function favoritable(): MorphTo
    {
        return $this->morphTo();
    }
}

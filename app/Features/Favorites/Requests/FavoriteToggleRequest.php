<?php

namespace App\Features\Favorites\Requests;

use App\Features\Collections\Models\Collection;
use App\Features\Favorites\Models\Favorite;
use App\Features\Publications\Models\Publication;
use App\Features\Roles\Enums\PermissionsEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class FavoriteToggleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $user = Auth::user();
        $model = $this->resolveFavoritable();

        if (! $model)
            return false;

        $alreadyFavorited = Favorite::where('user_id', $user->id)
            ->where('favoritable_type', get_class($model))
            ->where('favoritable_id', $model->id)
            ->exists();

        $requiredPermission = $alreadyFavorited
            ? PermissionsEnum::FavoritesRemove->value
            : PermissionsEnum::FavoritesAdd->value;

        return $user->can($requiredPermission);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => 'required|in:publication,collection',
            'id' => 'required|string',
        ];
    }

    private function resolveFavoritable(): ?Model
    {
        $type = Request::input('type');
        $id = Request::input('id');

        $modelClass = match ($type) {
            'publication' => Publication::class,
            'collection'  => Collection::class,
            default       => null,
        };

        return $modelClass ? $modelClass::find($id) : null;
    }
}

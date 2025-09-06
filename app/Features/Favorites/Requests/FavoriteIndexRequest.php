<?php

namespace App\Features\Favorites\Requests;

use App\Constants\IndexRequestRules;
use App\Features\Roles\Enums\PermissionsEnum;
use Illuminate\Foundation\Http\FormRequest;

class FavoriteIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can(PermissionsEnum::FavoritesView->value);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $indexRules = IndexRequestRules::RULES;

        return array_merge($indexRules, [
            'type' => 'nullable|string|in:collection,publication',
            'date_range_start' => 'nullable|date',
            'date_range_end' => 'nullable|required_with:date_range_start|date|after_or_equal:date_range_start',
        ]);
    }
}

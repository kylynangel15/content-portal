<?php

namespace App\Features\Organizations\Resources;

use App\Features\Users\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_filter([
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
            'users' => $this->transformUsersRelation('users'),
            'admins' => $this->transformUsersRelation('admins'),
            'admins_count' => $this->admins_count,
            'users_count' => $this->users_count,
        ], fn ($value) => !is_null($value));
    }

    private function transformUsersRelation(string $relation): ?array
    {
        if (! $this->relationLoaded($relation)) {
            return null;
        }

        return $this->$relation->map(fn ($user) => $this->transformUser($user))->toArray();
    }

    private function transformUser($user): array
    {
        return [
            'id' => $user->id,
            'email' => $user->email,
            'full_name' => $user->full_name,
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'department_id' => $user->department_id,
            'status' => $user->status,
            'phone_number' => $user->phone_number,
            'company' => $user->company,
            'affiliation' => $user->affiliation,
            'position' => $user->position,
            'download_permission' => $user->download_permission,
            'email_verified_at' => $user->email_verified_at,
        ];
    }
}

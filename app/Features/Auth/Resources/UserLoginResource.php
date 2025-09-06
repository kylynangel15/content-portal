<?php

namespace App\Features\Auth\Resources;

use App\Features\Organizations\Resources\OrganizationResource;
use App\Features\Roles\Resources\RoleResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserLoginResource extends JsonResource
{
    public static $wrap = null;

    public function toArray($request): array
    {
        return [
            'message' => $this->message,
            'username' => $this->username,
            'email' => $this->email,
            'token' => $this->token,
            'token_expiration' => $this->token_expiration,
            'roles' => RoleResource::collection($this->whenLoaded('roles')),
            'organizations' => OrganizationResource::collection($this->whenLoaded('organizations')),
            'permissions' => $this->permissions_by_module
        ];
    }
}

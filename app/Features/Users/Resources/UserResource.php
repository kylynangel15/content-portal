<?php

namespace App\Features\Users\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return parent::toArray($request);

        // return [
        //     'id' => $this->id,
        //     'email' => $this->email,
        //     'full_name' => $this->full_name,
        //     'first_name' => $this->first_name,
        //     'last_name' => $this->last_name,
        //     'department_id' => $this->department_id,
        //     'status' => $this->status,
        //     'phone_number' => $this->phone_number,
        //     'company' => $this->company,
        //     'affiliation' => $this->affiliation,
        //     'position' => $this->position,
        //     'download_permission' => $this->download_permission,
        //     'email_verified_at' => $this->email_verified_at,
        //     'department' => DepartmentResource::make($this->whenLoaded('department')),
        //     'roles' => RoleResource::collection($this->whenLoaded('roles')),
        //     'organizations' => OrganizationResource::collection($this->whenLoaded('organizations')),
        // ];
    }
}

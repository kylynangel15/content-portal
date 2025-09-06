<?php

namespace App\Features\Users\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Features\Roles\Enums\RolesEnum;
use App\Features\Users\Models\Traits\UserRelationTrait;
use App\Features\Users\Models\Traits\UserScopeTrait;
use App\Http\Traits\Models\SpatieLogsActivityTrait;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Laravel\Scout\Searchable;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, 
        Notifiable, 
        HasRoles, 
        HasApiTokens, 
        SoftDeletes,
        Searchable,
        UserRelationTrait,
        UserScopeTrait,
        HasUuids,
        LogsActivity,
        SpatieLogsActivityTrait;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'phone_number',
        'company',
        'department_id',
        'position',
        'email',
        'password',
        'status',
        'is_active',
        'last_login_at',
        'affiliation',
        'download_permission',
        'account_setup_token',
        'account_setup_token_expires_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'pivot',
    ];

    protected $with = [
        'roles:id,name',
        'department:id,name',
    ];

    protected $appends = [
        'full_name'
    ];

    /**
     * Get the indexable data array for the model.
     *
     * @return array<string, mixed>
     */
    public function toSearchableArray(): array
    {
        return [
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'status' => $this->status,
            'phone_number' => $this->phone_number,
            'company' => $this->company,
            'affiliation' => $this->affiliation,
            'position' => $this->position,
        ];
    }

    protected static function newFactory()
    {
        return UserFactory::new();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'account_setup_token_expires_at' => 'datetime',
        ];
    }

    public function getFullNameAttribute()
    {
        $fullName = trim("{$this->first_name} {$this->last_name}");

        return ucwords($fullName);
    }

    public function isAnIntelsatAdmin(): bool
    {
        return $this->hasRole(RolesEnum::IntelsatAdmin->value);
    }

    public function isAnOrganizationAdmin(): bool
    {
        return $this->hasRole(RolesEnum::OrganizationAdmin->value);
    }

    public function isAnOrganizationUser(): bool
    {
        /** TODO: consider the custom roles of the organization */
        return $this->hasRole(RolesEnum::User->value);
    }

    public function isAdminInOrganization(string $organizationId): bool
    {
        return $this->isAnOrganizationAdmin() && $this->isInOrganizationWithAdminStatus($organizationId, true);
    }

    public function isUserInOrganization(string $organizationId): bool
    {
        return $this->isAnOrganizationUser() && $this->isInOrganizationWithAdminStatus($organizationId);
    }

    public function isMemberOfOrganization(string $organizationId): bool
    {
        return $this->organizations()
            ->where('organizations.id', $organizationId)
            ->exists();
    }

    private function isInOrganizationWithAdminStatus(string $organizationId, ?bool $isAdmin = false): bool
    {
        return $this->organizations()
            ->where('organizations.id', $organizationId)
            ->wherePivot('is_admin', $isAdmin)
            ->exists();
    }
}

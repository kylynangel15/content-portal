<?php

namespace App\Policies;

use App\Features\Users\Models\User;
use Illuminate\Support\Facades\Request;

abstract class BasePolicy
{
    /**
     * Perform pre-authorization checks.
     */
    public function before(User $user, string $ability): bool|null
    {
        $organizationId = Request::header('X-Header-Organization');

        /**
         * If organization_id is given on the request header, 
         * then verify first if that user if part of that organization.
         * 
         * NOTE: if user is intelsat-admin, we're removing the X-Header-Organization header on the request
         * App\Http\Middleware\OrganizationHeaderMiddleware
         */
        if ($organizationId && ! $user->isMemberOfOrganization($organizationId)) {
            return false;
        }

        return null;
    }
}

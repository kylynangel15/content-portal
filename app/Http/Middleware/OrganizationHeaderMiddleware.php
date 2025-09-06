<?php

namespace App\Http\Middleware;

use App\Features\Organizations\Models\Organization;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

class OrganizationHeaderMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user) {
            /** ignore if user is an intelsat admin */
            if ($user->isAnIntelsatAdmin()) {
                return $next($request);
            }

            /** TODO: add department_id column on users table; for now get the latest organization */
            $organization = $user->organizations()->latest()->first();

            if (! $organization) {
                throw new AccessDeniedHttpException('User is not part of any organization yet.');
            }

            /** set the X-Header-Organization request header */
            $request->headers->set('X-Header-Organization', $organization->id);
        }

        return $next($request);
    }

    /**
     * Determine if the request is an index request.
     * For RESTful resources, index requests are GET requests to endpoints like:
     * - /api/v1/users
     * - /api/v1/access-requests
     */
    private function isIndexRequest(Request $request): bool
    {
        // Check if it's a GET request and doesn't have an ID parameter in the route
        if (! $request->isMethod('GET')) {
            return false;
        }

        // Get the route action
        $routeAction = $request->route() ? $request->route()->getAction() : null;

        // If there's no route action, it's not an index request
        if (! $routeAction) {
            return false;
        }

        // Check if the route uses a controller
        if (isset($routeAction['controller'])) {
            // Extract the controller method from the action
            $controllerMethod = $routeAction['controller'];

            // Check if the method ends with '@index' or contains 'list'
            if (str_ends_with($controllerMethod, '@index') || 
                str_contains($controllerMethod, 'list')) {
                return true;
            }
        }

        // Check if the route doesn't have an ID parameter
        // This is a fallback for routes that don't follow the controller convention
        return !$request->route('id');
    }
}

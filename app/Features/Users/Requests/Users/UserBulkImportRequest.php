<?php

namespace App\Features\Users\Requests\Users;

use App\Features\Users\Rules\BulkImportUniqueUserEmailRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class UserBulkImportRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (Auth::user()->isAnIntelsatAdmin()) {
            return true;
        }

        if ($organizationId = Request::header('X-Header-Organization')) {
            return Auth::user()->isAdminInOrganization($organizationId);
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'should_update_existing' => 'nullable|boolean',
            'should_send_invitations' => 'nullable|boolean',
            'organization_id' => 'required|exists:organizations,id',
            'users' => 'required|array|min:1',
            'users.*.first_name' => 'required|string|max:255',
            'users.*.last_name' => 'required|string|max:255',
            'users.*.email' => ['required', 'email', new BulkImportUniqueUserEmailRule],
            'users.*.phone_number' => 'nullable|string|max:255',
            'users.*.department_id' => 'nullable|exists:departments,id',
            'users.*.company' => 'nullable|string|max:255',
            'users.*.affiliation' => 'nullable|string|max:255',
            'users.*.position' => 'nullable|string|max:255',
            'users.*.download_permission' => 'nullable|boolean',
            'users.*.role' => 'required|exists:roles,name',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        if (! Auth::user()->isAnIntelsatAdmin()) {
            $this->merge(['organization_id' => Request::header('X-Header-Organization')]);
        }
    }
}

<?php

namespace App\Features\Users\Requests\Invites;

use App\Features\Users\Rules\CheckUserInviteStatusRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class SendUserInvitesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('users.send-invite');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'users' => 'required|array|min:1',
            'users.*.user_id' => ['required', 'bail', 'exists:users,id', new CheckUserInviteStatusRule],
        ];
    }
}

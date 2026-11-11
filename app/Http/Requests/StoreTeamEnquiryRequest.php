<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTeamEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:254'],
            'organisation' => ['nullable', 'string', 'max:160'],
            'team_size' => ['nullable', 'string', 'in:1-5,6-15,16-40,41-100,100+'],
            'work_challenge' => ['required', 'string', 'min:20', 'max:2000'],
            'preferred_format' => ['nullable', 'string', 'in:online,in_person,either'],
            'timing' => ['nullable', 'string', 'max:120'],
            'consent' => ['accepted'],
            'website' => ['nullable', 'prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'work_challenge.min' => 'Tell us a little more about the work you want to improve.',
            'consent.accepted' => 'Please confirm that we may contact you about this enquiry.',
            'website.prohibited' => 'This enquiry could not be submitted.',
        ];
    }
}

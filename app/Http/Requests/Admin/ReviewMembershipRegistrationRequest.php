<?php

namespace App\Http\Requests\Admin;

use App\Models\MembershipRegistration;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewMembershipRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'decision' => [
                'required',
                Rule::in([
                    MembershipRegistration::STATUS_APPROVED,
                    MembershipRegistration::STATUS_REJECTED,
                ]),
            ],
            'admin_note' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'Keputusan review wajib dipilih.',
            'decision.in' => 'Keputusan review tidak valid.',
            'admin_note.max' => 'Catatan admin maksimal 5000 karakter.',
        ];
    }
}
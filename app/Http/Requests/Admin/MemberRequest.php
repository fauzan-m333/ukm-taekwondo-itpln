<?php

namespace App\Http\Requests\Admin;

use App\Models\Member;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $member = $this->route('member');

        return [
            'membership_registration_id' => [
                'nullable',
                'integer',
                Rule::exists(
                    'membership_registrations',
                    'id'
                ),
                Rule::unique(
                    'members',
                    'membership_registration_id'
                )->ignore($member),
            ],

            'full_name' => [
                'required',
                'string',
                'max:255',
            ],

            'nim' => [
                'required',
                'string',
                'max:50',
                Rule::unique(
                    'members',
                    'nim'
                )->ignore($member),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(
                    'members',
                    'email'
                )->ignore($member),
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'faculty_program' => [
                'nullable',
                'string',
                'max:255',
            ],

            'join_date' => [
                'nullable',
                'date',
            ],

            'status' => [
                'required',
                Rule::in([
                    Member::STATUS_ACTIVE,
                    Member::STATUS_INACTIVE,
                    Member::STATUS_ALUMNI,
                ]),
            ],

            'notes' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'membership_registration_id.exists' =>
                'Data pendaftaran tidak ditemukan.',

            'membership_registration_id.unique' =>
                'Pendaftaran ini sudah dijadikan anggota.',

            'full_name.required' =>
                'Nama anggota wajib diisi.',

            'nim.required' =>
                'NIM wajib diisi.',

            'nim.unique' =>
                'NIM tersebut sudah terdaftar sebagai anggota.',

            'email.required' =>
                'Email wajib diisi.',

            'email.email' =>
                'Format email tidak valid.',

            'email.unique' =>
                'Email tersebut sudah digunakan oleh anggota lain.',

            'join_date.date' =>
                'Tanggal bergabung tidak valid.',

            'status.required' =>
                'Status anggota wajib dipilih.',

            'status.in' =>
                'Status anggota tidak valid.',
        ];
    }
}
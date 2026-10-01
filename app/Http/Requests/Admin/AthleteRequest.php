<?php

namespace App\Http\Requests\Admin;

use App\Models\Athlete;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AthleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'belt_level' => [
                'nullable',
                'string',
                'max:100',
            ],

            'gender' => [
                'nullable',
                Rule::in(['L', 'P']),
            ],

            'join_date' => [
                'nullable',
                'date',
            ],

            'status' => [
                'required',
                Rule::in([
                    Athlete::STATUS_ACTIVE,
                    Athlete::STATUS_INACTIVE,
                    Athlete::STATUS_ALUMNI,
                ]),
            ],

            'bio' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'remove_photo' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama atlet wajib diisi.',

            'gender.in' => 'Jenis kelamin tidak valid.',

            'join_date.date' => 'Tanggal bergabung tidak valid.',

            'status.required' => 'Status atlet wajib dipilih.',
            'status.in' => 'Status atlet tidak valid.',

            'photo.uploaded' => 'Foto gagal diunggah oleh PHP.',
            'photo.image' => 'Foto harus berupa file gambar.',
            'photo.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 4 MB.',
        ];
    }
}
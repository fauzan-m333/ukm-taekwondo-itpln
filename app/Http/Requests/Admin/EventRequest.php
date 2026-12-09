<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'location' => [
                'nullable',
                'string',
                'max:255',
            ],

            'date_start' => [
                'required',
                'date',
            ],

            'date_end' => [
                'required',
                'date',
                'after_or_equal:date_start',
            ],

            'banner_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'remove_banner' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul kegiatan wajib diisi.',

            'date_start.required' => 'Waktu mulai kegiatan wajib diisi.',
            'date_start.date' => 'Waktu mulai kegiatan tidak valid.',

            'date_end.required' => 'Waktu selesai kegiatan wajib diisi.',
            'date_end.date' => 'Waktu selesai kegiatan tidak valid.',
            'date_end.after_or_equal' => 'Waktu selesai tidak boleh sebelum waktu mulai.',

            'banner_image.image' => 'Banner harus berupa file gambar.',
            'banner_image.mimes' => 'Banner harus berformat JPG, JPEG, PNG, atau WEBP.',
            'banner_image.max' => 'Ukuran banner maksimal 4 MB.',
        ];
    }
}
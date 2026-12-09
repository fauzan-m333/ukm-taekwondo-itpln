<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GalleryAlbumRequest extends FormRequest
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

            'event_id' => [
                'nullable',
                'integer',
                Rule::exists('events', 'id')
                    ->whereNull('deleted_at'),
            ],

            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'remove_cover' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul album wajib diisi.',

            'event_id.exists' =>
                'Kegiatan yang dipilih tidak ditemukan.',

            'cover_image.image' =>
                'Cover album harus berupa gambar.',

            'cover_image.mimes' =>
                'Cover harus berformat JPG, JPEG, PNG, atau WEBP.',

            'cover_image.max' =>
                'Ukuran cover maksimal 4 MB.',
        ];
    }
}
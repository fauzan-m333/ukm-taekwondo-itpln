<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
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

            'content' => [
                'required',
                'string',
                'max:20000',
            ],

            'is_published' => [
                'required',
                'boolean',
            ],

            'published_at' => [
                'nullable',
                'date',
                'required_if:is_published,1',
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
            'title.required' => 'Judul berita wajib diisi.',

            'content.required' => 'Isi berita wajib diisi.',

            'is_published.required' => 'Status publikasi wajib ditentukan.',
            'is_published.boolean' => 'Status publikasi tidak valid.',

            'published_at.required_if' =>
                'Waktu publikasi wajib diisi ketika berita dipublikasikan.',

            'published_at.date' =>
                'Waktu publikasi tidak valid.',

            'cover_image.image' =>
                'Cover harus berupa file gambar.',

            'cover_image.mimes' =>
                'Cover harus berformat JPG, JPEG, PNG, atau WEBP.',

            'cover_image.max' =>
                'Ukuran cover maksimal 4 MB.',
        ];
    }
}
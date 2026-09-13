<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class GalleryMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'image' => [
                'required_without:existing_media',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
            ],

            'caption' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required_without' =>
                'Gambar galeri wajib dipilih.',

            'image.image' =>
                'File galeri harus berupa gambar.',

            'image.mimes' =>
                'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',

            'image.max' =>
                'Ukuran gambar maksimal 4 MB.',

            'sort_order.integer' =>
                'Urutan harus berupa angka.',

            'sort_order.min' =>
                'Urutan tidak boleh kurang dari 0.',
        ];
    }
}
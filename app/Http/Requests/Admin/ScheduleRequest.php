<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'day_of_week' => [
                'required',
                'integer',
                'between:1,7',
            ],

            'time_start' => [
                'required',
                'date_format:H:i',
            ],

            'time_end' => [
                'required',
                'date_format:H:i',
                'after:time_start',
            ],

            'location' => [
                'required',
                'string',
                'max:255',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'day_of_week.required' => 'Hari latihan wajib dipilih.',
            'day_of_week.between' => 'Hari latihan tidak valid.',

            'time_start.required' => 'Waktu mulai wajib diisi.',
            'time_start.date_format' => 'Format waktu mulai tidak valid.',

            'time_end.required' => 'Waktu selesai wajib diisi.',
            'time_end.date_format' => 'Format waktu selesai tidak valid.',
            'time_end.after' => 'Waktu selesai harus setelah waktu mulai.',

            'location.required' => 'Lokasi latihan wajib diisi.',

            'is_active.required' => 'Status jadwal wajib ditentukan.',
            'is_active.boolean' => 'Status jadwal tidak valid.',
        ];
    }
}
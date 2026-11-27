<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $mediaParam = $this->route('medium') ?? $this->route('media') ?? $this->route('id');
        $mediaId = is_object($mediaParam) ? $mediaParam->id : $mediaParam;

        $isPatch = $this->isMethod('PATCH');
        $req = $isPatch ? 'sometimes|required' : 'required';

        return [
            'title' => [
                $req,
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($mediaId),
            ],
            'type' => [
                $req,
                Rule::in(['Anime', 'Film', 'KDrama']),
            ],
            'genre' => [
                $req,
                'string',
                'max:255',
            ],
            'release_year' => [
                $req,
                'integer',
                'min:1900',
                'max:' . (date('Y') + 5),
            ],
            'episodes' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'duration' => [
                'nullable',
                'integer',
                'min:1',
            ],
            'synopsis' => [
                'nullable',
                'string',
            ],
        ];
    }

    /**
     * Custom pesan error validasi dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.string' => 'Judul media harus berupa teks.',
            'title.max' => 'Judul media tidak boleh lebih dari 255 karakter.',
            'title.unique' => 'Judul media sudah terdaftar di dalam sistem.',
            'type.required' => 'Tipe media wajib diisi.',
            'type.in' => 'Tipe media harus salah satu dari: Anime, Film, atau KDrama.',
            'genre.required' => 'Genre media wajib diisi.',
            'genre.string' => 'Genre media harus berupa teks.',
            'release_year.required' => 'Tahun rilis wajib diisi.',
            'release_year.integer' => 'Tahun rilis harus berupa angka.',
            'release_year.min' => 'Tahun rilis tidak valid.',
            'release_year.max' => 'Tahun rilis melebihi batas yang diizinkan.',
            'episodes.integer' => 'Jumlah episode harus berupa angka.',
            'episodes.min' => 'Jumlah episode minimal 1.',
            'duration.integer' => 'Durasi harus berupa angka (dalam menit).',
            'duration.min' => 'Durasi minimal 1 menit.',
            'synopsis.string' => 'Sinopsis harus berupa teks.',
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:140', Rule::unique('stories', 'title')],
            'type' => ['required', Rule::in(['Anime', 'Drama', 'Manga', 'Light Novel'])],
            'aura' => ['required', Rule::in(['high-energy', 'melancholy', 'binge-mode'])],
            'genres' => ['nullable'],
            'episodes' => ['required', 'integer', 'min:1', 'max:2000'],
            'score' => ['required', 'numeric', 'min:1', 'max:10'],
            'synopsis' => ['required', 'string', 'min:10', 'max:1500'],
            'external_url' => ['nullable', 'url', 'max:300'],
            'poster' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,txt,md', 'max:4096'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.unique' => 'Judul media sudah terdaftar.',
            'poster.required' => 'Poster sampul wajib diunggah.',
            'poster.image' => 'Poster harus berupa gambar (JPG, PNG, WEBP).',
            'poster.max' => 'Ukuran poster maksimal 2 MB.',
            'attachment.mimes' => 'Lampiran panduan harus berformat PDF, TXT, atau MD.',
            'attachment.max' => 'Ukuran lampiran maksimal 4 MB.',
        ];
    }
}

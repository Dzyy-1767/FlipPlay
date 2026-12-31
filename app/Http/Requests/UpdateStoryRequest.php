<?php

namespace App\Http\Requests;

use App\Models\Story;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStoryRequest extends FormRequest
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
        /** @var Story $story */
        $story = $this->route('story');

        return [
            'title' => ['sometimes', 'required', 'string', 'min:2', 'max:140', Rule::unique('stories', 'title')->ignore($story)],
            'type' => ['sometimes', 'required', Rule::in(['Anime', 'Drama', 'Manga', 'Light Novel'])],
            'aura' => ['sometimes', 'required', Rule::in(['high-energy', 'melancholy', 'binge-mode'])],
            'genres' => ['nullable'],
            'episodes' => ['sometimes', 'required', 'integer', 'min:1', 'max:2000'],
            'score' => ['sometimes', 'required', 'numeric', 'min:1', 'max:10'],
            'synopsis' => ['sometimes', 'required', 'string', 'min:10', 'max:1500'],
            'external_url' => ['nullable', 'url', 'max:300'],
            'poster' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
        ];
    }
}

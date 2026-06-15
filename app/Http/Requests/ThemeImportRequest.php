<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ThemeImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'theme_zip' => sprintf('required|file|mimes:zip|max:%d', config('themes.upload_max_kb', 102400)),
            'import_strategy' => 'sometimes|in:fail,rename,overwrite',
        ];
    }
}

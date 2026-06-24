<?php

namespace App\Http\Requests;

use App\Models\projects;
use Illuminate\Foundation\Http\FormRequest;

class CreateprojectsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return projects::$rules;
    }
}

<?php

namespace App\Http\Requests;

use App\Models\team;
use Illuminate\Foundation\Http\FormRequest;

class CreateteamRequest extends FormRequest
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
    return [
        'team_leader_id' => [
            'required',
            'different:students_id',
            'exists:students,id',
            function ($attribute, $value, $fail) {
                $exists = \App\Models\team::where('team_leader_id', $value)
                    ->orWhere('students_id', $value)
                    ->exists();

                if ($exists) {
                    $fail('الطالب المختار كقائد فريق مضاف مسبقًا في فريق آخر.');
                }
            },
        ],
        'students_id' => [
            'required',
            'different:team_leader_id',
            'exists:students,id',
            function ($attribute, $value, $fail) {
                $exists = \App\Models\team::where('team_leader_id', $value)
                    ->orWhere('students_id', $value)
                    ->exists();

                if ($exists) {
                    $fail('الطالب المختار كعضو مضاف مسبقًا في فريق آخر.');
                }
            },
        ],
    ];
}
public function messages()
{
    return [
        'team_leader_id.different' => 'لا يمكن اختيار نفس الطالب كقائد وعضو في نفس الوقت.',
        'students_id.different' => 'لا يمكن اختيار نفس الطالب كقائد وعضو في نفس الوقت.',
    ];
}
}

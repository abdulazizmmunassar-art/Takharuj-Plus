<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Prettus\Validator\Exceptions\ValidatorException;
use App\Http\Controllers\AppBaseController;

class AjaxController extends AppBaseController
{





    public function LoadAjaxdepartment_management($id)
{
    $reslt=\App\Models\department_management::where('colleges_id',$id)->get()->pluck('name','id');
     $content="";
    //  $content.='<option value="'."0".'">'.trans("lang.select").'</option>';
    foreach ($reslt as $key => $row) {
         $content.='<option value="'.$key.'">'.$row.'</option>';
    }

    return $content;
}
   public function LoadAjaxteamStudents(Request $request)
{
    $collegeId = $request->college_id;
    $departmentId = $request->department_id;
    $teamId = $request->team_id;

    $baseQuery = \App\Models\students::query();

    if (!empty($collegeId) && $collegeId != 0) {
        $baseQuery->where('colleges_id', $collegeId);
    }

    if (!empty($departmentId) && $departmentId != 0) {
        $baseQuery->where('department_management_id', $departmentId);
    }

    $usedStudentIds = \App\Models\team::query()
        ->when(!empty($teamId) && $teamId != 0, function ($q) use ($teamId) {
            $q->where('id', '!=', $teamId);
        })
        ->get()
        ->flatMap(function ($team) {
            return [$team->team_leader_id, $team->students_id];
        })
        ->filter()
        ->unique()
        ->toArray();

    $students = (clone $baseQuery)
        ->whereNotIn('id', $usedStudentIds)
        ->orderBy('name')
        ->get();

    if (!empty($teamId) && $teamId != 0) {
        $currentTeam = \App\Models\team::find($teamId);

        if ($currentTeam) {
            $currentIds = array_filter([
                $currentTeam->team_leader_id,
                $currentTeam->students_id
            ]);

            $currentStudents = (clone $baseQuery)
                ->whereIn('id', $currentIds)
                ->orderBy('name')
                ->get();

            $students = $students->merge($currentStudents)->unique('id')->values();
        }
    }

    $content = '<option value="">اختر الطالب</option>';

    foreach ($students as $student) {
        $label = $student->name . ' - ' . $student->academic_number;
        $content .= '<option value="' . $student->id . '">' . $label . '</option>';
    }

    return $content;
}




}

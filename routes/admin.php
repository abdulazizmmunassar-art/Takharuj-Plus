<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\teamController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('lang/{locale}', 'LanguageController@swap');
Route::post('/lang', array(
    'Middleware' => 'LocaleMiddleware',
    'uses' => 'LanguageController@index',
));

Route::get('/admin', function () {
    return redirect()->route('adminHome');
});

Route::get('/refresh-csrf', function () {
    return csrf_token();
});

Route::group(['prefix' => 'admin', 'middleware' => 'admin'], function () {

    // No Permission
    Route::get('/sendnotif', 'HomeController@index');

    Route::get('/dashboard', 'DashboardController@HomePage');
    Route::get('/', 'DashboardController@HomePage')->name('adminHome');
    Route::get('/dashboard-refresh', [DashboardController::class, 'refresh'])
    ->name('dashboard.refresh');

    Route::group(['middleware' => ['permission:medialibs']], function () {
    Route::get('/medialibs', function () {
        return view('backend.FileManager');
    })->name('medialibs.index');
});

    Route::get('/app-chat', function () {
        return view('backend.app-chat');
    });

    Route::get('login/{service}', 'Auth\LoginController@redirectToProvider');
    Route::get('login/{service}/callback', 'Auth\LoginController@handleProviderCallback');

    Route::post('/media/uploads/{folder}', 'UploaderController@UploadMedia')->name('UploadMedia');
    Route::post('file-multi-upload/uploads/{folder}', 'UploaderController@UploadMediaMulti')->name('multiuploads.upload');

    /*
    |--------------------------------------------------------------------------
    | Permissions
    |--------------------------------------------------------------------------
    */
    Route::group(['middleware' => ['permission:permissions.edit']], function () {
        Route::get('permissions/role-has-permission', 'PermissionController@roleHasPermission');
        Route::get('permissions/refresh-permissions', 'PermissionController@refreshPermissions');
    });

    Route::group(['middleware' => ['permission:permissions.update']], function () {
        Route::post('permissions/give-permission-to-role', 'PermissionController@givePermissionToRole');
        Route::post('permissions/revoke-permission-to-role', 'PermissionController@revokePermissionToRole');
    });

    /*
    |--------------------------------------------------------------------------
    | Settings
    |--------------------------------------------------------------------------
    */
    Route::group(['middleware' => ['permission:app-settings']], function () {
        Route::prefix('settings')->group(function () {
            Route::resource('permissions', 'PermissionController');
            Route::resource('roles', 'RoleController');

            Route::post('users/remove-media', 'UserController@removeMedia');
            Route::get('users/login-as-user/{id}', 'UserController@loginAsUser')->name('users.login-as-user');
            Route::get('users/profile', 'UserController@profile')->name('users.profile');
            Route::resource('users', 'UserController');

            Route::get('/site', 'AppSettingController@edit')->name('settings.site');
            Route::post('/site', 'AppSettingController@updateSiteInfo')->name('settings.updateInfo');
            Route::post('/site/style', 'AppSettingController@updateSiteStyle')->name('settings.updateStyle');
            Route::post('/site/status', 'AppSettingController@updateSiteStatus')->name('settings.UpdateStatus');
            Route::post('/site/social', 'AppSettingController@updateSocialLinks')->name('settings.socialLinks');
            Route::post('/site/contacts', 'AppSettingController@updateContacts')->name('settings.Contacts');

            Route::patch('update', 'AppSettingController@update');

            Route::get('/settings', 'AppSettingController@index');
            Route::get('clear-cache', 'AppSettingController@clearCache');
        });
    });

    Route::get('get-permissions-page', 'PermissionController@PermissionsPage')->name('permissions-page.index');
    Route::get('get-permissions-page-create', 'PermissionController@PermissionsPageCreate')->name('permissions-page.create');
    Route::get('get-permissions-page-edit/{id}', 'PermissionController@PermissionsPageEdit')->name('permissions-page.edit');
    Route::get('get-permissions', 'PermissionController@getPermissionsDataTable');
    Route::post('permissions-storeAjax', 'PermissionController@swithPrivligeRole')->name('permissions-page.store');

    Route::group(['namespace' => 'Auth'], function () {
        // Route::get('requestChangePassword/{id}', 'PasswordResetController@requestChangePassword')->name('request_change_password');
    });

    /*
    |--------------------------------------------------------------------------
    | Main Admin Resources
    |--------------------------------------------------------------------------
    */
    Route::get('team-management', 'teamController@management')->name('team.management');
    Route::resource('team', 'teamController');
    Route::resource('teams', 'teamController');
    Route::patch('team-group/{id}', 'teamController@updateGroup')->name('team.updateGroup');
    Route::get('team/student/lookup', [App\Http\Controllers\teamController::class, 'lookupStudent'])
    ->name('team.student.lookup');
    Route::get('team/student/search', [App\Http\Controllers\teamController::class, 'searchStudents'])
    ->name('team.student.search');

    Route::resource('colleges', 'collegesController');
    Route::resource('department_management', 'department_managementController');
    Route::delete('graduation_projects/{graduation_project}', [graduation_projectsController::class, 'destroy'])
    ->middleware('permission:graduation_projects.destroy')
    ->name('graduation_projects.destroy');
    Route::resource('graduation_projects', 'graduation_projectsController');

    Route::resource('dean', 'deanController');
    Route::resource('head_department', 'head_departmentController');
    Route::resource('supervisor', 'supervisorController');
    Route::resource('students', 'studentsController');

    Route::resource('application_join', 'application_joinController');
    Route::patch('team/{id}/update-group', [teamController::class, 'updateGroup'])
    ->name('team.updateGroup');

    /*
    |--------------------------------------------------------------------------
    | Graduation Project Module
    |--------------------------------------------------------------------------
    */Route::get('project_proposal', function () {
    $user = auth()->user();

    dd([
        'user_id' => optional($user)->id,
        'roles' => $user ? $user->getRoleNames()->toArray() : [],
        'can_project_proposal_index' => $user ? $user->can('project_proposal.index') : false,
        'all_permissions' => $user ? $user->getAllPermissions()->pluck('name')->toArray() : [],
    ]);
})->middleware('auth');
    Route::resource('project_proposal', 'project_proposalController');
    Route::resource('projects', 'projectsController');
    Route::resource('project_discussion', 'project_discussionController');

    // مناقشة المشروع
    Route::get('/my-discussion', [App\Http\Controllers\projectsController::class, 'discussionProjects'])
        ->name('projects.discussion');

        Route::get('/proposals/{id}/show', 'ReportsController@proposalShow')
    ->name('reports.proposals.show')
    ->middleware('permission:reports.proposals');
    // شات المشروع
    Route::get('/projects/{project}/chat', 'project_chatController@show')
        ->name('projects.chat');

    Route::post('/projects/{project}/chat', 'project_chatController@store')
        ->name('projects.chat.store');

    Route::get('/project-chat', [App\Http\Controllers\ProjectChatPageController::class, 'index'])
        ->name('project.chat.page');

    Route::group(['prefix' => 'reports'], function () {

        // التقارير
        Route::get('/', 'ReportsController@index')
            ->name('reports.index')
            ->middleware('permission:reports');

        Route::get('/colleges', 'ReportsController@colleges')
            ->name('reports.colleges')
            ->middleware('permission:reports.colleges');

        Route::get('/departments', 'ReportsController@departments')
            ->name('reports.departments')
            ->middleware('permission:reports.departments');

        Route::get('/students', 'ReportsController@students')
            ->name('reports.students')
            ->middleware('permission:reports.students');

        Route::get('/projects', 'ReportsController@projects')
            ->name('reports.projects')
            ->middleware('permission:reports.projects');

        Route::get('/supervisors', 'ReportsController@supervisors')
            ->name('reports.supervisors')
            ->middleware('permission:reports.supervisors');

        Route::get('/proposals', 'ReportsController@proposals')
            ->name('reports.proposals')
            ->middleware('permission:reports.proposals');

        Route::get('/teams', 'ReportsController@teams')
            ->name('reports.teams')
            ->middleware('permission:reports.teams');

        Route::get('/join-requests', 'ReportsController@joinRequests')
            ->name('reports.join_requests')
            ->middleware('permission:reports.join_requests');

        Route::get('/previous-projects', 'ReportsController@previousProjects')
            ->name('reports.previous_projects')
            ->middleware('permission:reports.previous_projects');

        Route::get('/project-followup', 'ReportsController@projectFollowup')
            ->name('reports.project_followup')
            ->middleware('permission:reports.project_followup');
    });

    // مهام المشروع
    Route::post('/projects/{project}/tasks', 'project_taskController@store')
        ->name('projects.tasks.store');

    Route::post('/projects/{project}/tasks/{task}/status', 'project_taskController@updateStatus')
        ->name('projects.tasks.status');
});

/*
|--------------------------------------------------------------------------
| Dean Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'dean', 'middleware' => ['auth', 'role:dean']], function () {
    Route::get('/', [App\Http\Controllers\Dean\DashboardController::class, 'index'])->name('dean.dashboard');
});

/*
|--------------------------------------------------------------------------
| Supervisor Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'supervisor', 'middleware' => ['auth', 'role:supervisor']], function () {
    Route::get('/', [App\Http\Controllers\Supervisor\DashboardController::class, 'index'])->name('supervisor.dashboard');
});

/*
|--------------------------------------------------------------------------
| Student Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'student', 'middleware' => ['auth', 'role:students']], function () {
    Route::get('/', [App\Http\Controllers\Student\DashboardController::class, 'index'])->name('student.dashboard');
});

/*
|--------------------------------------------------------------------------
| Head Department Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'head-department', 'middleware' => ['auth', 'role:head_department']], function () {
    Route::get('/', [App\Http\Controllers\HeadDepartment\DashboardController::class, 'index'])->name('head_department.dashboard');
});
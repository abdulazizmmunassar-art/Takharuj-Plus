<?php

namespace App\Http\Controllers;

use App\DataTables\department_managementDataTable;
use App\Http\Requests;
use App\Http\Requests\Createdepartment_managementRequest;
use App\Http\Requests\Updatedepartment_managementRequest;
use App\Repositories\department_managementRepository;
use App\Models\head_department;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;

class department_managementController extends AppBaseController
{
    /** @var  department_managementRepository */
    private $departmentManagementRepository;

    public function __construct(department_managementRepository $departmentManagementRepo)
    {
        $this->departmentManagementRepository = $departmentManagementRepo;
    }

    /**
     * Display a listing of the  department_management.
     *
     * @param department_managementDataTable $departmentManagementDataTable
     * @return Response
     */
    public function index(department_managementDataTable $departmentManagementDataTable)
    {
        return $departmentManagementDataTable->render('backend.department_managements.index');
    }

    /**
     * Show the form for creating a new department_management.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.department_managements.create');
    }

    /**
     * Store a newly created department_management in storage.
     *
     * @param Createdepartment_managementRequest $request
     *
     * @return Response
     */
    public function store(Createdepartment_managementRequest $request)
    {
        $input = $request->all();

        try {
            $departmentManagement = $this->departmentManagementRepository->create($input);

            // ربط رئيس القسم بالقسم أيضًا من جهة head_department
            if (!empty($departmentManagement->head_department_id)) {
                head_department::where('id', $departmentManagement->head_department_id)
                    ->update(['department_management_id' => $departmentManagement->id]);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.department_management')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.saved', ['model' => trans('lang.department_management')]));

        return redirect(route('department_management.index'));
    }

    /**
     * Display the specified department_management.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $departmentManagement = $this->departmentManagementRepository->find($id);

        if (empty($departmentManagement)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.department_management')]));

            return redirect(route('department_management.index'));
        }

        return view('backend.department_managements.show')->with('departmentManagement', $departmentManagement);
    }

    /**
     * Show the form for editing the specified department_management.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $departmentManagement = $this->departmentManagementRepository->find($id);

        if (empty($departmentManagement)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.department_management')]));

            return redirect(route('department_management.index'));
        }

        return view('backend.department_managements.edit')->with('departmentManagement', $departmentManagement);
    }

    /**
     * Update the specified department_management in storage.
     *
     * @param  int              $id
     * @param Updatedepartment_managementRequest $request
     *
     * @return Response
     */
    public function update($id, Updatedepartment_managementRequest $request)
    {
        $departmentManagement = $this->departmentManagementRepository->find($id);

        if (empty($departmentManagement)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.department_management')]));

            return redirect(route('department_management.index'));
        }

        $oldHeadId = $departmentManagement->head_department_id;

        try {
            $departmentManagement = $this->departmentManagementRepository->update($request->all(), $id);

            // إذا تغيّر رئيس القسم، نفك الربط القديم
            if (!empty($oldHeadId) && (int) $oldHeadId !== (int) $departmentManagement->head_department_id) {
                head_department::where('id', $oldHeadId)
                    ->update(['department_management_id' => null]);
            }

            // نربط الرئيس الجديد بالقسم
            if (!empty($departmentManagement->head_department_id)) {
                head_department::where('id', $departmentManagement->head_department_id)
                    ->update(['department_management_id' => $departmentManagement->id]);
            }
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.department_management')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.updated', ['model' => trans('lang.department_management')]));

        return redirect(route('department_management.index'));
    }

    /**
     * Remove the specified department_management from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $departmentManagement = $this->departmentManagementRepository->find($id);

        if (empty($departmentManagement)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.department_management')]));

            return redirect(route('department_management.index'));
        }

        try {
            // قبل الحذف نفك الربط من رئيس القسم إن وجد
            if (!empty($departmentManagement->head_department_id)) {
                head_department::where('id', $departmentManagement->head_department_id)
                    ->update(['department_management_id' => null]);
            }

            $this->departmentManagementRepository->delete($id);
        } catch (\Exception $e) {
            if ($e->getCode() == 23000) {
                Flash::error(__('messages.foreign_entry', ['model' => trans('lang.department_management')]));
                return redirect()->back();
            }

            throw $e;
        }

        Flash::success(__('messages.deleted', ['model' => trans('lang.department_management')]));

        return redirect(route('department_management.index'));
    }
}
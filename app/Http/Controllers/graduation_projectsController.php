<?php

namespace App\Http\Controllers;

use App\DataTables\graduation_projectsDataTable;
use App\Http\Requests;
use App\Http\Requests\Creategraduation_projectsRequest;
use App\Http\Requests\Updategraduation_projectsRequest;
use App\Repositories\graduation_projectsRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;

class graduation_projectsController extends AppBaseController
{
    /** @var  graduation_projectsRepository */
    private $graduationProjectsRepository;

    public function __construct(graduation_projectsRepository $graduationProjectsRepo)
    {
        $this->graduationProjectsRepository = $graduationProjectsRepo;
    }

    /**
     * Display a listing of the  graduation_projects.
     *
     * @param graduation_projectsDataTable $graduationProjectsDataTable
     * @return Response
     */
    public function index(graduation_projectsDataTable $graduationProjectsDataTable)
    {
        return $graduationProjectsDataTable->render('backend.graduation_projects.index');
    }

    /**
     * Show the form for creating a new graduation_projects.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.graduation_projects.create');
    }

    /**
     * Store a newly created graduation_projects in storage.
     *
     * @param Creategraduation_projectsRequest $request
     *
     * @return Response
     */
    public function store(Creategraduation_projectsRequest $request)
    {
        $input = $request->all();
    try{
        $graduationProjects = $this->graduationProjectsRepository->create($input);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.graduation_projects') ]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.saved', ['model' => trans('lang.graduation_projects')]));

        return redirect(route('graduation_projects.index'));
    }
    
    /**
     * Display the specified graduation_projects.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $graduationProjects = $this->graduationProjectsRepository->find($id);

        if (empty($graduationProjects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.graduation_projects')]));

            return redirect(route('graduation_projects.index'));
        }

        return view('backend.graduation_projects.show')->with('graduationProjects', $graduationProjects);
    }

    /**
     * Show the form for editing the specified graduation_projects.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $graduationProjects = $this->graduationProjectsRepository->find($id);

        if (empty($graduationProjects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.graduation_projects')]));

            return redirect(route('graduation_projects.index'));
        }

        return view('backend.graduation_projects.edit')->with('graduationProjects', $graduationProjects);
    }

    /**
     * Update the specified graduation_projects in storage.
     *
     * @param  int              $id
     * @param Updategraduation_projectsRequest $request
     *
     * @return Response
     */
    public function update($id, Updategraduation_projectsRequest $request)
    {
        $graduationProjects = $this->graduationProjectsRepository->find($id);

        if (empty($graduationProjects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.graduation_projects')]));

            return redirect(route('graduation_projects.index'));
        }

        try {



        $graduationProjects = $this->graduationProjectsRepository->update($request->all(), $id);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.graduation_projects')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.updated', ['model' => trans('lang.graduation_projects')]));

        return redirect(route('graduation_projects.index'));
    }

    /**
     * Remove the specified graduation_projects from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $graduationProjects = $this->graduationProjectsRepository->find($id);

        if (empty($graduationProjects)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.graduation_projects')]));

            return redirect(route('graduation_projects.index'));
        }
    try {


        $this->graduationProjectsRepository->delete($id);

         } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.foreign_entry', ['model' => trans('lang.graduation_projects')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }

        Flash::success(__('messages.deleted', ['model' => trans('lang.graduation_projects')]));

        return redirect(route('graduation_projects.index'));
    }
}

<?php

namespace App\Http\Controllers;

use App\DataTables\collegesDataTable;
use App\Http\Requests;
use App\Http\Requests\CreatecollegesRequest;
use App\Http\Requests\UpdatecollegesRequest;
use App\Repositories\collegesRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;

class collegesController extends AppBaseController
{
    /** @var  collegesRepository */
    private $collegesRepository;

    public function __construct(collegesRepository $collegesRepo)
    {
        $this->collegesRepository = $collegesRepo;
    }

    /**
     * Display a listing of the  colleges.
     *
     * @param collegesDataTable $collegesDataTable
     * @return Response
     */
    public function index(collegesDataTable $collegesDataTable)
    {
        return $collegesDataTable->render('backend.colleges.index');
    }

    /**
     * Show the form for creating a new colleges.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.colleges.create');
    }

    /**
     * Store a newly created colleges in storage.
     *
     * @param CreatecollegesRequest $request
     *
     * @return Response
     */
    public function store(CreatecollegesRequest $request)
    {
        $input = $request->all();
    try{
        $colleges = $this->collegesRepository->create($input);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.colleges') ]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.saved', ['model' => trans('lang.colleges')]));

        return redirect(route('colleges.index'));
    }
    
    /**
     * Display the specified colleges.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $colleges = $this->collegesRepository->find($id);

        if (empty($colleges)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.colleges')]));

            return redirect(route('colleges.index'));
        }

        return view('backend.colleges.show')->with('colleges', $colleges);
    }

    /**
     * Show the form for editing the specified colleges.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $colleges = $this->collegesRepository->find($id);

        if (empty($colleges)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.colleges')]));

            return redirect(route('colleges.index'));
        }

        return view('backend.colleges.edit')->with('colleges', $colleges);
    }

    /**
     * Update the specified colleges in storage.
     *
     * @param  int              $id
     * @param UpdatecollegesRequest $request
     *
     * @return Response
     */
    public function update($id, UpdatecollegesRequest $request)
    {
        $colleges = $this->collegesRepository->find($id);

        if (empty($colleges)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.colleges')]));

            return redirect(route('colleges.index'));
        }

        try {



        $colleges = $this->collegesRepository->update($request->all(), $id);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.colleges')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.updated', ['model' => trans('lang.colleges')]));

        return redirect(route('colleges.index'));
    }

    /**
     * Remove the specified colleges from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $colleges = $this->collegesRepository->find($id);

        if (empty($colleges)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.colleges')]));

            return redirect(route('colleges.index'));
        }
    try {


        $this->collegesRepository->delete($id);

         } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.foreign_entry', ['model' => trans('lang.colleges')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }

        Flash::success(__('messages.deleted', ['model' => trans('lang.colleges')]));

        return redirect(route('colleges.index'));
    }
}

<?php

namespace App\Http\Controllers;

use App\DataTables\advertisementsDataTable;
use App\Http\Requests;
use App\Http\Requests\CreateadvertisementsRequest;
use App\Http\Requests\UpdateadvertisementsRequest;
use App\Repositories\advertisementsRepository;
use Flash;
use App\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;

class advertisementsController extends AppBaseController
{
    /** @var  advertisementsRepository */
    private $advertisementsRepository;

    public function __construct(advertisementsRepository $advertisementsRepo)
    {
        $this->advertisementsRepository = $advertisementsRepo;
    }

    /**
     * Display a listing of the  advertisements.
     *
     * @param advertisementsDataTable $advertisementsDataTable
     * @return Response
     */
    public function index(advertisementsDataTable $advertisementsDataTable)
    {
        return $advertisementsDataTable->render('backend.advertisements.index');
    }

    /**
     * Show the form for creating a new advertisements.
     *
     * @return Response
     */
    public function create()
    {
        return view('backend.advertisements.create');
    }

    /**
     * Store a newly created advertisements in storage.
     *
     * @param CreateadvertisementsRequest $request
     *
     * @return Response
     */
    public function store(CreateadvertisementsRequest $request)
    {
        $input = $request->all();
    try{
        $advertisements = $this->advertisementsRepository->create($input);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.advertisements') ]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.saved', ['model' => trans('lang.advertisements')]));

        return redirect(route('advertisements.index'));
    }
    
    /**
     * Display the specified advertisements.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $advertisements = $this->advertisementsRepository->find($id);

        if (empty($advertisements)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.advertisements')]));

            return redirect(route('advertisements.index'));
        }

        return view('backend.advertisements.show')->with('advertisements', $advertisements);
    }

    /**
     * Show the form for editing the specified advertisements.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $advertisements = $this->advertisementsRepository->find($id);

        if (empty($advertisements)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.advertisements')]));

            return redirect(route('advertisements.index'));
        }

        return view('backend.advertisements.edit')->with('advertisements', $advertisements);
    }

    /**
     * Update the specified advertisements in storage.
     *
     * @param  int              $id
     * @param UpdateadvertisementsRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateadvertisementsRequest $request)
    {
        $advertisements = $this->advertisementsRepository->find($id);

        if (empty($advertisements)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.advertisements')]));

            return redirect(route('advertisements.index'));
        }

        try {



        $advertisements = $this->advertisementsRepository->update($request->all(), $id);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.advertisements')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.updated', ['model' => trans('lang.advertisements')]));

        return redirect(route('advertisements.index'));
    }

    /**
     * Remove the specified advertisements from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        $advertisements = $this->advertisementsRepository->find($id);

        if (empty($advertisements)) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.advertisements')]));

            return redirect(route('advertisements.index'));
        }
    try {


        $this->advertisementsRepository->delete($id);

         } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.foreign_entry', ['model' => trans('lang.advertisements')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }

        Flash::success(__('messages.deleted', ['model' => trans('lang.advertisements')]));

        return redirect(route('advertisements.index'));
    }
}

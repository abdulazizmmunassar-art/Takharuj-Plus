@php
    echo "<?php".PHP_EOL;
@endphp

namespace {{ $config->namespaces->controller }};

use {{ $config->namespaces->dataTables }}\{{ $config->modelNames->name }}DataTable;
use {{ $config->namespaces->request }};
use {{ $config->namespaces->request }}\Create{{ $config->modelNames->name }}Request;
use {{ $config->namespaces->request }}\Update{{ $config->modelNames->name }}Request;
use {{ $config->namespaces->repository }}\{{ $config->modelNames->name }}Repository;
use Flash;
use {{ $config->namespaces->app }}\Http\Controllers\AppBaseController;
use Response;
use Illuminate\Http\Request;

class {{ $config->modelNames->name }}Controller extends AppBaseController
{
    /** @var  {{ $config->modelNames->name }}Repository */
    private ${{ $config->modelNames->camel }}Repository;

    public function __construct({{ $config->modelNames->name }}Repository ${{ $config->modelNames->camel }}Repo)
    {
        $this->{{ $config->modelNames->camel }}Repository = ${{ $config->modelNames->camel }}Repo;
    }

    /**
     * Display a listing of the  {{ $config->modelNames->name }}.
     *
     * @param {{ $config->modelNames->name }}DataTable ${{ $config->modelNames->camel }}DataTable
     * @return Response
     */
    public function index({{ $config->modelNames->name }}DataTable ${{ $config->modelNames->camel }}DataTable)
    {
        return ${{ $config->modelNames->camel }}DataTable->render('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.index');
    }

    /**
     * Show the form for creating a new {{ $config->modelNames->name }}.
     *
     * @return Response
     */
    public function create()
    {
        return view('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.create');
    }

    /**
     * Store a newly created {{ $config->modelNames->name }} in storage.
     *
     * @param Create{{ $config->modelNames->name }}Request $request
     *
     * @return Response
     */
    public function store(Create{{ $config->modelNames->name }}Request $request)
    {
        $input = $request->all();
    try{
        ${{ $config->modelNames->camel }} = $this->{{ $config->modelNames->camel }}Repository->create($input);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.{{ $config->modelNames->snake }}') ]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.saved', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

        return redirect(route('{{ $config->modelNames->snake }}.index'));
    }
    
    /**
     * Display the specified {{ $config->modelNames->name }}.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function show($id)
    {
        ${{ $config->modelNames->camel }} = $this->{{ $config->modelNames->camel }}Repository->find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

            return redirect(route('{{ $config->modelNames->snake }}.index'));
        }

        return view('{{ $config->prefixes->view }}.{{ $config->modelNames->snakePlural }}.show')->with('{{ $config->modelNames->camel }}', ${{ $config->modelNames->camel }});
    }

    /**
     * Show the form for editing the specified {{ $config->modelNames->name }}.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        ${{ $config->modelNames->camel }} = $this->{{ $config->modelNames->camel }}Repository->find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

            return redirect(route('{{ $config->modelNames->snake }}.index'));
        }

        return view('{{ $config->prefixes->view }}.{{ $config->modelNames->snakePlural }}.edit')->with('{{ $config->modelNames->camel }}', ${{ $config->modelNames->camel }});
    }

    /**
     * Update the specified {{ $config->modelNames->name }} in storage.
     *
     * @param  int              $id
     * @param Update{{ $config->modelNames->name }}Request $request
     *
     * @return Response
     */
    public function update($id, Update{{ $config->modelNames->name }}Request $request)
    {
        ${{ $config->modelNames->camel }} = $this->{{ $config->modelNames->camel }}Repository->find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

            return redirect(route('{{ $config->modelNames->snake }}.index'));
        }

        try {



        ${{ $config->modelNames->camel }} = $this->{{ $config->modelNames->camel }}Repository->update($request->all(), $id);
 } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.duplicate_entry', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }
        Flash::success(__('messages.updated', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

        return redirect(route('{{ $config->modelNames->snake }}.index'));
    }

    /**
     * Remove the specified {{ $config->modelNames->name }} from storage.
     *
     * @param  int $id
     *
     * @return Response
     */
    public function destroy($id)
    {
        ${{ $config->modelNames->camel }} = $this->{{ $config->modelNames->camel }}Repository->find($id);

        if (empty(${{ $config->modelNames->camel }})) {
            Flash::error(__('messages.not_found', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

            return redirect(route('{{ $config->modelNames->snake }}.index'));
        }
    try {


        $this->{{ $config->modelNames->camel }}Repository->delete($id);

         } catch (\Exception $e) { // It's actually a QueryException but this works too
               if ($e->getCode() == 23000) {
                 Flash::error(__('messages.foreign_entry', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));
                  return redirect()->back();
                   // Deal with duplicate key error
               }
            }

        Flash::success(__('messages.deleted', ['model' => trans('lang.{{ $config->modelNames->snake }}')]));

        return redirect(route('{{ $config->modelNames->snake }}.index'));
    }
}

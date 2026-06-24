@@extends('{{ $config->prefixes->view }}.layouts.app')
@@section('title',trans('crud.show').' '.trans('lang.{{ $config->modelNames->snake }}'))
@@section('content')



      <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                   <h1 class=" pr-1 mb-0">  @{!!trans('lang.{{ $config->modelNames->snake }}_plural') !!}</h1>
                    <div class="row breadcrumbs-top">
                        <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                    <li class="breadcrumb-item"><a href="{{url('/admin')}}"> <i class="bx bx-home-alt"></i>&nbsp;@lang('lang.dashboard')</a>
                                    </li>
                                    <li class="breadcrumb-item">  @{!!trans('lang.{{ $config->modelNames->snake }}_plural') !!}</li>
                                    <li class="breadcrumb-item active"> @lang('crud.detail')
                                    </li>
                                </ol>
                            </div>
                        </div>
                           <div class="col-lg-4 col-md-4  col-xs-12">

                           
                          @@can('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->snake !!}.index')
          <a href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->snake !!}.index') }}" class="btn btn-outline-dark  round  mr-1 mb-1 pull-right">
  @lang('lang.back')
</a>
@@endcan
                          \
                           </div>
                    </div>
                </div>
            </div>

    <div class="content">
        <div class="card">
            <div class="card-body">
                <div class="row">
                @@include('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.show_fields')
                </div>
            </div>
        </div>
    </div>
    @@endsection

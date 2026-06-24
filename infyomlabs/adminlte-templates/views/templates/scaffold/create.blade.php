@@extends('{{ $config->prefixes->view }}.layouts.app')
@@section('title',trans('crud.add').' '.trans('lang.{{ $config->modelNames->snake }}'))
@@section('content')

    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h3> @if($config->options->localized)
                    @@lang('crud.add') @{!!trans('lang.{{ $config->modelNames->snake }}') !!}
@else
                    Create {{ $config->modelNames->humanPlural }}
@endif</h3>
                </div>
                
                    <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                    <li class="breadcrumb-item"><a href="{{url('/admin')}}"> <i class="bx bx-home-alt"></i>&nbsp;@lang('lang.dashboard')</a>
                                    </li>
                                    <li class="breadcrumb-item"> @{!!trans('lang.{{ $config->modelNames->snake }}_plural') !!}</li>
                                    <li class="breadcrumb-item active"> @lang('crud.add_new')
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
                        
                           </div>

            </div>
        </div>
    </section>


    <div class="content">
    @@include('adminlte-templates::common.errors')

<div class="card">

    @{!! Form::open(['route' => '{{ $config->prefixes->getRoutePrefixWith('.') }}{{ $config->modelNames->snake }}.store']) !!}

    <div class="card-body">

        <div class="row">
            @@include('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.fields')
        </div>

    </div>

    <div class="card-footer">
        @{!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
        <a href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->snake !!}.index') }}" class="btn btn-default">@if($config->options->localized) @@lang('crud.cancel') @else Cancel @endif</a>
    </div>

    @{!! Form::close() !!}

</div>
    </div>
@@endsection

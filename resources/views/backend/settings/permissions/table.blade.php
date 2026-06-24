@section('vendor-styles')
    @include(backend_dot().'layouts.datatables_css')
@endsection

{!! $dataTable->table(['width' => '100%', 'class' => 'table table-striped table-bordered row-grouping ']) !!}

@section('vendor-scripts')
    @include(backend_dot().'layouts.datatables_js')
{{ $dataTable->scripts() }}

@endsection

@section('vendor-styles')
    @include(backend_dot().'layouts.datatables_css')
@endsection
   <div class="table-responsive">
{!! $dataTable->table(['width' => '100%', 'class' => 'table table-striped table-bordered']) !!}
  </div>
@section('vendor-scripts')
    @include(backend_dot().'layouts.datatables_js')
{{ $dataTable->scripts() }}

@endsection

@extends('backend.layouts.app')
@section('title',trans('lang.project_proposal'))
@section('content')


  <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                   <h3 class=" pr-1 mb-0"> {!!trans('lang.project_proposal_plural') !!}</h3>
                    <div class="row breadcrumbs-top">
                        <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                    <li class="breadcrumb-item"><a href="http://localhost:8181/project_management/public/admin"><i class="bx bx-home-alt"></i>&nbsp;لوحة التحكم</a>
                                    </li>
                                    <li class="breadcrumb-item"> {!!trans('lang.project_proposal_plural') !!}
                                    </li>
                                     <li class="breadcrumb-item active"> الرئيسية
                                    </li>
                                </ol>
                            </div>
                        </div>
                           <div class="col-lg-4 col-md-4  col-xs-12">
                       




                       
  @can('project_proposal.create')
    @php
        $student = App\Models\students::where('users_id', auth()->user()->id)->first();
    @endphp

    @if($student && $student->team_leader == 1)
        @php
            $projects_count = App\Models\projects::where('team_leader_id', $student->id)->count();
        @endphp

        @if($projects_count == 0)
            <a class="btn btn-outline-primary glow shadow round mr-1 mb-1 pull-right"
               style="margin-top: -10px; margin-bottom: 5px"
               href="{{ route('project_proposal.create') }}">
                @lang('crud.add_new')
            </a>
        @endif
    @endif
@endcan
                           </div>
                    </div>
                </div>
            </div>

        

    <div class="content">
        <div class="clearfix"></div>

        @include('flash::message')

        <div class="clearfix"></div>
        <div class="card">
            <div class="card-body">
            @include('backend.layouts.table')
            </div>
        </div>
        <div class="text-center">

        </div>
    </div>
    <!-- ديلوج الاستعراض -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">تفاصيل</h5>
            </div>
            <div class="modal-body" id="modalBody">
                <!-- التفاصيل ستظهر هنا -->
            </div>
            <!-- <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="hideModal()">إغلاق</button>
            </div> -->
        </div>
    </div>
</div>

<!-- إضافة Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">@push('scripts')
<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<script>
function showDetails(details) {
    // تحديث محتوى الديلوج باستخدام innerHTML للسماح بعرض HTML
    document.getElementById('modalBody').innerHTML = details;
    // إظهار الديلوج
    var modal = new bootstrap.Modal(document.getElementById('detailsModal'));
    modal.show();
}

function hideModal() {
    // إخفاء الديلوج
    var modalElement = document.getElementById('detailsModal');
    var modal = bootstrap.Modal.getInstance(modalElement);
    if (modal) {
        modal.hide();
    }
}
</script>
@endpush
    @endsection
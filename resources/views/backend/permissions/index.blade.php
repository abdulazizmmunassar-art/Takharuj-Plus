@extends('backend.layouts.app')
 @section('title',trans('lang.permission_table'))
@section('vendor-styles')
    @include('backend.layouts.datatables_css')
@endsection
@section('content')
<style type="text/css">
  .modal.fade.show {
    overflow-x: hidden;
    overflow-y: auto;
}
td.details-control {
    background: url({{ asset('assets/img/details_open.png') }}) no-repeat center center;
    cursor: pointer;
    width: 18px;
}
tr.shown td.details-control {
    background: url({{ asset('assets/img/details_close.png') }}) no-repeat center center;
}
.table.details-table.dataTable.no-footer{
    background: #eee;
    border: 2px solid #eee;
        margin-bottom: 10px !important;
            width: 647px !important;
            margin-right:20px;
}
</style>
  <div class="content-header row">
                <div class="content-header-left col-12 mb-2 mt-1">
                   <h3 class=" pr-1 mb-0"> @lang('lang.permission_table')</h3>
                    <div class="row breadcrumbs-top">
                        <div class="col-lg-8 col-md-8 col-xs-12">


                            <div class="breadcrumb-wrapper col-12">
                                <ol class="breadcrumb p-0 mb-0">
                                    <li class="breadcrumb-item"><a href="{{url('/admin')}}"><i class="bx bx-home-alt"></i>&nbsp;@lang('lang.dashboard')</a>
                                    </li>
                                    <li class="breadcrumb-item"> @lang('lang.permission_table')
                                    </li>
                                     <li class="breadcrumb-item active"> @lang('lang.home')
                                    </li>
                                </ol>
                            </div>
                        </div>
                           <div class="col-lg-4 col-md-4  col-xs-12">

                           </div>
                    </div>
                </div>
            </div>
       <div class="card">
          <div class="card-header">
             <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                <li class="nav-item">
                    <a class="nav-link active" href="{!! route('permissions-page.index') !!}"><i class="fa fa-list mr-2"></i>{{trans('lang.permission_table')}}</a>
                </li>
                <li class="nav-item">
                   {{--  <a class="nav-link" href="{!! route('permissions-page.create') !!}"><i class="fa fa-plus mr-2"></i>{{trans('lang.custom_permission')}}</a> --}}
                </li>


            </ul>
        </div>
            <div class="card-body">
      <div class="row">
           <div class="col-md-12">


                             <table dir="" class="table">
                                            <tbody>
                                            <tr>

                                                <td colspan="2">





          <form id="privlige_form"  method="post" role="form" enctype="multipart/form-data" dir="">
                @CSRF
               <fieldset>
                <legend></legend>

               <div class="row">
                    <div class="col-md-6">
                         <div class="form-group row ">
                {!! Form::label('page_id', trans("lang.routelist"),['class' => 'col-3 control-label text-right']) !!}
                <div class="col-9">
                    {!! Form::select('page_id[]',getPluckPages(), null, ['class' => 'select2 form-control',"multiple"=>"multiple"]) !!}

                </div>
            </div>




                    </div>

                    <div class="col-md-6">

                  <select class="form-control" name="role_id" >
                          <option> إختيار مجموعة المستخدمين</option>

                    <?php
                $roles =Spatie\Permission\Models\Role::select('id','name',('title_'.app()->getLocale()))->get();
                      foreach ($roles as $key => $role) {

                            echo '<option value="'.$role->id.'"> '.(app()->getLocale()=='ar'?$role->title_ar:$role->title_en).'</option> ';
                    }
                    ?>
                  </select>
                    </div>



               </div>
               <hr>
         <table id="sample_1" class="table table-condensed table-hover  table-bordered table-striped bootgrid-table" width="60%" cellspacing="0">
              <thead>
                  <tr>

                       <th width="50px">    <label class="ui-check m-a-0">
                                        <input id="checkAll1" type="checkbox" style="z-index: 6;"><i></i>
                                    </label></th>
                       <th> اسم الصلاحية</th>
                  </tr>
              </thead>

              <tbody>


        <?php
        $RouteLIstResurce=GetRouteLIstResurce();


        ?>
         @foreach ($RouteLIstResurce as $key => $value)

            <tr class="odd gradeX">
                <td>
                  <label class="ui-check m-a-0">
                    <input type="checkbox" class="permission_name dt1" name="permission_name[]" value="<?php echo $value; ?>"   /> <i
                                                    class="dark-white"></i> </label></td>

              <td>{!! trans('crud.'.$value) !!}</td>
        </tr>
         @endforeach

        </tbody>
        </table>

          <div class="row">
        <div class="col-md-4">

        <!-- <input name="submit" type="submit" id="deactivate" class="btn btn-xs btn-block " value="ارسال" />   -->

          <button type="button" id="insertdata"  value="Add" class="btn btn-outline-primary btn-sm round glow ">أضافة   الصلاحية  </button>

          <button type="button" id="Removedata"  value="delete" class="btn btn-outline-warning btn-sm round glow ">حذف   الصلاحية  </button>
         </div>

        <div class="col-md-2 ">

              <span class="rows_selected" id="select_count">0 Selected</span>
         </div>
        </div>
        </fieldset>
        </form>


        </td>
        </tr>
        </tbody>
        </table>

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
                    <div class="row filtersection">
               <div class="col-sm-3">
              {!! Form::label('page_id', trans("lang.routelist").':') !!}
                 {!! Form::select('page_id',getPluckPages(),null, ['class' => 'select2 form-control']) !!}
                </div>
                   <div class="col-sm-3">
              {!! Form::label('role_id','مجموعة المستخدمين:') !!}
                 {!! Form::select('role_id',getPluckRoles(),null, ['class' => 'select2 form-control']) !!}
                </div>
             <div class="col-sm-3">
                 {!! Form::label('permission_name', ' اسم الصلاحية:') !!}
                 {!! Form::select('permission_name', getPluckRouteList(),null, ['class' => 'form-control']) !!}

             </div>


        </div>
  <div class="row">
    <hr>
    <div class="table-responsive">
 <table id="permissions-table" class="table table-striped table-bordered">
         <thead>
             <tr>
                 <th>#</th>
                <th>{{ trans('lang.routelist') }}</th>
                <th>{{ trans('crud.permission') }}</th>
                <th>{{ trans('lang.role_table') }}</th>


              {{--   <th>Action</th> --}}

            </tr>
         </thead>



        </table>
      </div>
    </div>

            </div>
        </div>
        <div class="text-center">

        </div>
    </div>

@endsection
@section('vendor-scripts')
    @include('backend.layouts.datatables_js')
@endsection
@push('scripts')

<script type="text/javascript">
  $.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="token"]').attr('content')
    }
});
  $(document).ready(function() {
    var oTable= $("#permissions-table").DataTable({
            // dom:'<".row"<".col-lg-4 col-xs-12"l><".ml-auto"f>>rtip',
              dom:'Blfrtip',
            "order":[[0,"desc"]],
        processing: true,
        serverSide: true,
          'buttons' : [

                    {
                       'extend' : 'export',
                       'className' : 'btn btn-default btn-sm no-corner',
                       'text' : '<i class="fa fa-download"></i> '
                    },
                    {
                       'extend' : 'print',
                       'className' : 'btn btn-default btn-sm no-corner',
                       'text' : '<i class="fa fa-print"></i> '
                    },
                     {
                       'extend' : 'reload',
                       'className' : 'btn btn-default btn-sm no-corner',
                       'text' : '<i class="fa fa-refresh"></i>'
                    },
                   {
                       'extend' : 'reset',
                       'className' : 'btn btn-default btn-sm no-corner',
                       'text' : '<i class="fa fa-undo"></i> '
                   },
                      {
                       'extend' : 'colvis',
                       'className' : 'btn btn-default btn-sm no-corner',
                       'text' : '<i class="fa fa-eye"></i>'
                    },



        ],


         ajax: {
          url: "{{  url('admin/get-permissions/') }}",
          data: function (d) {
                d.page_id = $(".filtersection select[name='page_id']").val(),
                d.role_id = $(".filtersection  select[name='role_id']").val(),
                d.permission_name = $(".filtersection  select[name='permission_name']").val()

            }
        },



        columns: [
         // {data: 'DT_RowIndex', name: 'DT_RowIndex'},
    {data: 'id', name: 'id', orderable: true, searchable: true},
    {data: 'name', name: 'name', orderable: true, searchable: true},
    {data: 'permission_name', name: 'permission_name', orderable: true, searchable: true},
    {data: 'roles', name: 'roles', orderable: true, searchable: true},


        ],
       // initComplete :function(settings){renderButtons( settings.sTableId)},


    });





  $(".filtersection  select[name='page_id']").on('change', function(e) {
        oTable.draw();
        e.preventDefault();
  });
    $(".filtersection  select[name='role_id']").on('change', function(e) {
oTable.draw();
        e.preventDefault();
  });
  $(".filtersection select[name='permission_name']").on('change', function(e) {
oTable.draw();

  });


// select all checkbox
$('#select_all').on('click', function(e) {


if($(this).is(':checked',true)) {

$(".permission_name").prop('checked', true);
}
else {
$(".permission_name").prop('checked',false);
}
// set all checked checkbox count
$("#select_count").html($("input.permission_name:checked").length+" Selected");
});
// set particular checked checkbox count
$(".permission_name").on('click', function(e) {
$("#select_count").html($("input.permission_name:checked").length+" Selected");
});


   jQuery("#insertdata").click(function(){


                                // call ajax to update date in db
                                var request = '';
                                request = $('#privlige_form').serialize();
                                request += '&oper=add';

                                jQuery.ajax({
                                    url: "{{ url('admin/permissions-storeAjax') }}",
                                    dataType: 'json',
                                    data: request,
                                    type: 'POST',
                                    error: function(res, status) {
                                     Jspanel.toastrViewMessage(res.data.msg);
                                    },
                                    success: function( data ) {


                                        Jspanel.toastrViewMessage(data.msg);
                                        oTable.draw();
                                     // setTimeout(function() {window.location.reload(); }, 500);

                                    }
                                });



          });

          jQuery("#Removedata").click(function(){

                    var grid = jQuery("#UsersGroupPrivilegsConfig");

                                // call ajax to update date in db
                                var request = '';
                                request = $('#privlige_form').serialize();
                                request += '&oper=delete';

                                jQuery.ajax({
                                    url: "{{ url('admin/permissions-storeAjax') }}",
                                    dataType: 'json',
                                    data: request,
                                    type: 'POST',
                                    error: function(res, status) {
                                       Jspanel.toastrViewMessage(res.data.msg);
                                    },
                                    success: function( data ) {
                                        // reload grid for data changes


                                         Jspanel.toastrViewMessage(data.msg);
                                          oTable.draw();

                                     // setTimeout(function() {window.location.reload(); }, 500);

                                    }
                                });



  });

          $("#checkAll1").click(function () {
            $('input:checkbox.dt1').not(this).prop('checked', this.checked);
        });
        $("#checkAll").click(function () {
            $('input:checkbox').not(this).prop('checked', this.checked);
        });
});
</script>

@endpush



@extends('backend.layouts.app')
{{-- page Title --}}
@section('title',trans('lang.FileManager'))
{{-- vendor css --}}




@section('content')
<!-- Dashboard Ecommerce Starts -->
<section id="dashboard-ecommerce mt-2">

    <div class="row">
      <!-- Greetings Content Starts -->
      <div class="col-xl-12 col-md-12 col-12 dashboard-greetings">
        <div class="card">
          <div class="card-header">
            <h3 class="greeting-text">{{  trans('lang.FileManager') }}</h3>
            <p class="mb-0"> </p>
          </div>
          <div class="card-content">
            <div class="card-body">

             {{--  <a href="@filemanager_get_resource(dialog.php)?field_id=imgField&lang=en_EN&akey=@filemanager_get_key()" value="Files">Open RFM</a> --}}

            {{--      <iframe src="public/@filemanager_get_resource(dialog.php)?type=0&akey=@filemanager_get_key()" style="zoom:0.60" frameborder="0" height="700px" width="99.6%"></iframe> --}}

                  <iframe src="{{asset('filemanager/dialog.php?type=0')}}" style="zoom:0.60" frameborder="0" height="700px" width="99.6%"></iframe>
            </div>
          </div>
        </div>
      </div>
      <!-- Multi Radial Chart Starts -->


    </div>

</section>

@endsection




   <div class="form-group row">

        {!! Form::label($fieldname,(isset($translable))?trans("lang.".$translable): trans("lang.image"), ['class' => 'col-sm-3 control-label text-right']) !!}
        <div class="col-sm-9">
          <a href="javascript:void(0)"    class="btn btn-outline-primary mr-1 mb-1 btn-sm   mt-1  iframe-btn" onclick="OpenFileManager(this)" field_id="{{ $fieldname }}" type=0 multi=0><i class="bx bx-archive"></i> {!!  trans('lang.selectimage') !!}</a>
     <div class="dropzone  dropzone-area" id="dpz-single-file">


          <?php


                           if(isset($model->$fieldname)){
                             // echo  getMediaView($model->$fieldname);
                           }

        ?>
                   {!! Form::hidden($fieldname, null,  ['id' => $fieldname]) !!}
                       <div class="dz-message">{{ trans('lang.topicDropFiles') }}</div>

               </div>



              </div>


    </div>


@push('scripts')
<script type="text/javascript">
   var  mockFile =null;
          @if(isset($model->$fieldname))
           mockFile ={!!  getMockFile($model->$fieldname) !!};
          @endif
var Dropzone_var=Dropzone.options.dpzSingleFile = {
  url: "{{ route('UploadMedia',$foldername) }}", // The name that will be used to transfer the file
 // url: "#", // The name that will be used to transfer the file
  paramName: "file", // The name that will be used to transfer the file
  maxFiles: 1,
  clickable: true,
  params: {
        _token: "{!! csrf_token() !!}"
    },
  init: function () {
      @if(isset($model->$fieldname))
       dzInit(this, Dropzone_var, '{!! url(FilterImage($model->$fieldname)) !!}');
      @endif
    this.on("maxfilesexceeded", function (file) {
      this.removeAllFiles();
      this.addFile(file);
    });
  },
  success:function(file, response){
  // console.log(file);
   $('#dpz-single-file').find('input').val(response.filename);
    return file.previewElement ? file.previewElement.classList.add("dz-success") : void 0;

  // Jspanel.dropzoneResponse(response,'image');
  },
   addRemoveLinks: true,
  dictRemoveFile: "Trash"
};
// var mockFile = { name: "{{-- basename($model->$fieldname) --}}", size: 12345, type: 'image/jpeg' };
 //Dropzone_var[0].mockFile =mockFile;
</script>
@endpush

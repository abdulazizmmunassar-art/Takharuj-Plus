   <div class="form-group row">

        {!! Form::label($fieldname,(isset($translable))?trans("lang.".$translable): trans("lang.image"), ['class' => 'col-sm-3 control-label text-right']) !!}
        <div class="col-sm-9">
               @if(!isset($fromFileManager))
                 <a href="javascript:void(0)"    class="btn btn-outline-primary mr-1 mb-1 btn-sm   mt-1  iframe-btn" onclick="OpenFileManager(this)" field_id="{{ $fieldname }}" type=0 multi=0><i class="bx bx-archive"></i> {!!  trans('lang.media_select') !!}</a>

          @endif

     <div class="dropzone  dropzone-area" id="dpz-{{ $fieldname }}-file">


          <?php


                           if(isset($model->$fieldname)){
                             // echo  getMediaView($model->$fieldname);

                           }else{
                      }

        ?>
                @if(isset($model->$fieldname))
                   {!! Form::hidden($fieldname, $model->$fieldname,  ['id' => $fieldname]) !!}
                   @else
                      {!! Form::hidden($fieldname, null,  ['id' => $fieldname]) !!}
                   @endif
                       <div class="dz-message">{{ trans('lang.topicDropFiles') }}</div>

               </div>



              </div>


    </div>
<?php
//echo $model->$fieldname;

?>

@push('scripts')
<script type="text/javascript">

   Dropzone.options.myAwesomeDropzone = false;
        Dropzone.autoDiscover = false;
        $("#dpz-{{ $fieldname }}-file").dropzone({
            url: "{{ route('UploadMedia',$foldername) }}",
            paramName: "file", // The name that will be used to transfer the file
            maxFiles: 1,
            clickable: true,
            parallelUploads: 5,
            addRemoveLinks: true,
              params: {
                _token: "{!! csrf_token() !!}"
              },
          //  dictMaxFilesExceeded: "You can only upload upto 5 images",
            dictRemoveFile: "Delete",
            dictCancelUploadConfirmation: "Are you sure to cancel upload?",

            init: function () {

                @if(isset($model->$fieldname) && !empty($model->$fieldname) && !empty(getMockFile($model->$fieldname)))
        var mockFile{!! $fieldname !!} = {!!  getMockFile($model->$fieldname) !!};
       dzInit(this,  mockFile{!! $fieldname !!}, '{!! url(FilterImage($model->$fieldname)) !!}');
      @endif



                 this.on("maxfilesexceeded", function (file) {
                      this.removeAllFiles();
                      this.addFile(file);
                    });
            },
          success:function(file, response){
            // console.log(file);
             $('#dpz-{{ $fieldname }}-file').find('input[name="{{ $fieldname }}"]').val(response.filename);
              return file.previewElement ? file.previewElement.classList.add("dz-success") : void 0;

            // Jspanel.dropzoneResponse(response,'image');
            },
        removedfile: function removedfile(file) {
          if (file.previewElement != null && file.previewElement.parentNode != null) {
            file.previewElement.parentNode.removeChild(file.previewElement);
          }
           $('#dpz-{{ $fieldname }}-file').find('input[name="{{ $fieldname }}"]').val('');
          return this._updateMaxFilesReachedClass();
        },


        });

    // accept: function (file, done) {
    //             console.log(file)
    //             if ((file.type).toLowerCase() != "image/jpg" &&
    //                     (file.type).toLowerCase() != "image/gif" &&
    //                     (file.type).toLowerCase() != "image/jpeg" &&
    //                     (file.type).toLowerCase() != "image/png" &&
    //                     (file.type).toLowerCase() != "application/msword" &&
    //                     (file.type).toLowerCase() != "application/vnd.openxmlformats-officedocument.wordprocessingml.document" &&
    //                     (file.type).toLowerCase() != "application/pdf"
    //                     ) {
    //                 done("Invalid file");
    //             }
    //             else {
    //               //  done();
    //             }
    //         },
// var mockFile = { name: "{{-- basename($model->$fieldname) --}}", size: 12345, type: 'image/jpeg' };
 //Dropzone_var[0].mockFile =mockFile;
</script>
@endpush

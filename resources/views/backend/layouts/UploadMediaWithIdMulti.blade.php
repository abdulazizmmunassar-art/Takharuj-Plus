<div class="form-group row">
  <?php
 //echo $model->$fieldname;
 $listdropzone=array();
 if (isset($model->$fieldname) && is_array($model->$fieldname) && count($model->$fieldname)>0) {
 $listdropzone=$model->$fieldname;
 
 }
 //dd(getMockFile($listdropzone[1]));
 ?>
         {!! Form::label($fieldname,(isset($translable))?trans("lang.".$translable): trans("lang.image"), ['class' => 'col-sm-3 control-label text-right']) !!}
         <div class="col-sm-9">
             @if(!isset($fromFileManager))
           <a href="javascript:void(0)"    class="btn btn-outline-primary mr-1 mb-1 btn-sm   mt-1  iframe-btn" onclick="OpenFileManager(this)" field_id="{{ $fieldname }}" type=0 multi=1><i class="bx bx-archive"></i> {!!  trans('lang.media_select') !!}</a>
 
           @endif
      <div class="dropzone  dropzone-area" id="dpz-{{ $fieldname }}-file">
 
 
           <?php
 
 
                            if(isset($model->$fieldname)){
                              // echo  getMediaView($model->$fieldname);
 
                            }else{
                       }
 
         ?>
 
     <div id="dropzonelist"></div>
                 @if(isset($model->$fieldname))
 
                   @foreach ($listdropzone as $key => $elem)
                      @if( $key==0)
                       {!! Form::hidden($fieldname, $elem,  ['id' => $fieldname,"multi"=>1]) !!}
                       @else
 
                     {{--  {!! Form::hidden("itemlist[".$key."]", $elem) !!} --}}
                      @endif
                         @endforeach
 
 
                    @else
                       {!! Form::hidden($fieldname, null,  ['id' => $fieldname,"multi"=>1]) !!}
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
             url: "{{ route('multiuploads.upload',$foldername) }}",
             paramName: "file", // The name that will be used to transfer the file
             maxFiles:30,
             clickable: true,
             parallelUploads: 5,
             addRemoveLinks: true,
               acceptedFiles: 'image/*',
                maxFilesize:2,
               params: {
                 _token: "{!! csrf_token() !!}"
               },
           //  dictMaxFilesExceeded: "You can only upload upto 5 images",
             dictRemoveFile: "Delete",
             dictCancelUploadConfirmation: "Are you sure to cancel upload?",
 
             init: function () {
 
 
 
                 @if(isset($model->$fieldname) && !empty($model->$fieldname))
                 @foreach ($listdropzone as $key => $elem)
                 <?php
                 $MockFile=getMockFile($elem);
                 $ExistMockFile=true;
                 if (empty($MockFile)) {
                  // $MockFilevar=$MockFile;
                   $ExistMockFile=false;
                 }
                 ?>
                 @if($ExistMockFile)
         var mockFile{!! $fieldname !!} = {!!  $MockFile !!};
        dzInit(this,  mockFile{!! $fieldname !!}, '{!! url(FilterImage($elem)) !!}');
 
           var  dropzonelist='<input type="hidden" name="dropzonelist[{{ $key }}]"     value="{{ $elem }}" class="dropzone-items"  filename="{{ basename($elem) }}">';
                    $('#dropzonelist').append(dropzonelist);
 
       @endif
       @endforeach
       @endif
 
 
 
                  this.on("maxfilesexceeded", function (file) {
                       this.removeAllFiles();
                       this.addFile(file);
                     });
             },
           success:function(file, response){
             // console.log(file);
 
               // console.log(file);
             var dropzonelist="";
             var listingt=response.listpaths;
         //JSON.parse
               for (var i =0; i <listingt.length; i++) {
                     lenthExist=lenthExist+i;
                     var filename=getfilenameDropzone(lenthExist);
                  dropzonelist='<input type="hidden" name="dropzonelist['+lenthExist+']"     value="'+listingt[i]+'" class="dropzone-items" filename="'+filename+'">';
                    $('#dropzonelist').append(dropzonelist);
               }
 
             // $('#attachments').val(response.listpaths);
               return file.previewElement ? file.previewElement.classList.add("dz-success") : void 0;
 
 
              $('#dpz-{{ $fieldname }}-file').find('input[name="{{ $fieldname }}"]').val(response.filename);
               return file.previewElement ? file.previewElement.classList.add("dz-success") : void 0;
 
             // Jspanel.dropzoneResponse(response,'image');
             },
         removedfile: function removedfile(file) {
           if (file.previewElement != null && file.previewElement.parentNode != null) {
           var filename=file.name;
        var listElemnt=$('.dropzone-items');
           $.each(listElemnt, function(){
         if($(this).attr('filename')==filename){
             $(this).remove();
         }
          });
 
 
             //  $('.dropzone-items').attr('filename')
             //    $($(".myclass")).index($("#id"));
             //  if ($('.dropzone-items').val()==src) {
 
             //  }
             file.previewElement.parentNode.removeChild(file.previewElement);
           }
           $('#attachmentslist').empty();
 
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
 
  function getfilenameDropzone(path){
     path = path.substring(path.lastIndexOf("/")+ 1);
     return (path.match(/[^.]+(\.[^?#]+)?/) || [])[0];
 }
 </script>
 @endpush
 
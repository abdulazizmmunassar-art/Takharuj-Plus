$(document).ready(function () {

    // if ($('.icheck input').length > 0) {
    //     $('.icheck input').iCheck({
    //         checkboxClass: 'icheckbox_flat-blue',
    //         radioClass: 'iradio_flat-blue',
    //         increaseArea: '20%' // optional
    //     });
    // }
    //  if ($('.ui-check input').length > 0) {

    //     $('.ui-check input').iCheck({
    //          checkboxClass: 'icheckbox_flat-blue',
    //         radioClass: 'iradio_flat-blue',
    //         increaseArea: '20%' // optional
    //     });
    // }
    if ($("textarea[ui-jp='summernote']").length > 0) {
        $("textarea[ui-jp='summernote']").summernote({
            height: 200
        });
    }

        if ($("textarea.summernote").length > 0) {
        $("textarea.summernote").summernote({
            height:150
        });
    }
  if ($('._class_fancybox').length>0) {

      $('.fancybox').fancybox();
     }

   if ($('.datepicker-range').length > 0) {
 $('.datepicker-range').daterangepicker({
    // autoApply: true,
     direction: 'rtl',

     locale: {
      format: 'YYYY-MM-DD',
      separator: ' / ',
            applyLabel: 'Apply',
            cancelLabel: 'Cancel',
    },
    //  dateLimit: {
    //   days:10
    // },
    minDate: moment(),
  });

    }
if ($('.time-picker-intervals').length > 0) {
 $('.time-picker-intervals').pickatime({
      interval:30
  });
}
 if ($('.time-picker').length > 0) {
      // Format options
        // $('.time-picker').datetimepicker({
        //          format: 'LT'
        //      });
  $('.time-picker').pickatime({
      container:'.time-picker-range',
       //format: 'h:i',
      formatLabel: function(time) {
          var hours = ( time.pick - this.get('now').pick ) / 60,
              label = hours < 0 ? ' !hours to now' : hours > 0 ? ' !hours from now' : 'now';
          return  'h:i a <sm!all>' + ( hours ? Math.abs(hours) : '' ) + label +'</sm!all>';
      }
  });
}
    if ($('.datepicker').length > 0) {
        $('.datepicker').datepicker({

             rtl:true,
            format: "yyyy-mm-dd",
            maxViewMode: 2,
            todayHighlight: true,
            autoclose: !0
        });


    }
    if ($('.multidate-date-range').length > 0) {

        $('.multidate-date-range').datepicker({

              language:'ar',
              showOnFocus: true,
            rtl:true,
             multidate: true,
           format: "yyyy-mm-dd",
            todayHighlight: true,
             startDate: '0d',

        }).on('changeDate', function(e) {
        // `e` here contains the extra attributes
       // moment(value).format('YYYY-MM-DD')
        //var ef=e.getFormattedDate();
        //console.log(ef);
       // $(this).find('#multidate-input').val(e.dates);
    });


    }
if ($('.today-datetimepicker').length > 0) {
        $('.today-datetimepicker').daterangepicker({
             singleDatePicker: true,
    timePicker: true,
    timePickerIncrement: 30,
    timePicker24Hour: true,
    timePickerSeconds: true,
    minDate: new Date(),
    locale: {
      format: 'YYYY-MM-DD h:mm:ss A'
    }
});
      }


  //jQuery().datepicker && $(".datepicker").datepicker({ rtl:true,todayHighlight: true,format: "yyyy-mm-dd", orientation: "left", autoclose: !0 });
 if ($('.today-picker').length > 0) {



      $('.today-picker').pickadate({
     rtl:true,
            format: "yyyy-mm-dd",
            maxViewMode: 2,
            todayHighlight: true,
              selectYears: true,
      selectMonths: true,
      min:"0d"
  });
    }
  if ($('.date-picker').length > 0) {
     $(".date-picker").pickadate(
    {
                rtl:true,
            format: "yyyy-mm-dd",
            maxViewMode: 2,
            todayHighlight: true,

  });

    }
  if ($('.birth_date').length > 0) {
  $('.birth_date').pickadate({

           startView: "years",
            minYear: 1901,
            min: [1900,1,1],
            max: [2000,7,28],

            selectYears: true,
            selectMonths: true,
            format: "yyyy-mm-dd",
            rtl:true
           // todayHighlight: true
        });
}
    // if ($('select.select2').length> 0) {
    //     var options = {};
    //     var select2 = $('select.select2');
    //     if(select2.data('tags')){
    //         options.tags = select2.data('tags');
    //     }
    //     $('select.select2').select2(options);
    // }
 if ($('select.select2').length> 0) {
      $("select.select2").select2({
    // the following code is used to disable x-scrollbar when click in select input and
    // take 100% width in responsive also

    width: '100%'
  });
    }

 if ($('[data-toggle=tooltip]').length> 0) {
    $('[data-toggle=tooltip]').tooltip();

  }

    // $('.main-sidebar .sidebar').slimScroll({
    //     position: 'right',
    //     height: '92vh',
    //     color: '#fff',
    //     railVisible: true,
    // });
})

function render(props) {
    return function (tok, i) {
        return (i % 2) ? props[tok] : tok;
    };
}

function dzComplete(_this, file, mockFile = '', mediaMockFile = '') {
    if (mockFile !== '') {
        _this.removeFile(mockFile);
        mockFile = '';
    }
    if (mediaMockFile !== '' && _this.element.id === mediaMockFile.collection_name) {
        _this.removeFile(mediaMockFile);
        mediaMockFile = '';
    }
    if (file._removeLink) {
        file._removeLink.textContent = _this.options.dictRemoveFile;
    }
    if (file.previewElement) {
        return file.previewElement.classList.add("dz-complete");
    }
}

function dzRemoveFile(file, mockFile = '', existRemoveUrl = '', collection, modelId, newRemoveUrl, csrf) {
    if (file.previewElement != null && file.previewElement.parentNode != null) {
        file.previewElement.parentNode.removeChild(file.previewElement);
    }
    //if(file.status === 'success'){
    if (mockFile !== '') {
        mockFile = '';
        $.post(existRemoveUrl,
            {
                _token: csrf,
                id: modelId,
                collection: collection,
            });
    } /*else {
        $.post(newRemoveUrl,
            {
                _token: csrf,
                uuid: file.upload.uuid
            });
    }*/
    //}
}

function dzSending(_this, file, formData, csrf) {
    _this.element.children[0].value = file.upload.uuid;
    formData.append('_token', csrf);
    formData.append('field', _this.element.dataset.field);
    formData.append('uuid', file.upload.uuid);
}

function dzMaxfile(_this, file) {
    _this.removeAllFiles();
    _this.addFile(file);
}

function dzInit(_this,mockFile,thumb) {
    _this.options.addedfile.call(_this, mockFile);
    _this.options.thumbnail.call(_this, mockFile, thumb);
    mockFile.previewElement.classList.add('dz-success');
    mockFile.previewElement.classList.add('dz-complete');
}

function dzAccept(file, done, dzElement = '.dropzone', iconBaseUrl) {
    var ext = file.name.split('.').pop().toLowerCase();
    if(['jpg','png','gif','jpeg','bmp'].indexOf(ext) === -1){
        var thumbnail = $(dzElement).find('.dz-preview.dz-file-preview .dz-image:last');
        var icon = iconBaseUrl+"/"+ext+".png";
        thumbnail.css('background-image', 'url('+icon+')');
        thumbnail.css('background-size', 'contain');
    }
    done();
}

function ImageExist(url)
{
   var img = new Image();
   img.src = url;
   return img.height != 0;
}

function fileExists(url) {
    if(url){
        var req = new XMLHttpRequest();
        req.open('GET', url, false);
        req.send();
        return req.status==200;
    } else {
        return false;
    }
}
function  OpenFileManager(elem){


      // var  Url=$(elem).attr('Url');
      var field_id=$(elem).attr('field_id');
      var type=$(elem).attr('type');
      var multiple=$(elem).attr('multi');
       var relative_url=false;
      if ($(elem).attr('relative_url')!=undefined) {
         relative_url=$(elem).attr('relative_url');
      }


var PaseUrl=loadPathabsolute+"filemanager/dialog.php?type="+type+"&field_id="+field_id+"&multiple="+multiple+"&relative_url="+relative_url;

      var LinkField='link-'+field_id;
      var imgField='img-'+field_id;
 $.fancybox( $(elem), {
          'href'     : PaseUrl,
          'width'     : 900,
    'height'    : 600,
    'type'      : 'iframe',
    'autoScale' : false
    });
 // $("#"+field_id).observe_field(1, function( ) {
 //        // alert('Change observed! new value: ' + this.value );
 //     var photoUrl=$('#'+field_id).val();
 //        var myImage = $('<img/>');

 //               myImage.attr('width', 300);
 //               myImage.attr('height', 300);
 //               myImage.attr('class', "groupMediaPhoto img-responsive");
 //               myImage.attr('src', photoUrl).appendTo($('#'+field_id));



 //    });

// var fieldID=event.data.field_id;
//         var url=event.data.url;
//   $('#'+fieldID).val(url).trigger('change');

  }


  function responsive_filemanager_callback(field_id){

     var parent_id=jQuery('#'+field_id).closest('.dropzone');
//       var url=jQuery('#'+field_id).val();
//     var newl=url.replace('http://localhost/','');
//     var newurl=loadPathabsolute+newl;
// var img = $('<img id="dynamic" class="img-responsive groupMediaPhoto">'); //Equivalent: $(document.createElement('img'))
// img.attr('src',newurl);

// img.appendTo(parent_id);
   var loadPathabsolute=$('meta[name="app-url"]').attr('content');
   //var parent_id=$("div[data-field='"+field_id+"'");
      var url=jQuery('#'+field_id).val();
    var newl=url.replace('http://localhost/','');
    var newurl=loadPathabsolute+newl;
     if ($(parent_id).find('img.groupMediaPhoto').length>0) {
      $(parent_id).find('img.groupMediaPhoto').attr('src',newurl);
     }else{

     // $(parent_id).find('img.'+field_id+'.groupMediaPhoto').remove();
      var img = $('<img id="dynamic" class="img-responsive '+field_id+' groupMediaPhoto ">'); //Equivalent: $(document.createElement('img'))
img.attr('src',newurl);

img.appendTo(parent_id);
     }


    // $('.ImageFileMa').find('img').remove();
     // var myImage = $('<img/>');

     //   myImage.attr('width', 300);
     //   myImage.attr('height', 300);
     //   myImage.attr('class', "groupMediaPhoto img-responsive");
     //   myImage.attr('src', newurl).prepend($('#'+field_id));

   // alert('update '+field_id+" with "+url+'--'+newurl);
    //your code
}

//  $(document).ready(function() {



// //   $('.iframe-btn').fancybox({
// //     'width'     : 900,
// //     'height'    : 600,
// //     'type'      : 'iframe',
// //     'autoScale' : false
// // });



//   // tinymce.init({
//   //   selector: "textarea",
//   //           width:"100%",height: 300,
//   //           plugins: [
//   //               "advlist autolink link image lists charmap print preview hr anchor pagebreak",
//   //               "searchreplace wordcount visualblocks visualchars insertdatetime media nonbreaking",
//   //               "table contextmenu directionality emoticons paste textcolor filemanager code"
//   //       ],
//   //       toolbar1: "undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect",
//   //       toolbar2: "| responsivefilemanager | link unlink anchor | image media | forecolor backcolor  | print preview code ",
//   //       image_advtab: true ,
//   //       filemanager_access_key: '@filemanager_get_key()',
//   //       filemanager_sort_by: '',
//   //       filemanager_descending: '',
//   //       filemanager_subfolder: '',
//   //       filemanager_crossdomain:true,
//   //       external_filemanager_path: '@filemanager_get_resource(dialog.php)',
//   //       filemanager_title:"Responsive Filemanager" ,
//   //       external_plugins: { "filemanager" : "/vendor/responsivefilemanager/plugin.min.js"}
//   //       });

//  });


// function OnMessage(e){
//   var event = e.originalEvent;
//    // Make sure the sender of the event is trusted
//    if(event.data.sender === 'responsivefilemanager'){
//       if(event.data.field_id){
//         var fieldID=event.data.field_id;
//         var url=event.data.url;
//   $('#'+fieldID).val(url).trigger('change');
//   $.fancybox.close();

//   // Delete handler of the message from ResponsiveFilemanager
//   $(window).off('message', OnMessage);
//       }
//    }
// }

$(document).ready(function () {
$("div.right_toolbar").parents('.card-header').css({
  "margin-bottom":'0px', "padding-bottom":'0px'
});

$("ul.nav.card-header-tabs").parents('.card-header').addClass('card-header-tabs');

});



// var MODULE_CONFIG = {
//      summernote: [assetBaseUrl + "/plugins/vendors/summernote/dist/summernote.css", assetBaseUrl + "/plugins/vendors/libs/jquery/summernote/dist/summernote.js"],
//    };


function __currency_amount_format_input(input, show_symbol, precision){
 $(input).each(function() {
                var monetary_value = $(this).text();
                var i = new Intl.NumberFormat('en-US', {
                    style: 'currency',
                    currency: show_symbol,
                     minimumFractionDigits: precision,
                }).format(monetary_value);
                //$(this).text(i);
                return i;
            });
}
function __currency_amount_format(monetary_value, show_symbol, precision){
    var i = new Intl.NumberFormat('ar', {
                    style: 'currency',
                    currency: show_symbol,
                     minimumFractionDigits: precision,
                }).format(monetary_value);
                //$(this).text(i);
                return i;
}

 function number_format_currency(number, decimals=2,dec_point='.', thousands_sep='',show_symbol="ر.س") {
     var   number = number.toFixed(decimals);

        var nstr = number.toString();
        nstr += '';
        x = nstr.split('.');
        x1 = x[0];
        x2 = x.length > 1 ? dec_point + x[1] : '';
        var rgx = /(\d+)(\d{3})/;

        while (rgx.test(x1)){
             x1 = x1.replace(rgx, '$1' + thousands_sep + '$2');
         }


              if (show_symbol) {
                  return x1 + x2+ ' '+show_symbol;
              }
        return x1 + x2;
    }
function __currency_amount_format_symbol(monetary_value, show_symbol, precision=2){
    // var i = new Intl.NumberFormat('en-US', {
    //                 style: 'currency',
    //                  currency:'ر.س',
    //                  minimumFractionDigits: precision,
    //             }).format(monetary_value);
                //$(this).text(i);

                return parseFloat(monetary_value).toLocaleString()+' '+show_symbol;
}
  function updateNavCart(view,count){
      $('#cart_items').html(view);
            $('.cart-count').html(count);

        }

var dtrecorde='';

var Jspanel ={
     Initial:function(){
      // var loadPathabsolute=$(location).attr('protocol')+"//"+$(location).attr('hostname');
      //  var base_url="";
      //  if ($(location).attr('hostname')=='localhost') {

      //    base_url=loadPathabsolute+'/ghier/';
      //    loadPathabsolute=loadPathabsolute+'/ghier';
      //  }
      var base_url=APP_URL+'/';
       this.base_url=base_url;
       this.APIPath=base_url;
       this.csrf=null;
       var appurl=$('meta[name="app-url"]').attr('content');
      // this.APIPath=$('meta[name="app-url"]').attr('content');
      //console.log(base_url);
      //console.log(appurl);
    return this.APIPath;
    return base_url;

     },


         getviewModel:function(route){
            $.get(route, function(data){

                $('#section_view_modal .modal-body').html(data);
                $('#section_view_modal').modal('show', {backdrop: 'static'});
            });
        },
        refreshToken: function (){
            $.get(this.APIPath+'refresh-csrf').done(function(data){
                this.csrf = data;
                return data;
            });
          },
              toastrViewMessage: function (msg,type=true){
                var titlepage=$('title').text();
                 if (type) {
                 toastr.success(msg,titlepage, { "showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 5000,"progressBar": true  });

                 }else{
                 toastr.error(msg,titlepage, { "showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 5000,"progressBar": true  });


                 }
          },
     ReturnMessageAlert : function (Message,Type='') {
         var ContentMessage='';
           if (Type=='error') {
           return  '<div class="alert alert-warning " id="alertMassage"> <button data-dismiss="" class="close close-sm" type="button"> <i class="fa fa-times"></i> </button><strong>تنبيه  !</strong>'+Message+'</div>';

           }else{
            return '<div class="alert alert-success"> <button data-dismiss="" class="close close-sm" type="button"> <i class="fa fa-times"></i> </button><strong>تنبيه  !</strong>'+Message+'</div>';

           }


      },
  dropzoneResponse:function (response,filename) {

            $('input[name="'+filename+'"]').val(response.filename);

     },
     TimeOutAlert:function (Object) {

           setTimeout(function(){

      Object.find('.alert').fadeOut("slow");

         }, 5000);

      },

 ShowSpinner : function(elem) {
   if ($(elem).attr("disabled") == "disabled") {
          e.preventDefault();
        }

        $(elem).attr("disabled", "disabled");
        $(elem).attr('data-btn-text', $(elem).text());
         $(elem).html('<span class="spinner"><i class="fa fa-spinner fa-spin"></i></span>Loading');
        $(elem).addClass('active');

 },

 RemoveSpinner : function(elem) {
   $(elem).html($(elem).attr('data-btn-text'));
        $(elem).removeClass('active');
        //enable buttons after finish loading
   $(elem).removeAttr("disabled");

  },
  dependnceSelectByBaram: function(elem,Target,Query) {

var csrf=$('meta[name="csrf-token"]').attr("content");
      $('#'+elem).on('change',function () {
          var id=$(this).val();
           $.ajax({
                   headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  type: 'POST',
                  url:APP_URL+'/ajax/excute/Query/Target',
                   method : 'post',
                  dataType: 'json',
                  data: {
                      'id':id,
                      'Query':Query,
                  },

                        success: function(data){

                      var textopions="";
                         for (var i = 0; i < data.length; i++) {
                            textopions=textopions+'<option value="'+data[i].id+'">'+data[i].title+'</option>'
                         }
                       $('#'+Target).empty().html(textopions);




                  }
          });

      });




    },
   LoadcitiesByCountry :function (elem) {

           var country_id=$(elem).val();

           if (country_id==undefined) {
               return false;
           }
    var Body=$(elem).closest('form');
    //      var search = $(this).val();
    // table.columns(2).search(search).draw();

           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/cities/'+country_id,
                   dataType: "text",


              success: function(data){
                Body.find("select[name='city_id']").empty().html(data);


             }
          });


    },


   specialityByConsulating:function (elem) {

           var consulte_id=$(elem).val();

           if (consulte_id==undefined) {
               return false;
           }
    var Body=$(elem).closest('form');
    //      var search = $(this).val();
    // table.columns(2).search(search).draw();

           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/specialityByConsulating/'+consulte_id,
                   dataType: "text",


              success: function(data){
                Body.find("select[name='specialities[]']").empty().html(data);
                Body.find("select[name='specialities[]']").trigger('change');


             }

          });


    },
  getPackagesCategoryByConsulating:function (elem) {

           var consulte_id=$(elem).val();

           if (consulte_id==undefined) {
               return false;
           }
    var Body=$(elem).closest('form');
    //      var search = $(this).val();
    // table.columns(2).search(search).draw();

           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/packages_category/'+consulte_id,
                   dataType: "text",


              success: function(data){
                Body.find("select[name='cat_id']").empty().html(data);


             }

          });


    },
    LoadUsersFunction:function (elem) {

           var val=$(elem).val();
           var role=$(elem).attr('role');

           if (val==undefined) {
               return false;
           }
         if (role==undefined) {
               role='';
           }
    var Body=$(elem).closest('form');
    //      var search = $(this).val();
    // table.columns(2).search(search).draw();
        if (val==1) {

      document.getElementById("users_container_contorl_visable").style.display="block";
          }else{

       document.getElementById("users_container_contorl_visable").style.display="none";
        }
           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/usersdropdown/'+role,
                   dataType: "text",


              success: function(data){
                Body.find("select[name='user_id']").empty().html(data);


             }

          });


    },
   LoadSubAccountWalletFancybox:function (elem) {


           var parent_id=$(elem).attr('data-id');
           var name=$(elem).attr('data-name');
//              $(".fancybox").fancybox({
//     parent: "form:first" // jQuery selector
// });
  //  var Body=$(elem).closest('form');
    //      var search = $(this).val();
    // table.columns(2).search(search).draw();

           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/accounts-sub-main/'+parent_id,
                   dataType: "text",


              success: function(result){

                var message='<table class="table table-striped table-bordered ">'+
                        ' <thead>'+
                        '<tr>'+

                            '<th>العملة  </th>'+
                              '<th>تاريخ الانشاء  </th>'+
                            '<th>الحالة:</th>'+

                        '</tr>' +
                        '</thead>' +
                        '<tbody>' +

                            result+

                       '</tbody>'+
                       '</table>';



                 $.fancybox.open(

                   '<div class="fancybox-container fc-container" role="dialog" tabindex="-1">' +
          '<div class="fancybox-bg"></div>' +
          '<div class="fancybox-inner fc-content ">' +


                      '<h5 class="mb-3 text-center">حسابات     '+name+'    الحالية  </h5>'+
                        message +



          '<div class="fancybox-stage"></div>' +
          "</div>" +
          "</div>"






                  );


             }

          });


    },
   AccountsExistByGroup:function (elem) {

          var group=$(elem).val();
          // var group=$(elem).attr('group');

           if (group==undefined) {
               return false;
           }
           return true;
    var Body=$(elem).closest('form');
    //      var search = $(this).val();
    // table.columns(2).search(search).draw();

     this.LoadCurrencies(elem);
        Body.find("div.view_table").html('');
       Body.find("span.view_account_name").text('');
       Body.find("span.view_parent_account_nummber").text('');
       Body.find("span.view_account_created_at").text('');
       Body.find("span.view_parent_account_description").text('');
       Body.find("input[name='parent_id']").val('');
       Body.find("input[name='listcurrncyid']").val('');
          Body.find("input[name='group_id']").val(0);

           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/accounts-exist-by-group/'+group,
                   dataType: "text",


              success: function(data){
                Body.find("select[name='account_id']").empty().html(data);



             }

          });


    },
 AjaxLoadPackagesFilter:function (elem) {

     var Body=$(elem).closest('form');
  var biller_id=Body.find('select[name="biller_id"] option:selected').val();
  var service_id=Body.find('select[name="service_id"] option:selected').val();
  var flag=Body.find('input[name="flag"]:checked').val();
  var subscribe_type=Body.find('input[name="subscribe_type"]:checked').val();

       $.ajax({
             type : 'GET',
                   method : 'GET',
                   url:this.APIPath+'ajax/ajax-load-packages-filter/',
                   data:{biller_id:biller_id,service_id:service_id,flag:flag,subscribe_type:subscribe_type},
                   dataType: "text",


              success: function(data){

                   Body.find("select[name='package_id']").empty().html(data);


             }

          });

       },

 acceptAppointment:function(elem) {

 var Form=$(elem).closest('form');

     var url=$(elem).attr('action');
     var Method="POST";
   Form.find('input[name="_method"]').val('POST');
   //   var url=Form.attr('action')
  Form.attr('method',"POST");
        if (Form.attr('id')==undefined) {
             Form.attr('id',"form_submit_function");
         }

                  Swal.fire({
      title: 'هل انت متاكد؟',
      text:"هل تريد فعلا تنفيذ  العملية ",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'نعم !',
      cancelButtonText: "لا  ",
      confirmButtonClass: 'btn btn-warning',
      cancelButtonClass: 'btn btn-danger ml-1',
      buttonsStyling: false,
    }).then(function (result) {
      if (result.value) {
           //Form.find('button.clickme').attr('disabled',true);

           Functions.showLoadingImage(Form.attr('id'));
              $.ajax({
            type: 'POST',
            method: 'POST',
            url:url,
             contentType: 'application/json',
            data:new FormData(Form[0]),
            contentType: false,
            cache: false,
             dataType: 'json',
            processData:false,
             beforeSend:function(){
                 // $('#response').html('<span class="text-info">Loading response...</span>');
             },
         success:function(data){

              Functions.removeLoadingImage(Form.attr('id'));
         var status=data['status'];

        //  var result=data['result'];
          var msg=data['msg'];


               if($.trim(status)){

                  var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }



                   Jspanel.toastrViewMessage(data['msg']);
                          Swal.fire({
                     title: "تنبيه ",
                      text: data['msg'],
                      html: resulthtm,
                      type: 'success',
                      confirmButtonClass: 'btn btn-success',
                    }).then(function (result) {
                       window.location.reload();
                    });




               }else{


             var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                   Jspanel.toastrViewMessage(data['msg']);

                      Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });





               }





               },
              error: function (jqXHR, textStatus, errorThrown) {
                 Functions.removeLoadingImage(Form.attr('id'));
                 var data=JSON.parse(jqXHR.responseText);
                  if (jqXHR.status == 500) {
                     // alert('Internal error: ' + jqXHR.responseText);
                       Jspanel.toastrViewMessage(data['msg'],false);
                  } else {

                 var data=JSON.parse(jqXHR.responseText);
              Jspanel.toastrViewMessage(data['msg'],false);

                     // alert(data['msg']);
                  }
              var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                  Jspanel.toastrViewMessage(data['msg']);
                      Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });


              }
         });

       }
      else if (result.dismiss === Swal.DismissReason.cancel) {
        // Swal.fire({
        //   title: 'Cancelled',
        //   text: 'Your imaginary file is safe :)',
        //   type: 'error',
        //   confirmButtonClass: 'btn btn-success',
        // })
        // $(elem).attr('disabled',true);
        // $(elem).attr('checked',false);
      }
    });



      },
       declineAppointment:function(elem) {

  var Form=$(elem).closest('form');
  Form.attr('method',"POST");
     var url=$(elem).attr('action');
   Form.find('input[name="_method"]').val('POST');
   //   var url=Form.attr('action')

        if (Form.attr('id')==undefined) {
             Form.attr('id',"form_submit_function");
         }


                  Swal.fire({
      title: 'هل انت متاكد؟',
      text:"هل تريد فعلا تنفيذ  العملية ",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'نعم !',
      cancelButtonText: "لا  ",
      confirmButtonClass: 'btn btn-warning',
      cancelButtonClass: 'btn btn-danger ml-1',
      buttonsStyling: false,
    }).then(function (result) {
      if (result.value) {
           //Form.find('button.clickme').attr('disabled',true);

           Functions.showLoadingImage(Form.attr('id'));
              $.ajax({
            type: 'POST',
              method: 'POST',
            url:url,
             contentType: 'application/json',
            data:new FormData(Form[0]),
            contentType: false,
            cache: false,
             dataType: 'json',
            processData:false,
             beforeSend:function(){
                 // $('#response').html('<span class="text-info">Loading response...</span>');
             },
         success:function(data){
              // Form.find('button.clickme').attr('disabled',false);
              Functions.removeLoadingImage(Form.attr('id'));
         var status=data['status'];

        //  var result=data['result'];
          var msg=data['msg'];


               if($.trim(status)){

                  var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }



                   Jspanel.toastrViewMessage(data['msg']);
                          Swal.fire({
                     title: "تنبيه ",
                      text: data['msg'],
                      html: resulthtm,
                      type: 'success',
                      confirmButtonClass: 'btn btn-success',
                    }).then(function (result) {
                      window.location.reload();
                    });




               }else{


             var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                   Jspanel.toastrViewMessage(data['msg']);
                      Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });





               }




               },
              error: function (jqXHR, textStatus, errorThrown) {
                 Functions.removeLoadingImage(Form.attr('id'));
                 var data=JSON.parse(jqXHR.responseText);
                  if (jqXHR.status == 500) {
                     // alert('Internal error: ' + jqXHR.responseText);
                       Jspanel.toastrViewMessage(data['msg'],false);
                  } else {

                 var data=JSON.parse(jqXHR.responseText);
              Jspanel.toastrViewMessage(data['msg'],false);

                     // alert(data['msg']);
                  }
              var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                 Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });


              }
         });

       }
      else if (result.dismiss === Swal.DismissReason.cancel) {
        // Swal.fire({
        //   title: 'Cancelled',
        //   text: 'Your imaginary file is safe :)',
        //   type: 'error',
        //   confirmButtonClass: 'btn btn-success',
        // })
        // $(elem).attr('disabled',true);
        // $(elem).attr('checked',false);
      }
    });


      },
 ExcuteSubmitRequest:function(elem) {

  var Form=$(elem).closest('form');
    var url=$(Form).attr('action');
  if ($(elem).attr('action')!=undefined) {
      url=$(elem).attr('action');
    }
   var method=Form.attr('method');
if ($(elem).attr('method')!=undefined) {
      method=$(elem).attr('method');
    }


     if (method=='' || method==undefined) {
           method='POST';

     }
      Form.attr('method',method);
        Form.find('input[name="_method"]').val(method);

   //   var url=Form.attr('action')

        if (Form.attr('id')==undefined) {
             Form.attr('id',"form_submit_function");
         }





                  Swal.fire({
      title: 'هل انت متاكد؟',
      text:"هل تريد فعلا تنفيذ  العملية ",
      type: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'نعم !',
      cancelButtonText: "لا  ",
      confirmButtonClass: 'btn btn-warning',
      cancelButtonClass: 'btn btn-danger ml-1',
      buttonsStyling: false,
    }).then(function (result) {
      if (result.value) {
           //Form.find('button.clickme').attr('disabled',true);

           Functions.showLoadingImage(Form.attr('id'));
              $.ajax({
            type: method,
            url:url,
             contentType: 'application/json',
            data:new FormData(Form[0]),
            contentType: false,
            cache: false,
             dataType: 'json',
            processData:false,
             beforeSend:function(){
                 // $('#response').html('<span class="text-info">Loading response...</span>');
             },
         success:function(data){
              // Form.find('button.clickme').attr('disabled',false);
              Functions.removeLoadingImage(Form.attr('id'));
         var status=data['status'];

        //  var result=data['result'];
          var msg=data['msg'];


               if($.trim(status)){

         var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }


                    Swal.fire({
                     title: "تنبيه ",
                      text: data['msg'],
                      html: resulthtm,
                      type: 'success',
                      confirmButtonClass: 'btn btn-success',
                    }).then(function (result) {
                        if (data['url']) {

                           if (checkUrl(data['url'])) {
                             window.location.href=data['url'];
                           }else{
                             window.location.reload();
                           }
                        }

                    });



                Functions.ResetForm(Form);
                Jspanel.toastrViewMessage(data['msg']);



               }else{


                 Jspanel.toastrViewMessage(data['msg'],false);
                  //Functions.ResetForm(Form);
             var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                 Swal.fire({
                    title: "تنبيه ",
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });





               }




               },
              error: function (jqXHR, textStatus, errorThrown) {
                 Functions.removeLoadingImage(Form.attr('id'));
                 var data=JSON.parse(jqXHR.responseText);
                  if (jqXHR.status == 500) {
                     // alert('Internal error: ' + jqXHR.responseText);
                       Jspanel.toastrViewMessage(data['msg'],false);
                  } else {

                 var data=JSON.parse(jqXHR.responseText);
              Jspanel.toastrViewMessage(data['msg'],false);

                     // alert(data['msg']);
                  }
              var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                 Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-success',
                  });


              }
         });

       }
      else if (result.dismiss === Swal.DismissReason.cancel) {
        // Swal.fire({
        //   title: 'Cancelled',
        //   text: 'Your imaginary file is safe :)',
        //   type: 'error',
        //   confirmButtonClass: 'btn btn-success',
        // })
        // $(elem).attr('disabled',true);
        // $(elem).attr('checked',false);
      }
    });

      },
 FormSubmitSaveFunction:function(elem) {

 var Form=$(elem).closest('form');
 // var elemntid=$(elem).attr('id');
 //  var groupname=$('#'+elemntid+' option:selected').text();
 // // var groupname=$(elem).text();
      var url=Form.attr('action');
         if (Form.attr('id')==undefined) {
             Form.attr('id',"form_submit_function");
         }

           Functions.showLoadingImage(Form.attr('id'));
              $.ajax({
            type: 'POST',
            url:url,
             contentType: 'application/json',
            data:new FormData(Form[0]),
            contentType: false,
            cache: false,
             dataType: 'json',
            processData:false,
             beforeSend:function(){
                 // $('#response').html('<span class="text-info">Loading response...</span>');
             },
         success:function(data){

              Functions.removeLoadingImage(Form.attr('id'));
         var status=data['status'];

        //  var result=data['result'];
          var msg=data['msg'];


               if($.trim(status)){


                Functions.ResetForm(Form);
             Jspanel.toastrViewMessage(data['msg']);

               }else{


                 Jspanel.toastrViewMessage(data['msg'],false);
                  Functions.ResetForm(Form);




               }




               },
              error: function (jqXHR, textStatus, errorThrown) {
                 Functions.removeLoadingImage(Form.attr('id'));
                 var data=JSON.parse(jqXHR.responseText);
                  if (jqXHR.status == 500) {
                     // alert('Internal error: ' + jqXHR.responseText);
                       Jspanel.toastrViewMessage(data['msg'],false);
                  } else {

                 var data=JSON.parse(jqXHR.responseText);
              Jspanel.toastrViewMessage(data['msg'],false);

                     // alert(data['msg']);
                  }
              }
         });


      },
       LoadCurrencies:function (elem=null,id=0) {

           var Body=$(elem).closest('form');
       $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/currencies/'+id,
                   dataType: "text",


              success: function(data){

                   Body.find("select[name='currency_id']").empty().html(data);


             }

          });

       },
    GetCurrencyAccount:function (elem) {

           var account_id=$(elem).val();


           if (account_id==undefined) {
               return false;
           }



           $.ajax({
             type : 'GET',
                   method : 'GET',
                  url:this.APIPath+'ajax/get-Currency-for-account/'+account_id,
                   dataType: "text",


              success: function(result){



           $("select[name='currency_id']").empty().html(result);



             }

          });

    },



   checkboxAll:function(elem,classtarget=null) {
  var id=$(elem).val();
        if (classtarget==null) {
             $('input:checkbox.dt1').not(elem).prop('checked', elem.checked);
        }else{
            $('input:checkbox.'+classtarget).not(elem).prop('checked', elem.checked);
        }




   },
      ChangeStatuAccount:function (elem) {

           var Body=$(elem).closest('form');

             var account_id=$(elem).attr('data-id');
             var name=$(elem).attr('data-name');
             var status=$(elem).attr('data-status');

var csrf =this.refreshToken();

//var csrf = document.querySelector('meta[name="csrf-token"]').content;
                     $.ajax({
            type: 'post',
            url:this.APIPath+'ajax/change/accounts/status',
            data: {_token:csrf, id: account_id, status: status},
            contentType:'application/json',
            cache: false,
             dataType: 'json',
            processData:false,
              success: function(data){
                 var status=data['status'];
                   if (data['status']) {
                       toastr.success(data['msg'],
                        { "showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000 });
                   }else{
                      toastr.error(data['msg'],
                        { "showMethod": "slideDown", "hideMethod": "slideUp", timeOut: 2000 });

                   }



             }

          });

       },
  FormSubmitFunction:function(elem) {

 var Form=$(elem).closest('form');
 // var elemntid=$(elem).attr('id');
 //  var groupname=$('#'+elemntid+' option:selected').text();
 // // var groupname=$(elem).text();
      var url=Form.attr('action')

           Functions.showLoadingImage(Form.attr('id'));
              $.ajax({
            type: 'POST',
            url:url,
             contentType: 'application/json',
            data:new FormData(Form[0]),
            contentType: false,
            cache: false,
             dataType: 'json',
            processData:false,
             beforeSend:function(){
                 // $('#response').html('<span class="text-info">Loading response...</span>');
             },
         success:function(data){

              Functions.removeLoadingImage(Form.attr('id'));
         var status=data['status'];

          var msg=data['msg'];


               if($.trim(status)){


               var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                 Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'success',
                    confirmButtonClass: 'btn btn-success',
                  });


             Jspanel.toastrViewMessage(data['msg']);
           Functions.ResetForm(Form);


               }else{


                 Jspanel.toastrViewMessage(data['msg'],false);


                      var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                 Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });




               }




               },
              error: function (jqXHR, textStatus, errorThrown) {
                 Functions.removeLoadingImage(Form.attr('id'));
                 var data=JSON.parse(jqXHR.responseText);
                  if (jqXHR.status == 500) {
                     // alert('Internal error: ' + jqXHR.responseText);
                       Jspanel.toastrViewMessage(data['msg'],false);
                  } else {

              Jspanel.toastrViewMessage(data['msg'],false);



                     // alert(data['msg']);
                  }


               var resulthtm='';
                   if (data['result']) {
                      resulthtm=data['result'];
                      }

                 Swal.fire({
                    title: "تنبيه ",
                    text: data['msg'],
                    html: resulthtm,
                    type: 'error',
                    confirmButtonClass: 'btn btn-warning',
                  });


              }
         });


      },


      AccountsDataAjax:function() {

        var APIPath=this.Initial();
  $("select[name='user_id'].select2-data-ajax").select2({
      // dropdownAutoWidth: true,
      width: '100%',
      dir:'rtl',
      ajax: {
      url:APIPath+'ajax/search-accounts/',
      dataType: 'json',
      delay: 250,
      data: function (params) {
        return {
          q: params.term, // search term
          page: params.page
        };
      },
      processResults: function (data, params) {
        // parse the results into the format expected by Select2
        // since we are using custom formatting functions we do not need to
        // alter the remote JSON data, except to indicate that infinite
        // scrolling can be used
        params.page = params.page || 1;

        return {
          results: data.items,
          pagination: {
            more: (params.page * 30) < data.total_count
          }
        };
      },
      cache: true
    },
    placeholder: 'ابحث للحصول على النتائج',
    escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
    minimumInputLength: 2,
    templateResult: Jspanel.formatRepo,
    templateSelection: Jspanel.formatRepoSelection
  });

      },
   formatRepo:function (repo) {
     var base_url=Jspanel.base_url;
  if (repo.loading) return repo.text;

    var markup = "<div class='select2-result-repository d-flex clearfix'>";
    if (repo.photo) {
 markup +="<div class='select2-result-repository__avatar'><img src='" + repo.photo + "' /></div>" ;
      }else{
 markup +="<div class='select2-result-repository__avatar'><img src='"+base_url+"public/images/paymentmethod/get-cash.png' /></div>" ;

      }

 markup +=  "<div class='select2-result-repository__meta'>" +
        "<div class='select2-result-repository__title'>" + repo.name + "</div>";

    if (repo.roles) {
      markup += "<div class='select2-result-repository__description'>نوع  الحساب :" + repo.roles[0].title + "</div>";
    }

    markup += "<div class='select2-result-repository__statistics'>" +
     "<div class='select2-result-repository__forks'><i class='icon-code-fork mr-0'></i>الجوال  :" + repo.phone + "  </div>" +
     "<div class='select2-result-repository__stargazers'><i class='icon-star5 mr-0'></i>الرصيد   :" + repo.balance + " ريال </div>" +
     "<div class='select2-result-repository__watchers'><i class='icon-eye mr-0'></i>البريد الكتروني  : " + repo.email + "</div>" +
    "</div>" +
    "</div></div>";

    return markup;
   },
    formatRepoSelection:function (repo) {

return repo.name || repo.text;
   },
    matchStart:function (term, text) {

 if (text.toUpperCase().indexOf(term.toUpperCase()) === 0) {
      return true;
    }

    return false;
   },
     InitiSelect2:function (elem,body=null) {
       // if (body==null) {
        // FormFilter
       // }


            $('select[name="'+elem+'"]').select2({
            placeholder: "Select a ...",
            allowClear: true
        });
     },



};


jQuery(document).ready(function() {
 Jspanel.Initial();

});

    function formatRepo (repo) {
    if (repo.loading) return repo.text;

    var markup = "<div class='select2-result-repository d-flex clearfix'>" +
      "<div class='select2-result-repository__avatar'><img src='" + repo.user.photo + "' /></div>" +
      "<div class='select2-result-repository__meta'>" +
        "<div class='select2-result-repository__title'>" + repo.name + "</div>";

    if (repo.user.phone) {
      markup += "<div class='select2-result-repository__description'>رقم الحساب :" + repo.accountnumber + "</div>";
    }

   // markup += "<div class='select2-result-repository__statistics'>" +
     // "<div class='select2-result-repository__forks'><i class='icon-code-fork mr-0'></i> " + repo.user.phone + "  الجوال </div>" +
   //   "<div class='select2-result-repository__stargazers'><i class='icon-star5 mr-0'></i> " + repo.balance + " الرصيد</div>" +
    //  "<div class='select2-result-repository__watchers'><i class='icon-eye mr-0'></i> " + repo.user.email + "البريد الكتروني</div>" +
    //"</div>" +
    "</div></div>";

    return markup;
  }
 function formatRepoSelection (repo) {
    return repo.name || repo.text;
  }
 // Customizing how results are matched
  function matchStart (term, text) {
    if (text.toUpperCase().indexOf(term.toUpperCase()) === 0) {
      return true;
    }

    return false;
  }

// jQuery.ajaxSetup({
//   beforeSend: function(xhr) {
//     $('form').show();
//   },
//   // runs after AJAX requests complete, successfully or not
//   complete: function(xhr, status){
//     $('#spinner').hide();
//   }
// });
// $(document).on('change', 'input:checkbox.dt1', function() {
//   var elem=$(this).val();

//         if( $(this).is(':checked')) {
//          var quantity=$('#quantity'+elem).val(1);
//     }else{
//          var quantity=$('#quantity'+elem).val(0);
//    }

// });
   // $("#checkAll1").click(function () {
   //          $('input:checkbox.dt1').not(this).prop('checked', this.checked);
   //      });
   //      $("#checkAll").click(function () {
   //          $('input:checkbox').not(this).prop('checked', this.checked);
   //      });
// $.ajaxSetup({
//     converters: {
//         "text json" : function(response) {
//             return (response == "") ? null : JSON.parse(response);
//         },
//     },
// });
  // Loading remote data
  // $(".select2-data-ajax").select2({
  //     dropdownAutoWidth: true,
  //     width: '100%',
  //     ajax: {
  //     url: "https://api.github.com/search/repositories",
  //     dataType: 'json',
  //     delay: 250,
  //     data: function (params) {
  //       return {
  //         q: params.term, // search term
  //         page: params.page
  //       };
  //     },
  //     processResults: function (data, params) {
  //       // parse the results into the format expected by Select2
  //       // since we are using custom formatting functions we do not need to
  //       // alter the remote JSON data, except to indicate that infinite
  //       // scrolling can be used
  //       params.page = params.page || 1;

  //       return {
  //         results: data.items,
  //         pagination: {
  //           more: (params.page * 30) < data.total_count
  //         }
  //       };
  //     },
  //     cache: true
  //   },
  //   placeholder: 'Search for a repository',
  //   escapeMarkup: function (markup) { return markup; }, // let our custom formatter work
  //   minimumInputLength: 1,
  //   templateResult: formatRepo,
  //   templateSelection: formatRepoSelection
  // });

// $(document).ready(function(){
//    $("input[name='search']").keyup(function(){
//        var str=  $("input[name='search']").val();
//        if(str == "") {
//                $( "#txtHint" ).html("<b>Blogs information will be listed here...</b>");
//        }else {
//                $.get( "{{ url('demos/livesearch?id=') }}"+str, function( data ) {
//                    $( "#txtHint" ).html( data );
//             });
//        }
//    });
// });





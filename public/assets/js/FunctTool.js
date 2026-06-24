  $.fn.customerPopup = function (e, intWidth, intHeight, blnResize) {

    // Prevent default anchor event
    e.preventDefault();

    // Set values for window
    intWidth = intWidth || '500';
    intHeight = intHeight || '400';
    strResize = (blnResize ? 'yes' : 'no');

    // Set title and open popup with focus on it
    var strTitle = ((typeof this.attr('title') !== 'undefined') ? this.attr('title') : 'Social Share'),
        strParam = 'width=' + intWidth + ',height=' + intHeight + ',resizable=' + strResize,
        objWindow = window.open(this.attr('href'), strTitle, strParam).focus();
  }
var FunctTool ={
      init:function(){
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
  SpinerHtml:function() {
        var Content='<div class="lds-spinner"><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div><div></div></div>';
      return Content;
  },
   SpinerCss:function() {
  var Content= '<style type="text/css">.lds-spinner{color:#000;display:inline-block;position:absolute;width:80px;height:80px;top: 50%;left: 50%;}.lds-spinner div{transform-origin:40px 40px;animation:lds-spinner 1.2s linear infinite}.lds-spinner div:after{content:" ";display:block;position:absolute;top:3px;left:37px;width:6px;height:18px;border-radius:20%;background:#fff}.lds-spinner div:nth-child(1){transform:rotate(0);animation-delay:-1.1s}.lds-spinner div:nth-child(2){transform:rotate(30deg);animation-delay:-1s}.lds-spinner div:nth-child(3){transform:rotate(60deg);animation-delay:-.9s}.lds-spinner div:nth-child(4){transform:rotate(90deg);animation-delay:-.8s}.lds-spinner div:nth-child(5){transform:rotate(120deg);animation-delay:-.7s}.lds-spinner div:nth-child(6){transform:rotate(150deg);animation-delay:-.6s}.lds-spinner div:nth-child(7){transform:rotate(180deg);animation-delay:-.5s}.lds-spinner div:nth-child(8){transform:rotate(210deg);animation-delay:-.4s}.lds-spinner div:nth-child(9){transform:rotate(240deg);animation-delay:-.3s}.lds-spinner div:nth-child(10){transform:rotate(270deg);animation-delay:-.2s}.lds-spinner div:nth-child(11){transform:rotate(300deg);animation-delay:-.1s}.lds-spinner div:nth-child(12){transform:rotate(330deg);animation-delay:0s}@keyframes lds-spinner{0%{opacity:1}100%{opacity:0}}</style>';
 return Content;
  },

  windowRightClick : function() {

       window.oncontextmenu = function () {
        return false;
      }
      $(document).keydown(function (event) {
        if (event.keyCode == 123) {
          return false;
        }
        else if ((event.ctrlKey && event.shiftKey && event.keyCode == 73) || (event.ctrlKey && event.shiftKey && event.keyCode == 74)) {
          return false;
        }
      });
    },
  FunceyBoxShow: function(elem) {

    $('#'+elem).show();
    var minWidth=$('#'+elem).attr('minWidth');
            if (minWidth==undefined) {
              minWidth=300;
        }
     $.fancybox.open($('#'+elem), {
          touch: false,
          minWidth  :minWidth,
    });

  },



 showLoadingImage : function(id) {



     $('#'+id).addClass('relative_position');
    $('#'+id).append('<div class="indicator">'+this.SpinerCss()+this.SpinerHtml()+'</div>');

     $('#'+id+' .indicator').css(
       {
        "position": "absolute",
         "width":"100%",
          "height":"100%",
          "opacity":"0.7",
          "filter":"alpha(opacity=70)",
          "top":"0px",
          "left":"0px",
          "background": "url() #000 no-repeat 50% 50%"
        });

     return true;
},

 removeLoadingImage : function(id) {

    $('#'+id).removeClass('relative_position');
    $('#'+id+' .indicator').remove();
      $('#'+id+' .indicator').css(
       {
        "position": "",
        "width":"",
        "height":"",
        "opacity":"",
        "filter":"",
        "top":"",
        "left":"",
        "background": ""
      });



},

   isNumberKey :function(evt) {

         var charCode = (evt.which) ? evt.which : event.keyCode;
         if (charCode > 31 && (charCode < 48 || charCode > 57)){
            return false;
            }
         return true;
      },


 ResetForm : function(Form) {

           $(Form).each(function(){
               this.reset();
          });
      },


  setShareLinks:function() {

     var pageUrl = encodeURIComponent(document.URL);
  var tweet = encodeURIComponent($("meta[property='og:description']").attr("content"));

  $(".custom-share.facebook").on("click", function(e) {
    url = "https://www.facebook.com/sharer.php?u=" + pageUrl;
     $(this).customerPopup(e);
    this.SocialWindow(url);
  });

  $(".custom-share.twitter").on("click", function(e) {
    url = "https://twitter.com/intent/tweet?url=" + pageUrl + "&text=" + tweet;
     $(this).customerPopup(e);
    //this.SocialWindow(url);
  });

  $(".custom-share.linkedin").on("click", function(e) {


    url = "https://www.linkedin.com/shareArticle?mini=true&url=" + pageUrl;
     $(this).customerPopup(e);
    //this.SocialWindow(url);
  })

   $(".custom-share.whatsapp").on("click", function() {


     // if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
      var text = $(this).attr("data-text");
    //  var url = $(this).attr("data-link");
      var message = encodeURIComponent(text) + " - " + encodeURIComponent(pageUrl);
      var whatsapp_url = "whatsapp://send?text=" + message;
      window.location.href = whatsapp_url;
      this.SocialWindow(whatsapp_url);
    //} else {
    //  alert("Please use an Mobile Device to Share this Article");
   // }


  })


  },
  SocialWindow:function(url) {

     var left = (screen.width - 570) / 2;
  var top = (screen.height - 570) / 2;
  var params = "menubar=no,toolbar=no,status=no,width=570,height=570,top=" + top + ",left=" + left;
  // Setting 'params' to an empty string will launch
  // content in a new tab or window rather than a pop-up.
  // params = "";
  window.open(url,"NewWindow",params);

  },

  customerPopup11:function (e, intWidth, intHeight, blnResize) {
     e.preventDefault();
         intWidth = intWidth || '500';
    intHeight = intHeight || '400';
    strResize = (blnResize ? 'yes' : 'no');

    // Set title and open popup with focus on it
    var strTitle = ((typeof this.attr('title') !== 'undefined') ? this.attr('title') : 'Social Share'),
        strParam = 'width=' + intWidth + ',height=' + intHeight + ',resizable=' + strResize,
        objWindow = window.open(this.attr('href'), strTitle, strParam).focus();

  },
setCookie:function(cname, cvalue, exdays) {
  var d = new Date();
    d.setTime(d.getTime() + (exdays*24*60*60*1000));
    var expires = "expires="+ d.toUTCString();
    document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";


 },
 removeCookie:function(cname, cvalue, exdays) {

      var  expires=-1;
    document.cookie = cname + "=" + cvalue + ";expires="+expires + ";path=/";



 },
 getCookie:function(cname) {
      var name = cname + "=";
    var decodedCookie = decodeURIComponent(document.cookie);
    var ca = decodedCookie.split(';');
    for(var i = 0; i <ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' '){
            c = c.substring(1);
        }

        if (c.indexOf(name) == 0) {
            return c.substring(name.length, c.length);
        }
    }
    return "";

 },
 checkUrl:function(s){
     var regexp = /(ftp|http|https):\/\/(\w+:{0,1}\w*@)?(\S+)(:[0-9]+)?(\/|\/([\w#!:.?+=&%@!\-\/]))?/
   return regexp.test(s);
 }


};



(function($) {
  "use strict";


})(jQuery);





function checkUrl(s) {
   var regexp = /(ftp|http|https):\/\/(\w+:{0,1}\w*@)?(\S+)(:[0-9]+)?(\/|\/([\w#!:.?+=&%@!\-\/]))?/
   return regexp.test(s);
}

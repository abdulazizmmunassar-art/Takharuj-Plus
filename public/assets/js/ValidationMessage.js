
  var ExtensionFileAccept="png,jpeg,jpg,gif,pdf,docx,doc,txt";
 var FileSizeUpload=2097152;
 var TranslateValidate = JSON.parse('{"required":"هذا الحقل اجباري !","email":"\u0631\u062c\u0627\u0621 \u0625\u062f\u062e\u0627\u0644 \u0639\u0646\u0648\u0627\u0646 \u0628\u0631\u064a\u062f \u0625\u0644\u0643\u062a\u0631\u0648\u0646\u064a \u0635\u062d\u064a\u062d","number":"\u0639\u0641\u0648\u0627\u064b \u064a\u0633\u0645\u062d \u0628\u0627\u062f\u062e\u0627\u0644 \u0627\u0644\u0627\u0639\u062f\u0627\u062f \u0641\u0642\u0637","equalTo":"\u0643\u0644\u0645\u0627\u062a \u0627\u0644\u0645\u0631\u0648\u0631 \u0627\u0644\u062a\u064a \u0627\u062f\u062e\u0644\u062a\u0647\u0627 \u063a\u064a\u0631 \u0645\u062a\u0637\u0627\u0628\u0642\u0629","extension":"\u0644\u0627\u064a\u0645\u0633\u062d \u0628\u0627\u0644\u0645\u0644\u0641\u0627\u062a \u0627\u0644\u0627\u062e\u0631\u0649 \u064a\u0633\u0645\u062d \u0641\u0642\u0637 \u0627\u062e\u062a\u064a\u0627\u0631 \u0645\u0644\u0641\u0627\u062a \u0627\u0644\u0635\u0648\u0631","maxlength":"\u0627\u0644\u062d\u062f \u0627\u0644\u0623\u0642\u0635\u0649 \u0644\u0639\u062f\u062f \u0627\u0644\u062d\u0631\u0648\u0641 \u0647\u0648 {0}","max":"\u0631\u062c\u0627\u0621 \u0625\u062f\u062e\u0627\u0644 \u0639\u062f\u062f \u0623\u0642\u0644 \u0645\u0646 \u0623\u0648 \u064a\u0633\u0627\u0648\u064a {0}","minlength":"\u0627\u0644\u062d\u062f \u0627\u0644\u0623\u062f\u0646\u0649 \u0644\u0639\u062f\u062f \u0627\u0644\u062d\u0631\u0648\u0641 \u0647\u0648 {0}","min":"\u0631\u062c\u0627\u0621 \u0625\u062f\u062e\u0627\u0644 \u0639\u062f\u062f \u0623\u0643\u0628\u0631 \u0645\u0646 \u0623\u0648 \u064a\u0633\u0627\u0648\u064a {0}","rangelength":"\u0639\u062f\u062f \u0627\u0644\u062d\u0631\u0648\u0641 \u064a\u062c\u0628 \u0623\u0646 \u064a\u0643\u0648\u0646 \u0628\u064a\u0646 {0} \u0648 {1}","range":"\u0631\u062c\u0627\u0621 \u0625\u062f\u062e\u0627\u0644 \u0639\u062f\u062f \u0642\u064a\u0645\u062a\u0647 \u0628\u064a\u0646 {0} \u0648 {1}","lettersonly":"\u064a\u062c\u0628 \u0627\u0646 \u062a\u0643\u0648\u0646 \u0627\u0644\u0628\u064a\u0627\u0646\u0627\u062a  \u0645\u0646 \u0627\u0644\u0627\u062d\u0631\u0641 \u0641\u0642\u0637","fullname":"\u0645\u0646 \u0641\u0636\u0644\u0643 \u0627\u062f\u062e\u0644 \u0627\u0633\u0645\u0643 \u0627\u0644\u0643\u0627\u0645\u0644","FullNameValidation":"\u0645\u0646 \u0641\u0636\u0644\u0643 \u0627\u062f\u062e\u0644 \u0627\u0633\u0645\u0643 \u0627\u0644\u0643\u0627\u0645\u0644"}');




    $(function() {

String.prototype.toInt = function() { return parseInt(this, 10); };
         $.validator.addMethod("Fullname", function (value, element) {

    var FulName=value.replace(/ +?/g, '');
     if (FulName.length < 11 ) {
        return false;
    } else return true;
}, TranslateValidate["FullNameValidation"]);

 jQuery.validator.addMethod("customEmail", function(value, element) {
            return /^([\w-.]+@(?!gmail\.com)(?!yahoo\.com)(?!hotmail\.com)([\w-]+.)+[\w-]{2,4})?$/.test(value);


            },TranslateValidate["customEmail_Validation"]);
 jQuery.validator.addMethod("phoneUS", function(phone_number, element) {
      phone_number = phone_number.replace(/\s+/g, "");
        return this.optional(element) || phone_number.length >6 &&
          phone_number.match( /^((\+[1-9]{1,4}[ \-]*)|(\([0-9]{2,3}\)[ \-]*)|([0-9]{2,4})[ \-]*)*?[0-9]{3,4}?[ \-]*[0-9]{3,4}?$/);
  }, "يرجى إدخال رقم هاتف صالح ");
  $.validator.addMethod("PASSWORD", function (value, element) {
                    return this.optional(element) || /^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,10}$/i.test(value);
                }, TranslateValidate["Password_Validation"]);
    $.validator.addMethod("MultipleEven", function (value, element) {

    var value=value.replace(/[^0-9]/g, '');
     if (Number(value)%4==0) {
        return true;
    } else{return false;}
}, ' لابد أن تكون من مضاعفات الرقم 4 ');

   jQuery.validator.addMethod("lettersonly", function(value, element)
{
return this.optional(element) || /^[A-Za-z]+$/i.test(value);
}, " يرجى كتابة حروف  انجليزي   فقط");

   jQuery.validator.addMethod("lettersNumberonly", function(value, element)
{
return this.optional(element) || /^[A-Za-z0-9]+$/i.test(value);
}, " يرجى كتابة حروف  انجليزي وأرقام  فقط");
 jQuery.validator.addMethod("FileSizeMax", function(value, element, param) {
    // var isOptional = this.optional(element),
    //     file;
    var file;

    // if(isOptional) {
    //     return isOptional;
    // }

    if ($(element).attr("type") === "file") {

        if (element.files && element.files.length) {

            file = element.files[0];
            return ( file.size && file.size <= param );
        }
    }
    return false;
}, "يجب  ان يكون  ملف  pdf");


// function to make form values to json format
$.fn.serializeObject = function(){

    var o = {};
    var a = this.serializeArray();
    $.each(a, function() {
        if (o[this.name] !== undefined) {
            if (!o[this.name].push) {
                o[this.name] = [o[this.name]];
            }
            o[this.name].push(this.value || '');
        } else {
            o[this.name] = this.value || '';
        }
    });
    return o;
};

   (function( factory ) {
  if ( typeof define === "function" && define.amd ) {
    define( ["jquery", "jquery.validate"], factory );
  } else {
    factory( jQuery );
  }
}(function( $ ) {


$.extend($.validator.messages, {
   required:  $.validator.format(TranslateValidate["required"]),
      remote: $.validator.format( TranslateValidate["remote"]),
      email:  $.validator.format(TranslateValidate["email"]),
      password:  $.validator.format(TranslateValidate["password"]),
      lettersonly:  $.validator.format(TranslateValidate["lettersonly"]),
      url:  $.validator.format(TranslateValidate["url"]),
      date: $.validator.format( TranslateValidate["date"]),
      dateISO: $.validator.format( TranslateValidate["dateISO"]),
      number: $.validator.format( TranslateValidate["number"]),
      digits: $.validator.format( TranslateValidate["digits"]),
      creditcard: $.validator.format( TranslateValidate["creditcard"]),
      equalTo: $.validator.format( TranslateValidate["equalTo"]),
      fullname: $.validator.format( TranslateValidate["fullname"]),
      //extension: $.validator.format( TranslateValidate["extension"]),
      extension: $.validator.format( TranslateValidate["ExtensionValidationMessage"]),
      maxlength: $.validator.format(TranslateValidate["maxlength"]),
      minlength: $.validator.format(TranslateValidate["minlength"]),
      rangelength: $.validator.format(TranslateValidate["rangelength"]),
      range: $.validator.format(TranslateValidate["range"]),
      max: $.validator.format(TranslateValidate["max"]),
      min: $.validator.format(TranslateValidate["min"]),
      PlateNumberRemote: $.validator.format( "يجب  التأكيد  من  رقم  المركبة  ")
 });

}));

});







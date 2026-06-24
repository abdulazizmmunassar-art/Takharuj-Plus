const mix = require('laravel-mix');
const exec = require('child_process').exec;
require('dotenv').config();
let dotenv = require('dotenv')
/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */
// dotenv.config({
//     path: Mix.Paths.root('.env')
// });
const glob = require('glob')
const path = require('path')

/*
 |--------------------------------------------------------------------------
 | Vendor assets
 |--------------------------------------------------------------------------
 */

function mixAssetsDir(query, cb) {
  (glob.sync('resources/' + query) || []).forEach(f => {
    f = f.replace(/[\\\/]+/g, '/');
    cb(f, f.replace('resources', 'public'));
  });
}


mix.js('resources/js/app.js', 'public/js/app.js')
    .sass('resources/sass/app.scss', 'public/css/app.css')
    .combine([
      'public/js/app.js',
      'public/vendors/js/vendors.min.js',
      'public/fonts/LivIconsEvo/js/LivIconsEvo.tools.js',
      'public/fonts/LivIconsEvo/js/LivIconsEvo.defaults.js',
      'public/fonts/LivIconsEvo/js/LivIconsEvo.min.js',
      'public/vendors/js/pickers/pickadate/picker.js',
      'public/vendors/js/pickers/pickadate/picker.date.js',
      'public/vendors/js/pickers/pickadate/picker.time.js',
      'public/vendors/bootstrap-datepicker/js/bootstrap-datepicker.min.js',
      'public/vendors/js/extensions/sweetalert2.all.min.js',
      'public/js/scripts/configs/vertical-menu-light.js',
      'public/js/scripts/configs/vertical-menu-dark.js',
       'public/vendors/fancybox/source/jquery.fancybox.pack.js',
      'public/vendors/fancybox/source/jquery.fancybox.js',
         'public/vendors/jquery-validation/js/jquery.validate.min.js',
      'public/vendors/jquery-validation/js/additional-methods.min.js',
      'public/assets/js/ValidationMessage.js',
      'public/js/core/app-menu.js',
      'public/js/core/app.js',
      'public/js/scripts/components.js',
      'public/js/scripts/footer.js',
      'public/js/scripts/customizer.js',
      'public/vendors/js/ui/blockUI.min.js',
      'public/vendors/js/extensions/dropzone.min.js',
      'public/vendors/js/extensions/toastr.min.js',
      'public/assets/js/FunctTool.js',
  ], 'public/js/vendor.js');
     mix.combine([
      'public/vendors/datatables/jquery.dataTables.js',
      'public/vendors/datatables/dataTables.bootstrap4.js',
      'public/vendors/datatables/buttons/dataTables.buttons.min.js',
      'public/vendors/datatables/buttons.js',
      'public/vendors/datatables/buttons/buttons.colVis.min.js',
      'public/vendor/datatables/buttons.server-side.js',
      'public/vendors/datatables/colreorder/js/dataTables.colReorder.js',
      'public/vendors/datatables/responsive/js/datatables.responsive.js',
      'public/vendors/datatables/rowgroup/js/dataTables.rowGroup.js',
      'public/vendors/datatables/options-datatable.js',
  ], 'public/js/vendor-dataTables.js')
  .combine([
    'public/vendors/css/tables/datatable/datatables.min.css',
    'public/vendors/datatables/dataTables.bootstrap4.css',
    'public/vendors/css/tables/datatable/responsive.bootstrap.min.css',
    'public/vendors/css/tables/datatable/extensions/dataTables.checkboxes.css',
  ], 'public/css/vendor-dataTables.css')
    .combine([
        'public/css/app.css',
        'public/css/bootstrap.css',
        'public/vendors/css/vendors.min.css',
        'public/vendors/css/extensions/sweetalert2.min.css',
        'public/vendors/css/pickers/pickadate/pickadate.css',
        'public/vendors/css/pickers/daterange/daterangepicker.css',
        'public/vendors/bootstrap-datepicker/css/bootstrap-datepicker3.min.css',
        'public/vendors/css/file-uploaders/dropzone.min.css',
        'public/css-rtl/plugins/file-uploaders/dropzone.css',
        'public/vendors/fancybox/source/jquery.fancybox.css',
        'public/css/colors.css',
        'public/css/components.css',
        'public/css/themes/dark-layout.css',
        'public/css/themes/semi-dark-layout.css',
        'public/css/core/menu/menu-types/vertical-menu.css',
    ], 'public/css/vendor-ltr.css')
      .combine([
        'public/css/app.css',
        'public/css-rtl/bootstrap.css',
        'public/vendors/css/vendors-rtl.min.css',
        'public/vendors/css/extensions/sweetalert2.min.css',
        'public/vendors/css/pickers/pickadate/pickadate.css',
        'public/vendors/css/pickers/daterange/daterangepicker.css',
        'public/vendors/bootstrap-datepicker/css/bootstrap-datepicker3.min.css',
        'public/vendors/css/file-uploaders/dropzone.min.css',
        'public/css-rtl/plugins/file-uploaders/dropzone.css',
        'public/vendors/fancybox/source/jquery.fancybox.css',
        'public/css-rtl/bootstrap-extended.css',
        'public/css/colors.css',
        'public/css-rtl/components.css',
        'public/css-rtl/themes/dark-layout.css',
        'public/css-rtl/themes/semi-dark-layout.css',
        'public/css-rtl/custom-rtl.css',
        'public/css-rtl/core/menu/menu-types/vertical-menu.css',
        'public/fonts/font.css',
    ], 'public/css/vendor-rtl.css');
      mix.version();





mix.disableNotifications()

mix.options({
  terser: {
    extractComments: false
  }
})


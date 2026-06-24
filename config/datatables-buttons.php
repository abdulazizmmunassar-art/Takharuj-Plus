<?php

return [
    /*
     * Namespaces used by the generator.
     */
    'namespace'     => [
        /*
         * Base namespace/directory to create the new file.
         * This is appended on default Laravel namespace.
         * Usage: php artisan datatables:make User
         * Output: App\DataTables\UserDataTable
         * With Model: App\User (default model)
         * Export filename: users_timestamp
         */
        'base'  => 'DataTables',

        /*
         * Base namespace/directory where your model's are located.
         * This is appended on default Laravel namespace.
         * Usage: php artisan datatables:make Post --model
         * Output: App\DataTables\PostDataTable
         * With Model: App\Post
         * Export filename: posts_timestamp
         */
        'model' => '',
    ],

    /*
     * Set Custom stub folder
     */
    //'stub' => '/resources/custom_stub',

    /*
     * PDF generator to be used when converting the table to pdf.
     * Available generators: excel, snappy
     * Snappy package: barryvdh/laravel-snappy
     * Excel package: maatwebsite/excel
     */
   // 'pdf_generator' => 'snappy',
    'pdf_generator' => 'dom',

    /*
     * Snappy PDF options.
     */
    'snappy'        => [
        'options'     => [
            'no-outline'    => true,
            'margin-left'   => '0',
            'margin-right'  => '0',
            'margin-top'    => '10mm',
            'margin-bottom' => '10mm',
        ],
        'orientation' => 'landscape',
    ],

    /*
     * Default html builder parameters.
      'dom' => '<".row"<".col-lg-4 col-xs-12"l><".ml-auto"f>>rtip',
        'dom'       => "Blfrtip",
 "processing"=> true,
        "serverSide"=> true,
         "select"=> true,
        "deferRender"=> true,
     */
    'parameters'    => [

          'dom'       => "Blfrtip",
        'order' => [[0, 'desc']],
         "lengthMenu"=> [
                [5, 10, 15, 20,40,50,100,300,500, -1],
                [5, 10, 15, 20,40,50,100,300,500,"All"] // change per page values here
            ],
             "pageLength"=> 10,
         'stateSave' => true,
        'colReorder' => true,
        'responsive' => true,

       "select"=> true,
       "deferRender"=> true,
        'buttons' => [

                    [
                       'extend' => 'export',
                       'className' => 'btn btn-default btn-sm no-corner',
                       'text' => '<i class="fa fa-download"></i> '
                    ],
                    [
                       'extend' => 'print',
                       'className' => 'btn btn-default btn-sm no-corner',
                       'text' => '<i class="fa fa-print"></i> '
                    ],
                     [
                       'extend' => 'reload',
                       'className' => 'btn btn-default btn-sm no-corner refreshDatatable',
                       'text' => '<i class="fa fa-refresh"></i>'
                    ],
                    [
                       'extend' => 'reset',
                       'className' => 'btn btn-default btn-sm no-corner resetDatatable',
                       'text' => '<i class="fa fa-undo"></i> '
                    ],

                       [
                       'extend' => 'colvis',
                       'className' => 'btn btn-default btn-sm no-corner',
                       'text' => '<i class="fa fa-eye"></i>'
                    ],



        ],


        // "Language"=>  base_path('resources/lang/ar/datatable.json'),
    ],

    /*
     * Generator command default options value.
     */
    'generator'     => [
        /*
         * Default columns to generate when not set.
         */
        'columns' => 'id,add your columns,created_at,updated_at',

        /*
         * Default buttons to generate when not set.
         */

        // create,
        'buttons' => 'export,print,reset,reload,colvis',

        /*
         * Default DOM to generate when not set.
         */
        'dom' => 'Bfrtip',
    ],
];


 // "oLanguage"=> [
 //        "sProcessing"=> '<i class="fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading...</span>'
 //         ]

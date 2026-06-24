@extends('backend.layouts.app')
{{-- page Title --}}
@section('title', trans('lang.dashboard'))
{{-- vendor css --}}


@section('vendor-styles')
  <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/vendors-rtl.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/charts/apexcharts.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('vendors/css/extensions/swiper.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/charts/apexcharts.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('vendors/css/extensions/dragula.min.css') }}">

@endsection


@section('page-styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/pages/dashboard-analytics.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/pages/dashboard-ecommerce.css') }}">


@endsection


@section('content')
    <!-- Dashboard Ecommerce Starts -->

    <section id="dashboard-ecommerce">
        <div class="margin">
            <h5 class="m-b-0 _300">{{ trans('lang.hi') }} <span
                    class="text-primary">{{ app()->getLocale() == 'ar' ? Auth::user()->name_ar : Auth::user()->name_en }}</span>,
                {{ trans('lang.welcomeBack') }}
            </h5>
        </div>
        <div class="row">


        </div>
     




    </section>
    <!-- Dashboard Ecommerce ends -->
@endsection





@section('vendor-scripts')

    {{-- <script src="{{asset('vendors/js/charts/apexcharts.min.js')}}"></script>
<script src="{{asset('vendors/js/extensions/dragula.min.js')}}"></script> --}}
    {{-- <script src="{{asset('vendors/chart.js/Chart.min.js')}}"></script> --}}
    {{-- <script src="{{ asset('public/js/Chart.js') }}"></script>
    <script src="{{ asset('public/js/Chart.min.js') }}"></script> --}}

    <script src="{{ asset('vendors/analytics/jquery.easy-pie-chart/dist/jquery.easypiechart.fill.js') }}"></script>
    <script src="{{ asset('vendors/analytics/jquery.sparkline/dist/jquery.sparkline.retina.js') }}"></script>
    <script src="{{ asset('vendors/analytics/flot/jquery.flot.js') }}"></script>
    <script src="{{ asset('vendors/analytics/flot/jquery.flot.resize.js') }}"></script>
    <script src="{{ asset('vendors/analytics/flot/jquery.flot.pie.js') }}"></script>
    <script src="{{ asset('vendors/analytics/flot.tooltip/js/jquery.flot.tooltip.min.js') }}"></script>
    <script src="{{ asset('vendors/analytics/flot-spline/js/jquery.flot.spline.min.js') }}"></script>
    <script src="{{ asset('vendors/analytics/flot.orderbars/js/jquery.flot.orderBars.js') }}"></script>
    <script src="{{ asset('vendors/analytics/bower-jvectormap/jquery-jvectormap-1.2.2.min.js') }}"></script>
    <script src="{{ asset('vendors/analytics/bower-jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('vendors/analytics/bower-jvectormap/jquery-jvectormap-us-aea-en.js') }}"></script>

    <script src="{{ asset('vendors/analytics/echarts/build/dist/echarts-all.js') }}"></script>
    <script src="{{ asset('vendors/analytics/echarts/build/dist/theme.js') }}"></script>
    <script src="{{ asset('vendors/analytics/echarts/build/dist/jquery.echarts.js') }}"></script>
    {{-- <script type="text/javascript" src="{{ asset('js/AgoraRTC_N-4.6.2.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/agora.js') }}"></script> --}}


@endsection


@section('page-scripts')



    <script type="text/javascript">
        $.plot($('div[ui-jp="plottop"]'),

            [{
                    data: [
                    ],
                    points: {
                        show: true,
                        radius: 0
                    },
                    splines: {
                        show: true,
                        tension: 0.45,
                        lineWidth: 2,
                        fill: 0
                    }
                },
                {
                    data: [
                     
                    ],
                    points: {
                        show: true,
                        radius: 0
                    },
                    splines: {
                        show: true,
                        tension: 0.45,
                        lineWidth: 2,
                        fill: 0
                    }
                }
            ], {
                colors: ['#0cc2aa', '#fcc100'],
                series: {
                    shadowSize: 3
                },
                xaxis: {
                    show: true,
                    font: {
                        color: '#ccc'
                    },
                    position: 'bottom'
                },
                yaxis: {
                    show: true,
                    font: {
                        color: '#ccc'
                    }
                },
                grid: {
                    hoverable: true,
                    clickable: true,
                    borderWidth: 0,
                    color: 'rgba(120,120,120,0.5)'
                },
                tooltip: true,
                tooltipOpts: {
                    content: '%x.0 is %y.4',
                    defaultTheme: false,
                    shifts: {
                        x: 0,
                        y: -40
                    }
                }
            });

        $.plot($('div[ui-jp="plotvisitorsRate"]'),
            [{
                data: [],
                points: {
                    show: true,
                    radius: 5
                },
                splines: {
                    show: true,
                    tension: 0.45,
                    lineWidth: 0,
                    fill: 0.4
                }
            }], {
                colors: ['#0cc2aa'],
                series: {
                    shadowSize: 3
                },
                xaxis: {
                    show: true,
                    font: {
                        color: '#ccc'
                    },
                    position: 'bottom'
                },
                yaxis: {
                    show: true,
                    font: {
                        color: '#ccc'
                    },
                    min: 1
                },
                grid: {
                    hoverable: true,
                    clickable: true,
                    borderWidth: 0,
                    color: 'rgba(120,120,120,0.5)'
                },
                tooltip: true,
                tooltipOpts: {
                    content: '%x.0 is %y.4',
                    defaultTheme: false,
                    shifts: {
                        x: 0,
                        y: -40
                    }
                }
            }


        );

        $('div[ui-jp="easyPieChart"]').easyPieChart({
            lineWidth: 8,
            trackColor: 'rgba(0,0,0,0.05)',
            barColor: '#0cc2aa',
            scaleColor: 'transparent',
            size: 100,
            scaleLength: 0,
            animate: {
                duration: 3000,
                enabled: true
            }
        });
        $('div[ui-jp="easyPieChart-1"]').easyPieChart({
            lineWidth: 8,
            trackColor: 'rgba(0,0,0,0.05)',
            barColor: '#fcc100',
            scaleColor: 'transparent',
            size: 100,
            scaleLength: 0,
            animate: {
                duration: 3000,
                enabled: true
            }
        });

    </script>
@endsection

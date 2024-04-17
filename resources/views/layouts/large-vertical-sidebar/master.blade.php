<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Gull - laravel 8.x + Bootstrap 4 admin template</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    @yield('before-css')
    {{-- theme css --}}
    <link id="gull-theme" rel="stylesheet" href="{{asset('assets\fonts\iconsmind\iconsmind.css')}}">
    <link id="gull-theme" rel="stylesheet" href="{{  asset('assets/styles/css/themes/lite-purple.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/styles/vendor/perfect-scrollbar.css')}}">
    {{-- page specific css --}}
    @yield('page-css')
    @stack('style')
    <!-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/23.1.9/css/dx.light.css">
    <script src="{{asset('devextreme/custom.js')}}"></script>
    <script src="{{asset('devextreme/component/sweetalert.js')}}"></script>
    <script src="{{asset('devextreme/component/exceljs.min.js')}}"></script>
    <script src="{{asset('devextreme/component/FileSaver.min.js')}}"></script>
    <script src="{{asset('devextreme/component/jspdf.debug.js')}}"></script>
    <script src="{{asset('devextreme/component/jspdf.debug.js')}}"></script>




</head>


<!-- <body class="text-left dx-viewport"> -->

<body class="dx-viewport">
    {{-- @php
        $layout = session('layout');
        @endphp --}}

    <!-- Pre Loader Strat  -->
    <div class='loadscreen' id="preloader">

        <div class="loader spinner-bubble spinner-bubble-primary">


        </div>
    </div>
    <!-- Pre Loader end  -->




    <!-- ============ Large SIdebar Layout start ============= -->

    <div class="app-admin-wrap layout-sidebar-large clearfix">
        @include('layouts.large-vertical-sidebar.header')

        <!-- ============ end of header menu ============= -->

        @include('layouts.large-vertical-sidebar.sidebar')

        <!-- ============ end of left sidebar ============= -->

        <!-- ============ Body content start ============= -->
        <div class="main-content-wrap sidenav-open d-flex flex-column flex-grow-1">

            <div class="main-content">
                @yield('main-content')
            </div>

            <div class="flex-grow-1"></div>
            @include('layouts.common.footer')
        </div>
        <!-- ============ Body content End ============= -->
    </div>
    <!--=============== End app-admin-wrap ================-->

    <!-- ============ Search UI Start ============= -->
    @include('layouts.common.search')
    <!-- ============ Search UI End ============= -->




    <!-- ============ Large Sidebar Layout End ============= -->








    {{-- common js --}}




    <script src="{{asset('assets/js/perfectscrollbar.js')}}"></script>
    <!-- <script src="{{asset('assets/js/common-bundle-script.js')}}"></script> -->
    {{-- page specific javascript --}}
    @yield('page-js')

    {{-- theme javascript --}}
    {{-- <script src="{{asset('assets/js/es5/script.js')}}"></script> --}}
    <script src="{{asset('assets/js/script.js')}}"></script>
    <script src="{{asset('assets/js/vendor/bootstrap.bundle.min.js')}}"></script>




    <script src="{{asset('assets/js/sidebar.large.script.js')}}"></script>

    <script src="{{asset('assets/js/customizer.script.js')}}"></script>

    {{-- laravel js --}}
    {{-- <script src="{{asset('assets/js/laravel/app.js')}}"></script> --}}

    @yield('bottom-js')

    @stack('scripts')
</body>

</html>
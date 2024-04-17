@extends('layouts.master')
@section('main-content')
<div class="breadcrumb">
    <ul>
        <li><a href="">Siapsoft</a></li>
        <li>Dashboard</li>
    </ul>
</div>

<div class="separator-breadcrumb border-top"></div>

<div class="row">
    <div class="col">
        <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
            <div class="card-body text-center">
                <i class="i-Split-Horizontal"></i>
                <div class="content">
                    <p class="text-muted mt-2 mb-0">Kategori</p>
                    <p class="text-primary text-24 line-height-1 mb-2">

                        {{ $getdatadashboard['kategori'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
            <div class="card-body text-center">
                <i class="i-Checkout-Basket"></i>
                <div class="content">
                    <p class="text-muted mt-2 mb-0">Item</p>
                    <p class="text-primary text-24 line-height-1 mb-2">
                        {{ $getdatadashboard['item']  }}
                    </p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card card-icon-bg card-icon-bg-primary o-hidden mb-4">
            <div class="card-body text-center">
                <i class="i-Financial"></i>
                <div class="content">
                    <p class="text-muted mt-2 mb-0">Penjualan</p>
                    <p class="text-primary text-24 line-height-1 mb-2">
                        {{ $getdatadashboard['payments'] }}
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>



@endsection

@section('page-js')
<script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/es5/dashboard.v1.script.js')}}"></script>

@endsection
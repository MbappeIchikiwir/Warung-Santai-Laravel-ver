@extends('layouts.master')
@section('page-css')
@endsection

@section('main-content')
<div class="breadcrumb">
    <!-- <h1>Large Sidebar</h1> -->
    <ul>
        <li><a href="">Proses</a></li>
        <li>Payments</li>
    </ul>
</div>
<div class="separator-breadcrumb border-top"></div>

<div class="row">
    <div class="col">
        <div class="col-12">
            <div class="card mt-3">
                <!-- <div class="card-header">
                    <h3 class="card-title">customer</h3>
                    <div id="myButton"></div>

                </div> -->

                <div class="card-body">
                    <div class="mt-3 ml-2">
                        <form id="myForm">
                            <input type="hidden" id="mulaitgl_input" name="mulaitgl">
                            <input type="hidden" id="sampaitgl_input" name="sampaitgl">
                            <input type="hidden" id="from" name="from" value="web">
                            

                            <table>
                                <tr>
                                    <td>Tanggal mulai:</td>
                                    <td>
                                        <div class="ml-2">
                                            <div id="mulaitgl"></div>
                                        </div>
                                    </td>
                                    <td>&nbsp;&nbsp;&nbsp;</td>
                                    <td>Tanggal akhir:</td>
                                    <td>
                                        <div class="ml-2">
                                            <div id="sampaitgl"></div>
                                        </div>
                                    </td>
                                    <td>&nbsp;&nbsp;&nbsp;</td>
                                    <td>
                                        <button type="button" id="submitButton" class="btn btn-rounded btn-outline-success ml-2">
                                            <i class=" fas fa-search"></i> Go !
                                        </button>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>
                    <hr>
                    <!-- <div class="card-body">

                </div> -->

                    <div id="app-container">
                        <!-- <div class="spinner-bubble spinner-bubble-primary m-5"></div> -->
                        <div id="dataGrid" class="mr-2 ml-2"></div>
                        <p id="selected-datauser" class="ml-3"></p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('page-js')
@include('proses.jsproses.jspayments')
@endsection
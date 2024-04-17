@section('page-css')

@endsection

<div class="main-header">
    <div class="logo">
        <img src="{{asset('assets/images/logo.png')}}" alt="">
    </div>

    <div class="menu-toggle">
        <div></div>
        <div></div>
        <div></div>
    </div>



    <div style="margin: auto"></div>

    <div class="header-part-right">
        @auth
        <!-- Full screen toggle -->
        <i class="i-Full-Screen header-icon d-none d-sm-inline-block" data-fullscreen></i>

        <!-- User avatar dropdown -->
        <div class="dropdown">
            <div class="user col align-self-end">
                <img src="{{asset('assets/images/faces/1.jpg')}}" id="userDropdown" alt="" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">

                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown" x-placement="bottom-end" id="drpdwnacount">
                    <div class="dropdown-header">
                        <i class="i-Lock-User mr-1"></i> {{auth()->user()->name}}
                    </div>
                    <!-- <a class="dropdown-item" href="#">Account settings</a>
                    <a class="dropdown-item" href="#">Billing history</a> -->
                    <a class="dropdown-item" href="{{route('proseslogout')}}">Sign out</a>
                </div>
            </div>
        </div>
        @endauth
    </div>
</div>
<!-- header top menu end -->

@section('page-js')

@endsection
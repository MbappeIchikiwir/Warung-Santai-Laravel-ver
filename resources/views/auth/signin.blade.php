<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{-- $title->NamaPerusahaan --}}</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/styles/css/themes/lite-purple.min.css')}}">
</head>

<body>
    <div class="auth-layout-wrap" style="background-image: url({{asset('assets/images/photo-wide-4.jpg')}});background-repeat: no-repeat;
    background-size: 100% 100%;">
        <div class="auth-content">
            <div class="card" style="background-color: rgba(245, 245, 245, 0.8); ">
                <div class="row">
                    <div class="col-md-12">
                        <div class="p-4">
                            <div class="auth-logo text-center mb-4">
                                <img src="{{asset('assets/images/logo`.png')}}" alt="">
                            </div>
                            <h1 class="mb-3 text-18">Sign In</h1>
                            @if($errors->any())
                            <div class="alert alert-danger" id="alertMessage">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            @if (session()->has('error'))
                            <div class="alert alert-danger" id="alertMessage">
                                {{ session('error') }}
                            </div>
                            @endif
                            <form method="POST" action="{{ route('proseslogin') }}">
                                @csrf
                                <div class="form-group">
                                    <label for="email">email</label>
                                    <input id="email" type="email" class="form-control form-control-rounded " name="email" autocomplete="off" autofocus>
                                </div>
                                <!-- <div class="form-group">
                                    <label for="email">Email</label>
                                    <input id="email" type="email" class="form-control form-control-rounded @error('email') is-invalid @enderror" name="email" value="{{-- old('email') --}}" required autocomplete="off" autofocus>
                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{-- $message --}}</strong>
                                    </span>
                                    @enderror
                                </div> -->
                                <div class="form-group">
                                    <label for="password">Password</label>
                                    <input id="password" type="password" class="form-control form-control-rounded" name="password" autocomplete="off">
                                </div>
                                <!-- <div class="form-group ">
                                    <div class="">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="remember">
                                                {{ __('Remember Me') }}
                                            </label>
                                        </div>
                                    </div>
                                </div> -->
                                <button class="btn btn-rounded btn-primary btn-block mt-2">Sign In</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{asset('assets/js/common-bundle-script.js')}}"></script>

    <script src="{{asset('assets/js/script.js')}}"></script>
</body>

</html>
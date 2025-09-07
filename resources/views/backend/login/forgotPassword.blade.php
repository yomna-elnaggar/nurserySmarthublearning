<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="favicon.ico">
    <title>Admin | Forgot Password</title>
    <!-- Simple bar CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/simplebar.css') }}">
    <!-- Fonts CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Overpass:ital,wght@0,100;0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Icons CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/feather.css') }}">
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/daterangepicker.css') }}">
    <!-- App CSS -->
    <link rel="stylesheet" href="{{ url('asset/css/app-light.css') }}" id="lightTheme">
    <link rel="stylesheet" href="{{ url('asset/css/app-dark.css') }}" id="darkTheme" disabled>
</head>
<body class="light">
<div class="wrapper vh-100" style="overflow:hidden;">
    <div class="row align-items-center h-100">
        <form class="col-lg-3 col-md-4 col-10 mx-auto text-center" action="{{ route('password.email') }}" method="post">
            @csrf

            <h1 class="h6 mb-3" style="font-size: 32px;">Forgot Password?</h1>
            <p>Enter your email address and we’ll send you a link to reset your password.</p>

            {{-- Display success or error messages --}}
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="inputEmail" class="sr-only">Email address</label>
                <input type="email" name="email" id="inputEmail" class="form-control form-control-lg" placeholder="Email address" required autofocus>
            </div>

            <button class="btn btn-lg btn-primary btn-block" type="submit">Send</button>
            <a href="{{ route('login') }}" class="btn btn-lg btn-block btnBack">Back to Login</a>
        </form>
    </div>
</div>

<script src="{{ url('asset/js/jquery.min.js') }}"></script>
<script src="{{ url('asset/js/popper.min.js') }}"></script>
<script src="{{ url('asset/js/moment.min.js') }}"></script>
<script src="{{ url('asset/js/bootstrap.min.js') }}"></script>
<script src="{{ url('asset/js/simplebar.min.js') }}"></script>
<script src="{{ url('asset/js/daterangepicker.js') }}"></script>
<script src="{{ url('asset/js/jquery.stickOnScroll.js') }}"></script>
<script src="{{ url('asset/js/tinycolor-min.js') }}"></script>
<script src="{{ url('asset/js/config.js') }}"></script>
<script src="{{ url('asset/js/apps.js') }}"></script>
</body>
</html>

<style>
    body {
        background-color: #fff !important;
    }

    .btnBack:hover {
        background-color: transparent;
        border: none;
    }

    .btnBack {
        background-color: transparent;
        border: none;
        color: #00B4D3 !important;
    }
</style>

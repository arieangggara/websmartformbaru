<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Smartform</title>

    <!-- Metronic CSS -->
    <link href="{{ asset('assets/plugins/global/plugins.bundle.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/style.bundle.css') }}" rel="stylesheet">

    <style>
        .error-login {
            color: #F1416C;
            font-weight: 700;
            font-style: italic;
            font-size: 13px;
        }


        body {
            background-color: #eef0f8;
        }

        /* LEFT PANEL */
        .left-panel {
            flex: 0 0 420px;
            background-color: #1e2a5a;
            border-top-right-radius: 80px;
            border-bottom-right-radius: 80px;
            transition: all 0.3s ease;
        }

        /* TEXT AREA */
        .left-content {
            padding: 60px 40px;
        }

        /* LOGIN BOX */
        .login-container {
            max-width: 420px;
            width: 100%;
        }

        /* LOGO BULAT */
        .logo-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            overflow: hidden;
            margin: 0 auto;
        }

        .logo-circle img {
            width: 100%;
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
            .left-panel {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .login-container {
                padding: 20px;
            }
        }

        .btn-primary {
            background-color: #1e2a5a !important;
            border-color: #1e2a5a !important;
        }

        .btn-primary:hover {
            background-color: #162147 !important;
            border-color: #162147 !important;
        }

        .btn-primary:focus,
        .btn-primary:active {
            background-color: #141c3a !important;
            border-color: #141c3a !important;
        }

        .btn-login {
            color: white !important;
        }

        .btn-login:hover,
        .btn-login:focus,
        .btn-login:active {
            color: white !important;
        }

        .footer-muted {
            color: #A1A5B7;
            /* abu khas Metronic */
            font-weight: 500;
            text-decoration: none;
            font-size: 13px;
        }

        .footer-muted:hover {
            color: #6c7293;
            /* sedikit lebih gelap saat hover */
        }
    </style>
</head>

<body>

    <div class="d-flex min-vh-100 flex-column flex-lg-row">

        <!-- LEFT SIDE -->
        <div class="left-panel d-flex align-items-center">
            <div class="left-content text-white">
                <h1 class="fw-bold mb-5" style="color: white;">
                    Welcome to SMARTFORM
                </h1>

                <p class="opacity-75" style="color: white;">
                    Transformasi cara Anda mengelola formulir kini lebih mudah
                    dan cerdas! KAMI hadir untuk membantu Anda membuat,
                    mengelola, dan menganalisis formulir digital dengan efisien
                </p>
            </div>
        </div>

        <!-- RIGHT SIDE -->
        <div class="flex-grow-1 d-flex align-items-center justify-content-center px-5 px-lg-10">

            <div class="login-container text-center">

                <!-- MOBILE TITLE -->
                <div class="d-lg-none text-center mb-6">
                    <h2 class="fw-bold">SMARTFORM</h2>
                </div>

                <!-- LOGO -->
                <div class="logo-circle mb-5">
                    <img src="{{ asset('assets/media/logos/kobe-boga-utama-logo1.png') }}">
                </div>

                <!-- TITLE -->
                <h2 class="fw-bold mb-2">Sign in to SMARTFORM</h2>
                <div class="footer-muted">Login by HRIS</div>

                <!-- FORM -->
                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <input type="text" name="username" class="form-control mb-3" placeholder="Username">
                    <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                    <div class="d-flex gap-3 w-100 mt-5">

                        <!-- SIGN IN -->
                        <button type="submit" class="btn btn-primary w-50 fw-semibold"
                            style="color :white !important;">
                            Sign In
                        </button>

                        <!-- HELP -->
                        <button type="button"
                            onclick="window.open('https://app.deltakobe.com/tiketit/login', '_blank')"
                            class="btn btn-light w-50 fw-semibold d-flex align-items-center justify-content-center gap-2">

                            <i class="bi bi-person-fill"></i>
                            Help
                        </button>

                    </div>
                    @if (session('error'))
                        <div class="mt-3 text-center error-login">
                            {{ session('error') }}
                        </div>
                    @endif


                </form>

                <!-- FOOTER -->
                <div class="d-flex gap-5 justify-content-center mt-10">
                    <a href="#" class="footer-muted">Terms</a>
                    <a href="#" class="footer-muted">Plans</a>
                    <a href="#" class="footer-muted">Contact Us</a>
                </div>

            </div>

        </div>

    </div>

</body>

</html>

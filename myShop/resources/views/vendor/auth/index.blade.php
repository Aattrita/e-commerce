<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Create your MyShop vendor account or sign in to manage your store.">
    <title>Vendor account | MyShop</title>
    <link rel="stylesheet" href="{{ asset('adminFiles/assets/libs/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminFiles/assets/libs/bootstrap-icons/bootstrap-icons.css') }}">
    <style>
        :root {
            --ink: #17251f;
            --green: #1f6b4d;
            --green-dark: #174e39;
            --paper: #f6f7f2;
            --muted: #6b756e;
        }

        body {
            min-height: 100vh;
            background: var(--paper);
            color: var(--ink);
            font: 14px/1.5 Inter, ui-sans-serif, system-ui, sans-serif;
        }

        .topbar {
            min-height: 66px;
        }

        .brand {
            color: var(--ink);
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -.04em;
            text-decoration: none;
        }

        .brand-mark {
            display: inline-grid;
            width: 1.9rem;
            height: 1.9rem;
            margin-right: .5rem;
            place-items: center;
            border-radius: .6rem;
            background: var(--green);
            color: #fff;
        }

        .page {
            min-height: calc(100vh - 66px);
            display: flex;
            align-items: center;
            padding: 2rem 0;
        }

        .intro {
            padding: 1rem 2rem 1rem 0;
        }

        .eyebrow {
            color: var(--green);
            font-size: .72rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        h1 {
            max-width: 470px;
            font-size: clamp(2rem, 4vw, 3.3rem);
            font-weight: 780;
            letter-spacing: -.06em;
            line-height: 1.05;
        }

        .intro-copy {
            max-width: 400px;
            color: var(--muted);
            font-size: .95rem;
        }

        .intro-art {
            position: relative;
            min-height: 190px;
            margin-top: 1.5rem;
            overflow: hidden;
            border-radius: 1.2rem;
            background: linear-gradient(135deg, #e7f0d8, #b7d9be);
        }

        .intro-art::before,
        .intro-art::after {
            position: absolute;
            content: '';
            border-radius: 50%;
        }

        .intro-art::before {
            width: 185px;
            height: 185px;
            top: -75px;
            right: -30px;
            background: #d9f078;
        }

        .intro-art::after {
            width: 130px;
            height: 130px;
            left: -40px;
            bottom: -65px;
            background: rgba(31, 107, 77, .2);
        }

        .mini-store {
            position: absolute;
            z-index: 1;
            top: 50%;
            left: 50%;
            width: min(78%, 300px);
            padding: 1rem;
            transform: translate(-50%, -50%);
            border: 1px solid rgba(255, 255, 255, .8);
            border-radius: .9rem;
            background: rgba(255, 255, 255, .93);
            box-shadow: 0 14px 35px rgba(23, 57, 39, .12);
        }

        .mini-row {
            display: flex;
            align-items: center;
            gap: .65rem;
            padding: .55rem 0;
            border-bottom: 1px solid #e9eee8;
        }

        .mini-row:last-child {
            border: 0;
            padding-bottom: 0;
        }

        .swatch {
            width: 32px;
            height: 32px;
            flex: 0 0 32px;
            border-radius: .55rem;
            background: #f0d9ba;
        }

        .swatch.blue {
            background: #cedfef;
        }

        .swatch.pink {
            background: #f0d8dd;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            margin-inline: auto;
            padding: 1.7rem;
            border: 1px solid #e5eae3;
            border-radius: 1.1rem;
            background: #fff;
            box-shadow: 0 18px 55px rgba(24, 47, 34, .07);
        }

        .auth-card h2 {
            font-size: 1.35rem;
            font-weight: 750;
            letter-spacing: -.035em;
        }

        .subtext {
            color: var(--muted);
            font-size: .86rem;
        }

        .nav-tabs {
            border-bottom-color: #e6ebe5;
        }

        .nav-tabs .nav-link {
            padding: .65rem 1rem;
            color: var(--muted);
            font-size: .9rem;
            font-weight: 650;
        }

        .nav-tabs .nav-link.active {
            border-color: #e6ebe5 #e6ebe5 #fff;
            color: var(--green);
        }

        .form-label {
            margin-bottom: .35rem;
            font-size: .82rem;
            font-weight: 650;
        }

        .form-control,
        .form-select {
            min-height: 42px;
            border-color: #dfe5df;
            border-radius: .55rem;
            font-size: .88rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #75a88d;
            box-shadow: 0 0 0 .2rem rgba(31, 107, 77, .12);
        }

        .btn-vendor {
            min-height: 42px;
            border-color: var(--green);
            border-radius: .6rem;
            background: var(--green);
            color: #fff;
            font-size: .9rem;
            font-weight: 650;
        }

        .btn-vendor:hover {
            border-color: var(--green-dark);
            background: var(--green-dark);
            color: #fff;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: .7rem;
            color: #8a938d;
            font-size: .72rem;
        }

        .divider::before,
        .divider::after {
            height: 1px;
            flex: 1;
            background: #e7ebe6;
            content: '';
        }

        .social-btn {
            display: flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: .55rem;
            border: 1px solid #dfe5df;
            border-radius: .6rem;
            background: #fff;
            color: #26332b;
            font-size: .84rem;
            font-weight: 600;
        }

        .social-btn:hover {
            background: #f7f9f6;
        }

        .form-status {
            min-height: 1.25rem;
            color: var(--green);
            font-size: .78rem;
        }

        .terms {
            color: var(--muted);
            font-size: .73rem;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid #d9f078;
            outline-offset: 2px;
        }

        @media (max-width: 767.98px) {
            .page {
                min-height: auto;
                padding: 1.4rem 0 2rem;
            }

            .intro {
                padding: .5rem 0 1rem;
            }

            .intro-art {
                min-height: 150px;
                margin-top: 1rem;
            }

            .auth-card {
                padding: 1.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
    <header class="bg-white border-bottom">
        <nav class="container topbar d-flex align-items-center justify-content-between" aria-label="Main navigation">
            <a class="brand d-flex align-items-center" href="{{ route('vendor.index') }}"><span class="brand-mark"
                    aria-hidden="true"><i class="bi bi-bag-heart-fill"></i></span>MyShop <span
                    class="ms-2 fw-normal text-secondary">for business</span></a>
            <span class="small text-secondary">Vendor account</span>
        </nav>
    </header>

    <main class="page">
        <div class="container">
            <div class="row align-items-center g-4 g-lg-5">
                <section class="col-lg-6 intro" aria-labelledby="intro-title">
                    <p class="eyebrow mb-2">MyShop vendors</p>
                    <h1 id="intro-title">Your business belongs here.</h1>
                    <p class="intro-copy mt-3 mb-0">Sign in to manage your store, or create an account to start selling
                        with MyShop.</p>
                    <div class="intro-art" role="img" aria-label="Preview of a MyShop vendor storefront">
                        <div class="mini-store">
                            <div class="d-flex align-items-center justify-content-between mb-1"><strong>Made with
                                    care</strong><span class="badge rounded-pill text-bg-success">MyShop</span></div>
                            <div class="mini-row"><span class="swatch"></span><span class="small fw-semibold">Everyday
                                    essentials</span></div>
                            <div class="mini-row"><span class="swatch blue"></span><span class="small fw-semibold">Made
                                    for your day</span></div>
                            <div class="mini-row"><span class="swatch pink"></span><span class="small fw-semibold">Small
                                    batch favorites</span></div>
                        </div>
                    </div>
                </section>

                <section class="col-lg-6" aria-label="Vendor account forms">
                    <div class="auth-card">
                        <h2 class="mb-1">Welcome to MyShop</h2>
                        <p class="subtext mb-3">Log in or create your vendor account.</p>

                        <ul class="nav nav-tabs nav-fill mb-3" id="vendorAuthTabs" role="tablist">
                            <li class="nav-item" role="presentation"><button class="nav-link active" id="login-tab"
                                    data-bs-toggle="tab" data-bs-target="#login-panel" type="button" role="tab"
                                    aria-controls="login-panel" aria-selected="true">Login</button></li>
                            <li class="nav-item" role="presentation"><button class="nav-link" id="register-tab"
                                    data-bs-toggle="tab" data-bs-target="#register-panel" type="button" role="tab"
                                    aria-controls="register-panel" aria-selected="false">Register</button></li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="login-panel" role="tabpanel"
                                aria-labelledby="login-tab" tabindex="0">
                                <form class="vendor-auth-form" data-form-name="Login">
                                    <div class="mb-3"><label class="form-label" for="login-email">Email
                                            address</label><input class="form-control" id="login-email" type="email"
                                            name="email" placeholder="you@example.com" autocomplete="email" required>
                                    </div>
                                    <div class="mb-2"><label class="form-label"
                                            for="login-password">Password</label><input class="form-control"
                                            id="login-password" type="password" name="password"
                                            placeholder="Enter your password" autocomplete="current-password" required>
                                    </div>
                                    <div class="d-flex justify-content-end mb-3"><a
                                            class="small text-success text-decoration-none" href="#"
                                            onclick="return false">Forgot password?</a></div>
                                    <button class="btn btn-vendor w-100" type="submit">Login to your account</button>
                                </form>
                            </div>
                            <div class="tab-pane fade" id="register-panel" role="tabpanel"
                                aria-labelledby="register-tab" tabindex="0">
                                <form class="vendor-auth-form" data-form-name="Registration">
                                    <div class="mb-2"><label class="form-label" for="register-name">Your
                                            name</label><input class="form-control" id="register-name" type="text"
                                            name="name" placeholder="Full name" autocomplete="name" required></div>
                                    <div class="mb-2"><label class="form-label" for="store-name">Store
                                            name</label><input class="form-control" id="store-name" type="text"
                                            name="store_name" placeholder="Your business name" required></div>
                                    <div class="mb-2"><label class="form-label" for="register-email">Email
                                            address</label><input class="form-control" id="register-email" type="email"
                                            name="email" placeholder="you@example.com" autocomplete="email" required>
                                    </div>
                                    <div class="row g-2 mb-3">
                                        <div class="col-sm-6"><label class="form-label"
                                                for="register-password">Password</label><input class="form-control"
                                                id="register-password" type="password" name="password"
                                                placeholder="Create password" autocomplete="new-password" minlength="8"
                                                required></div>
                                        <div class="col-sm-6"><label class="form-label"
                                                for="register-password-confirm">Confirm password</label><input
                                                class="form-control" id="register-password-confirm" type="password"
                                                name="password_confirmation" placeholder="Repeat password"
                                                autocomplete="new-password" minlength="8" required></div>
                                    </div>
                                    <button class="btn btn-vendor w-100" type="submit">Create vendor account</button>
                                </form>
                            </div>
                        </div>

                        <p class="form-status mt-2 mb-1" id="form-status" aria-live="polite"></p>
                        <div class="divider my-2">OR CONTINUE WITH</div>
                        <div class="row g-2 mt-1">
                            <div class="col-6"><button class="social-btn w-100" type="button"
                                    data-provider="Google"><span class="fw-bold" style="color:#4285F4">G</span>
                                    Google</button></div>
                            <div class="col-6"><button class="social-btn w-100" type="button"
                                    data-provider="Facebook"><i class="bi bi-facebook" style="color:#1877F2"
                                        aria-hidden="true"></i> Facebook</button></div>
                        </div>
                        <p class="terms mt-3 mb-0">By continuing, you agree to MyShop’s vendor terms and privacy policy.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <footer class="py-3 text-center small text-secondary">© {{ date('Y') }} MyShop</footer>
    <script src="{{ asset('adminFiles/assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>

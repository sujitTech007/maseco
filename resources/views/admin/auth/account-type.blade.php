
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Select Account | Maseco</title>

    
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('public/assets/admin/images/favicon.ico') }}">

    <!-- Vendor css -->
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('public/assets/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <link href="{{ asset('public/assets/css/admin-login.css') }}" rel="stylesheet" type="text/css">
    <!-- Font Awesome Icons -->
<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


    <style>

        body {
            min-height: 100vh;
            background: #f4f7ff;
            color: #14213d;
            overflow-x: hidden;
        }

        .account-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 35px 20px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 10% 10%, rgba(72, 126, 255, .10), transparent 30%),
                radial-gradient(circle at 90% 90%, rgba(111, 91, 255, .09), transparent 30%),
                #f7f9ff;
        }

        /* Background decoration */
        .bg-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
        }

        .circle-one {
            width: 280px;
            height: 280px;
            background: rgba(76, 119, 255, .06);
            top: -100px;
            right: -70px;
        }

        .circle-two {
            width: 220px;
            height: 220px;
            background: rgba(125, 100, 255, .06);
            bottom: -80px;
            left: -60px;
        }

        .account-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 530px;
            background: rgba(255, 255, 255, .96);
            border: 1px solid #e8edfa;
            border-radius: 24px;
            padding: 42px;
            box-shadow:
                0 20px 60px rgba(34, 61, 120, .07),
                0 3px 10px rgba(34, 61, 120, .03);
            animation: fadeUp .7s ease;
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Logo */
        .brand-logo {
            display: inline-flex;
            align-items: center;
            margin-bottom: 40px;
        }

        .brand-logo img {
            max-width: 190px;
            max-height: 55px;
            object-fit: contain;
        }

        /* Heading */
        .heading-section {
            margin-bottom: 28px;
        }

        .heading-tag {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 12px;
            background: #eef4ff;
            color: #3169e8;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .heading-tag i {
            font-size: 11px;
        }


        .heading-section p {
            color: #7b879d;
            font-size: 14px;
        }

        /* Account options */
        .account-option {
            display: flex;
            align-items: center;
            gap: 17px;
            padding: 15px;
            border: 1px solid #e8edf5;
            border-radius: 15px;
            text-decoration: none;
            color: #172440;
            background: #fff;
            margin-bottom: 15px;
            transition: all .3s ease;
            position: relative;
            overflow: hidden;
        }

        .account-option::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            width: 3px;
            height: 0;
            background: #386cf4;
            transition: height .3s ease;
        }

        .account-option:hover {
            border-color: #b9ceff;
            background: #fbfcff;
            transform: translateY(-4px);
            box-shadow: 0 12px 28px rgba(45, 99, 210, .10);
            color: #172440;
        }

        .account-option:hover::before {
            height: 100%;
        }

        /* Icon */
        .account-icon {
            width: 55px;
            height: 55px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 21px;
            transition: all .3s ease;
        }

        .admin-icon {
            color: #3469ec;
            background: linear-gradient(135deg, #e9f0ff, #dce8ff);
        }

        .marketing-icon {
            color: #7655e9;
            background: linear-gradient(135deg, #f0eaff, #e7ddff);
        }

        .account-option:hover .account-icon {
            transform: scale(1.08);
        }

        /* Account text */
        .account-info {
            flex: 1;
            min-width: 0;
        }

        .account-info h3 {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 6px;
            color: #1a2947;
        }

        .account-info p {
            font-size: 12.5px;
            line-height: 1.7;
            color: #8290a8;
            margin: 0;
        }

        /* Arrow */
        .account-arrow {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #f5f7fb;
            color: #8794a9;
            font-size: 13px;
            transition: all .3s ease;
        }

        .account-option:hover .account-arrow {
            background: #386cf4;
            color: #fff;
            transform: translateX(3px);
        }

        /* Footer */
        .account-footer {
            border-top: 1px solid #edf0f6;
            margin-top: 27px;
            padding-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            color: #a0aabc;
            font-size: 11px;
        }

        .account-footer i {
            color: #4388e9;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .account-wrapper {
                padding: 20px 14px;
            }

            .account-card {
                padding: 30px 21px;
                border-radius: 19px;
            }

            .brand-logo {
                margin-bottom: 32px;
            }

            .brand-logo img {
                max-width: 165px;
            }


            .heading-section p {
                font-size: 13px;
            }

            .account-option {
                padding: 16px 13px;
                gap: 12px;
            }

            .account-icon {
                width: 46px;
                height: 46px;
                font-size: 18px;
                border-radius: 12px;
            }

            .account-info h3 {
                font-size: 14px;
            }

            .account-info p {
                font-size: 11px;
            }

            .account-arrow {
                width: 27px;
                height: 27px;
                font-size: 11px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

<div class="account-wrapper">

    <div class="bg-circle circle-one"></div>
    <div class="bg-circle circle-two"></div>

    <div class="account-card">

        <!-- Logo -->
        <div class="brand-logo">
            <img src="{{ asset('public/assets/images/logo.png') }}"
                 alt="Curatoria Logo">
        </div>

        <!-- Heading -->
        <div class="heading-section">

            <div class="heading-tag">
                <i class="fa-solid fa-shield-halved"></i>
                Welcome to Maseco
            </div>

            <h1 class="fs-4">Choose Your Account Type</h1>

            <p>
                Select your role to securely access your
                personalized workspace.
            </p>

        </div>

        <!-- Admin Account -->
        <a href="{{ route('admin.login') }}"
           class="account-option">

            <div class="account-icon admin-icon">
                <i class="fa-solid fa-user-shield"></i>
            </div>

            <div class="account-info">
                <h3>Admin</h3>
                <p>
                    Manage platform data, users, permissions
                    and system settings.
                </p>
            </div>

            <div class="account-arrow">
                <i class="fa-solid fa-arrow-right"></i>
            </div>

        </a>

        <!-- Marketing & Sales -->
        <a href="https://techiedom.in/maseco-marketing/"
           class="account-option">

            <div class="account-icon marketing-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="account-info">
                <h3>Marketing &amp; Sales</h3>
                <p>
                    Manage CRM, leads, customer relationships
                    and marketing campaigns.
                </p>
            </div>

            <div class="account-arrow">
                <i class="fa-solid fa-arrow-right"></i>
            </div>

        </a>

        <!-- Footer -->
        <div class="account-footer">
            <i class="fa-solid fa-lock"></i>
            Secure access to your Maseco workspace
        </div>

    </div>

</div>

</body>
</html>

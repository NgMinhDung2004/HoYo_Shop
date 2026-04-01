<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'HoYo Shop - Tài khoản')</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #E8F5E9; /* xanh lá cây nhạt */
        }
        .auth-wrapper {
            width: 100%;
            max-width: 460px;
            padding: 1.5rem;
        }
        .auth-card {
            border-radius: 0.9rem;
            box-shadow: 0 0.5rem 1.5rem rgba(0,0,0,0.1);
            overflow: hidden;
            background: #ffffff;
        }
        .auth-header {
            background: linear-gradient(90deg, #81C784, #66BB6A); /* xanh lá cây nhạt */
            color: #fff;
            padding: 1rem 1.5rem;
            font-weight: 600;
        }
        .auth-body {
            padding: 1.5rem;
        }
        .auth-title {
            margin-bottom: 1.25rem;
        }
        .auth-logo {
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        .form-control {
            border-radius: 0.5rem;
        }
        .form-control:hover,
        .form-control:focus {
            border-color: #81C784;
            box-shadow: 0 0 0 0.2rem rgba(129, 199, 132, 0.25);
            outline: 0;
        }
        .btn-auth-primary {
            background: #81C784;
            border-color: #81C784;
            border-radius: 0.6rem;
            font-weight: 500;
            color: #fff;
        }
        .btn-auth-primary:hover {
            background: #66BB6A;
            border-color: #66BB6A;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div class="auth-header d-flex justify-content-between align-items-center">
                <span class="auth-logo">HoYo Shop</span>
                <small>@yield('title')</small>
            </div>
            <div class="auth-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Đóng">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
    <script>
        $(function() { setTimeout(function() { $('.alert').alert('close'); }, 3000); });
    </script>
</body>
</html>


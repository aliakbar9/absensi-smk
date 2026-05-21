<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | SMK Darun Najah</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #4C9F38 0%, #2E5AAC 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-section img {
            width: 100px;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
        }

        .login-title {
            font-weight: 700;
            color: #333;
            margin-top: 15px;
            font-size: 24px;
        }

        .form-label {
            font-weight: 600;
            color: #555;
            font-size: 14px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25 margin rgba(76, 159, 56, 0.25);
            border-color: #4C9F38;
        }

        .btn-login {
            background: #4C9F38;
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: white;
            width: 100%;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #3d802d;
            box-shadow: 0 5px 15px rgba(76, 159, 56, 0.4);
        }

        .forgot-link {
            text-align: right;
            margin-top: 10px;
        }

        .forgot-link a {
            color: #2E5AAC;
            text-decoration: none;
            font-size: 13px;
        }

        .alert {
            border-radius: 10px;
            font-size: 14px;
        }

        .footer-text {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="logo-section">
        <img src="{{ asset('img/logoDn.jpeg') }}" alt="Logo SMK" onerror="this.src='https://cdn-icons-png.flaticon.com/512/906/906343.png'">
        <div class="login-title">E-PRESENSI</div>
        <p class="text-muted small">SMK DARUN NAJAH</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="/admin/login">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-envelope text-muted"></i></span>
                <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="nama@email.com" required>
            </div>
        </div>

        <div class="mb-2">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                <input type="password" name="password" id="password" class="form-control border-start-0 border-end-0" placeholder="••••••••" required>
                <button class="input-group-text bg-light border-start-0" type="button" id="togglePassword" style="cursor: pointer;">
                    <i class="fas fa-eye text-muted" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <div class="forgot-link">
            <a href="#">Lupa Password?</a>
        </div>

        <button type="submit" class="btn-login">
            MASUK <i class="fas fa-sign-in-alt ms-2"></i>
        </button>
    </form>

    <div class="footer-text">
        &copy; {{ date('Y') }} SMK Darun Najah. All rights reserved.
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    const eyeIcon = document.querySelector('#eyeIcon');

    togglePassword.addEventListener('click', function () {
        // Toggle tipe input
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);

        // Toggle ikon mata
        eyeIcon.classList.toggle('fa-eye');
        eyeIcon.classList.toggle('fa-eye-slash');
    });
</script>
</body>
</html>

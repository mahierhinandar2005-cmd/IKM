<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Nota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #000;
            color: white;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            overflow: hidden;
            /* Mencegah scrollbar muncul karena animasi */
            position: relative;
        }

        /* --- CSS UNTUK AIR BERGERAK --- */
        .ocean {
            height: 40%;
            /* Menentukan tinggi air dari bawah */
            width: 100%;
            position: absolute;
            bottom: 0;
            left: 0;
            background: #015871;
            /* Warna dasar laut */
            z-index: -1;
        }

        .wave {
            background: url(https://s3-us-west-2.amazonaws.com/s.cdpn.io/85486/wave.svg) repeat-x;
            position: absolute;
            top: -198px;
            width: 6400px;
            /* Panjang gambar agar tidak putus saat gerak */
            height: 198px;
            animation: wave 7s cubic-bezier(0.36, 0.45, 0.63, 0.53) infinite;
            transform: translate3d(0, 0, 0);
        }

        .wave:nth-of-type(2) {
            top: -175px;
            animation: wave 7s cubic-bezier(0.36, 0.45, 0.63, 0.53) -0.125s infinite, swell 7s ease -0.125s infinite;
            opacity: 1;
        }

        /* Animasi gerak dari kiri ke kanan */
        @keyframes wave {
            0% {
                margin-left: 0;
            }

            100% {
                margin-left: -1600px;
            }
        }

        @keyframes swell {

            0%,
            100% {
                transform: translate3d(0, -25px, 0);
            }

            50% {
                transform: translate3d(0, 5px, 0);
            }
        }

        /* ------------------------------- */

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            text-align: center;
            background: rgba(0, 0, 0, 0.6);
            /* Transparansi agar air tetap terlihat */
            border-radius: 20px;
            backdrop-filter: blur(5px);
            z-index: 10;
        }

        .login-container h1 {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .login-container h4 {
            font-weight: 500;
            margin-bottom: 30px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 20px;
            margin-bottom: 15px;
            border: none;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            left: 0;
            bottom: -25px;
            cursor: pointer;
            color: #aaa;
            font-size: 0.9rem;
        }

        .btn-login {
            background-color: #e9ecef;
            color: #6c757d;
            border: 2px solid #e91e63;
            border-radius: 50px;
            padding: 10px;
            width: 100%;
            font-weight: bold;
            margin-top: 30px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #e91e63;
            color: white;
        }

        .footer-links {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            font-size: 0.9rem;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="ocean">
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

    <div class="login-container shadow">
        <h1>Login</h1>
        <h4>Silahkan Masukan Akun Anda</h4>

        <form action="proses-login.php" method="POST">
            <input type="text" name="username" class="form-control" placeholder="Username" required>

            <div class="password-wrapper">
                <input type="password" name="password" id="passwordField" class="form-control" placeholder="Password"
                    required>
                <div class="toggle-password" onclick="togglePassword()">
                    <i class="fa-solid fa-eye" id="eyeIcon"></i> Show Password
                </div>
            </div>

            <button type="submit" class="btn btn-login">Sign In</button>

            <div class="footer-links d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">

                <!-- Remember Me -->
                <div class="form-check m-0">
                    <input class="form-check-input" type="checkbox" value="" id="rememberMe" checked>
                    <label class="form-check-label" for="rememberMe">
                        Remember Me
                    </label>
                </div>

                <!-- Link Actions -->
                <div class="d-flex gap-3">
                    <a href="#" class="text-decoration-none text-primary">
                        Forgot Password?
                    </a>

                    <!-- <a href="./Register/register.php" class="text-decoration-none fw-semibold text-success">
                        Register
                    </a> -->
                </div>

            </div>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passwordField = document.getElementById("passwordField");
            const eyeIcon = document.getElementById("eyeIcon");

            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }
    </script>

</body>

</html>
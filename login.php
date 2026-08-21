<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            margin: 0;

            background-image:
                linear-gradient(
                    rgba(20, 0, 0, 0.45),
                    rgba(20, 0, 0, 0.45)
                ),
                url("background.png");

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            width: 420px;
            border: 2px solid rgba(255, 0, 50, 0.5);
            border-radius: 25px;

            background: rgba(20, 10, 10, 0.92);

            box-shadow:
                0 15px 45px rgba(0, 0, 0, 0.7),
                0 0 25px rgba(255, 0, 50, 0.3);
        }

        .login-title {
            color: #ff1744;
            font-weight: bold;
            text-shadow: 0 0 10px rgba(255, 23, 68, 0.5);
        }

        .login-subtitle {
            color: #ddd;
        }

        .form-label {
            color: #fff;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
            background: #1b1111;
            border: 1px solid #6d1a1a;
            color: white;
        }

        .form-control::placeholder {
            color: #999;
        }

        .form-control:focus {
            background: #241313;
            color: white;
            border-color: #ff1744;
            box-shadow: 0 0 0 0.2rem rgba(255, 23, 68, 0.2);
        }

        .login-btn {
            height: 50px;
            border: none;
            border-radius: 12px;

            background: linear-gradient(
                135deg,
                #b00020,
                #ff1744
            );

            color: white;
            font-weight: bold;
            font-size: 17px;

            transition: 0.3s;
        }

        .login-btn:hover {
            transform: translateY(-3px);

            box-shadow:
                0 8px 25px rgba(255, 0, 50, 0.5);

            color: white;
        }
    </style>
</head>

<body>

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="login-card p-5">

        <div class="text-center mb-4">

            <h1 class="login-title">
                LOGIN
            </h1>

            <p class="login-subtitle mb-0">
                กรุณาเข้าสู่ระบบ
            </p>

        </div>

        <form action="check_login.php" method="post">

            <div class="mb-3">

                <label class="form-label fw-semibold">
                    Username
                </label>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="กรอก Username">

            </div>

            <div class="mb-4">

                <label class="form-label fw-semibold">
                    Password
                </label>

                <input type="text"
                       name="password"
                       class="form-control"
                       placeholder="กรอก Password">

            </div>

            <div class="d-grid">

                <button type="submit" class="login-btn">
                    Login
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>
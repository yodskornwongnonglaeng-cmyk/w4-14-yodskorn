<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>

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
            background-attachment: fixed;
        }

        .welcome-card {
            width: 500px;
            border: 2px solid rgba(255, 0, 50, 0.5);
            border-radius: 25px;

            background: rgba(20, 10, 10, 0.92);

            box-shadow:
                0 15px 45px rgba(0, 0, 0, 0.7),
                0 0 30px rgba(255, 0, 50, 0.3);
        }

        .welcome-title {
            color: #ff1744;
            font-weight: bold;
            text-shadow: 0 0 12px rgba(255, 23, 68, 0.5);
        }

        .username {
            color: #ff1744;
            font-weight: bold;
        }

        .welcome-text {
            color: #ddd;
        }

        .logout-btn {
            border: none;
            border-radius: 12px;
            padding: 12px 55px;

            background: linear-gradient(
                135deg,
                #b00020,
                #ff1744
            );

            color: white;
            font-weight: bold;

            transition: 0.3s;
        }

        .logout-btn:hover {
            transform: translateY(-3px);

            box-shadow:
                0 8px 25px rgba(255, 0, 50, 0.5);

            color: white;
        }
    </style>
</head>

<body>

<?php

session_start();

if(!isset($_SESSION["fname"]) ) {

header("location: login.php");
exit;

}
?>

<div class="container min-vh-100 d-flex justify-content-center align-items-center">

    <div class="welcome-card p-5 text-center">

        <h1 class="welcome-title mb-4">
            WELCOME
        </h1>

        <h3 class="text-white mb-3">
            สวัสดี คุณ
            <span class="username">
                <?= $_SESSION["fname"] ?>
            </span>
        </h3>

        <p class="welcome-text mb-4">
            คุณเข้าสู่ระบบเรียบร้อยแล้ว
        </p>

        <a href="logout.php" class="btn logout-btn">
            Logout
        </a>

    </div>

</div>

</body>
</html>
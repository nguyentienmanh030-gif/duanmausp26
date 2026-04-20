<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, Helvetica, sans-serif;
        }

        .register-box {
            width: 380px;
            margin: 80px auto;
            padding: 30px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .register-box h3 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
        }

        .register-box input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .register-box input:focus {
            outline: none;
            border-color: #0d6efd;
        }

        .register-box button {
            width: 100%;
            padding: 10px;
            background-color: #198754;
            border: none;
            border-radius: 5px;
            color: #fff;
            font-size: 15px;
            font-weight: 500;
            cursor: pointer;
        }

        .register-box button:hover {
            background-color: #157347;
        }

        .register-box a {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #0d6efd;
            text-decoration: none;
            font-size: 14px;
        }

        .register-box a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-box">
        <h3>Đăng ký</h3>

        <form action="?action=register" method="POST">
            <input type="text" name="username" placeholder="Tên người dùng" required>

            <input type="email" name="email" placeholder="Email" required>
            <input type="hidden" name="is_admin" value="0">

            <input type="password" name="password" placeholder="Mật khẩu" required>

            <button type="submit">Đăng ký</button>
        </form>

        <a href="?action=login-form">Đăng nhập</a>
    </div>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login - Payroll PT MANU</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .login-container {
            width: 350px;
            margin: 100px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
    </style>
</head>

<body style="background: #e9ecef;">

    <div class="login-container">
        <h2>Login Payroll</h2>

        <?php if (isset($_GET['pesan']) && $_GET['pesan'] == 'gagal'): ?>
            <div class="alert alert-danger" style="font-size: 13px;">Username atau Password salah!</div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <input type="text" name="username" placeholder="Username" required autofocus>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn btn-primary"
                style="width: 100%; padding: 10px; font-size: 15px; margin-top: 10px;">Login</button>
        </form>
    </div>

</body>

</html>
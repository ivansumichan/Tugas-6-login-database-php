<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: http://localhost/modul6/login.php");
    exit();
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: http://localhost/modul6/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .dashboard-container {
            background-color: #ffffff;
            padding: 40px 36px;
            border-radius: 8px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
            width: 100%;
            max-width: 480px;
            text-align: center;
        }

        .dashboard-container h2 {
            color: #4a0080;
            font-size: 26px;
            margin-bottom: 12px;
        }

        .dashboard-container p {
            color: #555;
            font-size: 16px;
            margin-bottom: 28px;
        }

        .dashboard-container p span {
            font-weight: 700;
            color: #4a0080;
        }

        .btn-logout {
            padding: 11px 32px;
            background-color: #c0392b;
            color: #ffffff;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-logout:hover {
            background-color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Dashboard</h2>
        <p>Selamat datang, <span><?php echo htmlspecialchars($_SESSION["admin"]); ?></span>!</p>

        <form method="POST">
            <button type="submit" name="logout" class="btn-logout">LOGOUT</button>
        </form>
    </div>
</body>
</html>
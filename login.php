<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body {
      font-family: sans-serif;
      background: #f0f2f5;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .card {
      background: #fff;
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,.1);
      width: 100%;
      max-width: 360px;
    }
    h2 { text-align: center; color: #4a0080; margin-bottom: 1.5rem; }
    label { display: block; font-size: 14px; margin-bottom: 4px; }
    input {
      width: 100%;
      padding: 9px 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
      font-size: 14px;
      margin-bottom: 1rem;
    }
    input:focus { outline: none; border-color: #6a0dad; }
    button {
      width: 100%;
      padding: 11px;
      background: #4a0080;
      color: #fff;
      border: none;
      border-radius: 4px;
      font-size: 15px;
      cursor: pointer;
    }
    button:hover { background: #6a0dad; }
    .error {
      background: #ffe0e0;
      color: #c0392b;
      padding: 9px;
      border-radius: 4px;
      font-size: 13px;
      text-align: center;
      margin-bottom: 1rem;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Login</h2>
    <?php if (isset($_GET['error'])): ?>
      <div class="error">Username atau password salah.</div>
    <?php endif; ?>
    <form action="checklogin.php" method="POST">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" placeholder="Username" required>
      <label for="password">Password</label>
      <input type="password" id="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['action']) && $_POST['action'] === 'register') {
        // Register Admin
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = 'admin';

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $role);

        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center'>Admin registered! Please login.</div>";
        } else {
            echo "<div class='alert alert-danger text-center'>Error: " . $stmt->error . "</div>";
        }
    } else {
        // Login
        $email = $_POST['email'];
        $password = $_POST['password'];

        $res = $conn->query("SELECT * FROM users WHERE email = '$email'");
        $user = $res->fetch_assoc();

        if ($user && $password == $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
        } else {
            echo "<div class='alert alert-danger text-center'>Invalid credentials</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Task Manager - Login/Register</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f7f7f7;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .auth-box {
      width: 700px;
      padding: 30px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    .form-title {
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

<div class="auth-box">
  <div class="text-center mb-4">
    <button class="btn btn-outline-primary me-2" onclick="showForm('login')">Login</button>
  </div>

  <div id="loginForm" style="display: none;">
    <h4 class="form-title text-center">Login</h4>
    <form method="POST">
      <input type="hidden" name="action" value="login">
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>

      <button type="submit" class="btn btn-primary w-100 mt-3">Login</button>
            <a href="#" class="mt-4" onclick="showForm('register'); return false;">Register Admin</a>

    </form>
  </div>

  <div id="registerForm" style="display: none;">
    <h4 class="form-title text-center">Register Admin</h4>
    <form method="POST">
      <input type="hidden" name="action" value="register">
      <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
      </div>
      <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password" class="form-control" placeholder="Password" required>
      </div>
      <button type="submit" class="btn btn-success w-100 mb-3">Register Admin</button>

    </form>
  </div>
</div>

<script>
  function showForm(type) {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');

    if (type === 'login') {
      loginForm.style.display = 'block';
      registerForm.style.display = 'none';
    } else {
      loginForm.style.display = 'none';
      registerForm.style.display = 'block';
    }
  }

  showForm('login');
</script>

</body>
</html>

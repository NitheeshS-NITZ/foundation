<?php
// login.php
session_start();

// Hardcoded credentials for demonstration
$valid_username = "admin";
$valid_password = "12345"; // You can change it

$message = "";
$message_type = "error"; // default to error

if (isset($_SESSION['signup_success'])) {
    $message = $_SESSION['signup_success'];
    $message_type = "success";
    unset($_SESSION['signup_success']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === $valid_username && $password === $valid_password) {
        // Successful login
        header("Location: dashboard.php"); // Redirect to another page
        exit();
    } else {
        $message = "Invalid username or password!";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fef9f0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .login-container {
      background-color: #fff;
      padding: 40px 30px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      color: #d35400;
      margin-bottom: 30px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="password"] {
      width: 100%;
      padding: 12px;
      margin-bottom: 20px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    input[type="submit"] {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 5px;
      background-color: #e67e22;
      color: white;
      font-size: 16px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #d35400;
    }

    .error {
      color: red;
      text-align: center;
      margin-bottom: 15px;
    }

    .success {
      color: green;
      text-align: center;
      margin-bottom: 15px;
    }

    .forgot {
      text-align: right;
      font-size: 14px;
      margin-top: -15px;
      margin-bottom: 15px;
    }

    .forgot a {
      text-decoration: none;
      color: #d35400;
    }

    .forgot a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Login</h2>
    <?php if($message != "") { echo "<div class='$message_type'>$message</div>"; } ?>
    <form action="" method="post">
      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Enter username" required>

      <label for="password">Password:</label>
      <input type="password" id="password" name="password" placeholder="Enter password" required>

      <div class="forgot"><a href="#">Forgot password?</a></div>

      <input type="submit" value="Login">
    </form>
  </div>

</body>
</html> 
<?php
// signup.php
include 'server.php'; 
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $username = $_POST['username'];
    $password = $_POST['password'];


    // Simple validation (example)
    if (!empty($name) && !empty($email) && !empty($age) && !empty($gender) && !empty($username) && !empty($password)) {
      $sql = "SELECT * FROM rahulhos WHERE Username='$username'";
      $result = mysqli_query($con, $sql); 
      if (mysqli_num_rows($result) > 0) {
        $message = "Username already exists!";
      } else {
      $sql= "INSERT INTO rahulhos (Name, Email, Age, Gender,Username,Password) VALUES ('$name', '$email', '$age', '$gender', '$username', '$password')";
      if (mysqli_query($con, $sql)) { 
        $_SESSION['signup_success'] = "Signup successful!";
        //header("Location: login.php");
        exit();
      } else {
        $message = "Error: " . mysqli_error($con);
      }
      }
    }
     else {
        $message = "Please fill all the fields!";
     }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fef9f0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .form-container {
      background-color: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      width: 400px;
    }

    h2 {
      text-align: center;
      color: #d35400;
    }

    label {
      display: block;
      margin: 10px 0 5px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="email"],
    input[type="number"],
    input[type="date"],
    select {
      width: 100%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
      margin-bottom: 15px;
    }

    input[type="submit"] {
      width: 100%;
      background-color: #e67e22;
      color: white;
      padding: 12px;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #d35400;
    }

    .message {
      text-align: center;
      color: green;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>

  <div class="form-container">
    <h2>Signup Form</h2>
    <?php if($message != "") { echo "<div class='message'>$message</div>"; } ?>
    <form action="sign.php" method="post">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter your full name" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Enter your email" required>

      <label for="age">Age:</label>
      <input type="number" id="age" name="age" placeholder="Enter your age" required>

      <label for="gender">Gender:</label>
      <select id="gender" name="gender" required>
        <option value="">Select</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="other">Other</option>
      </select>

      <label for="username">Username:</label>
      <input type="text" id="username" name="username" placeholder="Enter username" required>
      <label for="password">Password:</label>
      <input type="text" id="password" name="password" placeholder="Enter password" required>


      <input type="submit" value="Submit">
    </form>
  </div>

</body>
</html>
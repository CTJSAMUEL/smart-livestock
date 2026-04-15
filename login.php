<?php
session_start();
$message = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if($username === "samuel" && $password === "samuel@123"){
        $_SESSION['user'] = $username; // save session
        header("Location: dashboard.php");
        exit;
    } else {
        $message = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body{
  font-family: Arial;
  background:#f0f0f0;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.login-container{
  background:#fff;
  padding:25px;
  border-radius:8px;
  box-shadow:0 0 10px rgba(0,0,0,0.1);
  width:300px;
}
input{
  width:100%;
  padding:10px;
  margin:8px 0;
}
button{
  width:100%;
  padding:10px;
  background:#007BFF;
  color:white;
  border:none;
}
.message{color:red;text-align:center;}
</style>
</head>
<body>

<div class="login-container">
<h2>Login</h2>

<?php if($message) echo "<p class='message'>$message</p>"; ?>

<form method="POST">
  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>
  <button type="submit" name="login">Login</button>
</form>

</div>
</body>
</html>
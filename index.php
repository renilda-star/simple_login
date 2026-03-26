<?php
session_start();
require 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE 
    username = ? AND password = ?");
    $stmt->execute([$username, $password]);

    if($stmt->rowCount() > 0){
        $_SESSION['user'] = $username;
        header();
        exit();

    }else{
        $error = "Invalid Username or Password";
    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2>login</h2>
<?php if (!empty($error)) echo "<p style = 
'color:red'>$error</p>"?>
    <form>
  <label for="fname">user name:</label><br>
  <input type="text" name="username"><br>
  <label for="lname">Password:</label><br>
  <input type="password" name="password">
  <button type= "">Login</button>
</form>
</body>
</html>
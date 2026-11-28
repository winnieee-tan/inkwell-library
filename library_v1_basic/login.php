<?php
require 'config.php';
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $username=trim($_POST['username']??'');
    $password=$_POST['password']??'';
    if($username===''||$password===''){
        $error='Enter your username and password.';
    }else{
        $stmt=$pdo->prepare('SELECT * FROM Users WHERE Username=?');
        $stmt->execute([$username]);
        $user=$stmt->fetch();
        if($user&&password_verify($password,$user['Password'])){
            $_SESSION['username']=$user['Username'];
            header('Location: index.php');exit;
        }
        $error='Username or password is incorrect.';
    }
}
$title='Log in';
require 'header.php';
?>
<h2>Log in</h2>
<?php if($error){echo '<p class="error">'.e($error).'</p>';} ?>
<form method="post">
  <label>Username <input type="text" name="username"></label>
  <label>Password <input type="password" name="password"></label>
  <p><input type="submit" value="Log in"></p>
</form>
<p>New user? <a href="register.php">Register here</a>.</p>
<?php require 'footer.php'; ?>

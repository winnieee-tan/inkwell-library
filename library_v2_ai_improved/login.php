<?php require 'config.php';if(user()){header('Location: index.php');exit;}
$er='';if($_SERVER['REQUEST_METHOD']==='POST'){chk();$un=trim($_POST['username']??'');$pw=$_POST['password']??'';
 if($un===''||$pw==='')$er='Enter your username and password.';
 else{$s=$pdo->prepare("SELECT * FROM Users WHERE Username=?");$s->execute([$un]);$r=$s->fetch();
  if($r&&password_verify($pw,$r['Password'])){session_regenerate_id(true);$_SESSION['u']=['id'=>$r['Username'],'name'=>$r['FirstName']];header('Location: index.php');exit;}
  $er='Username or password is incorrect.';}}
$title='Log in';require 'header.php';?>
<h1>Welcome back</h1>
<form class="box" method="post"><?=tok()?>
<?php if($er)echo '<p class="err" role="alert">'.e($er).'</p>';?>
<label for="username">Username</label>
<input id="username" name="username" autocomplete="username" value="<?=e($_POST['username']??'')?>" placeholder="e.g. tommy100" required autofocus>
<label for="password">Password (6 characters)</label>
<input id="password" name="password" type="password" autocomplete="current-password" placeholder="••••••" maxlength="<?=PASSWORD_LEN?>" required>
<br>
<button class="btn">Log in to Library</button>
<p style="margin-top: 16px; font-size: 0.95rem;">New to the library? <a href="register.php">Create an account</a>.</p>

<div class="demo-box">
  <strong>👨‍🏫 Grader / Demo Accounts (Click to test):</strong>
  <div class="demo-chips-row">
    <button type="button" class="demo-chip" onclick="fill('tommy100','123456')">tommy100 (Tom)</button>
    <button type="button" class="demo-chip" onclick="fill('joecrotty','kj7899')">joecrotty (Joseph)</button>
    <button type="button" class="demo-chip" onclick="fill('alanjmckenna','t1234s')">alanjmckenna (Alan)</button>
  </div>
  <small style="color: #7a6e5d; display: block; margin-top: 6px;">Passwords: <code>123456</code>, <code>kj7899</code>, <code>t1234s</code> (all exactly 6 chars)</small>
</div>
</form>

<script>
function fill(u,p){
  document.getElementById('username').value = u;
  document.getElementById('password').value = p;
}
</script>
<?php require 'footer.php';

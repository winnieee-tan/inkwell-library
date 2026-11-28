<?php
require 'config.php';
$fields=['username'=>'Username','firstname'=>'First name','surname'=>'Surname','address1'=>'Address line 1',
         'address2'=>'Address line 2','city'=>'City','telephone'=>'Telephone','mobile'=>'Mobile'];
$values=[];$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
    foreach($fields as $key=>$label){
        $values[$key]=trim($_POST[$key]??'');
        if($values[$key]===''){$errors[]=$label.' is required.';}
    }
    $password=$_POST['password']??'';
    $confirm=$_POST['confirm']??'';
    if($password===''){$errors[]='Password is required.';}
    elseif(strlen($password)!==PASSWORD_LEN){$errors[]='Password must be exactly '.PASSWORD_LEN.' characters.';}
    if($password!==$confirm){$errors[]='Password and confirm password do not match.';}
    if($values['mobile']!==''&&(!ctype_digit($values['mobile'])||strlen($values['mobile'])!==PHONE_LEN)){
        $errors[]='Mobile must be numeric and exactly '.PHONE_LEN.' digits.';
    }
    if($values['telephone']!==''&&!ctype_digit($values['telephone'])){$errors[]='Telephone must be numeric.';}
    if(!$errors){
        $stmt=$pdo->prepare('SELECT Username FROM Users WHERE Username=?');
        $stmt->execute([$values['username']]);
        if($stmt->fetch()){
            $errors[]='That username is already taken.';
        }else{
            $stmt=$pdo->prepare('INSERT INTO Users VALUES(?,?,?,?,?,?,?,?,?)');
            $stmt->execute([$values['username'],password_hash($password,PASSWORD_DEFAULT),$values['firstname'],
                $values['surname'],$values['address1'],$values['address2'],$values['city'],
                $values['telephone'],$values['mobile']]);
            $_SESSION['message']='Registration complete. Please log in.';
            header('Location: login.php');exit;
        }
    }
}
$title='Register';
require 'header.php';
?>
<h2>Register</h2>
<?php foreach($errors as $err){echo '<p class="error">'.e($err).'</p>';} ?>
<form method="post">
<?php foreach($fields as $key=>$label){ ?>
  <label><?php echo e($label); ?> <input type="text" name="<?php echo $key; ?>" value="<?php echo e($values[$key]??''); ?>"></label>
<?php } ?>
  <label>Password (<?php echo PASSWORD_LEN; ?> characters) <input type="password" name="password"></label>
  <label>Confirm password <input type="password" name="confirm"></label>
  <p><input type="submit" value="Register"></p>
</form>
<?php require 'footer.php'; ?>

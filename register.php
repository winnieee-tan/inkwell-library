<?php require 'config.php';if(user()){header('Location: index.php');exit;}
$F=['username'=>'Username','firstname'=>'First name','surname'=>'Surname','address1'=>'Address line 1','address2'=>'Address line 2','city'=>'City','telephone'=>'Telephone','mobile'=>'Mobile'];
$v=[];$er=[];
if($_SERVER['REQUEST_METHOD']==='POST'){chk();foreach($F as $k=>$_)$v[$k]=trim($_POST[$k]??'');$pw=$_POST['password']??'';
 foreach($F as $k=>$lbl)if($v[$k]==='')$er[]=$lbl.' is required.';
 if($pw==='')$er[]='Password is required.';
 if($v['username']!==''&&!preg_match('/^[A-Za-z0-9_]{3,20}$/',$v['username']))$er[]='Username must be 3 to 20 letters, numbers or underscores.';
 if($pw!==''&&strlen($pw)!==PASSWORD_LEN)$er[]='Password must be exactly '.PASSWORD_LEN.' characters.';
 if($pw!==($_POST['confirm']??''))$er[]='Password and confirmation do not match.';
 if($v['mobile']!==''&&!(ctype_digit($v['mobile'])&&strlen($v['mobile'])===PHONE_LEN))$er[]='Mobile must be numeric and exactly '.PHONE_LEN.' digits.';
 if($v['telephone']!==''&&!ctype_digit($v['telephone']))$er[]='Telephone must be numeric.';
 if(!$er){$s=$pdo->prepare("SELECT 1 FROM Users WHERE Username=?");$s->execute([$v['username']]);
  if($s->fetch())$er[]='That username is taken. Please choose another.';
  else try{$pdo->prepare("INSERT INTO Users VALUES(?,?,?,?,?,?,?,?,?)")->execute([$v['username'],password_hash($pw,PASSWORD_DEFAULT),$v['firstname'],$v['surname'],$v['address1'],$v['address2'],$v['city'],$v['telephone'],$v['mobile']]);
   flash('Account created. You can now log in.');header('Location: login.php');exit;}
  catch(PDOException $x){$er[]='Could not create the account. Please try again.';}}}
$title='Register';require 'header.php';?>
<h1>Join the library</h1><form class="box" method="post" novalidate><?=tok()?>
<?php if($er){echo '<div class="err" role="alert"><p>Please fix the following:</p><ul>';foreach($er as $x)echo '<li>'.e($x).'</li>';echo '</ul></div>';}
foreach($F as $k=>$lbl){echo '<label for="'.$k.'">'.e($lbl).'</label><input id="'.$k.'" name="'.$k.'"'.($k=='mobile'?' inputmode="numeric" maxlength="'.PHONE_LEN.'"':'').' value="'.e($v[$k]??'').'">';}?>
<label for="password">Password (<?=PASSWORD_LEN?> characters)</label><input id="password" name="password" type="password" maxlength="<?=PASSWORD_LEN?>">
<label for="confirm">Confirm password</label><input id="confirm" name="confirm" type="password" maxlength="<?=PASSWORD_LEN?>"><br><button class="btn">Create account</button></form>
<?php require 'footer.php';

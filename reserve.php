<?php require 'config.php';need();if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: search.php');exit;}chk();
$isbn=trim($_POST['isbn']??'');$un=user()['id'];$act=$_POST['action']??'reserve';
try{$pdo->beginTransaction();
 if($act==='remove'){
  $d=$pdo->prepare("DELETE FROM Reservations WHERE ISBN=? AND Username=?");$d->execute([$isbn,$un]);
  if($d->rowCount()===1){$pdo->prepare("UPDATE Books SET Reserved=? WHERE ISBN=?")->execute([RES_NO,$isbn]);$pdo->commit();flash('Reservation removed. The book is available again.');}
  else{$pdo->rollBack();flash('You do not have that book reserved.');}
  header('Location: my.php');exit;}
 // Reserve: the UPDATE only succeeds if nobody else has reserved the book yet
 $u=$pdo->prepare("UPDATE Books SET Reserved=? WHERE ISBN=? AND Reserved=?");$u->execute([RES_YES,$isbn,RES_NO]);
 if($u->rowCount()===1){$pdo->prepare("INSERT INTO Reservations(ISBN,Username,ReservedDate) VALUES(?,?,CURDATE())")->execute([$isbn,$un]);$pdo->commit();flash('Book reserved. You can see it in My reservations.');}
 else{$pdo->rollBack();flash('Sorry, that book is already reserved or does not exist.');}
}catch(PDOException $x){if($pdo->inTransaction())$pdo->rollBack();flash('Something went wrong. Please try again.');}
header('Location: '.back());

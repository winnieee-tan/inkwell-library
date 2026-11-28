<?php
// Reserves a book (action=reserve) or removes a reservation (action=remove).
require 'config.php';
need_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: search.php');exit;}
$isbn=trim($_POST['isbn']??'');
$username=$_SESSION['username'];
$action=$_POST['action']??'reserve';
$back='search.php';
if(preg_match('/^search\.php(\?[\w=&%.+\-]*)?$/',$_POST['back']??'')){$back=$_POST['back'];}

try{
    $pdo->beginTransaction();
    if($action==='remove'){
        $stmt=$pdo->prepare('DELETE FROM Reservations WHERE ISBN=? AND Username=?');
        $stmt->execute([$isbn,$username]);
        if($stmt->rowCount()===1){
            $pdo->prepare("UPDATE Books SET Reserved='N' WHERE ISBN=?")->execute([$isbn]);
            $_SESSION['message']='Reservation removed.';
        }else{
            $_SESSION['message']='You do not have that book reserved.';
        }
        $pdo->commit();
        header('Location: my.php');exit;
    }
    // The UPDATE only works if nobody has reserved the book yet.
    $stmt=$pdo->prepare("UPDATE Books SET Reserved='Y' WHERE ISBN=? AND Reserved='N'");
    $stmt->execute([$isbn]);
    if($stmt->rowCount()===1){
        $pdo->prepare('INSERT INTO Reservations(ISBN,Username,ReservedDate) VALUES(?,?,CURDATE())')->execute([$isbn,$username]);
        $_SESSION['message']='Book reserved.';
    }else{
        $_SESSION['message']='Sorry, that book is already reserved.';
    }
    $pdo->commit();
}catch(PDOException $e){
    if($pdo->inTransaction()){$pdo->rollBack();}
    $_SESSION['message']='Something went wrong. Please try again.';
}
header('Location: '.$back);

<?php // Common header. Each page sets $title first. ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title><?php echo e($title); ?> - Library</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Library Book Reservation</h1>
<p class="nav">
<?php if(isset($_SESSION['username'])){ ?>
  <a href="index.php">Home</a> |
  <a href="search.php">Search books</a> |
  <a href="my.php">My reservations</a> |
  <a href="feedback.php">Feedback</a> |
  <a href="logout.php">Log out (<?php echo e($_SESSION['username']); ?>)</a>
<?php }else{ ?>
  <a href="login.php">Log in</a> | <a href="register.php">Register</a>
<?php } ?>
</p>
<hr>
<?php if(!empty($_SESSION['message'])){ echo '<p class="message">'.e($_SESSION['message']).'</p>'; unset($_SESSION['message']); } ?>

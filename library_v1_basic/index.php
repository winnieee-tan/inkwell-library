<?php
require 'config.php';
need_login();
$title='Home';
require 'header.php';
?>
<h2>Welcome, <?php echo e($_SESSION['username']); ?></h2>
<ul>
  <li><a href="search.php">Search for a book</a> and reserve it</li>
  <li><a href="my.php">View the books I have reserved</a></li>
  <li><a href="feedback.php">Send feedback</a></li>
</ul>
<?php require 'footer.php'; ?>

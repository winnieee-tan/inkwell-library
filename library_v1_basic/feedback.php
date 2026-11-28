<?php
// Web Life Cycle Stage 7: evaluate and improve the site by taking user feedback.
require 'config.php';
need_login();
if($_SERVER['REQUEST_METHOD']==='POST'){
    $rating=(int)($_POST['rating']??0);
    if($rating<1||$rating>5){
        $_SESSION['message']='Please choose a rating from 1 to 5.';
    }else{
        $stmt=$pdo->prepare('INSERT INTO Feedback(Username,Rating,Comment) VALUES(?,?,?)');
        $stmt->execute([$_SESSION['username'],$rating,trim($_POST['comment']??'')]);
        $_SESSION['message']='Thank you for your feedback.';
    }
    header('Location: feedback.php');exit;
}
$summary=$pdo->query('SELECT COUNT(*) n,AVG(Rating) a FROM Feedback')->fetch();
$latest=$pdo->query('SELECT * FROM Feedback ORDER BY CreatedAt DESC,FeedbackID DESC LIMIT 5')->fetchAll();
$title='Feedback';
require 'header.php';
?>
<h2>Feedback</h2>
<form method="post">
  <label>Rating (1 to 5)
    <select name="rating"><option value="">Choose</option>
      <?php for($i=5;$i>=1;$i--){echo '<option value="'.$i.'">'.$i.'</option>';} ?>
    </select>
  </label>
  <label>Comment <textarea name="comment" rows="4" cols="50"></textarea></label>
  <p><input type="submit" value="Send feedback"></p>
</form>
<p><?php echo $summary['n']; ?> responses, average rating <?php echo round((float)$summary['a'],1); ?> out of 5.</p>
<?php foreach($latest as $f){ ?>
  <p><strong><?php echo (int)$f['Rating']; ?>/5</strong> <?php echo e($f['Comment']); ?>
  <?php if($f['Response']){echo '<br><em>Our response: '.e($f['Response']).'</em>';} ?></p>
<?php } ?>
<?php require 'footer.php'; ?>

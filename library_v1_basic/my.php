<?php
require 'config.php';
need_login();
$stmt=$pdo->prepare('SELECT COUNT(*) FROM Reservations WHERE Username=?');
$stmt->execute([$_SESSION['username']]);
$total=(int)$stmt->fetchColumn();
$page=current_page($total);
$offset=($page-1)*PAGE_SIZE;
$stmt=$pdo->prepare('SELECT r.ReservedDate,b.* FROM Reservations r JOIN Books b ON b.ISBN=r.ISBN
    WHERE r.Username=? ORDER BY r.ReservedDate DESC,b.BookTitle LIMIT '.PAGE_SIZE.' OFFSET '.$offset);
$stmt->execute([$_SESSION['username']]);
$rows=$stmt->fetchAll();
$title='My reservations';
require 'header.php';
?>
<h2>My reserved books</h2>
<p><?php echo $total; ?> book(s) reserved.</p>
<?php if($rows){ ?>
<table>
  <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Reserved on</th><th>Remove</th></tr>
  <?php foreach($rows as $r){ ?>
  <tr>
    <td><?php echo e($r['ISBN']); ?></td>
    <td><?php echo e($r['BookTitle']); ?></td>
    <td><?php echo e($r['Author']); ?></td>
    <td><?php echo e(date('d-M-Y',strtotime($r['ReservedDate']))); ?></td>
    <td>
      <form method="post" action="reserve.php">
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="isbn" value="<?php echo e($r['ISBN']); ?>">
        <input type="submit" value="Remove reservation">
      </form>
    </td>
  </tr>
  <?php } ?>
</table>
<?php }else{ echo '<p>You have not reserved any books.</p>'; } ?>
<?php echo pagination($total,$page); ?>
<?php require 'footer.php'; ?>

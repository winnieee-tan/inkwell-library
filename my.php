<?php require 'config.php';need();$un=user()['id'];
$c=$pdo->prepare("SELECT COUNT(*) FROM Reservations WHERE Username=?");$c->execute([$un]);$total=(int)$c->fetchColumn();$page=pageOf($total);
$s=$pdo->prepare("SELECT r.ReservedDate,b.*,c.CategoryDescription FROM Reservations r JOIN Books b ON b.ISBN=r.ISBN JOIN Categories c ON c.CategoryID=b.CategoryID WHERE r.Username=? ORDER BY r.ReservedDate DESC,b.BookTitle LIMIT ".PAGE_SIZE." OFFSET ".(($page-1)*PAGE_SIZE));$s->execute([$un]);$rows=$s->fetchAll();
$title='My reservations';require 'header.php';?>
<h1>My reservations</h1><p class="meta"><?=$total?> book(s) currently reserved by you.</p>
<?php if(!$rows)echo '<p>You have no reservations yet. <a href="search.php">Find a book to reserve</a>.</p>';?>
<div class="list"><?php foreach($rows as $b){?>
<article class="book"><?=coverHtml($b)?><div class="info"><p class="cat"><?=e($b['CategoryDescription'])?></p><h3><?=e($b['BookTitle'])?></h3><p class="by">by <?=e($b['Author'])?></p><p class="meta">ISBN <?=e($b['ISBN'])?></p><p>Reserved on <strong><?=e(dateShow($b['ReservedDate']))?></strong></p></div>
<div class="act"><form method="post" action="reserve.php" onsubmit="return confirm('Remove this reservation?')"><?=tok()?><input type="hidden" name="action" value="remove"><input type="hidden" name="isbn" value="<?=e($b['ISBN'])?>"><button class="btn ghost">Remove reservation</button></form></div></article><?php }?></div>
<?=pager($total,$page);require 'footer.php';

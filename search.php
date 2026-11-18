<?php require 'config.php';require 'ai.php';need();
$t=mb_substr(trim($_GET['title']??''),0,100);$a=mb_substr(trim($_GET['author']??''),0,100);$ai=mb_substr(trim($_GET['ai']??''),0,100);
$cats=$pdo->query("SELECT * FROM Categories ORDER BY CategoryDescription")->fetchAll();
$cat=$_GET['cat']??'';if(!in_array($cat,array_column($cats,'CategoryID'),true))$cat='';
if($ai!==''){$all=ai_rank($pdo,$ai,50);$total=count($all);$page=pageOf($total);$rows=array_slice($all,($page-1)*PAGE_SIZE,PAGE_SIZE);}
else{$w=[];$p=[];
 if($t!==''){$w[]='b.BookTitle LIKE ?';$p[]='%'.likeEsc($t).'%';}
 if($a!==''){$w[]='b.Author LIKE ?';$p[]='%'.likeEsc($a).'%';}
 if($cat!==''){$w[]='b.CategoryID=?';$p[]=$cat;}
 $wh=$w?' WHERE '.implode(' AND ',$w):'';
 $c=$pdo->prepare("SELECT COUNT(*) FROM Books b".$wh);$c->execute($p);$total=(int)$c->fetchColumn();$page=pageOf($total);
 $s=$pdo->prepare(BOOK_SQL.$wh.' ORDER BY b.BookTitle LIMIT '.PAGE_SIZE.' OFFSET '.(($page-1)*PAGE_SIZE));$s->execute($p);$rows=$s->fetchAll();}
$title='Search books';require 'header.php';?>
<h1>Search the catalogue</h1>
<form class="search" method="get">
  <div><label for="title">Title</label><input id="title" name="title" value="<?=e($t)?>" placeholder="Part of a title"></div>
  <div><label for="author">Author</label><input id="author" name="author" value="<?=e($a)?>" placeholder="Part of a name"></div>
  <div>
    <label for="cat">Category</label>
    <select id="cat" name="cat">
      <option value="">All categories</option>
      <?php foreach($cats as $c)echo '<option value="'.e($c['CategoryID']).'"'.($c['CategoryID']===$cat?' selected':'').'>'.e($c['CategoryDescription']).'</option>';?>
    </select>
  </div>
  <button class="btn">Search</button>
  <a class="btn ghost" href="search.php">Clear</a>
</form>

<form class="search ai" method="get">
  <div>
    <label for="ai">Or ask the AI librarian in your own words</label>
    <input id="ai" name="ai" value="<?=e($ai)?>" placeholder="e.g. easy cookery, a good novel, 科技书">
  </div>
  <button class="btn">Ask AI</button>
</form>

<p class="meta" aria-live="polite" style="color: var(--muted); margin-bottom: 16px;">
  <strong><?=$total?></strong> book(s) found<?=$total?', page '.$page.' of '.max(1,ceil($total/PAGE_SIZE)):''?>.
</p>

<div class="list">
  <?php foreach($rows as $b)echo bookRow($b);?>
</div>

<?php if(!$rows)echo '<p style="padding: 20px; background: #fffcf5; border: 1px solid var(--card-border); border-radius: 4px;">No books match your criteria. Try a shorter title or author, or choose All categories.</p>';
echo pager($total,$page,['title'=>$t,'author'=>$a,'cat'=>$cat,'ai'=>$ai]);
require 'footer.php';

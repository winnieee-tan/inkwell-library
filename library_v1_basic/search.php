<?php
require 'config.php';
need_login();
$title_text=trim($_GET['title']??'');
$author=trim($_GET['author']??'');
$category=$_GET['category']??'';
$categories=$pdo->query('SELECT * FROM Categories ORDER BY CategoryDescription')->fetchAll();

$where=[];$params=[];
if($title_text!==''){$where[]='b.BookTitle LIKE ?';$params[]='%'.$title_text.'%';}
if($author!==''){$where[]='b.Author LIKE ?';$params[]='%'.$author.'%';}
if($category!==''){$where[]='b.CategoryID=?';$params[]=$category;}
$sqlWhere=$where?' WHERE '.implode(' AND ',$where):'';

$stmt=$pdo->prepare('SELECT COUNT(*) FROM Books b'.$sqlWhere);
$stmt->execute($params);
$total=(int)$stmt->fetchColumn();
$page=current_page($total);
$offset=($page-1)*PAGE_SIZE;
$stmt=$pdo->prepare('SELECT b.*,c.CategoryDescription FROM Books b JOIN Categories c ON c.CategoryID=b.CategoryID'
    .$sqlWhere.' ORDER BY b.BookTitle LIMIT '.PAGE_SIZE.' OFFSET '.$offset);
$stmt->execute($params);
$books=$stmt->fetchAll();

$title='Search books';
require 'header.php';
?>
<h2>Search for a book</h2>
<form method="get">
  <label>Title <input type="text" name="title" value="<?php echo e($title_text); ?>"></label>
  <label>Author <input type="text" name="author" value="<?php echo e($author); ?>"></label>
  <label>Category
    <select name="category">
      <option value="">All categories</option>
      <?php foreach($categories as $c){ ?>
        <option value="<?php echo e($c['CategoryID']); ?>"<?php if($c['CategoryID']===$category){echo ' selected';} ?>><?php echo e($c['CategoryDescription']); ?></option>
      <?php } ?>
    </select>
  </label>
  <p><input type="submit" value="Search"> <a href="search.php">Clear</a></p>
</form>
<p><?php echo $total; ?> book(s) found. Page <?php echo $page; ?>.</p>
<?php if($books){ ?>
<table>
  <tr><th>ISBN</th><th>Title</th><th>Author</th><th>Edition</th><th>Year</th><th>Category</th><th>Reserve</th></tr>
  <?php foreach($books as $b){ ?>
  <tr>
    <td><?php echo e($b['ISBN']); ?></td>
    <td><?php echo e($b['BookTitle']); ?></td>
    <td><?php echo e($b['Author']); ?></td>
    <td><?php echo e($b['Edition']); ?></td>
    <td><?php echo e($b['Year']); ?></td>
    <td><?php echo e($b['CategoryDescription']); ?></td>
    <td>
      <?php if($b['Reserved']==='N'){ ?>
        <form method="post" action="reserve.php">
          <input type="hidden" name="isbn" value="<?php echo e($b['ISBN']); ?>">
          <input type="hidden" name="back" value="search.php?<?php echo e($_SERVER['QUERY_STRING']??''); ?>">
          <input type="submit" value="Reserve">
        </form>
      <?php }else{ echo 'Reserved'; } ?>
    </td>
  </tr>
  <?php } ?>
</table>
<?php }else{ echo '<p>No books found.</p>'; } ?>
<?php echo pagination($total,$page,['title'=>$title_text,'author'=>$author,'category'=>$category]); ?>
<?php require 'footer.php'; ?>

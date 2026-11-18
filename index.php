<?php require 'config.php';require 'ai.php';need();$un=user()['id'];
$n=(int)$pdo->query("SELECT COUNT(*) FROM Books WHERE Reserved='".RES_NO."'")->fetchColumn();
$m=$pdo->prepare("SELECT COUNT(*) FROM Reservations WHERE Username=?");$m->execute([$un]);$mine=(int)$m->fetchColumn();
$g=$pdo->query("SELECT c.CategoryID,c.CategoryDescription,COUNT(b.ISBN) n FROM Categories c LEFT JOIN Books b ON b.CategoryID=c.CategoryID GROUP BY c.CategoryID ORDER BY c.CategoryDescription")->fetchAll();

$spine_palette = [
  '001' => ['color' => '#4e3828', 'h' => 140], // Health: Dark earth brown
  '002' => ['color' => '#1e3d36', 'h' => 165], // Business: Deep vintage teal
  '003' => ['color' => '#631720', 'h' => 155], // Biography: Oxford Burgundy
  '004' => ['color' => '#254a36', 'h' => 145], // Technology: Dark forest green
  '005' => ['color' => '#9e712a', 'h' => 160], // Travel: Bronze ochre
  '006' => ['color' => '#78202f', 'h' => 150], // Self-Help: Deep wine
  '007' => ['color' => '#a87e2b', 'h' => 145], // Cookery: Warm brass gold
  '008' => ['color' => '#1c314a', 'h' => 170], // Fiction: Midnight blue
];

$title='Home';require 'header.php';?>
<section class="hero">
  <h1>Hello, <?=e(user()['name'])?>. What shall we read next?</h1>
  <div class="stats">
    <span><b><?=$n?></b>books free to reserve</span>
    <span><b><?=$mine?></b>reserved by you</span>
  </div>
  
  <form class="search" action="search.php">
    <div style="flex: 1;">
      <label for="ai">Describe what you feel like reading</label>
      <input id="ai" name="ai" placeholder="e.g. easy cookery, a good novel, 科技书">
    </div>
    <button class="btn">Ask AI</button>
  </form>

  <div class="shelf" aria-label="Browse by category">
    <?php foreach($g as $x): 
      $cid = $x['CategoryID'];
      $col = $spine_palette[$cid]['color'] ?? '#3a281e';
      $ht = $spine_palette[$cid]['h'] ?? 150;
    ?>
      <a class="spine" href="search.php?cat=<?=urlencode($cid)?>" style="background-color: <?=$col?>; height: <?=$ht?>px;">
        <?=e($x['CategoryDescription'])?> (<?=$x['n']?>)
      </a>
    <?php endforeach;?>
  </div>
</section>

<h2>Picked for you</h2>
<div class="list">
  <?php foreach(ai_for_user($pdo,$un) as $b)echo bookRow($b);?>
</div>

<?php require 'footer.php';

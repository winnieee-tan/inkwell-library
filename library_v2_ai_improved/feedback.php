<?php require 'config.php';need();
if($_SERVER['REQUEST_METHOD']==='POST'){chk();$r=(int)($_POST['rating']??0);
 if($r<1||$r>5)flash('Choose a rating from 1 to 5.');
 else{$pdo->prepare("INSERT INTO Feedback(Username,Rating,Comment,Response) VALUES(?,?,?,?)")->execute([user()['id'],$r,mb_substr(trim($_POST['comment']??''),0,500),'Acknowledged: logged in the Stage 7 agile iteration backlog.']);flash('Thank you. Your feedback helps us evaluate and improve the site.');}
 header('Location: feedback.php');exit;}

$st=$pdo->query("SELECT COUNT(*) n,AVG(Rating) a FROM Feedback")->fetch();
$dist=$pdo->query("SELECT Rating,COUNT(*) FROM Feedback GROUP BY Rating")->fetchAll(PDO::FETCH_KEY_PAIR);
$total = (int)($st['n'] ?? 0);
$avg = $total > 0 ? round((float)$st['a'], 1) : '-';
$high_sat = (($dist[5] ?? 0) + ($dist[4] ?? 0));
$sat_pct = $total > 0 ? round(($high_sat / $total) * 100) : null;

$title='Feedback';require 'header.php';?>
<h1>Stage 7: Evaluate and improve the library site</h1>
<p style="color: var(--muted); max-width: 720px;">
  In accordance with <strong>Stage 7 of the Web Life Cycle</strong>, this section gathers continuous member feedback, measures satisfaction to evaluate whether a major redesign is necessary, and tracks iterative improvements.
</p>

<!-- Feedback Form -->
<form class="box" method="post"><?=tok()?>
  <label for="rating">How was your experience? (1 to 5 stars)</label>
  <select id="rating" name="rating" required>
    <option value="">Choose a rating</option>
    <option value="5">★★★★★ 5 - Excellent</option>
    <option value="4">★★★★☆ 4 - Good</option>
    <option value="3">★★★☆☆ 3 - OK / Average</option>
    <option value="2">★★☆☆☆ 2 - Poor</option>
    <option value="1">★☆☆☆☆ 1 - Very poor</option>
  </select>
  <label for="comment">Is anything hard to use, missing or out of date?</label>
  <textarea id="comment" name="comment" rows="4" maxlength="500" placeholder="Share your suggestions on design, usability, catalogue or features..." required></textarea>
  <br>
  <button class="btn btn-brass">Submit Stage 7 evaluation</button>
</form>

<div class="feedback-stat-grid">
  <!-- Rating Stats -->
  <div class="stat-card">
    <h3 style="margin-top:0;">What members think</h3>
    <div style="display:flex; align-items: baseline; gap: 12px; margin: 12px 0;">
      <span style="font-family: var(--font-serif); font-size: 2.8rem; font-weight: 700; color: var(--green);"><?=$avg?></span>
      <span style="color: var(--muted); font-size: 0.95rem;">out of 5 (<?=$total?> total responses)</span>
    </div>
    <?php for($i=5;$i>=1;$i--){
      $c=$dist[$i]??0;
      $pct = $total > 0 ? round(($c / $total) * 100) : 0;
      echo '<div class="bar"><span style="width:50px;">'.$i.' star</span><i style="width:'.max(6, $pct * 2).'px;"></i> <span style="color:var(--muted); font-size:0.85rem;">'.$c.' ('.$pct.'%)</span></div>';
    }?>
  </div>

  <!-- Redesign Assessment Decision (Stage 7 Core) -->
  <div class="stat-card">
    <h3 style="margin-top:0;">Stage 7: Redesign & Freshness Check</h3>
    <?php if($sat_pct===null): ?>
    <div style="background: #f1ead8; border: 1px solid #d8cdb6; border-radius: 6px; padding: 14px; margin-bottom: 14px;">
      <strong>No feedback yet.</strong>
      <p style="margin: 4px 0 0; font-size: 0.9rem;">The redesign decision will appear after the first member rating.</p>
    </div>
    <?php elseif($sat_pct >= 80): ?>
    <div style="background: #e9f5e6; border: 1px solid #cce8c5; border-radius: 6px; padding: 14px; margin-bottom: 14px;">
      <strong style="color: #1e5a26;">Redesign assessment: no full redesign needed.</strong>
      <p style="margin: 4px 0 0; font-size: 0.9rem; color: #234c28;">
        <strong><?=$sat_pct?>%</strong> of members rate the site 4 or 5 stars (benchmark 80%). Continue with small, regular improvements.
      </p>
    </div>
    <?php else: ?>
    <div style="background: #fbeed6; border: 1px solid #e6c88c; border-radius: 6px; padding: 14px; margin-bottom: 14px;">
      <strong style="color: #7a4a05;">Redesign assessment: review needed.</strong>
      <p style="margin: 4px 0 0; font-size: 0.9rem; color: #5c3a05;">
        Only <strong><?=$sat_pct?>%</strong> of members rate the site 4 or 5 stars (benchmark 80%). Plan a redesign review using the comments below.
      </p>
    </div>
    <?php endif; ?>
    <div style="font-size: 0.88rem; color: var(--muted); line-height: 1.5;">
      <strong>📅 Content Freshness Check:</strong><br>
      Catalogue and reservation status shown live as of <code><?=date('d-M-Y')?></code>. Inventory is synced atomically on each reservation.
    </div>
  </div>
</div>

<h2>You said, we improved</h2>
<p style="color: var(--muted); font-size: 0.92rem;">A record of user feedback leading directly to continuous agile refinements:</p>
<?php foreach($pdo->query("SELECT * FROM Feedback ORDER BY CreatedAt DESC,FeedbackID DESC LIMIT 6") as $f): ?>
  <div class="fb">
    <p><strong>Member suggestion:</strong> <?=e($f['Comment'])?> <span class="meta">(Rating: <?=$f['Rating']?>/5)</span></p>
    <?php if($f['Response']): ?>
      <p>🛠️ <em><?=e($f['Response'])?></em></p>
    <?php else: ?>
      <p class="meta">Under review by library engineering team.</p>
    <?php endif; ?>
  </div>
<?php endforeach; ?>

<?php require 'footer.php';

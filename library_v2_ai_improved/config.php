<?php
// ===== Central configuration: change values here, not in the pages =====
define('SITE_NAME','Inkwell Library');
define('DB_HOST','localhost'); define('DB_NAME','library'); define('DB_USER','root'); define('DB_PASS','');
define('PAGE_SIZE',5);          // max rows per results page
define('PASSWORD_LEN',6);       // required password length
define('PHONE_LEN',10);         // required mobile length
define('DATE_FMT','d-M-Y');     // how dates are shown
define('RES_YES','Y'); define('RES_NO','N');
const BOOK_SQL="SELECT b.*,c.CategoryDescription FROM Books b JOIN Categories c ON c.CategoryID=b.CategoryID";
session_start();
try{$pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);}
catch(PDOException $x){http_response_code(500);die('The library database is unavailable. Check that MySQL is running and the settings in config.php are correct.');}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function user(){return $_SESSION['u']??null;}
function need(){if(!user()){$_SESSION['f']='Please log in to use the library.';header('Location: login.php');exit;}}
function csrf(){return $_SESSION['t']??=bin2hex(random_bytes(16));}
function chk(){if(!hash_equals(csrf(),$_POST['t']??''))die('Invalid request. Go back and try again.');}
function tok(){return '<input type="hidden" name="t" value="'.csrf().'">';}
function likeEsc($s){return addcslashes($s,'%_\\');}
function flash($m){$_SESSION['f']=$m;}
function dateShow($d){return date(DATE_FMT,strtotime($d));}
function back(){$b=$_POST['back']??'';return preg_match('/^(search|index|my)\.php(\?[\w=&%.+\-]*)?$/',$b)?$b:'search.php';}
function pager($total,$page,$params=[]){$pages=(int)ceil($total/PAGE_SIZE);if($pages<2)return '';
 $params=array_filter($params,fn($v)=>$v!=='');
 $l=fn($p,$t)=>'<a href="?'.e(http_build_query($params+['p'=>$p])).'">'.$t.'</a>';
 $h='<nav class="pager" aria-label="Pages">';if($page>1)$h.=$l($page-1,'Previous');
 for($i=1;$i<=$pages;$i++)$h.=$i==$page?'<span aria-current="page">'.$i.'</span>':$l($i,$i);
 if($page<$pages)$h.=$l($page+1,'Next');return $h.'</nav>';}
function pageOf($total){$pages=max(1,(int)ceil($total/PAGE_SIZE));return min(max(1,(int)($_GET['p']??1)),$pages);}
function coverHtml($b){return '<div class="cover" style="--h:'.(crc32($b['ISBN'])%360).'"><i></i><b>'.e($b['BookTitle']).'</b><small>'.e($b['Author']).'</small></div>';}
function bookRow($b){$free=$b['Reserved']===RES_NO;
 $act=$free?'<form method="post" action="reserve.php">'.tok().'<input type="hidden" name="isbn" value="'.e($b['ISBN']).'"><input type="hidden" name="back" value="'.e(basename($_SERVER['SCRIPT_NAME']).(($_SERVER['QUERY_STRING']??'')!==''?'?'.$_SERVER['QUERY_STRING']:'')).'"><button class="btn">Reserve this book</button></form>':'<p class="out">Reserved by another member</p>';
 $why=!empty($b['why'])?'<p class="why">AI match: '.e(implode(', ',$b['why'])).'</p>':'';
 return '<article class="book">'.coverHtml($b).'<div class="info"><p class="cat">'.e($b['CategoryDescription']).'</p><h3>'.e($b['BookTitle']).'</h3><p class="by">by '.e($b['Author']).'</p><p class="meta">Edition '.(int)$b['Edition'].', '.(int)$b['Year'].'. ISBN '.e($b['ISBN']).'</p>'.$why.'</div><div class="act"><span class="badge '.($free?'ok':'no').'">'.($free?'AVAILABLE':'RESERVED').'</span>'.$act.'</div></article>';}

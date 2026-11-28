<?php
// VERSION 1 (basic): settings and shared functions used by every page.
define('DB_HOST','localhost');
define('DB_NAME','library');
define('DB_USER','root');
define('DB_PASS','');
define('PAGE_SIZE',5);      // maximum rows per page
define('PASSWORD_LEN',6);   // password must be exactly this long
define('PHONE_LEN',10);     // mobile number must be exactly this long

session_start();
try{
    $pdo=new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,
        [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
}catch(PDOException $e){
    die('Cannot connect to the database. Check that MySQL is running and the settings in config.php.');
}

function e($text){return htmlspecialchars((string)$text,ENT_QUOTES,'UTF-8');}

// Every page except login and register calls this.
function need_login(){
    if(!isset($_SESSION['username'])){header('Location: login.php');exit;}
}

// Previous / page numbers / Next links. $params are the search values to keep.
function pagination($total,$page,$params=[]){
    $pages=(int)ceil($total/PAGE_SIZE);
    if($pages<2){return '';}
    $html='<p class="pager">';
    if($page>1){$html.='<a href="?'.e(http_build_query($params+['p'=>$page-1])).'">Previous</a> ';}
    for($i=1;$i<=$pages;$i++){
        if($i==$page){$html.='<strong>'.$i.'</strong> ';}
        else{$html.='<a href="?'.e(http_build_query($params+['p'=>$i])).'">'.$i.'</a> ';}
    }
    if($page<$pages){$html.='<a href="?'.e(http_build_query($params+['p'=>$page+1])).'">Next</a>';}
    return $html.'</p>';
}
function current_page($total){
    $pages=max(1,(int)ceil($total/PAGE_SIZE));
    return min(max(1,(int)($_GET['p']??1)),$pages);
}

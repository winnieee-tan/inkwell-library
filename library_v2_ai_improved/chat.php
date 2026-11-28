<?php require 'config.php';require 'ai.php';header('Content-Type: application/json; charset=utf-8');
if(!user()){echo json_encode(['reply'=>'Please log in first.','books'=>[]]);exit;}
$q=trim(mb_substr($_GET['q']??'',0,100));$b=[];$un=user()['id'];
if(preg_match('/^(hi|hello|hey|你好|嗨)/ui',$q))$r='Hello! Tell me a category, topic or title and I will find a book. 告诉我你想看什么吧。';
elseif(preg_match('/(my|我的).*(reserv|预订|预约)/ui',$q)){$s=$pdo->prepare("SELECT COUNT(*) FROM Reservations WHERE Username=?");$s->execute([$un]);$r='You have '.$s->fetchColumn().' reserved book(s). Open My reservations to manage them.';}
elseif(preg_match('/(for me|surprise|推荐给我|适合我)/ui',$q)){$r='Based on what you have reserved:';$b=ai_for_user($pdo,$un);}
else{$b=ai_rank($pdo,$q,3);$r=$b?'Here is what I found:':'I could not match that. Try a category (health, business, travel, cookery, fiction...) or part of a title.';}
echo json_encode(['reply'=>$r,'books'=>array_map(fn($x)=>['title'=>$x['BookTitle'],'free'=>$x['Reserved']===RES_NO],$b)],JSON_UNESCAPED_UNICODE);

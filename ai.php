<?php
// Local rule-based AI librarian (no API key): bilingual keyword -> category matching and taste profiling.
const AI_WORDS=['Health'=>['health','nutrition','sleep','fitness','健康','营养','睡眠'],'Business'=>['business','startup','strategy','management','商业','创业','管理'],'Biography'=>['biography','life','memoir','传记','人物'],'Technology'=>['technology','tech','computer','code','program','科技','技术','电脑','编程'],'Travel'=>['travel','trip','journey','旅行','旅游'],'Self-Help'=>['self','habit','motivat','success','励志','成长','习惯'],'Cookery'=>['cook','recipe','food','kitchen','烹饪','做饭','食谱','美食'],'Fiction'=>['fiction','novel','story','fantasy','mystery','romance','小说','故事','悬疑']];
function ai_rank($pdo,$q,$n=5){$ql=mb_strtolower(trim($q));$hit=[];
 foreach(AI_WORDS as $cat=>$ws){if(mb_strpos($ql,mb_strtolower($cat))!==false)$hit[$cat]=1;foreach($ws as $w)if(mb_strpos($ql,$w)!==false){$hit[$cat]=1;break;}}
 $tok=array_filter(preg_split('/[\s,]+/u',$ql),fn($t)=>mb_strlen($t)>2);$out=[];
 foreach($pdo->query(BOOK_SQL)->fetchAll() as $b){$s=0;$why=[];
  if(isset($hit[$b['CategoryDescription']])){$s+=2;$why[]=$b['CategoryDescription'];}
  foreach($tok as $t)if(mb_strpos(mb_strtolower($b['BookTitle'].' '.$b['Author']),$t)!==false){$s+=3;$why[]='"'.$t.'"';}
  if($s>0&&$b['Reserved']===RES_NO)$s+=0.5;
  if($s>=2){$b['why']=array_unique($why);$b['score']=$s;$out[]=$b;}}
 usort($out,fn($a,$b)=>$b['score']<=>$a['score']);return array_slice($out,0,$n);}
function ai_for_user($pdo,$uname,$n=3){
 $st=$pdo->prepare("SELECT DISTINCT b.CategoryID FROM Reservations r JOIN Books b ON b.ISBN=r.ISBN WHERE r.Username=?");$st->execute([$uname]);$cats=$st->fetchAll(PDO::FETCH_COLUMN);
 if($cats){$in=implode(',',array_fill(0,count($cats),'?'));$s=$pdo->prepare(BOOK_SQL." WHERE b.Reserved=? AND b.CategoryID IN($in) ORDER BY b.Year DESC LIMIT ".(int)$n);$s->execute(array_merge([RES_NO],$cats));$r=$s->fetchAll();
  foreach($r as &$b)$b['why']=['you reserved '.$b['CategoryDescription']];return $r;}
 return $pdo->query(BOOK_SQL." WHERE b.Reserved='".RES_NO."' ORDER BY b.Year DESC LIMIT ".(int)$n)->fetchAll();}

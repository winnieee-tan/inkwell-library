const cb=document.getElementById('cb'),cw=document.getElementById('cw'),ci=document.getElementById('ci'),cm=document.getElementById('cm');
cb.onclick=()=>{cw.hidden=!cw.hidden;if(!cw.hidden)ci.focus()};
function add(c,t){const p=document.createElement('p');p.className=c;p.textContent=t;cm.appendChild(p);cm.scrollTop=cm.scrollHeight;return p}
ci.onkeydown=async e=>{if(e.key!=='Enter'||!ci.value.trim())return;const q=ci.value.trim();ci.value='';add('me',q);
 try{const r=await (await fetch('chat.php?q='+encodeURIComponent(q))).json();const p=add('bot',r.reply);
  (r.books||[]).forEach(b=>{p.appendChild(document.createElement('br'));const a=document.createElement('a');a.href='search.php?title='+encodeURIComponent(b.title);a.textContent=b.title+(b.free?' (available)':' (reserved)');p.appendChild(a)})}
 catch(x){add('bot','Sorry, I could not reach the library. Try again.')}};

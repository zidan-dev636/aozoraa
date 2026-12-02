(function(){
 var key='velixsnime-theme', mode='light';
 try { if(localStorage.getItem(key)==='dark') mode='dark'; } catch(e) {}
 function apply(value){
  mode=value; document.documentElement.dataset.skyTheme=mode;
  document.querySelectorAll('[data-sky-toggle]').forEach(function(b){b.textContent=mode==='dark'?'☀ Mode cerah':'☾ Mode gelap';b.setAttribute('aria-pressed',String(mode==='dark'));});
 }
 apply(mode);
 document.addEventListener('DOMContentLoaded',function(){apply(mode);document.querySelectorAll('[data-sky-toggle]').forEach(function(b){b.addEventListener('click',function(){apply(mode==='dark'?'light':'dark');try{localStorage.setItem(key,mode);}catch(e){}});});});
})();
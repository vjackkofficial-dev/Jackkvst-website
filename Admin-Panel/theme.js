/* Theme switch: dark (default, always dark first) / light. Saved in localStorage 'jv_theme'. */
(function(){
  var K='jv_theme',d=document.documentElement,t=localStorage.getItem(K);
  if(t!=='light'&&t!=='dark')t='dark'; /* dark is always the default */
  d.setAttribute('data-theme',t);
  function mk(){
    var h=document.querySelector('header .wrap');if(!h||h.querySelector('.tgl'))return;
    var b=document.createElement('button');b.type='button';b.className='tgl';b.setAttribute('aria-label','Switch dark or light mode');
    b.innerHTML='<svg class="moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/></svg><svg class="sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>';
    b.onclick=function(){var n=d.getAttribute('data-theme')==='light'?'dark':'light';d.setAttribute('data-theme',n);localStorage.setItem(K,n)};
    var m=h.querySelector('#menu,.menu,button[aria-controls]');
    if(m)h.insertBefore(b,m);else h.appendChild(b);
  }
  if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',mk);else mk();
})();

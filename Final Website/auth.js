/* Demo login state. Replace with your real auth later.
   Try:  ?login=1  (logged in)   ?logout=1  (logged out) */
(function(){
  var K='jv_auth',q=location.search;
  if(/[?&]login=1/.test(q))localStorage.setItem(K,'1');
  if(/[?&]logout=1/.test(q))localStorage.removeItem(K);
  var on=localStorage.getItem(K)==='1';
  window.JV={loggedIn:on,login:function(){localStorage.setItem(K,'1');location.reload()},logout:function(){localStorage.removeItem(K);location.reload()}};
  document.documentElement.setAttribute('data-auth',on?'in':'out');
  [].forEach.call(document.querySelectorAll('a[href="my-account.html"]'),function(a){
    if(!on&&/my account/i.test(a.textContent)){a.textContent='Log in';a.href='login.html'}
  });
})();

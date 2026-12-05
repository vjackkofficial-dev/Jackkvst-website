/* Jackk Vst: login state for the pages.
   The real login lives on the server (session cookie). The "jv_in" cookie is only a hint so
   the nav can show "Log in" or "My Account". Private pages are protected on the server. */
(function(){
  function ck(n){var m=document.cookie.match(new RegExp('(?:^|; )'+n+'=([^;]*)'));return m?decodeURIComponent(m[1]):''}
  var on=ck('jv_in')==='1';
  function api(url,body){
    return fetch(url,{method:'POST',credentials:'same-origin',headers:{'Accept':'application/json','Content-Type':'application/json','X-XSRF-TOKEN':ck('XSRF-TOKEN')},body:JSON.stringify(body||{})})
      .then(function(r){return r.json().catch(function(){return {}}).then(function(d){
        var msg='';if(!r.ok){msg=(d&&d.errors&&Object.keys(d.errors).length&&d.errors[Object.keys(d.errors)[0]][0])||(d&&d.message)||'Something went wrong. Please try again.';if(r.status===429)msg='Too many tries. Please wait a minute.';if(r.status===419)msg='Your page expired. Please reload and try again.'}
        return {ok:r.ok,status:r.status,data:d,msg:msg}})})
      .catch(function(){return {ok:false,status:0,data:{},msg:'Cannot reach the server. Check your connection.'}});
  }
  window.JV={loggedIn:on,api:api,logout:function(){return api('/auth/logout').then(function(){location.href='/'})}};
  document.documentElement.setAttribute('data-auth',on?'in':'out');
  [].forEach.call(document.querySelectorAll('a[href="/my-account"]'),function(a){
    if(!on&&/my account/i.test(a.textContent)){a.textContent='Log in';a.href='/login'}
  });
})();

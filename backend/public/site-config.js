/* Jackk Vst site config.
   Reads prices/trial/computer limit saved by the admin panel (localStorage key "jv_config")
   and updates the text on every page.
   WHEN YOUR REAL BACKEND IS READY: replace getCfg() with a fetch('/api/config') call
   that returns {monthly, yearly, trialDays, maxComputers}, then call apply(cfg). */
(function(){
var DEF={monthly:10,yearly:80,trialDays:14,maxComputers:3};
function getCfg(){var c={};try{c=JSON.parse(localStorage.getItem('jv_config')||'{}')}catch(e){}
  return {monthly:+c.monthly>0?+c.monthly:DEF.monthly,yearly:+c.yearly>0?+c.yearly:DEF.yearly,trialDays:(c.trialDays>=0&&c.trialDays!==''&&c.trialDays!=null)?+c.trialDays:DEF.trialDays,maxComputers:+c.maxComputers>0?+c.maxComputers:DEF.maxComputers}}
var cfg=getCfg();
function m(n){n=+n;return n%1?n.toFixed(2):String(n)}
var saveAmt=cfg.monthly*12-cfg.yearly,pct=cfg.monthly>0?Math.round(saveAmt/(cfg.monthly*12)*100):0;
var perMonth=(cfg.yearly/12).toFixed(2);
var unchanged=cfg.monthly===DEF.monthly&&cfg.yearly===DEF.yearly&&cfg.trialDays===DEF.trialDays&&cfg.maxComputers===DEF.maxComputers;
window.JV_CONFIG=cfg;
if(unchanged)return;
var RE=/\$10(?:\.00)?(?![\d.])|\$80(?:\.00)?(?![\d.])|\$6\.67|\$40(?![\d.])|33%|\b14(?=(?:-| )days?\b)|\bday 14\b|\b3(?= computers)/g;
function rep(s){return s.replace(RE,function(x){
  if(x.indexOf('$10')===0)return '$'+(x.length>3?cfg.monthly.toFixed(2):m(cfg.monthly));
  if(x.indexOf('$80')===0)return '$'+(x.length>3?cfg.yearly.toFixed(2):m(cfg.yearly));
  if(x==='$6.67')return '$'+perMonth;
  if(x==='$40')return '$'+m(Math.max(saveAmt,0));
  if(x==='33%')return Math.max(pct,0)+'%';
  if(x==='day 14')return 'day '+cfg.trialDays;
  if(x==='3')return String(cfg.maxComputers);
  return String(cfg.trialDays)})}
var out=new WeakMap(),busy=false;
function node(t){var d=t.data;if(out.get(t)===d)return;var n=rep(d);if(n!==d){t.data=n}out.set(t,t.data)}
function walk(root){var w=document.createTreeWalker(root,NodeFilter.SHOW_TEXT,{acceptNode:function(n){var p=n.parentNode&&n.parentNode.nodeName;return (p==='SCRIPT'||p==='STYLE'||p==='TEXTAREA'||p==='NOSCRIPT')?NodeFilter.FILTER_REJECT:NodeFilter.FILTER_ACCEPT}}),n,l=[];while(n=w.nextNode())l.push(n);l.forEach(node)}
function attrs(root){[].forEach.call((root.querySelectorAll?root.querySelectorAll('[data-p]'):[]),function(e){var v=e.getAttribute('data-p');if(e.getAttribute('data-u')==='month'&&v==='10')e.setAttribute('data-p',m(cfg.monthly));if(e.getAttribute('data-u')==='year'&&v==='80')e.setAttribute('data-p',m(cfg.yearly))})}
function meta(){[].forEach.call(document.querySelectorAll('meta[content]'),function(e){var c=e.getAttribute('content');if(/\$\d|14[- ]day/.test(c))e.setAttribute('content',rep(c))});document.title=rep(document.title)}
function run(){busy=true;try{walk(document.body);attrs(document);meta()}finally{busy=false}}
function start(){run();new MutationObserver(function(ms){if(busy)return;busy=true;try{ms.forEach(function(r){if(r.type==='characterData')node(r.target);else r.addedNodes.forEach(function(a){if(a.nodeType===3)node(a);else if(a.nodeType===1){walk(a);attrs(a)}})})}finally{busy=false}}).observe(document.body,{childList:true,subtree:true,characterData:true})}
if(document.body)start();else document.addEventListener('DOMContentLoaded',start);
})();

@verbatim
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reset password | Jackk Vst</title>
<meta name="robots" content="noindex,nofollow,noarchive">
<meta name="referrer" content="no-referrer">
<meta name="theme-color" content="#07070a">
<link rel="icon" href="favicon.svg" type="image/svg+xml">
<style>
*{box-sizing:border-box;margin:0;padding:0}
:root{--bg:var(--t-bg);--ink:#f4f4f6;--mute:#9a9aa6;--line:rgb(var(--t-fg) / 0.09);--accent:#ff6f3f}
html{scroll-behavior:smooth}
body{background:var(--bg);color:var(--ink);font-family:'Space Grotesk','Segoe UI',system-ui,sans-serif;overflow-x:hidden}
a{color:inherit;text-decoration:none}img{display:block;max-width:100%}
.wrap{max-width:1180px;margin:0 auto;padding:0 20px}
.btn{display:inline-block;padding:12px 26px;border-radius:99px;font-weight:600;font-size:15px;border:1px solid rgb(var(--t-fg) / 0.2);cursor:pointer;background:none;color:inherit;font-family:inherit}
.btn.main{background:var(--accent);color:#1b0a02;border-color:transparent}
.k{font-size:12px;letter-spacing:.24em;color:var(--accent)}
h2{font-size:clamp(28px,4.2vw,44px);letter-spacing:-.02em;line-height:1.1}
.lead{color:var(--mute);margin-top:10px;max-width:640px}
section{padding:70px 0}
.pills{display:flex;gap:8px;flex-wrap:wrap}.pl{padding:9px 18px;border-radius:99px;border:1px solid var(--line);background:rgb(var(--t-fg) / 0.031);font-size:15px}
.spec{display:grid;grid-template-columns:1fr 1fr;gap:0 40px}
.spec div{display:flex;justify-content:space-between;gap:16px;padding:14px 0;border-bottom:1px solid var(--line)}
.spec dt{color:var(--mute)}.spec dd{text-align:right}
@media(max-width:700px){.spec{grid-template-columns:1fr}}
.oth{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:26px}
.oc{border:1px solid var(--line);border-radius:16px;overflow:hidden;background:rgb(var(--t-fg) / 0.02);transition:.3s}.oc:hover{border-color:var(--accent);transform:translateY(-4px)}
.oc img{width:100%;aspect-ratio:16/9;object-fit:cover}.oc div{padding:12px 14px}.oc small{display:block;color:var(--mute)}
@media(max-width:860px){.oth{grid-template-columns:1fr 1fr}}
.rackb{display:grid;grid-template-columns:1fr 1.2fr;gap:30px;align-items:center;border:1px solid var(--line);border-radius:24px;padding:30px;background:linear-gradient(135deg,var(--t-surf2),var(--t-surf))}
.rackb h3{font-size:clamp(26px,3.6vw,38px);margin:8px 0}.rackb p{color:var(--mute);margin-bottom:20px}.rackb img{border-radius:14px}
@media(max-width:860px){.rackb{grid-template-columns:1fr;padding:20px}}
footer{border-top:1px solid var(--line);padding:26px 0;color:var(--mute);font-size:13px;text-align:center;margin-top:30px}

header{position:sticky;top:0;z-index:20;background:rgb(var(--t-bg-rgb) / 0.8);backdrop-filter:blur(14px);border-bottom:1px solid var(--line)}
header .wrap{display:flex;align-items:center;justify-content:space-between;height:60px}
.logo{font-weight:700;letter-spacing:.04em}
.logo i{display:inline-block;width:10px;height:10px;border-radius:50%;background:var(--accent);margin-right:8px;box-shadow:0 0 14px var(--accent);transition:.5s}
nav a{margin-left:26px;font-size:14px;color:var(--mute)}
nav a:hover,nav a.on{color:var(--t-hi)}
.menu{display:none;font-size:22px;background:none;border:0;color:var(--t-hi)}
@media(max-width:760px){nav{display:none}.menu{display:block}}
.mnav{display:none}
@media(max-width:760px){.mnav.open{display:block;background:rgb(var(--t-bg-rgb) / 0.961);border-top:1px solid var(--line);padding:6px 20px 14px}.mnav a{display:block;padding:14px 0;font-size:18px;border-bottom:1px solid var(--line)}.mnav a:last-child{border:0}}
.vl{display:inline-block;margin:14px 4px 4px;border-color:var(--c);color:var(--c)}
footer .fl{display:flex;gap:20px;justify-content:center;flex-wrap:wrap;margin-bottom:12px}footer .fl a:hover{color:var(--t-hi)}
@media(min-width:761px){header nav:not(.mnav){display:flex;align-items:center;height:60px}}
.dd{height:60px;display:flex;align-items:center}
.dd>a{display:block;padding:21px 0}.dd>a span{font-size:10px}
.ddp{display:none;position:absolute;left:0;right:0;top:100%;background:rgb(var(--t-bg-rgb) / 0.98);backdrop-filter:blur(14px);border-bottom:1px solid var(--line);padding:26px 0 22px}
.dd:hover .ddp,.dd:focus-within .ddp{display:block}
header .ddp .wrap{display:block;height:auto}
.ddg{display:grid;grid-template-columns:repeat(4,1fr);gap:30px}
.ddg p{font-size:11px;letter-spacing:.2em;color:var(--accent);margin-bottom:10px}
.ddp a{margin:0;display:block;color:var(--t-soft);font-size:17px;padding:6px 0}
.ddp a small{color:var(--mute);font-size:13px;margin-left:8px}.ddp a:hover{color:var(--accent)}
.ddp .all{display:inline-block;margin-top:16px;font-size:14px;color:var(--accent)}
.mnav a{margin-left:0}
.mnav details summary{list-style:none;cursor:pointer;padding:14px 0;font-size:18px;border-bottom:1px solid var(--line)}
.mnav details summary::-webkit-details-marker{display:none}
.msub{padding:4px 0 8px 14px}.msub small{display:block;font-size:11px;letter-spacing:.2em;color:var(--accent);margin:12px 0 2px}
.msub a{font-size:16px;padding:9px 0;border:0}.msub .all{color:var(--accent);margin-top:6px}
.pxb{position:relative;overflow:hidden;padding:100px 0;border-block:0}
.pxb .bg{position:absolute;inset:-14% 0;z-index:0;will-change:transform}.pxb .bg img{width:100%;height:100%;object-fit:cover;filter:blur(24px) saturate(1.3) brightness(.4);transform:scale(1.15)}
.pxb:after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;background:linear-gradient(var(--t-bg) 0,rgb(var(--t-bg-rgb) / 0) 20%,rgb(var(--t-bg-rgb) / 0) 80%,var(--t-bg) 100%),radial-gradient(55% 60% at 70% 50%,color-mix(in srgb,var(--c) 26%,transparent),transparent)}
.pxb .in{position:relative;z-index:2;display:grid;grid-template-columns:1fr 1.25fr;gap:44px;align-items:center}
.pxb.rev .in{grid-template-columns:1.25fr 1fr}.pxb.rev .tx{order:2}
.pxb .kk{font-size:12px;letter-spacing:.24em;color:var(--c)}
.pxb h2{font-size:clamp(44px,7vw,92px);letter-spacing:-.04em;line-height:.95;margin:10px 0 14px}
.pxb .tx p{color:var(--t-soft);font-size:clamp(17px,2vw,20px);line-height:1.55}
.pxb ul{list-style:none;margin:20px 0 26px}.pxb li{padding:11px 0;border-top:1px solid var(--line);color:var(--ink)}.pxb li:before{content:"\2713";color:var(--c);margin-right:12px;font-weight:700}
.pxb .fg{will-change:transform}.pxb .fg img{width:100%;border-radius:20px;box-shadow:0 60px 140px -30px var(--c),0 0 0 1px rgb(var(--t-fg) / 0.149)}
.pxb .btn.main{background:var(--c);color:#06121a;border:0}
@media(max-width:860px){.pxb{padding:64px 0}.pxb .in,.pxb.rev .in{grid-template-columns:1fr;gap:28px}.pxb.rev .tx{order:0}}

.stp{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:26px}.stp div{border:1px solid var(--line);border-radius:18px;padding:22px;background:rgb(var(--t-fg) / 0.024)}
.stp b{display:grid;place-items:center;width:34px;height:34px;border-radius:50%;background:var(--accent);color:#1b0a02;margin-bottom:12px}.stp h3{font-size:19px}.stp p{color:var(--mute);margin-top:6px;line-height:1.5;font-size:15px}
@media(max-width:860px){.stp{grid-template-columns:1fr 1fr}}@media(max-width:520px){.stp{grid-template-columns:1fr}}
.fq{border-bottom:1px solid var(--line);padding:4px 0}.fq summary{cursor:pointer;padding:16px 0;font-size:18px;list-style:none;display:flex;justify-content:space-between}.fq summary::-webkit-details-marker{display:none}.fq summary:after{content:"+";color:var(--accent);font-size:22px}.fq[open] summary:after{content:"\2212"}.fq p{color:var(--mute);padding:0 0 16px;line-height:1.6}
.hero{text-align:center;padding:64px 0 30px}.hero h1{font-size:clamp(32px,5vw,58px);letter-spacing:-.035em;line-height:1.05;margin:12px 0}.hero p.s{max-width:560px;margin:0 auto;color:var(--t-soft);font-size:clamp(15px,1.6vw,18px);line-height:1.55}
.sub1{max-width:640px;margin:0 auto}.pr{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:22px}.pr span{padding:9px 18px;border-radius:99px;border:1px solid var(--accent);color:var(--accent);font-size:14px;background:rgb(var(--t-surf-rgb) / 0.702)}
.rk{display:grid;grid-template-columns:1fr 1.2fr;gap:26px;align-items:center;border:1px solid var(--accent);border-radius:26px;padding:28px;background:linear-gradient(135deg,var(--t-surf2),var(--t-surf));margin-top:20px}.rk h3{font-size:clamp(26px,3.6vw,38px);margin:8px 0}.rk p{color:var(--mute);margin-bottom:18px}.rk img{border-radius:14px}
@media(max-width:860px){.rk{grid-template-columns:1fr}}
.tb{display:flex;gap:8px;flex-wrap:wrap;margin:30px 0 18px}.tb button{padding:9px 20px;border-radius:99px;border:1px solid var(--line);background:rgb(var(--t-fg) / 0.031);color:var(--mute);font:inherit;cursor:pointer}.tb button.on{background:#fff;color:#000}
.gr{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}.gc{border:1px solid var(--line);border-radius:18px;overflow:hidden;background:rgb(var(--t-fg) / 0.02);transition:.25s}.gc:hover{border-color:var(--c);transform:translateY(-4px)}.gc.h{display:none}
.gc img{width:100%;aspect-ratio:16/9;object-fit:cover}.gc .in{padding:14px}.gc b{font-size:19px}.gc small{display:block;color:var(--mute);margin-bottom:12px}
@media(max-width:980px){.gr{grid-template-columns:repeat(3,1fr)}}@media(max-width:720px){.gr{grid-template-columns:1fr 1fr}}@media(max-width:440px){.gr{grid-template-columns:1fr}}
.hiw{position:relative;margin-top:36px}
.hl{display:grid;grid-template-columns:repeat(5,1fr);gap:0;position:relative;counter-reset:s}
.hl:before{content:"";position:absolute;left:10%;right:10%;top:34px;height:2px;background:linear-gradient(90deg,var(--accent),rgb(var(--t-fg) / 0.102));z-index:0}
.hs{position:relative;z-index:1;text-align:center;padding:0 16px}
.hs .ic{width:68px;height:68px;margin:0 auto 18px;border-radius:50%;display:grid;place-items:center;background:var(--t-surf);border:2px solid var(--accent);color:var(--accent);box-shadow:0 0 30px -8px var(--accent);position:relative}
.hs .ic svg{width:28px;height:28px}.hs .ic i{position:absolute;top:-6px;right:-6px;width:24px;height:24px;border-radius:50%;background:var(--accent);color:#1b0a02;font-style:normal;font-size:12px;font-weight:700;display:grid;place-items:center}
.hs h3{font-size:20px;margin-bottom:8px}.hs p{color:var(--mute);line-height:1.55;font-size:15px}
@media(max-width:820px){.hl{grid-template-columns:1fr;gap:26px}.hl:before{left:33px;right:auto;top:20px;bottom:20px;width:2px;height:auto;background:linear-gradient(var(--accent),rgb(var(--t-fg) / 0.102))}.hs{display:grid;grid-template-columns:68px 1fr;gap:18px;text-align:left;padding:0}.hs .ic{margin:0}}
.gh{font-size:12px;letter-spacing:.24em;color:var(--mute);margin:26px 0 12px}
.ll{display:flex;flex-direction:column;gap:10px}.rw{display:grid;grid-template-columns:150px 1fr auto;gap:20px;align-items:center;padding:12px;border:1px solid var(--line);border-radius:18px;background:rgb(var(--t-fg) / 0.02);transition:.2s}.rw:hover{border-color:var(--c);background:rgb(var(--t-fg) / 0.035)}.rw.h{display:none}
.rw img{border-radius:10px;width:150px;aspect-ratio:16/10;object-fit:cover}.rw b{font-size:21px}.rw small{display:block;color:var(--mute);margin-top:2px}
.ll .rw .dlb{flex-direction:row;flex-wrap:nowrap}.rw .dlb .btn{border-color:var(--c);color:var(--c)}.rw .dlb .btn.main{background:var(--c);color:#000}.rw .dlb .btn:hover{background:#fff;color:#000;border-color:#fff}
@media(max-width:640px){.rw{grid-template-columns:96px 1fr}.rw img{width:96px}.rw .dlb{grid-column:1/-1}.rw .dlb .btn{flex:1;justify-content:center}}
.sb{margin-top:44px;border:1px solid var(--accent);border-radius:24px;padding:28px 30px;display:flex;gap:20px;align-items:center;justify-content:space-between;flex-wrap:wrap;background:radial-gradient(80% 140% at 0 0,color-mix(in srgb,var(--accent) 20%,var(--t-surf)),var(--t-surf))}
.sb h3{font-size:clamp(22px,3vw,30px)}.sb p{color:var(--t-soft);margin-top:6px;max-width:560px;line-height:1.55}
.pc{border:1px solid var(--accent);border-radius:28px;padding:30px;background:radial-gradient(90% 70% at 50% 0,color-mix(in srgb,var(--accent) 24%,var(--t-surf)),var(--t-surf));text-align:center;box-shadow:0 50px 120px -50px var(--accent)}
.tg2{display:inline-flex;border:1px solid var(--line);border-radius:99px;padding:4px;margin-bottom:22px;background:var(--t-surf)}.tg2 button{padding:9px 20px;border-radius:99px;border:0;background:none;color:var(--mute);font:inherit;cursor:pointer}.tg2 button.on{background:#fff;color:#000}.tg2 em{font-style:normal;font-size:12px;color:var(--accent);margin-left:4px}.tg2 button.on em{color:#b34100}
.pp{margin:12px 0 4px}.pp b{font-size:clamp(46px,7vw,72px);letter-spacing:-.04em}.pp span{color:var(--mute);margin-left:6px}.pn{color:var(--mute);margin-bottom:22px}
.btn.big{padding:16px 34px;font-size:17px;width:100%;max-width:360px}
.nt{list-style:none;margin:22px auto 0;max-width:360px;text-align:left}.nt li,.ic2 li{display:grid;grid-template-columns:26px 1fr;gap:10px;padding:10px 0;border-top:1px solid var(--line)}.nt svg,.ic2 svg{color:var(--accent);margin-top:2px}
.pc>.k{display:block}.ic2{list-style:none}.ic2 li{padding:14px 0;font-size:18px}
.mid{max-width:560px;margin:0 auto}
.tl{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-top:26px}.tl div{border:1px solid var(--line);border-radius:20px;padding:24px;background:rgb(var(--t-fg) / 0.024)}.tl small{color:var(--accent);letter-spacing:.2em;font-size:12px}.tl h3{font-size:22px;margin:8px 0 6px}.tl p{color:var(--mute);line-height:1.55}.tl .hl3{border-color:var(--accent)}
@media(max-width:760px){.tl{grid-template-columns:1fr}}
.sp2{display:grid;grid-template-columns:1.1fr 1fr;gap:40px;align-items:start}.sp2 .pc{position:sticky;top:90px}@media(max-width:900px){.sp2{grid-template-columns:1fr}.sp2 .pc{position:static}}
.strip{display:flex;gap:12px;overflow:hidden;margin:40px 0}.strip img{height:120px;width:auto;border-radius:12px;border:1px solid var(--line);flex:none}
.pc>.k{display:block}
.two2{display:grid;grid-template-columns:1fr 1fr;gap:18px;max-width:860px;margin:0 auto}.pl3{position:relative;border:1px solid var(--line);border-radius:28px;padding:30px;background:rgb(var(--t-fg) / 0.02);text-align:center}.pl3.best{border-color:var(--accent);background:radial-gradient(90% 70% at 50% 0,color-mix(in srgb,var(--accent) 24%,var(--t-surf)),var(--t-surf));box-shadow:0 50px 120px -50px var(--accent)}
.pl3 .bd{position:absolute;top:-14px;left:50%;transform:translateX(-50%);padding:6px 16px;border-radius:99px;background:var(--accent);color:#1b0a02;font-size:12px;font-weight:700;letter-spacing:.14em;white-space:nowrap}
.pl3 h3{font-size:22px}.pl3 .pp b{font-size:clamp(48px,7vw,70px)}.pl3 .sv{color:var(--accent);min-height:24px}
@media(max-width:760px){.two2{grid-template-columns:1fr}}
.cols{display:grid;grid-template-columns:1fr 1fr;gap:0 40px;max-width:860px;margin:14px auto 0}@media(max-width:700px){.cols{grid-template-columns:1fr}}
.tlv{list-style:none;display:grid;grid-template-columns:repeat(3,1fr);gap:18px;position:relative;margin-top:6px}.tlv:before{content:"";position:absolute;left:6px;right:6px;top:7px;height:2px;background:linear-gradient(90deg,var(--t-mint),var(--accent))}.tlv li{position:relative;padding-top:26px}.tlv .d{position:absolute;left:0;top:0;width:16px;height:16px;border-radius:50%;background:var(--t-surf);border:3px solid var(--t-mint)}.tlv li:first-child .d{border-color:rgb(var(--t-fg) / 0.333)}.tlv li:first-child small{color:var(--mute)}.tlv li.last .d{border-color:var(--accent);background:var(--accent)}.tlv small{display:block;font-size:11px;letter-spacing:.18em;color:var(--accent)}.tlv b{display:block;font-size:16px;margin:4px 0 4px}.tlv p{font-size:13.5px;line-height:1.5;color:var(--mute)}@media(max-width:700px){.tlv{grid-template-columns:1fr;gap:16px}.tlv:before{left:7px;right:auto;top:6px;bottom:6px;width:2px;height:auto;background:linear-gradient(var(--t-mint),var(--accent))}.tlv li{padding:0 0 0 32px}}
.ck{display:grid;grid-template-columns:1.5fr 1fr;gap:30px;align-items:start}
.st{border:1px solid var(--line);border-radius:22px;padding:24px;background:rgb(var(--t-fg) / 0.02);margin-bottom:16px}.st h3{display:flex;gap:12px;align-items:center;font-size:20px;margin-bottom:14px}.st h3 i{font-style:normal;display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:var(--accent);color:#1b0a02;font-size:14px}
.opt2{display:grid;gap:10px}.opt2 label{display:grid;grid-template-columns:24px 1fr auto;gap:14px;align-items:center;border:1px solid var(--line);border-radius:16px;padding:16px;cursor:pointer;background:var(--t-surf)}.opt2 input{accent-color:#ff6f3f;width:20px;height:20px}.opt2 label.on{border-color:var(--accent);box-shadow:0 0 30px -12px var(--accent)}.opt2 b{display:block;font-size:18px}.opt2 small{color:var(--mute)}.opt2 .pr2{font-size:22px;font-weight:700}.opt2 .sv2{color:var(--accent);font-size:12px;display:block;text-align:right}
.sm2{position:sticky;top:90px;border:1px solid var(--accent);border-radius:24px;padding:26px;background:radial-gradient(90% 60% at 50% 0,color-mix(in srgb,var(--accent) 22%,var(--t-surf)),var(--t-surf))}
.sm2 h3{font-size:22px;margin-bottom:12px}.sm2 .rw2{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid var(--line)}.sm2 .rw2 span{color:var(--mute)}.sm2 .tot b{font-size:30px;color:var(--accent)}.sm2 .btn{width:100%;text-align:center;margin-top:18px;padding:15px}.sm2 p.nt2{color:var(--mute);font-size:13px;line-height:1.5;margin-top:12px}
.due{display:flex;align-items:baseline;gap:10px}.due s{color:var(--mute);font-weight:400;font-size:17px;text-decoration:line-through;text-decoration-color:#ff5c5c;text-decoration-thickness:2px}.due em{font-style:normal;font-size:34px;line-height:1;color:var(--t-mint)}.dtl small{display:block;font-size:12.5px;color:var(--mute);margin-top:2px}
@media(max-width:900px){.ck{grid-template-columns:1fr}.sm2{position:static}}.slsec{padding:50px 0 10px}.slh{display:flex;justify-content:space-between;align-items:end;gap:16px;margin-bottom:20px}.slh h2{font-size:clamp(24px,3.4vw,38px);margin-top:8px}.slb{display:flex;gap:8px}.slb button{width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:rgb(var(--t-fg) / 0.039);color:var(--ink);font-size:26px;line-height:1;cursor:pointer;transition:.2s}.slb button:hover{border-color:var(--accent);color:var(--accent)}
.sltr{display:flex;gap:14px;overflow-x:auto;scroll-snap-type:x mandatory;padding:6px max(20px,calc((100vw - 1200px)/2)) 18px;scrollbar-width:none;scroll-padding-left:max(20px,calc((100vw - 1200px)/2))}.sltr::-webkit-scrollbar{display:none}
.sc{flex:0 0 clamp(220px,24vw,290px);scroll-snap-align:start;border:1px solid var(--line);border-radius:20px;overflow:hidden;background:rgb(var(--t-fg) / 0.02);transition:.3s;text-decoration:none;color:inherit}.sc:hover{border-color:var(--accent);transform:translateY(-4px)}.sc img{display:block;width:100%;aspect-ratio:4/3;object-fit:cover}.sc div{padding:14px 16px}.sc b{display:block;font-size:18px}.sc small{color:var(--mute);font-size:14px}
@media(max-width:600px){.slb button{width:38px;height:38px}}
.gh{position:relative;height:calc(100vh - 60px);min-height:560px;overflow:hidden;display:grid;place-items:center;text-align:center;background:#050508}.sgh{height:auto;min-height:0;padding:clamp(70px,11vw,130px) 0}
.greel{position:absolute;left:-10%;width:120%;display:flex;gap:16px;transform:rotate(-6deg);opacity:.5}.gr1{top:4%}.gr2{top:36%}.gr3{top:68%}
.gtr{display:flex;gap:16px;flex:none;animation:ggo 50s linear infinite}.gr2 .gtr{animation-direction:reverse;animation-duration:60s}.greel img{height:170px;width:auto;border-radius:14px;border:1px solid rgb(var(--t-fg) / 0.094)}
@keyframes ggo{to{transform:translateX(-50%)}}
.gh:after{content:"";position:absolute;inset:0;background:radial-gradient(55% 55% at 50% 50%,#050508f2 30%,#050508aa 62%,#05050855)}
.ghc{position:relative;z-index:2;padding:0 20px}.ghc small{letter-spacing:.3em;color:var(--accent);font-size:12px}
.gh h1{font-size:clamp(40px,7.5vw,92px);line-height:.98;letter-spacing:-.045em;margin:16px 0;font-weight:700;color:#f3f3f7}.gh h1 span{color:var(--accent)}
.ghc p{max-width:560px;margin:0 auto;color:var(--t-soft);font-size:clamp(16px,2vw,19px)}
.gcta{display:flex;gap:12px;justify-content:center;margin-top:26px;flex-wrap:wrap}.gbtn{display:inline-block;padding:13px 28px;border-radius:99px;font-weight:600;border:1px solid rgb(var(--t-fg) / 0.267)}.gbtn.gmain{background:var(--accent);color:#1b0a02;border:0}
.gpts{list-style:none;display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:22px}.gpts li{padding:7px 14px;border:1px solid var(--line);border-radius:99px;font-size:13px;color:var(--t-soft);background:rgb(var(--t-surf-rgb) / 0.627)}
@media(max-width:640px){.greel img{height:110px}}
.dlb{display:inline-flex;gap:8px;flex-wrap:wrap}.dlb .btn{display:inline-flex;align-items:center;gap:8px}.dlb .btn:hover{background:#fff;color:#000;border-color:#fff}.dlb .btn.main:hover{background:#fff}.dlb svg{flex:none;fill:currentColor}.dlb.sm{display:flex}.dlb.sm .btn{padding:8px 14px;font-size:13px;flex:1;justify-content:center}.gc .dlb .btn{width:auto;border-color:var(--c);color:var(--c)}.gc .dlb .btn.main{background:var(--c);color:#000}.rw .dlb{flex-direction:column}.rw .dlb .btn{border-color:var(--c);color:var(--c)}.rw .dlb .btn.main{background:var(--c);color:#000}
.ap{padding:clamp(40px,7vw,80px) 0 90px}.ap h1{font-size:clamp(32px,5vw,52px);letter-spacing:-.03em;line-height:1.05;margin:8px 0 10px}.ap .lead{color:var(--mute);max-width:560px}
.fi{width:100%;padding:14px 16px;border-radius:14px;border:1px solid var(--line);background:var(--t-surf);color:var(--ink);font:inherit;font-size:16px;outline:0;transition:.2s}.fi:focus{border-color:var(--accent);box-shadow:0 0 0 3px #ff6f3f22}
.fl{display:block;font-size:13px;color:var(--mute);margin:14px 0 6px}.fr2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.ckg{display:grid;grid-template-columns:1.5fr 1fr;gap:30px;align-items:start;margin-top:30px}
.cd{border:1px solid var(--line);border-radius:22px;padding:24px;background:rgb(var(--t-fg) / 0.02);margin-bottom:16px}.cd h3{display:flex;gap:12px;align-items:center;font-size:20px;margin-bottom:6px}.cd h3 i{font-style:normal;display:grid;place-items:center;width:28px;height:28px;border-radius:50%;background:var(--accent);color:#1b0a02;font-size:14px}
.pl{display:grid;gap:10px;margin-top:12px}.pl label{display:grid;grid-template-columns:22px 1fr auto;gap:14px;align-items:center;border:1px solid var(--line);border-radius:16px;padding:15px 16px;cursor:pointer;background:var(--t-surf)}.pl label.on{border-color:var(--accent);box-shadow:0 0 30px -12px var(--accent)}.pl input{accent-color:#ff6f3f;width:20px;height:20px}.pl b{display:block;font-size:17px}.pl small{color:var(--mute)}.pl .sv{display:inline-block;margin-left:8px;padding:2px 9px;border-radius:99px;background:#ff6f3f22;color:var(--accent);font-size:12px}
.cardbox{position:relative}.cardbox .lock{position:absolute;right:14px;top:50%;transform:translateY(-50%);color:var(--mute);font-size:12px}
.sec{display:flex;gap:8px;align-items:center;color:var(--mute);font-size:13px;margin-top:12px}
.sm3{position:sticky;top:90px;border:1px solid var(--accent);border-radius:24px;padding:26px;background:radial-gradient(90% 60% at 50% 0,color-mix(in srgb,var(--accent) 22%,var(--t-surf)),var(--t-surf))}.sm3 h3{font-size:22px;margin-bottom:6px}
.sm3 .pi{display:flex;gap:14px;align-items:center;padding:14px 0;border-bottom:1px solid var(--line)}.sm3 .pi img{width:74px;height:56px;object-fit:cover;border-radius:10px}.sm3 .pi b{display:block}.sm3 .pi small{color:var(--mute)}
.sm3 .rw3{display:flex;justify-content:space-between;gap:12px;padding:12px 0;border-bottom:1px solid var(--line);color:var(--mute)}.sm3 .rw3 b{color:var(--t-hi)}.sm3 .tot b{font-size:28px;color:var(--accent)}
.sm3 .btn{width:100%;text-align:center;margin-top:18px;padding:15px}.sm3 .nt{color:var(--mute);font-size:13px;line-height:1.5;margin-top:12px}
.ck3{display:flex;gap:10px;align-items:flex-start;margin-top:16px;font-size:13px;color:var(--mute)}.ck3 input{accent-color:#ff6f3f;width:18px;height:18px;margin-top:2px;flex:none}.ck3 a,.lk{color:var(--accent)}
.due{display:flex;align-items:baseline;gap:10px}.due s{color:var(--mute);font-weight:400;font-size:17px;text-decoration:line-through;text-decoration-color:#ff5c5c;text-decoration-thickness:2px}.due em{font-style:normal;font-size:34px;line-height:1;color:var(--t-mint)}.dtl small{display:block;font-size:12.5px;color:var(--mute);margin-top:2px}
.ok{display:none;text-align:center;border:1px solid var(--accent);border-radius:26px;padding:clamp(30px,6vw,56px) 24px;margin-top:30px;background:radial-gradient(90% 60% at 50% 0,color-mix(in srgb,var(--accent) 22%,var(--t-surf)),var(--t-surf))}.ok .tick{width:64px;height:64px;border-radius:50%;background:var(--accent);color:#1b0a02;display:grid;place-items:center;margin:0 auto 18px;font-size:32px}.ok h2{font-size:clamp(26px,4vw,38px)}.ok p{color:var(--mute);max-width:480px;margin:10px auto 22px}.ok .btn{margin:4px}
.lg{max-width:460px;margin:0 auto}.lg .cd{padding:28px 26px;margin-top:24px}.tabs2{display:grid;grid-template-columns:1fr 1fr;gap:6px;padding:5px;border:1px solid var(--line);border-radius:99px;background:var(--t-surf)}.tabs2 button{padding:11px;border-radius:99px;border:0;background:none;color:var(--mute);font:inherit;font-weight:600;cursor:pointer}.tabs2 button.on{background:var(--accent);color:#1b0a02}
.pw{position:relative}.pw button{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:0;color:var(--mute);cursor:pointer;font-size:13px}
.frm{display:none}.frm.on{display:block}.lg .btn{width:100%;margin-top:18px;padding:15px;text-align:center}.lg .row{display:flex;justify-content:space-between;font-size:14px;margin-top:12px;color:var(--mute)}
.gg{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;margin-top:18px;padding:13px;border-radius:99px;border:1px solid rgb(var(--t-fg) / 0.2);background:#fff;color:#1f1f1f;font:inherit;font-weight:600;cursor:pointer;transition:.2s}.gg:hover{background:#f1f1f1}.or2{display:flex;align-items:center;gap:12px;color:var(--mute);font-size:13px;margin-top:16px}.or2:before,.or2:after{content:"";flex:1;height:1px;background:var(--line)}
.er{color:#ff8a8a;font-size:13px;margin-top:10px;min-height:18px}.perk{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-top:22px}.perk span{padding:6px 13px;border:1px solid var(--line);border-radius:99px;font-size:12.5px;color:var(--t-soft)}
@media(max-width:900px){.ckg{grid-template-columns:1fr}.sm3{position:static}}@media(max-width:520px){.fr2{grid-template-columns:1fr}}

.vh{text-align:center}.vh h1{font-size:clamp(30px,4.6vw,46px)}
/* B split */.sp2,.rl{padding:0}.sp2{display:grid;grid-template-columns:1.05fr 1fr;min-height:calc(100vh - 60px)}.sp2 .L{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:flex-end;padding:clamp(28px,5vw,60px);background:#050508}.sp2 .L .mos{position:absolute;inset:0;display:grid;grid-template-columns:1fr 1fr;gap:12px;padding:12px;opacity:.55;transform:rotate(-4deg) scale(1.25)}.sp2 .L .mos img{width:100%;height:100%;object-fit:cover;border-radius:16px;border:1px solid rgb(var(--t-fg) / 0.094)}.sp2 .L:after{content:"";position:absolute;inset:0;background:linear-gradient(transparent 25%,#050508 92%)}.sp2 .L>*{position:relative;z-index:2}.sp2 .L h2{font-size:clamp(30px,4.2vw,52px);line-height:1.02;letter-spacing:-.035em}.sp2 .L h2 span{color:var(--accent)}.sp2 .L p{color:var(--t-soft);margin-top:12px;max-width:440px}
.sp2 .R{display:flex;align-items:center;justify-content:center;padding:clamp(24px,5vw,60px)}.sp2 .R .lg{width:100%}
/* C reels */.rl{position:relative;min-height:calc(100vh - 60px);display:grid;place-items:center;overflow:hidden;background:#050508;padding:30px 0}.rl .greel img{height:150px}.rl:after{content:"";position:absolute;inset:0;background:radial-gradient(60% 60% at 50% 50%,#050508d8 20%,#05050888 70%,#05050844)}.rl .lg{position:relative;z-index:2;width:min(460px,92vw)}.rl .lg .cd{background:rgb(var(--t-surf-rgb) / 0.902);backdrop-filter:blur(14px)}
/* D benefits */.bn2{display:grid;grid-template-columns:1.1fr .9fr;gap:clamp(24px,6vw,80px);align-items:center;min-height:calc(100vh - 60px)}.bn2 h2{font-size:clamp(36px,5.6vw,68px);line-height:1;letter-spacing:-.04em}.bn2 h2 span{color:var(--accent)}.bn2 .lead{margin-top:14px}.bl{list-style:none;margin-top:28px;display:grid;gap:14px}.bl li{display:flex;gap:14px;align-items:flex-start}.bl i{flex:none;width:30px;height:30px;border-radius:50%;background:var(--accent);color:#1b0a02;display:grid;place-items:center;font-style:normal;font-weight:700;font-size:14px}.bl b{display:block;font-size:17px}.bl small{color:var(--mute);font-size:14px}.bn2 .lg{max-width:none}
@media(max-width:860px){.sp2{grid-template-columns:1fr}.sp2 .L{min-height:260px;padding:28px}.sp2 .L .mos{grid-template-columns:1fr 1fr 1fr}.bn2{grid-template-columns:1fr;min-height:0;padding:40px 0}.rl .greel img{height:100px}}
.rst .cd{margin-top:24px}.rst .bk{display:block;text-align:center;margin-top:16px;font-size:14px;color:var(--mute)}.rst .bk a{color:var(--accent)}.stp{display:none}.stp.on{display:block}.mail{width:64px;height:64px;border-radius:50%;background:#ff6f3f22;color:var(--accent);display:grid;place-items:center;margin:0 auto 14px;font-size:28px}.cen{text-align:center}.cen h3{display:block!important}.cen p{color:var(--mute);line-height:1.55}.meter{display:flex;gap:6px;margin-top:10px}.meter i{flex:1;height:5px;border-radius:9px;background:rgb(var(--t-fg) / 0.094);transition:.25s}.meter i.on1{background:#ff5c5c}.meter i.on2{background:#ffb13f}.meter i.on3{background:#8be36f}.mt{font-size:12.5px;color:var(--mute);margin-top:6px}
</style>
<link rel="stylesheet" href="theme.css"><script src="theme.js"></script></head>
<body>
@endverbatim
@include('partials.header', ['active' => ''])
@verbatim
<main><section class="rl rst"><div class="greel gr1"><div class="gtr"><img src="images/stills/bandhan-compressor-still.webp" alt="" loading="lazy"><img src="images/stills/agni-saturator-still.webp" alt="" loading="lazy"><img src="images/stills/madhur-de-esser-still.webp" alt="" loading="lazy"><img src="images/stills/swara-classic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/aakash-stereo-imager-still.webp" alt="" loading="lazy"><img src="images/stills/kavach-limiter-still.webp" alt="" loading="lazy"><img src="images/stills/bandhan-compressor-still.webp" alt="" loading="lazy"><img src="images/stills/agni-saturator-still.webp" alt="" loading="lazy"><img src="images/stills/madhur-de-esser-still.webp" alt="" loading="lazy"><img src="images/stills/swara-classic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/aakash-stereo-imager-still.webp" alt="" loading="lazy"><img src="images/stills/kavach-limiter-still.webp" alt="" loading="lazy"></div></div><div class="greel gr2"><div class="gtr"><img src="images/stills/swara-classic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/aakash-stereo-imager-still.webp" alt="" loading="lazy"><img src="images/stills/kavach-limiter-still.webp" alt="" loading="lazy"><img src="images/stills/tarang-dynamic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/dhaar-master-clipper-still.webp" alt="" loading="lazy"><img src="images/stills/dhanush-multiband-still.webp" alt="" loading="lazy"><img src="images/stills/swara-classic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/aakash-stereo-imager-still.webp" alt="" loading="lazy"><img src="images/stills/kavach-limiter-still.webp" alt="" loading="lazy"><img src="images/stills/tarang-dynamic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/dhaar-master-clipper-still.webp" alt="" loading="lazy"><img src="images/stills/dhanush-multiband-still.webp" alt="" loading="lazy"></div></div><div class="greel gr3"><div class="gtr"><img src="images/stills/tarang-dynamic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/dhaar-master-clipper-still.webp" alt="" loading="lazy"><img src="images/stills/dhanush-multiband-still.webp" alt="" loading="lazy"><img src="images/stills/ojas-vocal-presence-still.webp" alt="" loading="lazy"><img src="images/stills/vjackk-reverb-pro-still.webp" alt="" loading="lazy"><img src="images/stills/vjackk-delay-still.webp" alt="" loading="lazy"><img src="images/stills/tarang-dynamic-eq-still.webp" alt="" loading="lazy"><img src="images/stills/dhaar-master-clipper-still.webp" alt="" loading="lazy"><img src="images/stills/dhanush-multiband-still.webp" alt="" loading="lazy"><img src="images/stills/ojas-vocal-presence-still.webp" alt="" loading="lazy"><img src="images/stills/vjackk-reverb-pro-still.webp" alt="" loading="lazy"><img src="images/stills/vjackk-delay-still.webp" alt="" loading="lazy"></div></div><div class="lg"><div class="vh"><span class="k">MY ACCOUNT</span><h1>Set a new password.</h1><p class="lead" style="margin:0 auto">Choose a strong password you have not used before.</p></div>
<div class="cd"><form class="stp on" id="r1" novalidate><label class="fl" for="np">New password</label><div class="pw"><input class="fi" id="np" type="password" placeholder="At least 8 characters" autocomplete="new-password"><button type="button" data-sh="np">Show</button></div><div class="meter" id="mt"><i></i><i></i><i></i></div><div class="mt" id="mtt">Use 8 or more characters with letters and numbers.</div>
<label class="fl" for="cp">Confirm password</label><div class="pw"><input class="fi" id="cp" type="password" placeholder="Repeat password" autocomplete="new-password"><button type="button" data-sh="cp">Show</button></div><div class="er" id="rer"></div><button class="btn main" type="submit">Reset password</button><span class="bk"><a href="/login">&larr; Back to log in</a></span></form>
<div class="stp cen" id="r2"><div class="mail">&#10003;</div><h3 style="font-size:22px;margin-bottom:8px">Password updated</h3><p>Your password has been changed. You can log in with it now.</p><a class="btn main" href="/login" style="display:block;margin-top:18px;padding:14px">Log in</a></div></div></div></section></main>
@endverbatim
@include('partials.footer')
@verbatim
<script>
(function(){[].forEach.call(document.querySelectorAll('[data-sh]'),function(b){b.onclick=function(){var i=document.getElementById(b.dataset.sh),s=i.type==='password';i.type=s?'text':'password';b.textContent=s?'Hide':'Show'}});
var np=document.getElementById('np');np.oninput=function(){var v=np.value,sc=0;if(v.length>=8)sc++;if(/[a-z]/i.test(v)&&/\d/.test(v))sc++;if(v.length>=12||/[^a-z0-9]/i.test(v))sc++;[].forEach.call(document.querySelectorAll('#mt i'),function(i,k){i.className=k<sc?'on'+sc:''});document.getElementById('mtt').textContent=v?['Too weak','Weak','Good','Strong'][sc]:'Use 8 or more characters with letters and numbers.'};
document.getElementById('r1').onsubmit=function(e){e.preventDefault();var m=document.getElementById('rer');if(np.value.length<8){m.textContent='Password must be at least 8 characters.';return}if(np.value!==document.getElementById('cp').value){m.textContent='The two passwords do not match.';return}
var q=new URLSearchParams(location.search);m.textContent='';JV.api('/auth/reset',{token:q.get('token')||'',email:q.get('email')||'',password:np.value,password_confirmation:document.getElementById('cp').value}).then(function(r){if(!r.ok){m.textContent=r.msg;return}document.getElementById('r1').classList.remove('on');document.getElementById('r2').classList.add('on')})}})();
var mb=document.getElementById('menu'),mn=document.getElementById('mnav');mb.onclick=function(){var o=mn.classList.toggle('open');mb.setAttribute('aria-expanded',o)};
</script>
<script src="auth.js"></script>@endverbatim
@include('partials.site-config')
@verbatim
</body>
</html>

@endverbatim

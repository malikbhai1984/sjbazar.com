<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<style>
:root{--b:{{ $b }}}
body{font-family:'Plus Jakarta Sans',system-ui,sans-serif;background:#f2f4f5;min-height:100vh;display:flex;flex-direction:column}
main{width:100%;flex:1}
header{position:sticky;top:0;z-index:20;box-shadow:0 2px 8px rgba(0,30,40,.08)}
main input:not([type=checkbox]):not([type=radio]),main select,main textarea{border:1px solid #c5ced3;border-radius:8px;padding:11px 14px;background:#fff;max-width:100%}
main input:focus,main select:focus,main textarea:focus{outline:3px solid var(--b);outline-offset:1px}
main textarea{min-height:130px}
main input[type=file]{width:100%;border-style:dashed;border-width:2px;padding:20px;background:#f7f9fa}
main form button{border-radius:8px;font-weight:700;min-height:42px}
main form[enctype]{max-width:760px;border:0;border-radius:16px;padding:clamp(16px,4vw,36px);box-shadow:0 8px 30px rgba(0,30,40,.08)}
main form[enctype] h1{border-bottom:3px solid var(--b);padding-bottom:12px}
.ad-detail{border:0;border-radius:16px;padding:clamp(16px,3vw,28px);box-shadow:0 8px 30px rgba(0,30,40,.08)}
.ad-detail .grid img{height:260px;border-radius:12px}
footer{border-top:4px solid var(--b)!important}
.side-bg{display:none;position:fixed;inset:0;background:rgba(0,20,30,.5);z-index:40}
.side{position:fixed;top:0;bottom:0;left:0;width:min(300px,85vw);background:#fff;z-index:50;overflow-y:auto;visibility:hidden;transform:translateX(-100%);transition:.2s}
.side-open .side-bg{display:block}
.side-open .side{visibility:visible;transform:none}
.side-top{display:flex;justify-content:space-between;align-items:center;background:var(--b);color:#fff;padding:16px 20px;font-size:18px}
.side-top button{font-size:28px;line-height:1}
.side summary,.side-one{display:block;cursor:pointer;padding:13px 20px;font-weight:700;border-bottom:1px solid #edf0f2}
.side details a{display:block;padding:9px 32px;font-size:14px}
.side a:hover,.side summary:hover{background:#f2f4f5}
</style>
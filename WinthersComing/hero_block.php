<!-- ===== Front-page hero: the cosmic web with my name on top =====
     Included by header.php on the front page only (index.php sets $front_page_hero = true). -->
<style>
.hw-hero{position:relative;overflow:hidden;background:#050a12;color:#fff;height:clamp(420px,38vw,560px);margin:0;width:100%;flex-shrink:0;isolation:isolate;}
.hw-hero-map{position:absolute;top:0;right:0;height:100%;width:72%;object-fit:cover;object-position:62% 50%;opacity:.95;z-index:0;
  -webkit-mask-image:linear-gradient(90deg,transparent 0%,#000 30%,#000 100%);mask-image:linear-gradient(90deg,transparent 0%,#000 30%,#000 100%);
  animation:hwHeroDrift 60s ease-in-out infinite alternate;transform-origin:62% 50%;}
@keyframes hwHeroDrift{from{transform:scale(1)}to{transform:scale(1.06)}}
.hw-hero::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;
  background:linear-gradient(90deg,rgba(5,10,18,.97) 0%,rgba(5,10,18,.85) 30%,rgba(5,10,18,.2) 58%,rgba(5,10,18,0) 75%),
             linear-gradient(0deg,rgba(5,10,18,.6) 0%,rgba(5,10,18,0) 40%);}
.hw-hero-text{position:absolute;z-index:3;left:max(24px,calc((100% - 1140px)/2 + 15px));top:50%;transform:translateY(-52%);max-width:min(560px,46%);}
.hw-hero-who{display:flex;align-items:center;gap:14px;margin-bottom:16px;}
.hw-hero-who img{width:64px;height:64px;border-radius:50%;border:2px solid rgba(255,255,255,.7);background:#fff;object-fit:cover;flex-shrink:0;}
.hw-hero-kicker{font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:#5eead4;line-height:1.5;}
.hw-hero h1{font-size:clamp(38px,5vw,66px);line-height:1.02;margin:0 0 14px;font-weight:700;color:#fff;letter-spacing:-.01em;}
.hw-hero p{font-size:clamp(15px,1.35vw,18px);line-height:1.5;color:rgba(255,255,255,.86);margin:0 0 22px;}
.hw-hero-btns{display:flex;gap:10px;flex-wrap:wrap;}
.hw-hero-btns a{display:inline-block;padding:9px 18px;border-radius:999px;font-size:15px;font-weight:600;text-decoration:none;transition:transform .15s,background .15s;}
.hw-hero-btns a:hover{transform:translateY(-1px);text-decoration:none;}
.hw-hero-btns .primary{background:#0d9488;color:#fff;}
.hw-hero-btns .primary:hover{background:#14b8a6;color:#fff;}
.hw-hero-btns .ghost{border:1px solid rgba(255,255,255,.45);color:#fff;}
.hw-hero-btns .ghost:hover{background:rgba(255,255,255,.1);color:#fff;}
.hw-hero-credit{position:absolute;right:12px;bottom:8px;z-index:3;font-size:11px;color:rgba(255,255,255,.55);}
@media (max-width:991px){.hw-hero-text{max-width:min(560px,58%);}}
@media (max-width:760px){
  .hw-hero{height:auto;min-height:560px;}
  .hw-hero-map{width:100%;height:62%;object-position:60% 50%;}
  .hw-hero::after{background:linear-gradient(0deg,rgba(5,10,18,1) 0%,rgba(5,10,18,.92) 45%,rgba(5,10,18,.1) 100%);}
  .hw-hero-text{top:auto;bottom:40px;transform:none;max-width:none;right:24px;}
  .hw-hero-who img{width:52px;height:52px;}
  .hw-hero-kicker{font-size:11.5px;}
  .hw-hero-credit{left:12px;right:12px;text-align:right;}
}
@media (prefers-reduced-motion:reduce){.hw-hero-map{animation:none;}}
</style>
<section class="hw-hero" aria-label="Hans A. Winther, theoretical cosmologist">
  <img class="hw-hero-map" src="images/cosmic-web-banner.jpg" width="1600" height="800" alt="">
  <div class="hw-hero-text">
    <div class="hw-hero-who">
      <img src="images/winther2.png" alt="Hans A. Winther" width="64" height="64">
      <div class="hw-hero-kicker">Associate professor &middot; Institute of Theoretical Astrophysics &middot; University of Oslo</div>
    </div>
    <h1>Hans A. Winther</h1>
    <p>Theoretical cosmologist working on large-scale structure formation: how the cosmic web grows, how to simulate it, and what it can tell us about gravity, dark matter and dark energy.</p>
    <div class="hw-hero-btns">
      <a class="primary" href="https://arxiv.org/search/?searchtype=author&amp;query=Winther%2C+H+A">Papers on arXiv</a>
      <a class="ghost" href="https://github.com/HAWinther">Code on GitHub</a>
      <a class="ghost" href="mailto:h.a.winther@astro.uio.no">Email</a>
    </div>
  </div>
  <div class="hw-hero-credit">Illustration of the cosmic web (AI-generated, not a simulation)</div>
</section>

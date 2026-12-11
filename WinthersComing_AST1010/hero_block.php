<!-- ===== Front-page hero: the Milky Way over the mountains =====
     Included by header.php on the front page only (index.php sets $front_page_hero = true).
     It has the class ast-front, so the quiz script hides it while a quiz, the formulas or the leaderboard is shown. -->
<style>
.ast-hero{position:relative;overflow:hidden;background:#060912;color:#fff;height:clamp(420px,38vw,560px);margin:0;width:100%;flex-shrink:0;isolation:isolate;}
.ast-hero-img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:50% 40%;z-index:0;
  animation:astHeroDrift 60s ease-in-out infinite alternate;transform-origin:60% 40%;}
@keyframes astHeroDrift{from{transform:scale(1)}to{transform:scale(1.06)}}
.ast-hero::after{content:"";position:absolute;inset:0;z-index:1;pointer-events:none;
  background:linear-gradient(90deg,rgba(6,9,18,.94) 0%,rgba(6,9,18,.78) 32%,rgba(6,9,18,.15) 62%,rgba(6,9,18,0) 80%),
             linear-gradient(0deg,rgba(6,9,18,.55) 0%,rgba(6,9,18,0) 40%);}
.ast-hero-text{position:absolute;z-index:3;left:max(24px,calc((100% - 1140px)/2 + 15px));top:50%;transform:translateY(-52%);max-width:min(560px,48%);}
.ast-hero-kicker{font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:#c4b5fd;margin-bottom:10px;}
.ast-hero h1{font-size:clamp(38px,5vw,66px);line-height:1.02;margin:0 0 14px;font-weight:700;color:#fff;letter-spacing:-.01em;}
.ast-hero p{font-size:clamp(15px,1.35vw,18px);line-height:1.5;color:rgba(255,255,255,.88);margin:0 0 22px;}
.ast-hero-btns{display:flex;gap:10px;flex-wrap:wrap;}
.ast-hero-btns a{display:inline-block;padding:9px 18px;border-radius:999px;font-size:15px;font-weight:600;text-decoration:none;transition:transform .15s,background .15s;}
.ast-hero-btns a:hover{transform:translateY(-1px);text-decoration:none;}
.ast-hero-btns .primary{background:#7c3aed;color:#fff;}
.ast-hero-btns .primary:hover{background:#8b5cf6;color:#fff;}
.ast-hero-btns .ghost{border:1px solid rgba(255,255,255,.5);color:#fff;}
.ast-hero-btns .ghost:hover{background:rgba(255,255,255,.12);color:#fff;}
@media (max-width:991px){.ast-hero-text{max-width:min(560px,60%);}}
@media (max-width:760px){
  .ast-hero{height:auto;min-height:540px;}
  .ast-hero-img{height:65%;object-position:62% 50%;}
  .ast-hero::after{background:linear-gradient(0deg,rgba(6,9,18,1) 0%,rgba(6,9,18,.92) 45%,rgba(6,9,18,.05) 100%);}
  .ast-hero-text{top:auto;bottom:36px;transform:none;max-width:none;right:24px;}
  .ast-hero-kicker{font-size:11.5px;}
}
@media (prefers-reduced-motion:reduce){.ast-hero-img{animation:none;}}
</style>
<section class="ast-hero ast-front" aria-label="AST1010 Astronomi">
  <img class="ast-hero-img" src="images/hero_milkyway.jpg" width="1600" height="1000" alt="">
  <div class="ast-hero-text">
    <div class="ast-hero-kicker">AST1010 &middot; Universitetet i Oslo</div>
    <h1>Astronomi &ndash; en kosmisk reise</h1>
    <p>Eksamenstrening, formelsamling og topplister for introduksjonskurset i astronomi. Test deg selv på spørsmål fra alle de 17 kapitlene i boka, i samme format som eksamen.</p>
    <div class="ast-hero-btns">
      <a class="primary" href="#velg" onclick="return astGoToQuiz();">Start eksamenstrening</a>
      <a class="ghost" href="index.php#formler">Formelsamling</a>
      <a class="ghost" href="index.php#topplista">Topplista</a>
    </div>
  </div>
</section>

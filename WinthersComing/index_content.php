<!-- ===== Front page: three cards and an About card (replaces the table of contents and the long Teaching,
     My Codes and Poker Tools sections; those moved verbatim to projects.php and the menu links to them) ===== -->
<style>
.fp-section{padding:44px 0 8px;}
/* the text column is max 920px; let the front page use the full container width (Bootstrap 3 container sizes) */
@media (min-width:768px){.fp-wide{width:720px;}}
@media (min-width:992px){.fp-wide{width:940px;}}
@media (min-width:1200px){.fp-wide{width:1140px;}}
.body-text-markup p.fp-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#0d9488;font-weight:600;margin:0 0 6px;}
.fp-section h2.fp-title{font-size:clamp(26px,2.6vw,36px);line-height:1.15;font-weight:700;margin:0 0 12px;color:#0f172a;letter-spacing:-.01em;}
.body-text-markup p.fp-intro{max-width:760px;color:#475569;font-size:17px;margin:0 0 30px;}
.fp-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.fp-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s;}
@media (hover:hover){.fp-card:hover{box-shadow:0 10px 30px rgba(15,23,42,.10);transform:translateY(-2px);}}
.fp-art{display:block !important;aspect-ratio:16/10;background:#050a12 center/cover no-repeat;}
.fp-copy{padding:22px 24px 22px;display:flex;flex-direction:column;flex:1;}
.body-text-markup .fp-copy p.fp-tag{font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;color:#64748b;font-weight:600;margin:0 0 4px;}
.fp-copy h3{margin:0 0 8px;font-size:22px;font-weight:700;}
.fp-copy h3 a{color:#0f172a;display:inline !important;}
.fp-copy h3 a:hover{color:#0d9488;text-decoration:none;}
.body-text-markup .fp-copy p{color:#475569;font-size:15px;line-height:1.6;margin:0 0 14px;}
.body-text-markup .fp-copy p.fp-also{font-size:14px;color:#64748b;margin:0 0 18px;}
.fp-copy p.fp-also a{display:inline !important;}
.fp-links{display:flex;gap:8px;flex-wrap:wrap;margin-top:auto;}
.fp-links a{display:inline-block !important;padding:6px 14px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;border:1px solid #cbd5e1;color:#0f172a !important;transition:background .15s,border-color .15s;}
.fp-links a:hover{background:#f0fdfa;border-color:#0d9488;text-decoration:none;}
.fp-links a.primary{background:#0f172a;border-color:#0f172a;color:#fff !important;}
.fp-links a.primary:hover{background:#1e293b;}
.body-text-markup p.fp-caption{font-size:13px;color:#64748b;margin:18px 0 0;}

/* about card and buttons */
.fp-about-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;margin:40px 0 10px;padding:30px 40px 12px;}
.fp-about-card h2{font-size:26px;font-weight:700;margin:0 0 14px;color:#0f172a;}
.fp-about-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin:22px 0 8px;}
.fp-about-btns a{display:inline-flex !important;align-items:center;gap:8px;padding:10px 22px;border-radius:999px;font-weight:600;font-size:15px;text-decoration:none;transition:background .15s,transform .15s;}
.fp-about-btns a:hover{transform:translateY(-1px);text-decoration:none;}
.fp-about-btns .primary{background:#0f172a;color:#fff !important;}
.fp-about-btns .primary:hover{background:#1e293b;}
.fp-about-btns .ghost{border:1px solid #cbd5e1;color:#0f172a !important;}
.fp-about-btns .ghost:hover{background:#f1f5f9;}
.fp-about-btns img{width:20px;height:20px;filter:invert(1);}

@media (max-width:991px){.fp-cards{grid-template-columns:1fr 1fr;}}
@media (max-width:640px){
  .fp-cards{grid-template-columns:1fr;}
  .fp-art{aspect-ratio:1.8/1;}
  .fp-section{padding-top:28px;}
  .fp-about-card{padding:22px 20px 8px;margin-top:30px;}
  .fp-about-btns a{padding:9px 18px;font-size:14px;}
}
</style>

<section class="fp-section fp-wide">
  <p class="fp-kicker">What you will find here</p>
  <h2 class="fp-title">Cosmology, code and a bit of poker</h2>
  <p class="fp-intro">A course where you write your own CMB code, a library for simulating and analysing the cosmic web, and some game-theory tools I built for fun along the way.</p>

  <div class="fp-cards">
    <article class="fp-card">
      <a class="fp-art" href="https://cmb.wintherscoming.no/" style="background-image:url(images/cmb-course-header.jpg);background-position:30% 50%" aria-label="Cosmology II course site"></a>
      <div class="fp-copy">
        <p class="fp-tag">Teaching</p>
        <h3><a href="https://cmb.wintherscoming.no/">Cosmology II</a></h3>
        <p>Master and PhD course on the CMB and large-scale structure, with lecture notes, problem sets and videos of every lecture. In the project you write your own Einstein&ndash;Boltzmann solver and fit it to real data.</p>
        <p class="fp-also">Also: <a href="https://www.uio.no/studier/emner/matnat/astro/AST1010/index.html">AST1010</a>.</p>
        <div class="fp-links">
          <a class="primary" href="https://cmb.wintherscoming.no/">Course site</a>
          <a href="https://cmb.wintherscoming.no/calc.php">CMB calculator</a>
          <a href="https://cmb.wintherscoming.no/cl_explorer.php">Explore the CMB</a>
        </div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="https://fml.wintherscoming.no/" style="background-image:url(images/fml-cosmic-web.jpg)" aria-label="FML library site"></a>
      <div class="fp-copy">
        <p class="fp-tag">Codes</p>
        <h3><a href="https://fml.wintherscoming.no/">FML</a></h3>
        <p>A C++17 library for large-scale-structure cosmology: parallel grids and particles, simulations, an Einstein&ndash;Boltzmann solver, halo and void finders, clustering statistics and inference, for &Lambda;CDM and any model you add.</p>
        <p class="fp-also">Also: <a href="https://github.com/HAWinther/MG-PICOLA-PUBLIC">MG-PICOLA</a>, <a href="projects.php#isis">ISIS</a> and <a href="projects.php#scalar">SCALAR</a>.</p>
        <div class="fp-links">
          <a class="primary" href="https://fml.wintherscoming.no/">FML site</a>
          <a href="https://github.com/HAWinther/FML">GitHub</a>
        </div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="https://poker.wintherscoming.no/" style="background-image:url(images/poker-tools.png);background-position:center 8%" aria-label="Poker tools website"></a>
      <div class="fp-copy">
        <p class="fp-tag">Poker tools</p>
        <h3><a href="https://poker.wintherscoming.no/">Calculators and trainers</a></h3>
        <p>Browser equity and ICM calculators, range tools, and Razz and Taiwanese practice. The Taiwanese trainer includes natural cards and two jokers, with estimated EVs for all 105 arrangements.</p>
        <p class="fp-also">Open-source engines: <a href="https://github.com/HAWinther/PokerLibrary">PokerLibrary</a> and <a href="https://github.com/HAWinther/PokerCFR">PokerCFR</a>.</p>
        <div class="fp-links">
          <a class="primary" href="https://poker.wintherscoming.no/">Poker tools</a>
          <a href="https://poker.wintherscoming.no/taiwanese.php">Taiwanese trainer</a>
        </div>
      </div>
    </article>
  </div>
  <p class="fp-caption">More on each of them, and the older codes, on the <a href="projects.php" style="display:inline">teaching, codes and poker page</a>.</p>
</section>

<section class="fp-about-card fp-wide" id="about">
  <h2>About me</h2>
  <p>
  I'm currently an associate professor at the Institute of Theoretical Astrophysics at the <a href="https://www.mn.uio.no/astro/personer/vit/hansw/" style="display:inline">University of Oslo</a>. I took my <a href="files/master_thesis_winther.pdf" style="display:inline">master (2010)</a> and my <a href="files/phd_thesis_winther.pdf" style="display:inline">PhD (2013)</a> at the University of Oslo and I had a postdoc at the University of Oxford and at the Universty of Portsmouth before going back home.
  </p>
</section>

<div class="fp-about-btns fp-wide">
  <a class="primary" href="https://arxiv.org/search/?searchtype=author&amp;query=Winther%2C+H+A">Papers on arXiv</a>
  <a class="ghost" href="https://inspirehep.net/authors/1288239?ui-citation-summary=true">INSPIRE-HEP</a>
  <a class="ghost" href="https://scholar.google.com/citations?user=oDCHqpAAAAAJ&amp;hl=no">Google Scholar</a>
  <a class="ghost" href="https://github.com/HAWinther">GitHub</a>
  <a class="ghost" href="https://math.stackexchange.com/users/147873/winther?tab=answers&amp;sort=votes">MSE answers</a>
  <a class="ghost" href="feedback.php">Feedback / ask a question</a>
</div>

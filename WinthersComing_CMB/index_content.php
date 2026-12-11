<!-- ===== Front page: three cards (replaces the old table of contents and Figures 1-2) ===== -->
<style>
.fp-section{padding:44px 0 8px;}
/* the text column is max 920px; let the cards use the full container width (Bootstrap 3 container sizes) */
@media (min-width:768px){.fp-section{width:720px;}}
@media (min-width:992px){.fp-section{width:940px;}}
@media (min-width:1200px){.fp-section{width:1140px;}}
.body-text-markup p.fp-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#2563eb;font-weight:600;margin:0 0 6px;}
.fp-section h2.fp-title{font-size:clamp(26px,2.6vw,36px);line-height:1.15;font-weight:700;margin:0 0 12px;color:#0f172a;letter-spacing:-.01em;}
.body-text-markup p.fp-intro{max-width:760px;color:#475569;font-size:17px;margin:0 0 30px;}
.fp-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;}
.fp-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;display:flex;flex-direction:column;transition:box-shadow .2s,transform .2s;}
@media (hover:hover){.fp-card:hover{box-shadow:0 10px 30px rgba(15,23,42,.10);transform:translateY(-2px);}}
.fp-art{aspect-ratio:1/1;background:#031021 center/cover no-repeat;position:relative;}
.fp-art span{position:absolute;left:16px;bottom:14px;font-size:11px;letter-spacing:.16em;text-transform:uppercase;color:#fff;background:rgba(3,16,33,.65);padding:3px 9px;border-radius:999px;}
.fp-copy{padding:22px 24px 24px;display:flex;flex-direction:column;flex:1;}
.fp-copy h3{margin:0 0 8px;font-size:22px;font-weight:700;color:#0f172a;}
.body-text-markup .fp-copy p{color:#475569;font-size:15px;line-height:1.6;margin:0 0 18px;}
.fp-plot{width:100%;height:auto;display:block;border:1px solid #f1f5f9;border-radius:6px;margin-top:auto;}
.fp-links{margin-top:16px;font-size:14px;font-weight:600;display:flex;flex-wrap:wrap;gap:6px 18px;}
.fp-links a{color:#2563eb;white-space:nowrap;}
.body-text-markup p.fp-caption{font-size:13px;color:#64748b;margin:18px 0 0;}
.fp-about{max-width:none;}
.fp-github{display:flex;align-items:center;gap:10px;justify-content:center;margin:26px 0 6px;font-weight:600;}
.fp-github img{width:28px;height:28px;}
@media (max-width:991px){.fp-cards{grid-template-columns:1fr 1fr;}}
@media (max-width:640px){.fp-cards{grid-template-columns:1fr;}.fp-art{aspect-ratio:1.8/1;}.fp-section{padding-top:28px;}}
</style>

<section class="fp-section">
  <p class="fp-kicker">What you will build</p>
  <h2 class="fp-title">From the early Universe to your own predictions</h2>
  <p class="fp-intro">Learn the theory, build the physical intuition, and write an Einstein&ndash;Boltzmann solver that turns a cosmological model into the observables below. Then fit it to real data and measure what the Universe is made of.</p>

  <div class="fp-cards">
    <article class="fp-card">
      <div class="fp-art" style="background-image:url(images/card_expansion.jpg)" role="img" aria-label="Illustration of the expansion of the Universe"><span>Milestone I</span></div>
      <div class="fp-copy">
        <h3>The expanding Universe</h3>
        <p>Solve for the expansion history, compute distances to supernovae and BAO, and use them to measure $H_0$, $\Omega_M$ and $\Omega_\Lambda$.</p>
        <img class="fp-plot" src="images/backgroundplot_supernova_bao.png" alt="Luminosity and angular diameter distances from the course code compared with supernova and BAO data">
        <div class="fp-links"><a href="milestone1.php">Background cosmology &rarr;</a></div>
      </div>
    </article>

    <article class="fp-card">
      <div class="fp-art" style="background-image:url(images/card_cmb.jpg)" role="img" aria-label="Illustration of the CMB temperature fluctuations on the sky"><span>Milestones II &amp; IV</span></div>
      <div class="fp-copy">
        <h3>The oldest light</h3>
        <p>Follow photons through recombination and connect the sound waves in the early plasma to the acoustic peaks in the CMB power spectrum.</p>
        <img class="fp-plot" src="images/powerspectrumplot_cell.png" alt="CMB temperature power spectrum from the course code compared with Planck data">
        <div class="fp-links"><a href="milestone2.php">Recombination &rarr;</a><a href="milestone4.php">CMB spectrum &rarr;</a></div>
      </div>
    </article>

    <article class="fp-card">
      <div class="fp-art" style="background-image:url(images/card_web.jpg)" role="img" aria-label="Illustration of the cosmic web of dark matter and galaxies"><span>Milestones III &amp; IV</span></div>
      <div class="fp-copy">
        <h3>The cosmic web</h3>
        <p>Evolve the perturbations in dark matter, baryons, photons and neutrinos, and predict how matter clusters on all scales today.</p>
        <img class="fp-plot" src="images/powerspectrumplot_pofk_z0.0.png" alt="Matter power spectrum from the course code compared with galaxy survey data">
        <div class="fp-links"><a href="milestone3.php">Perturbations &rarr;</a><a href="milestone4.php">Matter spectrum &rarr;</a></div>
      </div>
    </article>
  </div>
  <p class="fp-caption">The plots are made with the course code and compared with real data. The illustrations above them are artistic, not data.</p>
</section>

<style>
.fp-about-card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden;margin:36px 0 10px;}
.fp-about-main{padding:32px 40px 22px;}
.fp-about-main h2{font-size:26px;font-weight:700;margin:0 0 14px;color:#0f172a;}
@media (min-width:768px){.fp-about-card,.fp-about-btns{width:720px;}}
@media (min-width:992px){.fp-about-card,.fp-about-btns{width:940px;}}
@media (min-width:1200px){.fp-about-card,.fp-about-btns{width:1140px;}}
@media (max-width:860px){.fp-about-main{padding:24px 20px 12px;}}
.fp-about-btns{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin:22px 0 8px;}
.fp-about-btns a{display:inline-flex !important;align-items:center;gap:8px;padding:10px 22px;border-radius:999px;font-weight:600;font-size:15px;text-decoration:none;transition:background .15s,transform .15s;}
.fp-about-btns a:hover{transform:translateY(-1px);text-decoration:none;}
.fp-about-btns .primary{background:#0f172a;color:#fff !important;}
.fp-about-btns .primary:hover{background:#1e293b;}
.fp-about-btns .ghost{border:1px solid #cbd5e1;color:#0f172a !important;}
.fp-about-btns .ghost:hover{background:#f1f5f9;}
.fp-about-btns img{width:20px;height:20px;filter:invert(1);}
</style>

<section class="fp-about-card" id="about">
  <div class="fp-about-main">
    <h2>About the course</h2>
    <p>In this graduate course you will learn about the large scale structure and the Cosmic Microwave Background (CMB) fluctuations: what is the underlying theory and the different physical effects that leads to observable signatures. We follow <a href="https://www.amazon.com/Modern-Cosmology-Scott-Dodelson/dp/0128159480/ref=sr_1_1?crid=VR7H5LU2TYOG&keywords=dodelson&qid=1676045161&s=books&sprefix=dodelson%2Cstripbooks-intl-ship%2C186&sr=1-1" style="display: inline">Dodelson &amp; Schmidt</a> and <a href="pdfs/baumann.pdf" style="display: inline">Baumann</a>, but provide comprehensive <a href="literature.php" style="display: inline">online lecture notes</a>, <a href="problems.php" style="display: inline">problem-sets</a> and <a href="schedule_2021.php" style="display: inline">videos of all lectures</a> so it's possible to follow it without having the textbook (or attending the lectures if you prefer self-study).</p>
    <p>The aim of the course is not just to teach you the theory, but also how to code up the equations to make your own Einstein-Boltzmann solver that computes predictions that can be compared with actual observations. These things are already coded up for you in great packages like <a href="https://github.com/cmbant/CAMB" style="display: inline">CAMB</a> and <a href="https://github.com/lesgourg/class_public" style="display: inline">CLASS</a> which are flexible, full of features and is more accurate and runs faster than you will be able to do in this project (though its possible to get pretty close). But by doing it yourself you get experience in writing a bigger code and with this in hand you can easily explore the consequence of changing the cosmological parameters or turning on/off some of the physics and see how that affects the result to better understand the physics. We will also go through how to structure a code like this, how to test it and make sure it works correctly and the relevant algorithms you need to know to do it efficiently.</p>
    <p>Along the way you will use your own code as a scientific instrument: in each milestone you fit it to real data (supernovae, baryon acoustic oscillations, galaxy clustering and the Planck CMB spectrum), measure cosmological parameters like $H_0$, $\Omega_M$ and $\sigma_8$, and test an alternative model or piece of physics of your own against $\Lambda$CDM. No previous experience with fitting is needed: we go through the statistics step by step. You will also get experience in writing a proper research article based on the results of the numerical project. All these things - knowing the theory, understanding the physics and to be able to numerically solve for the predictions - are important to know to be a good modern cosmologist.</p>
  </div>
</section>

<div class="fp-about-btns">
  <a class="primary" href="https://github.com/HAWinther/AST5220-Cosmology/"><img src="images/github.png" alt="">Code template on GitHub</a>
  <a class="ghost" href="https://join.slack.com/t/ast5220/shared_invite/zt-4kbkwrf10-JZU0dPgB6CBFzVWxHOebHQ">Ask questions on Slack</a>
</div>

<!-- Tool overview and available code. -->
<style>
.fp-section{padding:44px 0 8px;}
/* the text column is max 920px; let the front page use the full container width (Bootstrap 3 container sizes) */
@media (min-width:768px){.fp-wide{width:720px;}}
@media (min-width:992px){.fp-wide{width:940px;}}
@media (min-width:1200px){.fp-wide{width:1140px;}}
.body-text-markup p.fp-kicker{font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:#0d9488;font-weight:600;margin:0 0 6px;}
.fp-section h2.fp-title{font-size:clamp(26px,2.6vw,36px);line-height:1.15;font-weight:700;margin:0 0 12px;color:#0f172a;letter-spacing:-.01em;}
.body-text-markup p.fp-intro{max-width:760px;color:#475569;font-size:17px;margin:0 0 30px;}
.fp-cards{display:grid;grid-template-columns:repeat(4,1fr);gap:24px;}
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

@media (max-width:1199px){.fp-cards{grid-template-columns:1fr 1fr;}}
@media (max-width:640px){
  .fp-cards{grid-template-columns:1fr;}
  .fp-art{aspect-ratio:1.8/1;}
  .fp-section{padding-top:28px;}
  .fp-about-card{padding:22px 20px 8px;margin-top:30px;}
  .fp-about-btns a{padding:9px 18px;font-size:14px;}
}
.fp-copy .status-badge{margin:0 0 10px;align-self:flex-start;}
.fp-now{display:grid;grid-template-columns:repeat(2,1fr);gap:24px;margin-top:6px;}
.fp-now-item{border:1px solid #e2e8f0;border-radius:12px;padding:20px 22px 8px;background:#fff;}
.fp-now-item h3{margin:0 0 6px;font-size:19px;font-weight:700;}
.fp-now-item h3 a{color:#0f172a;display:inline !important;}
.fp-now-item h3 a:hover{color:#0d9488;text-decoration:none;}
.body-text-markup .fp-now-item p{font-size:15px;color:#475569;line-height:1.6;}
.fp-now-item p a{display:inline !important;}
@media (max-width:991px){.fp-now{grid-template-columns:1fr;}}
</style>

<section class="fp-section fp-wide">
  <p class="fp-kicker">The tools</p>
  <h2 class="fp-title">Every game in the rotation, not just hold'em</h2>
  <p class="fp-intro">Two open-source engines evaluate hands and ranges for mixed games: a JavaScript calculator that runs in your browser, and the C++ PokerLibrary engine for your own programs. Razz and Taiwanese solvers provide strategies and practice tools.</p>

  <div class="fp-cards">
    <article class="fp-card">
      <a class="fp-art" href="equity.php" style="background-image:url(images/card_equity.jpg)" aria-label="Equity calculators"></a>
      <div class="fp-copy">
        <p class="fp-tag">Equity</p>
        <h3><a href="equity.php">Equity calculators</a></h3>
        <span class="status-badge live">Available</span>
        <p>Compare hands and ranges in 21 browser game variants. Calculate showdown equity, tournament ICM, or a final-table call-versus-fold spot.</p>
        <p class="fp-also">Use <a href="calculator.php">JavaScript in your browser</a> or build with the <a href="https://github.com/HAWinther/PokerLibrary">C++ engine</a>.</p>
        <div class="fp-links">
          <a class="primary" href="equity.php">Equity</a>
          <a href="https://github.com/HAWinther/PokerLibrary">Library</a>
        </div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="ranges.php" style="background-image:url(images/card_ranges.jpg)" aria-label="Ranges"></a>
      <div class="fp-copy">
        <p class="fp-tag">Ranges</p>
        <h3><a href="ranges.php">Ranges</a></h3>
        <span class="status-badge live">Available</span>
        <p>Use the Hold'em grid, Omaha filters, Stud/Razz dealt-slot patterns or top-% ranges. Read the separate JavaScript and C++ syntax guides.</p>
        <p class="fp-also">Available now: <a href="https://hawinther.github.io/PokerCFR/third_street.html">razz third-street charts</a>.</p>
        <div class="fp-links">
          <a class="primary" href="ranges.php">Ranges</a>
          <a href="https://hawinther.github.io/PokerCFR/third_street.html">Razz charts</a>
        </div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="solvers.php" style="background-image:url(images/poker-tools.png);background-position:center 8%" aria-label="GTO solvers"></a>
      <div class="fp-copy">
        <p class="fp-tag">Solvers</p>
        <h3><a href="solvers.php">GTO solvers</a></h3>
        <span class="status-badge live">Razz &amp; Taiwanese available</span>
        <p>Practise limit razz against its solved strategy, or arrange seven cards in the Taiwanese poker trainer using an approximate trained strategy for one or two opponents.</p>
        <p class="fp-also">Also: <a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver</a> for specific spots.</p>
        <div class="fp-links">
          <a class="primary" href="https://hawinther.github.io/PokerCFR/trainer.html">Razz trainer</a>
          <a href="taiwanese.php">Taiwanese trainer</a>
          <a href="solvers.php">Solvers</a>
        </div>
      </div>
    </article>

    <article class="fp-card">
      <a class="fp-art" href="games.php" style="background-image:url(images/card_games.jpg)" aria-label="Games"></a>
      <div class="fp-copy">
        <p class="fp-tag">Games</p>
        <h3><a href="games.php">Mixed games</a></h3>
        <span class="status-badge live">Available</span>
        <p>Hold'em, 4–6-card Omaha, double-board pots, Stud Hi-Lo, Razz variants, Razzdugi, draw games and Badugi: see the rules and tool coverage.</p>
        <p class="fp-also">Browse the JavaScript game menu and C++ evaluator coverage.</p>
        <div class="fp-links">
          <a class="primary" href="games.php">Games</a>
        </div>
      </div>
    </article>
  </div>
  <p class="fp-caption">Choose a tool above to explore equity, range notation, solved Razz strategies or Taiwanese practice. Starting-hand strength rankings describe equity against random hands; they are not betting strategies.</p>
</section>

<section class="fp-section fp-wide">
  <p class="fp-kicker">Available now</p>
  <h2 class="fp-title">Code and browser tools</h2>
  <div class="fp-now">
    <div class="fp-now-item">
      <h3><a href="calculator.php">PokerLibrary · JavaScript</a></h3>
      <p>Hand/range equity, tournament ICM and final-table spots on your device. No installation needed. <a href="https://github.com/HAWinther/PokerLibrary/tree/main/javascript">Source: PokerLibrary/javascript</a>.</p>
    </div>
    <div class="fp-now-item">
      <h3><a href="https://github.com/HAWinther/PokerLibrary">PokerLibrary · C++</a></h3>
      <p>A header-only C++20 library: hand evaluation for high, Omaha, A-5 and 2-7 lowball, Badugi and hi/lo games, ranges in shorthand or a general syntax, exact or Monte Carlo equity, and starting-hand rankings for any game.</p>
    </div>
    <div class="fp-now-item">
      <h3><a href="https://github.com/HAWinther/PokerCFR">PokerCFR</a></h3>
      <p>Game-theory solvers on top of the library: CFR+ and Monte Carlo CFR, best responses and subgame solving. Limit razz solved heads-up and three-handed, with a <a href="https://hawinther.github.io/PokerCFR/trainer.html">trainer</a>, a <a href="https://hawinther.github.io/PokerCFR/explorer.html">hand explorer</a> and <a href="https://hawinther.github.io/PokerCFR/third_street.html">third-street charts</a> in the browser. The <a href="taiwanese.php">Taiwanese poker trainer</a> offers two-board arrangement practice with a compressed trained strategy.</p>
    </div>
    <div class="fp-now-item">
      <h3><a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver</a></h3>
      <p>Solves a specific heads-up razz spot exactly from any street, with your own boards, stakes and ranges, then lets you browse the strategy and practise the spot with every decision graded.</p>
    </div>
  </div>
</section>

<div class="fp-about-btns fp-wide">
  <a class="ghost" href="feedback.php">Feedback / ask a question</a>
</div>

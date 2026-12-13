<header class="entry-header text-center"><h1 class="entry-title">Equity tools</h1></header>
<p>Two engines for evaluating poker hands and ranges: a JavaScript calculator you can use here, and the C++ PokerLibrary engine for your own programs. Both cover mixed games; their supported games and range syntax are documented separately.</p>
<div class="tool-overview">
  <section class="tool-card">
    <h2>JavaScript: use it in your browser</h2>
    <p>Compare specific hands, partial hands or ranges for 21 game variants. Explore high/low and double-board equity, simulate draws, or use the ICM and final-table tools. Calculations run on your device.</p>
    <p><a href="calculator.php">Hand equity</a> &middot; <a href="calculator.php?tool=icm">ICM</a> &middot; <a href="calculator.php?tool=final-table">Final-table spot</a></p>
    <p><a href="ranges.php#javascript">Browser range syntax</a> &middot; <a href="games.php#browser-games">Game list</a> &middot; <a href="https://github.com/HAWinther/PokerLibrary/tree/main/javascript">JavaScript source</a></p>
  </section>
  <section class="tool-card">
    <h2>C++: build with PokerLibrary</h2>
    <p>A header-only C++20 engine for hand evaluation, general range generation, exact or Monte Carlo equity, drawing strategies and starting-hand rankings. Choose evaluators and card counts in your own program.</p>
    <p><a href="https://github.com/HAWinther/PokerLibrary">C++ source and usage</a> &middot; <a href="ranges.php#cpp">C++ range syntax</a> &middot; <a href="games.php#cpp-games">Evaluator coverage</a></p>
  </section>
</div>
<script>
// Preserve hand-equity spot links created before calculators had their own website pages.
if (new URLSearchParams(location.hash.slice(1)).has('spot')) {
  const destination = new URL('calculator.php', location.href);
  destination.hash = location.hash;
  location.replace(destination.href);
}
</script>

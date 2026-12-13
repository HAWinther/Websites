<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">GTO solvers</h1>
</header>
<hr/>

<p>
The solvers in <a href="https://github.com/HAWinther/PokerCFR">PokerCFR</a> use counterfactual regret minimisation
(CFR+ and Monte Carlo CFR with pruning and discounting, for any number of players), compute best responses to measure
how exploitable a strategy is, and can re-solve subgames. They are built on
<a href="https://github.com/HAWinther/PokerLibrary">PokerLibrary</a>, so the game is a choice, not a rewrite.
</p>

<p>Browser practice is available for <a href="https://hawinther.github.io/PokerCFR/trainer.html">Razz</a> and <a href="taiwanese.php">Taiwanese poker</a>.</p>

<h2>Razz <span class="status-badge live">Available</span></h2>
<p>
Limit razz is solved heads-up over all streets (a 4-hour solve on a laptop, with sixth and seventh street solved exactly
on the fly for the actual ranges) and three-handed. Browser tools built on the solution, which run without a server:
</p>
<ul>
  <li><a href="https://hawinther.github.io/PokerCFR/trainer.html">Trainer</a>: play random hands against the solver, with every decision graded.</li>
  <li><a href="https://hawinther.github.io/PokerCFR/explorer.html">Hand explorer</a>: follow a hand street by street with both ranges updating.</li>
  <li><a href="https://hawinther.github.io/PokerCFR/third_street.html">Third-street charts</a>: the opening strategy as range grids.</li>
</ul>
<p>
<a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver</a> solves one specific heads-up spot exactly,
from third street or directly from fifth, sixth or seventh street, with your own boards, stakes and ranges, and reports the
exact exploitability of each solution.
</p>
<figure class="science-figure">
  <a href="https://github.com/HAWinther/RazzSpotSolver"><img src="images/poker-tools.png" width="1440" height="1534" loading="lazy" alt="Razz Spot Solver practice table"></a>
  <figcaption>Practise heads-up razz spots against a solved strategy.</figcaption>
</figure>

<h2>Taiwanese poker <span class="status-badge live">Available</span></h2>
<p>
The <a href="taiwanese.php">Taiwanese poker trainer</a> offers natural-card and two-joker variants, using heads-up CFR strategies trained for 16.754 billion and five billion iterations respectively.
Arrange seven cards into a one-card top, two-card middle and four-card bottom before two shared boards are revealed.
The bottom follows Omaha rules: exactly two of its four cards and three board cards.
</p>
<ul>
  <li><a href="taiwanese.php">Play and review</a>: choose your arrangement on the table, then compare its estimated value with a comparison found by searching all 105 arrangements.</li>
  <li>Load the included trained strategy (about 46 MiB for natural cards or 54 MiB for two jokers), or start immediately against random arrangements. The compressed strategy retains up to four groups of equivalent arrangements per hand, preserving suit symmetry and interchangeable jokers, with their frequencies.</li>
  <li>Add up to two opponents. Scores, including scoop bonuses, add pairwise. With all other cards hidden until arrangements are set, a symmetric heads-up equilibrium also applies multiway, so the same strategy is used for both modes. The trained strategy remains approximate; errors in total points can add across opponents.</li>
</ul>
<p>
Top, middle and bottom score 1, 2 and 3 points on each board, with an eight-point bonus for winning all six rows.
The optional two jokers are dealt only to players; both boards use natural cards. A joker becomes the best legal card within the selected five, ignoring cards elsewhere; five of a kind is not allowed. The trainer has no betting or row-order restrictions. Calculations run on your device.
</p>
<p>
The trained strategy is an approximation. Decision feedback uses separate search and fresh holdout deals, with Monte Carlo error bars;
it does not certify that the game is solved. The trainer also shows how much original strategy probability is retained for your hand. See the <a href="taiwanese-validation.php">Stud Flop Draw example comparison and validation results</a>.
</p>

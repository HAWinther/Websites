<header class="entry-header text-center"><h1 class="entry-title">Ranges</h1></header>
<p>A range describes the hands a player can have. The <a href="calculator.php">JavaScript calculator</a> and the <a href="https://github.com/HAWinther/PokerLibrary">C++ engine</a> both evaluate ranges, with different input languages. Use the examples for the tool and game you are working with.</p>
<nav class="tool-links" aria-label="Range documentation"><a href="#javascript">JavaScript ranges</a><a href="#cpp">C++ ranges</a><a href="#percentages">What does top x% mean?</a></nav>

<h2 id="javascript">JavaScript calculator</h2>
<p>Open <a href="calculator.php">Hand equity</a>, select a game, then choose <strong>Range / edit</strong> for a player. Hold'em has a clickable 13&times;13 grid; other supported games use text patterns or percentages. Choose <strong>Cards</strong> for specific or partial hands instead. An <code>X</code> on a card means it has not been selected and will be dealt from the remaining deck.</p>
<p>Range support is available for Hold'em, Omaha, Stud and Razz variants, including Razzdugi. Draw games and standalone Badugi currently use card inputs and draw controls.</p>

<h3>Hold'em</h3>
<div class="table-scroll"><table class="games-table"><thead><tr><th>Input</th><th>Meaning</th></tr></thead><tbody>
<tr><td><code>QQ+, AJs+, KQo</code></td><td>Queens or better, suited ace-jack or better, and offsuit king-queen.</td></tr>
<tr><td><code>AK</code>, <code>AKs</code>, <code>AKo</code></td><td>All ace-king combinations, suited ace-king, or offsuit ace-king.</td></tr>
<tr><td><code>TT-66</code>, <code>A5s-A2s</code>, <code>JTs-76s</code></td><td>A pair interval, a fixed-ace interval, or suited connectors.</td></tr>
<tr><td><code>AsKh</code></td><td>One specific physical combination.</td></tr>
<tr><td><code>AKo:0.5</code>, <code>AKs@25</code></td><td>Half weight on offsuit ace-king, or 25% weight on suited ace-king.</td></tr>
<tr><td><code>10%</code>, <code>*</code></td><td>The top 10% of starting hands, or all hands.</td></tr>
</tbody></table></div>
<p>Separate alternatives with commas or spaces. Overlapping entries take the largest weight, without double counting. For non-pairs, <code>+</code> keeps the higher card fixed: <code>AJs+</code> means AJs, AQs and AKs.</p>

<h3>Omaha: 4, 5 or 6 cards</h3>
<p>Patterns match cards <strong>anywhere in the hand</strong>. A short pattern leaves the other cards unrestricted. The same notation works for High, Hi-Lo and double-board variants.</p>
<div class="table-scroll"><table class="games-table"><thead><tr><th>Input</th><th>Meaning</th></tr></thead><tbody>
<tr><td><code>AA</code></td><td>A hand containing at least two aces.</td></tr>
<tr><td><code>AA:$ds</code></td><td>Aces with the double-suited filter.</td></tr>
<tr><td><code>(AA,KK):$ds</code></td><td>Aces or kings, intersected with the double-suited filter.</td></tr>
<tr><td><code>AxKx</code>, <code>AxKy</code></td><td>An ace and king of the same suit, or different suits.</td></tr>
<tr><td><code>RROO</code></td><td>Two different paired ranks.</td></tr>
<tr><td><code>AsKsQhJh</code></td><td>These four specific cards; extra cards in 5/6-card Omaha remain unrestricted.</td></tr>
<tr><td><code>10%</code>, <code>10%-25%</code></td><td>A top range, or the band between the top 10% and top 25%.</td></tr>
</tbody></table></div>
<p>Commas form a union, <code>:</code> intersects filters, <code>!</code> excludes matching hands, and parentheses group expressions. Suit variables <code>x/y/z/w</code> and rank variables <code>R/O/N</code> require different suits or ranks for different letters.</p>
<p>Filters include <code>$np</code> (no pair), <code>$nt</code> (no trips), <code>$op</code> (one pair), <code>$tp</code> (two pair) and <code>$r</code> (rainbow). <code>$ds</code> means suit counts 2&ndash;2, 2&ndash;2&ndash;1 or 2&ndash;2&ndash;1&ndash;1 for 4/5/6 cards. <code>$ss</code> is supported for 4/5 cards; use <code>$ts</code> for a 2&ndash;2&ndash;2 six-card hand. Weighted pattern notation is not supported.</p>

<h3>Stud, Razz and Razzdugi</h3>
<p>Here patterns follow <strong>dealt-card order</strong>: slots 1&ndash;2 are the first hole cards, slot 3 is the door card, slots 4&ndash;6 are later up-cards, and slot 7 is the final hole card. The calculator shows the hole cards in brackets.</p>
<div class="table-scroll"><table class="games-table"><thead><tr><th>Input</th><th>Meaning</th></tr></thead><tbody>
<tr><td><code>AA*</code></td><td>Aces in the first two slots; any door card.</td></tr>
<tr><td><code>**K</code></td><td>Any first two cards, with a king as the door card.</td></tr>
<tr><td><code>KKK</code></td><td>Three kings in the starting slots; later cards are random.</td></tr>
<tr><td><code>As2h3d</code></td><td>Three specific cards in that order.</td></tr>
<tr><td><code>(8-8-5)</code></td><td>Two cards within the game's 8-or-lower bound and a five; all three ranks must differ.</td></tr>
<tr><td><code>10%</code></td><td>A top three-card starting range, using the selected game's ranking.</td></tr>
</tbody></table></div>
<p>Omitted trailing cards are random. Commas combine pattern alternatives; spaces and <code>|</code> may separate slots or streets. Parentheses require different ranks within their group. Known cards in the card picker stay fixed and intersect the pattern.</p>
<p><strong>Rank bounds depend on the game.</strong> In standard Razz, Razzdugi and Østfold Razz, <code>8-</code> includes A through 8. In Stud High, both Stud Hi-Lo games and 2&ndash;7 Razz, it includes 2 through 8 and excludes aces. For Stud, <code>T+</code> includes T, J, Q, K and A. Østfold patterns refer to the physical cards before the rank shift.</p>
<p>Percentages must stand alone: <code>10%</code> is supported, while mixing percentages and patterns in one expression is not. This is a supported subset of classic/PPT-style syntax; it does not implement the full ProPokerTools language. Stud, Razz and Omaha range matchups use Monte Carlo.</p>

<h3>Blockers and known cards</h3>
<p>Board cards, dead cards and other players' known cards remove conflicting combinations. With Hold'em, a range replaces that player's specific cards. With Omaha and dealt-slot patterns, known cards constrain the range. Use the <strong>Dead cards</strong> controls for exposed or discarded cards; do not append a C++ dead-card suffix to a browser range.</p>

<h2 id="cpp">C++ engine: PokerLibrary</h2>
<p>The C++ library has an unordered general range generator. Comma-separated clauses form a union; a hand matches if some ordering of its cards matches a clause. Add <code>|</code> followed by dead cards to exclude them. Unlike the browser's Stud syntax, this language does not attach a card to a particular dealt slot.</p>
<div class="table-scroll"><table class="games-table"><thead><tr><th>Input</th><th>Meaning in C++</th></tr></thead><tbody>
<tr><td><code>QQ+,AKs,AKo | As Kd</code></td><td>A union of shorthand clauses, excluding the listed dead cards.</td></tr>
<tr><td><code>top25%</code>, <code>top10-25%</code></td><td>A top percentage or percentile band, using a loaded starting-hand ranking.</td></tr>
<tr><td><code>AxKx</code>, <code>AxKy</code></td><td>Suited or offsuit ace-king.</td></tr>
<tr><td><code>AxAyKxKy</code></td><td>Double-suited AAKK in Omaha.</td></tr>
<tr><td><code>{A234}</code>, <code>{**}</code></td><td>Distinct-rank groups; <code>{**}</code> excludes pairs in a two-card hand.</td></tr>
<tr><td><code>[65~T9]</code></td><td>65, 76, 87, 98 and T9: ranks move together.</td></tr>
<tr><td><code>B</code>, <code>M</code>, <code>L</code></td><td>J&ndash;A, 7&ndash;T, or A&ndash;8 card classes.</td></tr>
</tbody></table></div>
<pre><code>STARTINGHANDS::LoadAndRegister("rankings/holdem.csv");
RANGE::GenericRange range;
range.generate_range("top25%|AsKd", 2);</code></pre>
<p>Use two cards for Hold'em, four for 4-card Omaha, and so on. Short patterns leave remaining cards unrestricted. The default C++ percentage boundary includes the whole crossing class; JavaScript uses fractional boundary weights for its stored class orders. See the <a href="https://github.com/HAWinther/PokerLibrary/blob/main/RANGES.md">C++ range reference</a> for the full language and boundary conventions.</p>

<h2 id="percentages">What does top x% mean?</h2>
<p>A percentage selects hands from a starting-hand strength ordering. It is not a position-specific opening or shoving strategy. The two engines can use different rankings and boundary conventions, so identical percentages need not select identical combinations. Percentages are measured before blockers; later cards do not rerank the starting hands.</p>
<p>The browser uses stored equity-based orders for Hold'em and the Stud/Razz families. Omaha has stored orders for 4-card High, 4-card Hi-Lo and 5-card High; 5-card Hi-Lo and both 6-card variants use approximate structural models. Double-board Omaha reuses the same-card-count High ordering. Model-based percentage coverage and hand ordering are approximate.</p>
<p>Omaha orders and models are adapted from <a href="https://github.com/rikuxi/korttimestari">Korttimestari data, &copy; 2026 Riku</a>, under <a href="https://creativecommons.org/licenses/by/4.0/">CC BY 4.0</a>. See the <a href="calculator/licenses/korttimestari-data.txt">data attribution</a>. JavaScript source and documentation belong in <a href="https://github.com/HAWinther/PokerLibrary/tree/main/javascript">PokerLibrary/javascript</a>.</p>
<p>For solved Razz strategies rather than equity-based starting ranges, see the <a href="https://hawinther.github.io/PokerCFR/third_street.html">third-street charts</a> and <a href="solvers.php">solver tools</a>.</p>

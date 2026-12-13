<header class="entry-header text-center"><h1 class="entry-title">Games</h1></header>
<p>Choose between the <a href="calculator.php">JavaScript calculator in your browser</a> and the <a href="https://github.com/HAWinther/PokerLibrary">C++ PokerLibrary engine</a> for use in your own programs. Their game menus and range languages differ. The tables below describe what each tool provides.</p>
<nav class="tool-links" aria-label="Game documentation"><a href="#browser-games">Browser games</a><a href="#cpp-games">C++ evaluators</a><a href="#holdem">Flop games</a><a href="#stud">Stud games</a><a href="#draw">Draw games</a></nav>

<h2 id="browser-games">JavaScript calculator: 21 game variants</h2>
<p>Hand equity supports two to six players, specific or partial hands, exposed/dead cards and split-pot results. Small eligible card-only cases are enumerated exactly; larger cases and Stud/Razz/Omaha range matchups use Monte Carlo. <a href="ranges.php#javascript">See browser range notation</a>.</p>
<div class="table-scroll"><table class="games-table"><thead><tr><th>Game</th><th>Hand / board</th><th>Range input</th></tr></thead><tbody>
<tr id="game-holdem" data-game="holdem"><td>Texas Hold&#x27;em</td><td>2 hole / 5 board</td><td>Grid, notation, top %</td></tr>
<tr id="game-omaha" data-game="omaha"><td>4-card Omaha High</td><td>4 hole / 5 board</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-omaha_hilo" data-game="omaha_hilo"><td>4-card Omaha Hi-Lo 8-or-better</td><td>4 hole / 5 board</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-five_card_draw" data-game="five_card_draw"><td>Five-card Draw</td><td>5 cards</td><td>Card inputs / draw controls</td></tr>
<tr id="game-single_draw27" data-game="single_draw27"><td>2–7 Single Draw</td><td>5 cards</td><td>Card inputs / draw controls</td></tr>
<tr id="game-stud" data-game="stud"><td>Seven-card Stud</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
<tr id="game-razzdugi" data-game="razzdugi"><td>Razzdugi</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
<tr id="game-badugi" data-game="badugi"><td>Badugi</td><td>4–7 card pool</td><td>Card inputs</td></tr>
<tr id="game-razz" data-game="razz"><td>Razz</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
<tr id="game-stud_hilo" data-game="stud_hilo"><td>Seven-card Stud Hi-Lo 8-or-better</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
<tr id="game-omaha4_doubleboard" data-game="omaha4_doubleboard"><td>4-card Omaha · Double-board bomb pot</td><td>4 hole / two 5-card boards</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-omaha5_doubleboard" data-game="omaha5_doubleboard"><td>5-card Omaha · Double-board bomb pot</td><td>5 hole / two 5-card boards</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-omaha6_doubleboard" data-game="omaha6_doubleboard"><td>6-card Omaha · Double-board bomb pot</td><td>6 hole / two 5-card boards</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-triple_draw27" data-game="triple_draw27"><td>2–7 Triple Draw</td><td>5 cards</td><td>Card inputs / draw controls</td></tr>
<tr id="game-razz27" data-game="razz27"><td>2–7 Razz</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
<tr id="game-stud_hilo_regular" data-game="stud_hilo_regular"><td>Stud Hi-Lo · No qualifier</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
<tr id="game-omaha5" data-game="omaha5"><td>5-card Omaha High</td><td>5 hole / 5 board</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-omaha6" data-game="omaha6"><td>6-card Omaha High</td><td>6 hole / 5 board</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-omaha5_hilo" data-game="omaha5_hilo"><td>5-card Omaha Hi-Lo 8-or-better</td><td>5 hole / 5 board</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-omaha6_hilo" data-game="omaha6_hilo"><td>6-card Omaha Hi-Lo 8-or-better</td><td>6 hole / 5 board</td><td>Unordered patterns, top %, bands</td></tr>
<tr id="game-ostfold_razz" data-game="ostfold_razz"><td>Østfold Razz</td><td>7 cards</td><td>Dealt-slot patterns, top %</td></tr>
</tbody></table></div>
<p><strong>Showdown equity</strong> is the expected share of one equal pot. The hand calculator does not model betting, side pots, rake or folded-player ranges. Draw strategies are explicitly selected heuristics rather than solved play.</p>

<h2 id="holdem">Flop games</h2>
<p><strong>Texas Hold'em:</strong> use the best five cards from your two hole cards and the board. For <strong>Omaha High</strong> and <strong>Omaha Hi-Lo 8-or-better</strong>, use exactly two hole cards and three board cards, whether dealt four, five or six cards. High and low may use different combinations. A qualifying low has five different ranks, all eight or lower, with aces low. If no low qualifies, high takes the entire pot.</p>
<p><strong>Double-board Omaha bomb pots:</strong> High-only, with four, five or six hole cards. Each board awards half the pot; evaluate the boards separately using exactly two hole cards and three cards from that board.</p>

<h2 id="stud">Stud games</h2>
<p><strong>Seven-card Stud:</strong> best five of seven, playing high. <strong>Stud Hi-Lo 8-or-better</strong> splits high and qualifying ace-to-five low; <strong>Stud Hi-Lo without a qualifier</strong> awards the low half without an eight-or-better requirement. In the browser, the layout is <code>[hole hole] up up up up [hole]</code>; range patterns follow those dealt slots.</p>
<h3 id="razz">Razz and related variants</h3>
<p><strong>Razz:</strong> best five-card ace-to-five low from seven cards. Aces are low; straights and flushes do not count against you. <strong>2&ndash;7 Razz:</strong> best deuce-to-seven low from seven cards, with aces high and straights and flushes counting against low.</p>
<p><strong>Østfold Razz:</strong> count clubs in the entire seven-card hand, lower every card's rank by that count with wraparound, then choose the best ace-to-five low. Enter the physical cards before the shift.</p>
<p><strong>Razzdugi:</strong> half the pot goes to the best Razz hand and half to the best Badugi, selected independently from seven cards. Neither half has a qualifier.</p>

<h2 id="draw">Draw games and Badugi</h2>
<p><strong>Five-card Draw</strong> and <strong>2&ndash;7 Single Draw:</strong> enter only the cards a player keeps. Each <code>X</code> is one card drawn to complete a five-card hand. Five known cards means stand pat; known discards can be added as dead cards. Five-card Draw plays high. In 2&ndash;7, aces are high and straights and flushes count against low.</p>
<p><strong>2&ndash;7 Triple Draw:</strong> select the current draw or showdown and a keep/discard policy for each player and remaining round. Future draws are simulated under those policies.</p>
<p><strong>Badugi:</strong> choose the best one-to-four cards of different suits and ranks, with aces low. More playable cards win before comparing ranks. The browser allows a pool of four to seven cards and evaluates the best Badugi at showdown; it does not simulate Badugi drawing rounds.</p>

<h2 id="cpp-games">C++ PokerLibrary evaluators</h2>
<p>The header-only C++20 library combines an evaluator with hole-card and board-card counts, range generation and exact/Monte Carlo equity. It also provides drawing strategies and starting-hand ranking tools. This is a programming interface rather than a second browser menu.</p>
<div class="table-scroll"><table class="games-table"><thead><tr><th>Family</th><th>C++ coverage</th></tr></thead><tbody>
<tr><td>High poker</td><td>Hold'em, Stud and high draw-hand evaluation.</td></tr>
<tr><td>Omaha</td><td>4&ndash;6-card High and Hi-Lo 8-or-better, enforcing two hole cards and three board cards.</td></tr>
<tr><td>Lowball</td><td>Ace-to-five (Razz) and deuce-to-seven evaluators.</td></tr>
<tr><td>Badugi</td><td>Badugi hand evaluation.</td></tr>
<tr><td>High/low combinations</td><td>Configurable high/ace-to-five qualifiers, including Stud/8 and Archie; a Dramaha-27 evaluator.</td></tr>
<tr><td>Drawing and rankings</td><td>Equity with drawing strategies; tools to compute starting-hand orders. Precomputed files include Hold'em, Omaha, Stud, Razz and Stud/8.</td></tr>
</tbody></table></div>
<p>See the <a href="https://github.com/HAWinther/PokerLibrary">C++ source and examples</a> and the <a href="ranges.php#cpp">C++ range language</a>. JavaScript source is organised separately under <a href="https://github.com/HAWinther/PokerLibrary/tree/main/javascript">PokerLibrary/javascript</a>.</p>

<h2>Tournament tools and solved strategies</h2>
<p>The JavaScript <a href="calculator.php?tool=icm">ICM calculator</a> converts stacks and payouts into tournament equity. The Hold'em <a href="calculator.php?tool=final-table">Final-table spot</a> compares folding with calling one shove, with optional top-% jam-range scans. These tools are separate from the hand-equity game menu.</p>
<p>For Razz strategies, <a href="solvers.php">PokerCFR and Razz Spot Solver</a> provide solvers and practice tools. Hand/range equity support for a game does not imply that a solved betting strategy is available.</p>

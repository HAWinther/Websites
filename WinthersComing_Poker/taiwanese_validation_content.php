<section class="tw-app tw-validation" aria-label="Taiwanese solver validation">
  <header class="tw-intro"><h1>Taiwanese solver validation</h1><p>A cross-check of one published hand against our trained natural-card and two-joker strategies.</p><p><a href="taiwanese.php">← Back to the trainer</a></p></header>
  <section class="tw-panel"><h2>The reference hand</h2>
    <p>The <a href="https://studflopdraw.com/taiwanese">Stud Flop Draw Taiwanese page</a> shows the Standard hand <strong>K♦ 6♣ 6♠ 8♣ 7♠ 5♦ 4♦</strong>.</p>
    <p>Both our searches select the same arrangement: <strong>K♦ / 5♦4♦ / 8♣7♠6♠6♣</strong>. The alternative puts the sixes in the middle: <strong>K♦ / 6♣6♠ / 8♣7♠5♦4♦</strong>.</p>
    <div class="tw-validation-table"><table><thead><tr><th scope="col">Measure</th><th scope="col">Published Standard</th><th scope="col">Our natural cards</th><th scope="col">Our two-joker game</th></tr></thead><tbody><tr><th scope="row">Preferred set EV</th><td>-1.14</td><td>-1.128 ± 0.007</td><td>-2.400 ± 0.008</td></tr>
<tr><th scope="row">Sixes-middle EV</th><td>-1.68</td><td>-1.654 ± 0.008</td><td>-2.836 ± 0.008</td></tr>
<tr><th scope="row">Cost of sixes in the middle</th><td>0.53</td><td>+0.526 ± 0.007</td><td>+0.436 ± 0.006</td></tr>
<tr><th scope="row">Preferred set frequency</th><td>100%</td><td>98.4%</td><td>85.6%</td></tr></tbody></table></div>
    <p class="tw-muted">EVs are net points per heads-up deal across both boards, including scoops. ± is an approximate 95% Monte Carlo margin. Frequencies refer to the deployed compressed strategies. The reference reports separately rounded EVs and a 0.53-point loss; these are preserved as published.</p>
    <p>The natural model agrees on the preferred set and approximately 0.53-point penalty. Its absolute EVs differ slightly. Opponent strategies differ, and the reference does not publish error bars here, so this is a useful cross-check rather than a convergence certificate.</p>
    <p>The published example is labelled <strong>Standard</strong>. Our joker column evaluates the same seven natural cards while opponents can receive jokers. It is an additional result, with no published joker EV used as a reference for this example.</p>
  </section>
  <details class="tw-panel tw-rules"><summary>Row-by-row EV breakdown</summary>
    <h3>Preferred arrangement</h3><div class="tw-validation-table"><table><thead><tr><th scope="col">Contribution</th><th scope="col">Published Standard</th><th scope="col">Our natural cards</th><th scope="col">Our two-joker game</th></tr></thead><tbody><tr><th scope="row">Top</th><td>+0.07</td><td>+0.068 ± 0.002</td><td>+0.021 ± 0.002</td></tr>
<tr><th scope="row">Middle</th><td>-1.51</td><td>-1.510 ± 0.003</td><td>-1.626 ± 0.003</td></tr>
<tr><th scope="row">Bottom</th><td>+0.41</td><td>+0.425 ± 0.006</td><td>-0.560 ± 0.006</td></tr>
<tr><th scope="row">Scoop</th><td>-0.11</td><td>-0.111 ± 0.002</td><td>-0.235 ± 0.002</td></tr>
<tr><th scope="row">Total</th><td>-1.14</td><td>-1.128 ± 0.007</td><td>-2.400 ± 0.008</td></tr></tbody></table></div>
    <h3>Sixes in the middle</h3><div class="tw-validation-table"><table><thead><tr><th scope="col">Contribution</th><th scope="col">Published Standard</th><th scope="col">Our natural cards</th><th scope="col">Our two-joker game</th></tr></thead><tbody><tr><th scope="row">Top</th><td>+0.07</td><td>+0.068 ± 0.002</td><td>+0.021 ± 0.002</td></tr>
<tr><th scope="row">Middle</th><td>-0.63</td><td>-0.624 ± 0.004</td><td>-0.818 ± 0.004</td></tr>
<tr><th scope="row">Bottom</th><td>-0.98</td><td>-0.960 ± 0.005</td><td>-1.782 ± 0.005</td></tr>
<tr><th scope="row">Scoop</th><td>-0.14</td><td>-0.137 ± 0.002</td><td>-0.257 ± 0.002</td></tr>
<tr><th scope="row">Total</th><td>-1.68</td><td>-1.654 ± 0.008</td><td>-2.836 ± 0.008</td></tr></tbody></table></div>
  </details>
  <section class="tw-panel"><h2>How the comparison was run</h2>
    <p>Recorded on 13 December 2026. Each variant searched all 105 arrangements using <strong>50,000 conditional deals</strong>, then evaluated the two displayed arrangements on <strong>2,000,000 independent holdout deals</strong>. The entire opponent strategy mixture was integrated on every deal. The decision-loss margin uses paired differences on the same deals.</p>
    <p>The natural export has 16,753,593,689 training iterations; the joker export has 5,000,000,000. Rules use two boards, row weights 1/2/3 and an eight-point bonus for strictly winning all six rows. Jokers are dealt only to players, optimize within each chosen five and cannot make five of a kind.</p>
    <p>Additional implementation checks compare 529,200 native/browser action-pair payoffs and 900 five-card rank orderings, plus exhaustive joker substitutions. A separate check confirms 42,000 component totals agree with native direct scoring and payoff matrices.</p>
    <p>These tests check rules, evaluation and this example. Global strategy quality also requires independent response probes across many hands.</p>
    <p><a href="taiwanese-data/validation/results.json">Full numerical results and strategy identities</a> · <a href="taiwanese-data/validation/compare.cpp">Reproducible C++ comparison</a> · <a href="taiwanese-data/validation/README.md">Method and build commands</a></p>
  </section>
</section>

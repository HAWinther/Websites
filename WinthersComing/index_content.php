
<!--
<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>

<p class="page-toc">
<a href="#about">1. About</a><br>
<a href="#teaching">2. Teaching</a><br>
<a href="#codes">3. My Codes</a><br>
<a href="#poker">4. Poker Tools</a><br>
</p>
-->

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="about">About</h1>
</header>
<hr/>

<p>
I'm currently an associate professor at the Institute of Theoretical Astrophysics at the University of Oslo. I took my <a href="files/master_thesis_winther.pdf">master (2010)</a> and my <a href="files/phd_thesis_winther.pdf">PhD (2013)</a> at the University of Oslo and I had a postdoc at the University of Oxford and at the Universty of Portsmouth before going back home.
</p>

<ul class="link-pills">
  <li><a href="http://arxiv.org/find/astro-ph/1/au:+Winther_H/0/1/0/all/0/1">Papers on arXiv</a></li>
  <li><a href="http://inspirehep.net/author/profile/H.A.Winther.1">Papers on INSPIRE-HEP</a></li>
  <li><a href="https://scholar.google.com/citations?user=oDCHqpAAAAAJ&amp;hl=no">Google Scholar</a></li>
  <li><a href="https://github.com/HAWinther">GitHub codes</a></li>
  <li><a href="https://math.stackexchange.com/users/147873/winther?tab=answers&amp;sort=votes">MSE answers</a></li>
</ul>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="teaching">Teaching</h1>
</header>
<hr/>

<figure class="section-visual section-visual-teaching">
  <a href="https://cmb.wintherscoming.no/"><img src="images/cmb-course-header.jpg" width="1672" height="941" loading="lazy" alt="Illustration connecting cosmic microwave background fluctuations to the cosmic web and galaxies"></a>
  <figcaption>From the cosmic microwave background to the large-scale structure of the Universe.</figcaption>
</figure>

<div class="entry-list">
<p>
<a href="https://cmb.wintherscoming.no/"><strong>AST5220 Cosmology II</strong></a> (spring 2020&ndash;2026). Master and PhD course on the formation of the cosmic microwave background and structures in the Universe: the theory behind the CMB fluctuations and the large-scale structure and the physical effects that lead to observable signatures. The course site has comprehensive lecture notes, problem sets and videos of all the lectures, so it can be followed without the textbook or as self-study. In the numerical project you write your own Einstein&ndash;Boltzmann solver (your own CAMB/CLASS) in four milestones &mdash; background cosmology, recombination history, evolution of perturbations and the CMB and matter power spectra &mdash; compare the predictions with observations and write it up as a research article. There is a C++ code template on GitHub and an <a href="https://cmb.wintherscoming.no/calc.php">online CMB calculator</a> to check your results against.
</p>

<p>
<a href="https://www.uio.no/studier/emner/matnat/astro/AST1010/index.html"><strong>AST1010 Introduction to astronomy</strong></a> (F2019; F2020). Bachelor course.
</p>

<p>
<a href="https://github.com/HAWinther/LectureNotes"><strong>Introduction to theoretical cosmology</strong></a> (2017). PhD lectures. Slides / lecture notes.
</p>

</div>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="codes">My Codes</h1>
</header>
<hr/>

<figure class="section-visual section-visual-codes">
  <a href="https://fml.wintherscoming.no/"><img src="images/fml-architecture.svg" width="1120" height="640" loading="lazy" alt="How FML is built up: domain decomposition, grids and particles, algorithms and complete programs"></a>
  <figcaption>FML: from parallel building blocks to cosmological simulations and analysis.</figcaption>
</figure>

<div class="entry-list">
<p>
<a href="https://fml.wintherscoming.no/"><strong>FML</strong></a> &mdash; a C++17 library for large-scale-structure cosmology (<a href="https://github.com/HAWinther/FML">GitHub</a>). It started as a set of general building blocks for working in parallel: grids that do Fourier transforms, particle containers, mass assignment and PDE solvers, where the library takes care of the MPI and OpenMP parallelisation so you can write an algorithm without thinking about how the data is split over tasks (slabs, pencils or a Peano&ndash;Hilbert curve). On top of these it has grown to cover almost everything one needs in large-scale structure: the expansion history and an Einstein&ndash;Boltzmann solver, perturbation theory, initial conditions and simulations (COLA, TreePM and adaptive mesh refinement), halo and void finders, clustering statistics, survey estimators and parameter and field-level inference &mdash; and not only for $\Lambda$CDM, but for any cosmological model you add (some twenty dark energy, modified gravity and dark-sector models are included). It needs only a C++17 compiler, with FFTW and GSL for most of it, every module has a README, examples and tests that run in continuous integration, and <a href="https://fml.wintherscoming.no/main.pdf">the FML book (PDF)</a> collects the equations, algorithms and validation in one place. The current version is FML 2.0.
</p>

<p>
<a href="https://github.com/HAWinther/MG-PICOLA-PUBLIC"><strong>MG-PICOLA</strong></a> &mdash; The code extends the COLA (COmoving Lagrangian Acceleration) method for simulating cosmological structure formation from LCDM to theories that exhibit scale-dependent growth at the level of 2LPT. The code includes the fast approximate screening method of <a href="https://arxiv.org/abs/1403.6492">Winther &amp; Ferreira (2014)</a>. For the scientific paper explaining the approach see <a href="https://arxiv.org/abs/1703.00879">Winther, Koyama, Manera, Wright and Zhao (2017)</a>. This code is now replaced by <a href="https://github.com/HAWinther/FML/tree/master/FML/">one inside this library</a> which has much more features.
</p>

<p>
<strong>ISIS</strong> &mdash; <a href="https://arxiv.org/abs/1307.6748">Llinares, Mota &amp; Winther (2013)</a> - N-body simulation code for gravity theories beyond $\Lambda$CDM based on RAMSES.
</p>

<p>
<strong>SCALAR</strong> &mdash; <a href="https://arxiv.org/abs/1906.12160">Mina, Mota &amp; Winther (2019)</a> - an AMR code to simulate fuzzy and axion-like dark matter models by solving the Poisson-Schrodinger system.
</p>

</div>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="poker">Poker Tools</h1>
</header>
<hr/>

<figure class="section-visual section-visual-poker">
  <a href="https://github.com/HAWinther/RazzSpotSolver"><img src="images/poker-tools.png" width="1440" height="1534" loading="lazy" alt="Razz Spot Solver practice table with two players, illustrated cards, chips and a saved strategy"></a>
  <figcaption>Practise heads-up razz spots against a solved strategy.</figcaption>
</figure>

<div class="entry-list">
<p>
<a href="https://github.com/HAWinther/PokerLibrary"><strong>PokerLibrary</strong></a> &mdash; a header-only C++20 library for poker. It evaluates hands in high poker (hold'em, stud, draw), Omaha (4&ndash;6 cards, high and 8-or-better), A-5 lowball (razz), 2-7 lowball, Badugi and hi/lo games, all checked against brute force. It handles ranges in the standard shorthand (<code>QQ+,A2s+,KQo</code>) as well as a general syntax for any game and top-X% ranges, computes the equity of hands or ranges exactly or by Monte Carlo, and ranks the starting hands of any game (precomputed rankings for hold'em, Omaha, stud, razz and stud8 are included).
</p>

<p>
<a href="https://github.com/HAWinther/PokerCFR"><strong>PokerCFR</strong></a> &mdash; game-theory solvers built on PokerLibrary: counterfactual regret minimisation (CFR+ and Monte Carlo CFR with pruning, discounting and any number of players), best responses to measure how exploitable a strategy is, and subgame solving. The worked example is <strong>limit razz</strong>, solved heads-up over all streets (a 4-hour solve on a laptop, with sixth and seventh street solved exactly on the fly for the actual ranges) and three-handed. It comes with browser tools built on the solved strategy, which run without a server: a <a href="https://hawinther.github.io/PokerCFR/trainer.html">trainer</a> where you play random hands against the solver and every decision is graded, a <a href="https://hawinther.github.io/PokerCFR/explorer.html">hand explorer</a> that follows a hand street by street with both ranges updating, and <a href="https://hawinther.github.io/PokerCFR/third_street.html">third-street charts</a> in the style of hold'em range grids.
</p>

<p>
<a href="https://github.com/HAWinther/RazzSpotSolver"><strong>Razz Spot Solver</strong></a> &mdash; a local solver and trainer for specific heads-up razz spots. Enter a hand from third street, or a fifth, sixth or seventh street spot directly, with the boards, stakes and ranges for both players (presets, a grid or weighted text), and it solves the rest of the hand exactly: every card, exact card removal, the opponent's seventh card private. You can then browse the strategy by hand class with action frequencies and EVs, and practise the spot against the solution with every decision graded. The quality of each solution is measured by its exact exploitability. Large spots can be packaged and solved on a cluster node and imported back.
</p>
</div>


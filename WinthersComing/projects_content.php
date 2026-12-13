<!-- Teaching, codes and poker tools: the long descriptions that used to be on the front page (moved here unchanged) -->
<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Contents</h1>
</header>
<hr/>

<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#teaching">1. Teaching</a><br>
<a href="#codes">2. My Codes</a><br>
<a href="#poker">3. Poker Tools</a><br>
</p>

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

<p id="isis">
<strong>ISIS</strong> &mdash; <a href="https://arxiv.org/abs/1307.6748">Llinares, Mota &amp; Winther (2013)</a> - N-body simulation code for gravity theories beyond $\Lambda$CDM based on RAMSES.
</p>

<p id="scalar">
<strong>SCALAR</strong> &mdash; <a href="https://arxiv.org/abs/1906.12160">Mina, Mota &amp; Winther (2019)</a> - an AMR code to simulate fuzzy and axion-like dark matter models by solving the Poisson-Schrodinger system.
</p>

</div>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="poker">Poker Tools</h1>
</header>
<hr/>

<p>All browser tools are collected at <a href="https://poker.wintherscoming.no/"><strong>poker.wintherscoming.no</strong></a>: equity and ICM calculators, range guides, and Razz and Taiwanese practice.</p>

<figure class="section-visual section-visual-poker">
  <a href="https://poker.wintherscoming.no/"><img src="images/poker-tools.png" width="1440" height="1534" loading="lazy" alt="Razz practice table with two players, illustrated cards, chips and a saved strategy"></a>
  <figcaption>Razz practice is one of the tools available on the poker website.</figcaption>
</figure>

<div class="entry-list">
<p>
<a href="https://poker.wintherscoming.no/equity.php"><strong>Equity and tournament tools</strong></a> &mdash; compare hands and ranges in Hold'em, Omaha, Stud, Razz, draw games and Badugi variants. The JavaScript calculator runs on your device; a separate C++ engine is available for your own programs. The site also includes an <a href="https://poker.wintherscoming.no/calculator.php?tool=icm">ICM calculator</a>, a <a href="https://poker.wintherscoming.no/calculator.php?tool=final-table">final-table call-versus-fold calculator</a>, and <a href="https://poker.wintherscoming.no/ranges.php">range syntax guides</a> for both engines.
</p>

<p>
<a href="https://poker.wintherscoming.no/taiwanese.php"><strong>Taiwanese poker trainer</strong></a> &mdash; arrange seven cards into one-card, two-card and four-card hands before two boards are revealed. Choose natural cards or two jokers and practise against one or two opponents using approximate trained strategies. Review all 105 arrangements, estimated EVs, strategy frequencies and sampling error bars. A <a href="https://poker.wintherscoming.no/taiwanese-validation.php">validation page</a> compares a published example with our results and provides the numerical data and reproduction code.
</p>

<p>
<a href="https://poker.wintherscoming.no/solvers.php"><strong>Razz solvers and practice</strong></a> &mdash; play against a solved limit-razz strategy, explore hands street by street with updating ranges, and browse third-street charts. The poker website links to the browser trainer, hand explorer and charts. For a specific heads-up spot, <a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver</a> solves from third, fifth, sixth or seventh street, with exact card removal and measured exploitability, then lets you practise against the solution.
</p>

<p>
<strong>Open-source code</strong> &mdash; <a href="https://github.com/HAWinther/PokerLibrary">PokerLibrary</a> contains the C++ and JavaScript hand evaluators, range tools and equity engines. <a href="https://github.com/HAWinther/PokerCFR">PokerCFR</a> provides CFR solvers, best-response evaluation, native checkpoints and the browser trainers. <a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver</a> provides the dedicated local spot solver and trainer.
</p>
</div>


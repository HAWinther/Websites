
<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<span class="toc-group">1. Schedule</span><br>
<a href="schedule_2021.php" class="toc-sub">1.1 Spring 2021 (with videos)</a>, <a href="schedule_2022.php">22</a>, <a href="schedule_2023.php">23</a>, <a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v24/index.html">24</a>, <a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v25/index.html">25</a>, <a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v26/index.html">26</a>, <a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v27/index.html">27</a><br>
<a href="literature.php">2. Lecture notes</a><br>
<a href="problems.php">3. Problem sets</a><br>
<span class="toc-group">4. Numerical project</span><br>
<a href="about.php" class="toc-sub">4.1 About the numerical project and the tools provided</a><br>
<a href="milestone1.php" class="toc-sub">4.2 Milestone I: Background Cosmology</a><br>
<a href="milestone2.php" class="toc-sub">4.3 Milestone II: Recombination History</a><br>
<a href="milestone3.php" class="toc-sub">4.4 Milestone III: Evolution of structure in the Universe</a><br>
<a href="milestone4.php" class="toc-sub">4.5 Milestone IV: The CMB and matter power-spectra</a><br>
<a href="milestone5.php" class="toc-sub">4.6 Milestone V (optional, not graded): Non-linear structure formation</a><br>
<a href="report.php" class="toc-sub">4.7 How to write the report and grading</a><br>
<a href="calc.php" class="toc-sub">4.8 Check your results with our Online CMB Calculator</a><br>
<a href="https://join.slack.com/t/ast5220/shared_invite/zt-2be4risbb-9NECQtYNam3ysUV_ucbEHw">5. Slack group: ask questions about anything on this site or get help with the project</a><br>
<!-- <a href="https://astro-forum.utenforuio.no/">ITA UiO Astro forum for this course</a> -->
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">About the course</h1>
</header>
<hr/>

<p>
In this graduate course you will learn about the large scale structure and the Cosmic Microwave Background (CMB) fluctuations: what is the underlying theory and the different physical effects that leads to observable signatures. We follow <a href="https://www.amazon.com/Modern-Cosmology-Scott-Dodelson/dp/0128159480/ref=sr_1_1?crid=VR7H5LU2TYOG&keywords=dodelson&qid=1676045161&s=books&sprefix=dodelson%2Cstripbooks-intl-ship%2C186&sr=1-1" style="display: inline">Dodelson &amp; Schmidt</a> and <a href="pdfs/baumann.pdf" style="display: inline">Baumann</a>, but provide comprehensive <a href="literature.php" style="display: inline">online lecture notes</a>, <a href="problems.php" style="display: inline">problem-sets</a> and <a href="schedule_2021.php" style="display: inline">videos of all lectures</a> so it's possible to follow it without having the textbook (or attending the lectures if you prefer self-study). The aim of the course is not just to teach you the theory, but also how to code up the equations to make your own Einstein-Boltzmann solver that computes predictions that can be compared with actual observations. These things are already coded up for you in great packages like <a href="https://github.com/cmbant/CAMB" style="display: inline">CAMB</a> and <a href="https://github.com/lesgourg/class_public" style="display: inline">CLASS</a> which are flexible, full of features and is more accurate and runs faster than you will be able to do in this project (though its possible to get pretty close). But by doing it yourself you get experience in writing a bigger code and with this in hand you can easily explore the consequence of changing the cosmological parameters or turning on/off some of the physics and see how that affects the result to better understand the physics. We will also go through how to structure a code like this, how to test it and make sure it works correctly and the relevant algorithms you need to know to do it efficiently. Along the way you will use your own code as a scientific instrument: in each milestone you fit it to real data (supernovae, baryon acoustic oscillations, galaxy clustering and the Planck CMB spectrum), measure cosmological parameters like $H_0$, $\Omega_M$ and $\sigma_8$, and test an alternative model or piece of physics of your own against $\Lambda$CDM. No previous experience with fitting is needed: we go through the statistics step by step. You will also get experience in writing a proper research article based on the results of the numerical project. All these things - knowing the theory, understanding the physics and to be able to numerically solve for the predictions - are important to know to be a good modern cosmologist.
</p>

<!--
<img src="images/emoji.png" width="20px" alt="(sigh)">
-->

<p align="center">
  <a href="https://github.com/HAWinther/AST5220-Cosmology/" title="Code template on GitHub"><img src="images/github.png" alt="Code template on GitHub"></a><br>
Code template on GitHub
</p>
<p align="center">
<!--
<img src="images/cmbspectrum.png" width="30%">
<img src="images/matterpower.jpg" width="30%"><br>
-->
<img src="images/backgroundplot_supernova_bao.png" width="30%">
<img src="images/powerspectrumplot_cell.png" width="30%">
<img src="images/powerspectrumplot_pofk_z0.0.png" width="30%"><br>
<font size="2">Figure 1: Key cosmological observables compared to observations: the luminosity and angular diameter distance, the CMB angular power-spectrum and the (linear) matter power-spectrum that you will learn the theory, the physical understanding and how to numerically compute the theoretical prediction for (and compare to actual data) in this course.</font>
</p>
<p align="center">
<img src="images/constraints.png" width="30%">
<img src="images/omegak_h0_mnu_omegalambda.png" width="50%"><br>
<font size="2">Figure 2: The theory predictions can be used to confront our cosmological model with observations, constrain the parameters and learn more about what the Universe contains and how it evolves. Here we show constraints on the total matter density $\Omega_M$, the dark energy density $\Omega_\Lambda$, the curvature of the Universe $\Omega_K$, the Hubble parameter $H_0$ and the neutrino masses $\sum m_\nu$ that follows from data like shown in Figure 1 (Taken from <a href="https://arxiv.org/abs/2001.11044" style="display: inline">1</a>, <a href="https://www.sdss.org/science/cosmology-results-from-eboss/" style="display: inline">2</a>).</font>
</p>


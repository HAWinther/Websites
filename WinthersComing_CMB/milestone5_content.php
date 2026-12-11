<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#Overview">1. Overview: Milestone V (optional)</a><br>
<a href="#Theory">2. Theoretical background</a><br>
<a href="#EOM" class="toc-sub">2.1 Equations of motion</a><br>
<a href="#ICs" class="toc-sub">2.2 Initial conditions: the Zel'dovich approximation</a><br>
<a href="#Collapse" class="toc-sub">2.3 Spherical collapse</a><br>
<a href="#HMF" class="toc-sub">2.4 The halo mass function: Press-Schechter and Sheth-Tormen</a><br>
<a href="#Halofit" class="toc-sub">2.5 The non-linear power spectrum: halofit</a><br>
<a href="#Mdef" class="toc-sub">2.6 Halo masses and cluster masses</a><br>
<a href="#Implementation">3. What you have to do</a><br>
<a href="#Linear" class="toc-sub">3.1 The mass function from linear theory</a><br>
<a href="#NBody" class="toc-sub">3.2 The particle-mesh N-body code</a><br>
<a href="#Pofk" class="toc-sub">3.3 The non-linear power spectrum</a><br>
<a href="#Halos" class="toc-sub">3.4 Finding halos and measuring the mass function</a><br>
<a href="#Clusters" class="toc-sub">3.5 Fitting $\sigma_8$ and $\Omega_M$ to cluster counts</a><br>
<a href="#Questions" class="toc-sub">3.6 Interpretation questions</a><br>
<a href="#Testing">4. Testing your code</a><br>
<a href="#Appendix">5. Appendix: further things to try</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Overview: Milestone V (optional)</h1>
</header>
<hr/>

<p style="border: 5px solid #FF0000;">
This milestone is <b>optional and not graded</b>. It is meant for those of you who want to continue on your own after the course is over. Nothing here is part of the exam. You will need FFTW for the N-body code (see <a href="theory_numerical.php#fftw" style="display: inline">Fast Fourier transforms</a>); everything else uses only the code you already have.
</p>

<p>
In Milestones I&ndash;IV everything was linear: the perturbations were small, every Fourier mode evolved on its own, and a Boltzmann code gave us the answer to percent accuracy. Today, however, the density contrast on scales below about $10\,{\rm Mpc}/h$ is much larger than one. Matter has collapsed into a cosmic web of sheets, filaments and dark-matter <i>halos</i>, which host the galaxies and the galaxy clusters we observe. Linear theory cannot describe this. In this milestone you take your own linear power spectrum from Milestone IV into the non-linear regime in three ways:
<ul>
  <li><b>Analytically</b>, with the spherical collapse model and the Press-Schechter and Sheth-Tormen mass functions, which predict how many halos of each mass there are from $\sigma(M)$ alone, and with halofit, a fitting formula for the non-linear $P(k)$.</li>
  <li><b>Numerically</b>, by writing a particle-mesh (PM) N-body code: 16.7 million particles in a box of $500\,{\rm Mpc}/h$, started from your linear $P(k)$ at $z = 49$ and evolved to today. From the simulation you measure the non-linear power spectrum and, with a friends-of-friends halo finder, the halo mass function, and you compare both with the analytical predictions.</li>
  <li><b>Observationally</b>, by fitting $\sigma_8$ and $\Omega_M$ to the abundance of massive galaxy clusters from X-ray observations, and comparing the result with what you found from the CMB in Milestone IV.</li>
</ul>
The whole N-body code is about 300 lines, and a full run takes 5&ndash;15 minutes on a laptop. The algorithms are described in detail on the page <a href="theory_nonlinear.php" style="display: inline">Non-linear structure formation</a>.
</p>

<p align="center">
<img src="images/milestone5_slices.png" width="90%"><br>
Figure 1: The particles in a $20\,{\rm Mpc}/h$ thick slice of the $500\,{\rm Mpc}/h$ box at $z = 49$, $z = 2$ and $z = 0$, from the sample solution. The initial conditions are almost uniform; by today matter has collapsed into halos connected by filaments.
</p>

<p>
Suggested outputs, if you want to write this up as a section of your paper:
<ul>
  <li>$\sigma(M)$ and the Press-Schechter and Sheth-Tormen mass functions at $z = 0$, $0.5$ and $1$.</li>
  <li>Density slices from the simulation at a few redshifts (Figure 1).</li>
  <li>The non-linear power spectrum from the simulation at $z = 2$, $1$, $0.5$ and $0$, compared with linear theory and halofit, with a panel showing the ratio to halofit (Figure 3).</li>
  <li>The halo mass function from the simulation compared with Press-Schechter and Sheth-Tormen, with a ratio panel (Figure 4).</li>
  <li>The CCCP cluster counts with your best-fit prediction, and the likelihood contours in the $(\Omega_M, \sigma_8)$ plane with your Planck result from Milestone IV (Figure 5).</li>
</ul>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Theory">Theoretical background</h1>
</header>
<hr/>

<p>
We only summarise what you need here; see <a href="theory_nonlinear.php" style="display: inline">Non-linear structure formation</a> for more details and the lecture notes for the derivations. On all scales of interest the dark matter is non-relativistic and the scales are far inside the horizon, so Newtonian gravity in an expanding background is all we need. Throughout this milestone we use the units of large-scale structure: lengths in ${\rm Mpc}/h$, wavenumbers in $h/{\rm Mpc}$, masses in $M_\odot/h$ and $P(k)$ in $({\rm Mpc}/h)^3$.
</p>

<h2 class="entry-title" id="EOM">Equations of motion</h2>
<p>
For a particle with comoving position ${\bf x}$ we use the canonical momentum ${\bf p} = a^2\, d{\bf x}/dt$. With time in units of $1/H_0$ (so $H(a) = H_0E(a)$ becomes $E(a)$) the equations of motion, written with the scale factor as the time variable, are
$$\frac{d{\bf x}}{da} = \frac{{\bf p}}{a^3E(a)},\qquad \frac{d{\bf p}}{da} = -\frac{\nabla\psi}{a^2E(a)},\qquad \nabla^2\psi = \frac{3}{2}\Omega_M\,\delta,$$
where $\delta = \rho/\bar\rho - 1$ is the density contrast and $\phi = \psi/a$ the Newtonian potential. In a periodic box the Poisson equation is easily solved in Fourier space, $\psi({\bf k}) = -\tfrac{3}{2}\Omega_M\delta({\bf k})/k^2$, and the force is ${\bf F}({\bf k}) = -i{\bf k}\psi({\bf k})$. A <i>particle-mesh</i> code assigns the particles to a grid to get $\delta$, solves for the force with FFTs and interpolates it back to the particles. We integrate with the <i>kick-drift-kick leapfrog</i>: half a kick ${\bf p} \to {\bf p} + {\bf F}\,K$, a drift ${\bf x} \to {\bf x} + {\bf p}\,D$, and another half kick, with
$$K = \int\frac{da}{a^2E(a)},\qquad D = \int\frac{da}{a^3E(a)}$$
over each (half) step. We ignore radiation in $E(a)$; at $z \lt 49$ it changes $E$ by less than 2%.
</p>

<h2 class="entry-title" id="ICs">Initial conditions: the Zel'dovich approximation</h2>
<p>
At early times the density field is Gaussian with the power spectrum $P(k, z) = D(z)^2 P(k, 0)$, where $D$ is the growth factor (normalised to $D = 1$ today) and $P(k,0)$ is the linear power spectrum from your Milestone IV code. To first order in Lagrangian perturbation theory (the Zel'dovich approximation) a particle that starts at the lattice point ${\bf q}$ moves to
$${\bf x} = {\bf q} + D(a)\,{\bf \Psi}({\bf q}),\qquad {\bf \Psi}({\bf k}) = \frac{i{\bf k}}{k^2}\,\delta({\bf k}),$$
so that $\delta = -\nabla\cdot{\bf \Psi}$ to first order. Differentiating, the momentum is ${\bf p} = a^2H f D\,{\bf \Psi}$, with $f = d\ln D/d\ln a$ the growth rate from Milestone III. We generate $\delta({\bf k})$ by multiplying the Fourier transform of a white-noise field with $\sqrt{P(k)}$ (see <a href="theory_numerical.php#gaussrng" style="display: inline">Generating a gaussian random field</a>), and start at $z = 49$, where the rms displacement is about $0.15\,{\rm Mpc}/h$, much smaller than the particle spacing.
</p>

<h2 class="entry-title" id="Collapse">Spherical collapse</h2>
<p>
A spherical top-hat overdensity in an Einstein-de Sitter universe behaves like a closed universe of its own: it expands more slowly than the background, turns around and collapses. When it collapses, its density contrast <i>extrapolated with linear theory</i> is
$$\delta_c = \frac{3}{20}(12\pi)^{2/3} \approx 1.686.$$
In reality it does not collapse to a point but virialises, at a density about $18\pi^2 \approx 178$ times the mean. In $\Lambda$CDM these numbers depend weakly on $\Omega_M$ ($\delta_c$ by less than 1%). Spherical collapse gives a simple rule: a region becomes a halo when its linear density contrast reaches $\delta_c$.
</p>

<h2 class="entry-title" id="HMF">The halo mass function: Press-Schechter and Sheth-Tormen</h2>
<p>
Smooth the linear density field with a top-hat of radius $R$, which contains the mass $M = \tfrac{4\pi}{3}\bar\rho_M R^3$. Its variance is the $\sigma_R$ you computed in Milestone IV,
$$\sigma^2(M) = \int_0^\infty\frac{k^3P(k)}{2\pi^2}W^2(kR)\,\frac{dk}{k},\qquad W(y) = \frac{3}{y^3}(\sin y - y\cos y),$$
and it grows with time as $\sigma(M, z) = D(z)\sigma(M)$. Press and Schechter (1974) argued that the fraction of mass in halos more massive than $M$ is the fraction of space where the smoothed field exceeds $\delta_c$. With the factor 2 that the excursion-set derivation of Bond et al. (1991) explains, this gives
$$\frac{dn}{d\ln M} = \frac{\bar\rho_M}{M}\,f(\nu)\,\left|\frac{d\ln\sigma}{d\ln M}\right|,\qquad \nu = \frac{\delta_c}{D(z)\sigma(M)},\qquad f_{\rm PS}(\nu) = \sqrt{\frac{2}{\pi}}\,\nu\,e^{-\nu^2/2}.$$
Halos with $\nu \gg 1$ are rare peaks of the field: their abundance is exponentially sensitive to $\sigma_8$, which is what makes cluster counts a powerful probe. Sheth and Tormen (1999) took into account that real collapse is ellipsoidal, not spherical, and calibrated the result on simulations:
$$f_{\rm ST}(\nu) = A\sqrt{\frac{2a}{\pi}}\left[1 + (a\nu^2)^{-p}\right]\nu\,e^{-a\nu^2/2},\qquad A = 0.3222,\ a = 0.707,\ p = 0.3.$$
Compared with Press-Schechter it predicts about 30% fewer halos around $M_*$ (where $\nu = 1$, about $5\times10^{12}\,M_\odot/h$ today) and more very massive ones: about 1.8 times as many at $10^{15}\,M_\odot/h$ today.
</p>

<h2 class="entry-title" id="Halofit">The non-linear power spectrum: halofit</h2>
<p>
Halofit (Smith et al. 2003, revised by <a href="https://arxiv.org/abs/1208.2701" style="display: inline">Takahashi et al. 2012</a>) is a fitting formula for the non-linear $P(k)$, calibrated on N-body simulations. It is used in CAMB and CLASS. It writes $\Delta^2_{\rm NL}(k) = \Delta^2_Q + \Delta^2_H$ (with $\Delta^2 = k^3P/2\pi^2$), a "two-halo" term from the linear power and a "one-halo" term from the matter inside halos. The fitting coefficients depend on the linear spectrum only through three numbers at each redshift: the non-linear scale $k_\sigma = 1/R$, where the Gaussian-smoothed variance
$$\sigma^2(R) = \int\Delta^2_L(k)\,e^{-k^2R^2}\,d\ln k$$
equals one, and the slope $n_{\rm eff} = -3 - d\ln\sigma^2/d\ln R$ and curvature $C = -d^2\ln\sigma^2/d\ln R^2$ there. The template supplies the formula with its coefficients; you compute $k_\sigma$, $n_{\rm eff}$ and $C$.
</p>

<h2 class="entry-title" id="Mdef">Halo masses and cluster masses</h2>
<p>
A halo has no sharp edge, so its mass depends on the definition. The friends-of-friends (FoF) halo finder links all particles closer than $b = 0.2$ times the mean particle separation. This picks out regions with density above roughly 80&ndash;180 times the mean, close to the virial overdensity from spherical collapse, and FoF masses are close to $M_{200m}$, the mass inside the radius where the mean enclosed density is 200 times the mean matter density. Sheth-Tormen was calibrated on FoF masses. X-ray astronomers instead measure $M_{500c}$, the mass where the mean enclosed density is 500 times the <i>critical</i> density, which only includes the inner part of the cluster and is about half of $M_{200m}$. To convert, we assume a Navarro-Frenk-White profile, $\rho \propto 1/[(r/r_s)(1+r/r_s)^2]$, with a concentration $c = r_{200c}/r_s \approx 4$&ndash;$5$ for clusters (Duffy et al. 2008). The template supplies this conversion.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Implementation">What you have to do</h1>
</header>
<hr/>

<p>
The template has the new files <code>src/HaloMassFunction.{h,cpp}</code> and <code>src/Halofit.{h,cpp}</code>, used by <code>./cmb 5</code> (no FFTW needed), and <code>src/NBody.{h,cpp}</code> and <code>src/NBodyMain.cpp</code> for the N-body code, built separately with <code>make nbody</code> (needs FFTW). The parts marked TODO are yours; the comments in the code have test values for each function. The workflow is:
<div class="text-center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">
make; ./cmb 5 0        # linear P(k), mass functions, halofit (no cluster fit)
make nbody             # needs FFTW
./nbody pk_lin_z0.txt output 250 64 128 50 1     # a small test run, a few seconds
./nbody pk_lin_z0.txt output 500 256 512 100 1   # the real run, 5-15 minutes
./cmb 5                # also run the cluster fit (reruns your code for 8 values of OmegaM)
python3 plot_milestone5.py --sims output --L 500 --npart 256   # all the figures below</pre>
  </div>
</div>
Before you start, increase <code>k_max</code> in <code>Utils.h</code> to about $30/{\rm Mpc}$: halos and halofit need $P(k)$ on much smaller scales than the CMB did.
</p>

<h2 class="entry-title" id="Linear">The mass function from linear theory</h2>
<p>
Implement $\sigma(M)$, $f_{\rm PS}$, $f_{\rm ST}$ and $dn/d\ln M$ in <code>HaloMassFunction.cpp</code>. The constructor tabulates $\ln\sigma(\ln M)$ as a spline, so that $d\ln\sigma/d\ln M$ is just its derivative. Check that $\sigma(R = 8\,{\rm Mpc}/h)$ equals your $\sigma_8$ from Milestone IV. Plot $\sigma(M)$ and both mass functions at $z = 0$, $0.5$ and $1$ (the growth factor comes from $\sigma_8(z)/\sigma_8(0)$ of your code). How fast does the number of $10^{15}\,M_\odot/h$ clusters drop with redshift, and why is that so much faster than for $10^{12}\,M_\odot/h$ halos?
</p>
<p>
Then implement the three halofit numbers in <code>Halofit.cpp</code> and plot $P_{\rm NL}/P_{\rm L}$ at $z = 0$, $0.5$, $1$ and $2$. Find the scale where non-linearity sets in, roughly where $\Delta^2_L(k) = k^3P_L/2\pi^2 = 1$, and how it moves with redshift.
</p>

<h2 class="entry-title" id="NBody">The particle-mesh N-body code</h2>
<p>
The structure of the code is given: the <code>Mesh</code> class wraps FFTW, <code>run()</code> does the time stepping and writes the output, and the friends-of-friends finder has its book-keeping in place. You implement the physics, in this order, testing each part before you go on:
<ol>
  <li><b>Initial conditions</b> (<code>initial_conditions</code>). Multiply the Fourier-transformed white noise by $\sqrt{N^3P(k)/L^3}$, compute the three components of ${\bf \Psi}$ with inverse FFTs, and place the particles with the Zel'dovich approximation. <i>Test:</i> the power spectrum of the initial conditions (<code>pk_z49.00.txt</code>, column <code>P_raw</code>) should agree with $D(z=49)^2P(k)$ up to sample variance.</li>
  <li><b>Cloud-in-cell assignment and interpolation</b> (<code>cic_density</code>, <code>cic_interpolate</code>). See <a href="theory_nonlinear.php#density" style="display: inline">Algorithms for density assignment</a>. <i>Test:</i> the mean of $\delta$ over the grid must be zero.</li>
  <li><b>Gravity</b> (in <code>kick</code>). Multiply $\delta({\bf k})$ by $-\tfrac{3}{2}\Omega_M/k^2$ and by $-ik_i$ for each force component. <i>Test:</i> one particle in an empty box: the force on test particles should fall as $1/r^2$ beyond about two mesh cells.</li>
  <li><b>Time stepping</b> is supplied. <i>Test:</i> run the small box ($64^3$ particles) and check that $P(k)$ on the largest scales grows as $D(a)^2$ between the outputs, to within a few percent.</li>
</ol>
The default run uses $256^3$ particles on a $512^3$ mesh in a $500\,{\rm Mpc}/h$ box: the particle mass is $6.5\times10^{11}\,M_\odot/h$, the mesh cell is $1\,{\rm Mpc}/h$, and the box holds a few thousand halos above $10^{14}\,M_\odot/h$. It needs about 2 GB of memory. Outputs are written at $z = 3$, $2$, $1$, $0.5$ and $0$. Make density slices like Figure 1 from the <code>slice_z*.bin</code> files (512&times;512 floats).
</p>

<h2 class="entry-title" id="Pofk">The non-linear power spectrum</h2>
<p>
Implement the estimator in <code>power_spectrum</code>: average $|\delta({\bf k})|^2$ in shells of $|{\bf k}|$, divide by the square of the CIC window function and subtract the shot noise $L^3/N_{\rm part}$ (see <a href="theory_nonlinear.php#powerest" style="display: inline">Algorithms for power-spectrum estimation</a>). Plot $P(k)$ from the simulation at $z = 2$, $1$, $0.5$ and $0$ together with linear theory and halofit, and the ratio to halofit.
</p>
<p align="center">
<img src="images/milestone5_pofk.png" width="60%"><br>
Figure 3: The power spectrum from the sample solution (points) compared with linear theory (dashed) and halofit (solid), and the ratio to halofit.
</p>
<p>
What to expect: on large scales the simulation follows linear theory, scattered by sample variance (there are few modes with $k \lt 0.05\,h/{\rm Mpc}$ in the box). Around $k \sim 0.1$&ndash;$0.2\,h/{\rm Mpc}$ the power rises above linear theory, and the boost grows with time. In the sample solution (Figure 3) the simulation agrees with halofit to within about 5% at $z = 0$ (10% at $z = 1$) for $0.1 \lt k \lt 1\,h/{\rm Mpc}$, which is about as good as halofit itself. At higher $k$ it falls below, because the CIC assignment and the $1\,{\rm Mpc}/h$ mesh cells smooth the force; beyond the particle Nyquist frequency $\pi N_{\rm part}/L = 1.6\,h/{\rm Mpc}$ the measurement means little. Explain what limits the simulation at small scales (the mesh cell size and the particle shot noise) and at large scales (the box size).
</p>

<h2 class="entry-title" id="Halos">Finding halos and measuring the mass function</h2>
<p>
Implement the pair linking in <code>friends_of_friends</code> (see <a href="theory_nonlinear.php#halo" style="display: inline">Algorithms for halo-finding</a>). The particles are already sorted into cells as big as the linking length, so only neighbouring cells have to be searched, and a union-find structure collects the groups. Halos with fewer than 20 particles are discarded. Measure $dn/d\ln M$ in bins of 0.2 dex with Poisson errors, average a few seeds, and compare with Press-Schechter and Sheth-Tormen.
</p>
<p align="center">
<img src="images/milestone5_massfunction.png" width="60%"><br>
Figure 4: The FoF halo mass function from the sample solution at $z = 0$ and $1$ for the default $512^3$ mesh (filled) and a $768^3$ mesh (open), same initial conditions, compared with Sheth-Tormen (solid) and Press-Schechter (dashed).
</p>
<p>
What to expect: Press-Schechter predicts too many halos around $M_*$ and far too few massive clusters, by a factor of 10 or more at $10^{15}\,M_\odot/h$ at $z = 1$. Sheth-Tormen does much better, but large high-resolution simulations find 10&ndash;30% <i>more</i> FoF clusters than Sheth-Tormen (e.g. <a href="https://arxiv.org/abs/0907.0019" style="display: inline">Crocce et al. 2010</a>), and that is what the sample solution finds with a $768^3$ mesh (Figure 4). With the default $512^3$ mesh there are more clusters still, up to twice the Sheth-Tormen value at $z = 1$. The reason is the force resolution: when the mesh cell ($1\,{\rm Mpc}/h$) is much larger than the linking length ($0.4\,{\rm Mpc}/h$), halos are puffy, and FoF links them to the surrounding filaments and to each other. For the mass function, use <code>./nbody pk_lin_z0.txt output 500 256 768</code> if your computer has 4&ndash;5 GB of free memory (it takes 2&ndash;3 times longer). At the low-mass end the counts drop below the prediction because halos with fewer than about 50 particles ($3\times10^{13}\,M_\odot/h$) are not resolved, and at the high-mass end the box contains too few clusters for a precise measurement.
</p>

<h2 class="entry-title" id="Clusters">Fitting $\sigma_8$ and $\Omega_M$ to cluster counts</h2>
<p>
Finally we use the mass function as a cosmological probe. The data are the 49 X-ray clusters of the low-redshift sample of the Chandra Cluster Cosmology Project (<a href="https://arxiv.org/abs/0805.2207" style="display: inline">Vikhlinin et al. 2009a</a>; <a href="https://arxiv.org/abs/0812.2720" style="display: inline">2009b</a>), at $0.025 \lt z \lt 0.25$ with masses $M_{500c} = 10^{14}$&ndash;$1.6\times10^{15}\,M_\odot/h$. They come in two files in <code>data/</code>:
<ul>
  <li><code>cccp_lowz_clusters.txt</code>: redshift, $M_{500c}$ and its error, $L_X$ and the name of each cluster.</li>
  <li><code>cccp_lowz_volume.txt</code>: the effective survey volume $V(M)$, the volume in which a cluster of mass $M$ would have been bright enough to be included. We computed it from the survey area (8.14 sr), the flux limit and the luminosity-mass relation with its scatter, as in the paper. It grows from about $2\times10^6$ to $6\times10^8\,({\rm Mpc}/h)^3$ over the mass range, because more massive clusters are brighter and can be seen further away.</li>
</ul>
The expected number of clusters in a mass bin is
$$\mu_i = \int_{\rm bin} \frac{dn}{d\ln M_{500c}}\,V(M_{500c})\,d\ln M_{500c},$$
where we convert Sheth-Tormen from $M_{200m}$ to $M_{500c}$ with the NFW profile and evaluate it at the median redshift of the sample, $z = 0.055$. The counts are Poisson distributed, so
$$-2\ln L = 2\sum_i\left(\mu_i - N_i\ln\mu_i\right) + {\rm const}.$$
<code>./cmb 5</code> maps this on a grid of 8 values of $\Omega_M$ (at fixed $h$ and $\omega_b$) and $\sigma_8$ from 0.5 to 1.1; since $\sigma_8$ only rescales $P(k)$, your Boltzmann code runs once per $\Omega_M$. Plot the 68% and 95% contours ($\Delta\chi^2 = 2.30$ and $6.18$) and the counts with the best-fit prediction.
</p>
<p align="center">
<img src="images/milestone5_clusterfit.png" width="90%"><br>
Figure 5: Left: the CCCP low-z cluster counts with the best-fit Sheth-Tormen prediction. Right: the likelihood contours from the sample solution, with the Planck 2018 best fit.
</p>
<p>
The sample solution gives a best fit $\Omega_M \approx 0.32$, $\sigma_8 \approx 0.73$, with a long degeneracy along $\sigma_8\,(\Omega_M/0.25)^{0.34} \approx 0.79$ (the best $\sigma_8$ goes from 0.86 at $\Omega_M = 0.20$ to 0.61 at $\Omega_M = 0.50$). The predicted counts follow the data in every bin. This agrees with what the CCCP team found from the same clusters, $\sigma_8 = 0.813\,(\Omega_M/0.25)^{-0.47}$, which gives 0.73 at $\Omega_M = 0.31$. The cluster $\sigma_8$ is about 10% below the Planck value 0.81, and Planck sits just outside our 95% contour: this is the well known "$\sigma_8$ tension" from clusters. Part or all of it can come from the masses: X-ray and SZ masses are believed to be biased low by 10&ndash;20%, and raising all masses (and the mass axis of $V(M)$) by 20% moves the best fit to $\sigma_8 \approx 0.80$ at $\Omega_M = 0.30$, close to Planck (see the questions below). The constraint on $\Omega_M$ alone is weak; we only use the shape of the mass function at one redshift.
</p>

<h2 class="entry-title" id="Questions">Interpretation questions</h2>
<ul>
  <li>Why is the abundance of the most massive clusters so sensitive to $\sigma_8$? Estimate $d\ln n/d\ln\sigma_8$ at $10^{15}\,M_\odot/h$ from the Press-Schechter formula, and compare with your numerical result.</li>
  <li>The clusters only constrain a combination $\sigma_8\Omega_M^q$. Explain why with the mass function: what happens to $\bar\rho_M/M$ and to the mass $M$ in a sphere of $8\,{\rm Mpc}/h$ when $\Omega_M$ increases?</li>
  <li>X-ray masses assume hydrostatic equilibrium and are believed to be biased low by 10&ndash;20%. Redo the fit with all masses, and the mass column of the volume file, multiplied by 1.2. How much does $\sigma_8$ move, and does it change the comparison with Planck?</li>
  <li>Press-Schechter fails most for the rare, massive halos. Which assumption of spherical collapse is worst for them, and why does a lower effective threshold $\sqrt{a}\,\delta_c$ help?</li>
  <li>Run the same simulation with a $768^3$ mesh, or in a $250\,{\rm Mpc}/h$ box. Which features of $P(k)$ and of the mass function are converged?</li>
</ul>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Testing">Testing your code</h1>
</header>
<hr/>

<p>
Numbers from the sample solution for the Planck cosmology of Milestone IV ($h = 0.6736$, $\omega_b = 0.02237$, $\omega_c = 0.1200$, $\Omega_M = 0.314$, $\sigma_8 = 0.821$). Yours will differ by a percent or so if your $P(k)$ does.
<table class="table" style="width:auto;margin:auto">
<tr><th>Quantity</th><th>Value</th></tr>
<tr><td>$R(M = 10^{14}\,M_\odot/h)$ for $\Omega_M = 0.3$</td><td>$6.6\,{\rm Mpc}/h$</td></tr>
<tr><td>$\sigma(M = 10^{14}\,M_\odot/h)$</td><td>0.94</td></tr>
<tr><td>$f_{\rm PS}(\nu = 1)$, $f_{\rm ST}(\nu = 1)$</td><td>0.4839, 0.3202</td></tr>
<tr><td>$dn/d\ln M$ at $10^{14}\,M_\odot/h$, $z = 0$ (PS, ST)</td><td>$5.4\times10^{-5}$, $4.2\times10^{-5}\,(h/{\rm Mpc})^3$</td></tr>
<tr><td>$M_{500c}$ for $M_{200m} = 10^{14}\,M_\odot/h$ at $z = 0$</td><td>$4.9\times10^{13}\,M_\odot/h$</td></tr>
<tr><td>Halofit at $z = 0$: $k_\sigma$, $n_{\rm eff}$, $C$</td><td>$0.36\,h/{\rm Mpc}$, $-1.74$, $0.35$</td></tr>
<tr><td>Halofit at $z = 1$: $k_\sigma$, $n_{\rm eff}$, $C$</td><td>$0.87\,h/{\rm Mpc}$, $-2.00$, $0.25$</td></tr>
<tr><td>$P_{\rm halofit}/P_{\rm lin}$ at $z = 0$ for $k = 0.3$, $1$ $h/{\rm Mpc}$</td><td>1.5, 5.9</td></tr>
<tr><td>Particle mass ($256^3$ particles, $L = 500\,{\rm Mpc}/h$)</td><td>$6.5\times10^{11}\,M_\odot/h$</td></tr>
<tr><td>FoF halos with $\geq 20$ particles at $z = 0$ (one seed)</td><td>about 45 000</td></tr>
<tr><td>Run time of the default simulation (4 cores)</td><td>about 6 minutes</td></tr>
</table>
</p>
<p>
We checked the sample solution's $\sigma(M)$ and mass functions against <a href="https://bdiemer.bitbucket.io/colossus/" style="display: inline">COLOSSUS</a> and its halofit against CAMB; both agree to about 1%. If your N-body $P(k)$ does not grow as $D^2$ on large scales, check the factors of $a$ in the kick and drift and the sign of the force. If it is wrong by a constant factor already at $z = 49$, check the normalisation of the initial conditions and of the estimator (FFTW does not normalise).
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Appendix">Appendix: further things to try</h1>
</header>
<hr/>

<ul>
  <li><b>Second-order initial conditions (2LPT)</b> reduce the transients from the Zel'dovich approximation and let you start later. See <a href="theory_nonlinear.php#lpt" style="display: inline">Lagrangian Perturbation Theory</a>.</li>
  <li><b>COLA</b>: integrate only the deviation from 2LPT, which gives accurate large scales with 10&ndash;20 time steps. See <a href="theory_nonlinear.php#poisson" style="display: inline">Fast approximate methods</a>.</li>
  <li><b>Interlacing</b> removes most of the aliasing in the power spectrum estimator close to the Nyquist frequency.</li>
  <li><b>Spherical-overdensity masses</b>: measure $M_{200m}$ and $M_{500c}$ directly around each FoF centre and compare with the NFW conversion.</li>
  <li><b>The Tinker et al. (2008) mass function</b> for spherical-overdensity masses, which CCCP itself used, as an alternative to converting Sheth-Tormen.</li>
  <li><b>Halo bias</b>: cross-correlate the halo positions with the matter field and compare $b(M)$ with the peak-background split prediction from Sheth-Tormen.</li>
  <li><b>The high-redshift CCCP sample</b> (37 clusters at $z \approx 0.55$): adding it measures the growth of structure and constrains dark energy.</li>
</ul>

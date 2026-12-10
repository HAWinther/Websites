<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Grading">Grading</h1>
</header>
<hr/>

<p style="border: 5px solid #FF0000; font-size: 11pt">
In each of the milestones there will be a score associated with every deliverable. The total amount of points for each milestone is 100 points. The grade is computed from A = 92-100 %, B = 77-91 %, C = 58-76 %, D = 46-57 % and E = 40-45 %. We do not score the code implementation separately, but together with the results you obtain (so having minor bugs leading to not perfect results is much better than having perfect results gotten from a code that is not supposed to give correct results). For all the deliverables in the milestone you can get up to 55 points. Thus if you just do the coding, getting correct results and just presenting the bare results then that is enough to get you a D (just short of a C). If you want to do better you need to show that you understand the physics of the results that you are computing and present/discuss everything in a good way. 45 points are given for how you present things in the paper. For each milestone we will grade as follows:
<ul style="border: 5px solid #FF0000; font-size: 11pt">
<li>Introduction and theory background: 10 points</li>
<li>Implementation, numerical methods and tests: 5 points.</li>
<li>Discussion of the results/plots: 30 points.</li>
</ul>
</p>
<p style="border: 5px solid #FF0000; font-size: 11pt">
For the abstract/introduction/conclusion to the whole project there is an additional 15 points. There is 5 points for having relevant citations (and used in a correct/sensible way). There is also a pot of 30 points that you can get as extras in the end (if you did something very good; if you did something extra; etc). There is a total pot of 450 points to be gotten on the whole project, but you get a full score with just 420 points.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Milestone I</h1>
</header>
<hr/>

<p style="border: 5px solid #FF0000; font-size: 11pt">
<!-- The deliverables are the following (for the old 2021 version see <a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v21/forelesningsvideoer/miestone1.pdf" style="display: inline">this PDF</a>). There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report: -->
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report:
<ul style="border: 5px solid #FF0000; font-size: 11pt">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement all the required functions in the template: $H(x)$, $\mathcal{H}(x)$, $\frac{d\mathcal{H}(x)}{dx}$, $\frac{d^2\mathcal{H}(x)}{dx^2}$, $\eta(x)$, $\Omega_i(x)$ (for b,CDM,$\gamma$,$\nu$,$\Lambda$) and distance functions $d_L$ (luminosity distance), $d_A$ (angular diameter distance) and $\chi$ (conformal distance). Solve ODEs and make splines for $\eta(x)$ and $t(x)$. When you are done with everything run the MCMC fits and produce plots.</li>
  <li>Plots that demonstrate that your code works properly: $\frac{1}{\mathcal{H}}\frac{d\mathcal{H}(x)}{dx}$, $\frac{1}{\mathcal{H}}\frac{d^2\mathcal{H}(x)}{dx^2}$ and $\frac{\eta(x)\mathcal{H}(x)}{c}$ compared with analytical expectations in different regimes. (10p)</li>
  <li>Plot of the conformal Hubble factor $\mathcal{H}(x)$. (5p)</li>
  <li>Plot of cosmic time $t(x)$ and conformal time $\eta(x)/c$. (10p)</li>
  <li>Plot of density parameters $\Omega_b(x) + \Omega_{\rm CDM}(x)$, $\Omega_\gamma(x) + \Omega_\nu(x)$ and $\Omega_{\Lambda}(x)$ together. (5p)</li>
  <li>Plot of the luminosity distance versus redshift with <a href="data/supernovadata.txt" style="display: inline">data from supernova observations</a> (taken from <a href="https://arxiv.org/abs/1401.4064" style="display: inline">Betoule et al. 2014</a>) overplotted (see header line for file-format). (5p)</li>
  <li>Plots from MCMC fits to supernova data. 1) the $1\sigma$ constraints from MCMC fits to supernova data in the $\Omega_\Lambda$ vs $\Omega_M$ plane 2) the posterior PDF (the histogram of accepted samples) of the Hubble parameter $H_0$. (10p)</li>
  <li>Remember to use sensible units in the plots (e.g. 100km/s/Mpc for $H$, Mpc/Gpc for distances and Gyr for times).</li>
  <li>Present (e.g. make a table) the times (both $x$, redshift $z$ and $t$) for when we have 1) radiation-matter equality 2) matter-dark energy equality and 3) when the Universe starts to accelerate. Additionally present the age of the Universe today ($t(x=0)$) and the value for conformal time today ($\eta(x=0)/c$). Note that matter means baryons+CDM and radiation means photons+massless neutrinos. You can find the expressions for these times analytically and then use this to compute the numerical values or solve numerically if you prefer this. Mark these as vertical lines in the plots where relevant (if it's relevant for discussing the plot). These values will be useful also in future milestones to understand/explain results. (10p)</li>
</ul>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Milestone II</h1>
</header>
<hr/>

<p style="border: 5px solid #FF0000; font-size: 11pt">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report:
</p>

<ul style="border: 5px solid #FF0000; font-size: 11pt">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement the Saha equation, the RHS of the Peebles equation and solve the ODE to get $X_e$. Solve the ODE for $\tau$ and compute the visibility function $g$ from this.</li>
  <li>Plot of $X_e(x)$ from the Peebles equation compared with the results of the Saha equation. (15p).</li>
  <li>Plot of $\tau(x)$, $-\tau^{\prime}(x)$ and $\tau^{\prime\prime}(x)$ (10p).</li>
  <li>Plot of $\tilde{g}(x)$, $\tilde{g}^{\prime}(x)$ and $\tilde{g}^{\prime\prime}(x)$ (appropriately scaled so that they fit into the same plot) (10p).</li>
  <li>Compute the times ($x_{\rm decoupling}$, $z_{\rm decoupling}$, $t_{\rm decoupling}$) for the last scattering surface and for when recombination happens. You can use the definition $\tau = 1$ or as the time when visibility function peaks for when last scattering happens. You can use the definition $X_e = 0.1$ for when recombination happens. Compare these numbers with the prediction from the Saha equation. Compute the freeze-out abundance of free electrons today $X_e(x=0)$. If you include reionization compute these numbers with reionization turned off (15p).</li>
  <li>Compute the sound-horizon at decoupling $r_s$ (5p).</li>
</ul>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Milestone III</h1>
</header>
<hr/>

<p style="border: 5px solid #FF0000; font-size: 11pt">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report:
<ul style="border: 5px solid #FF0000; font-size: 11pt">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement all the required functions in the template to solve the ODE system for the perturbations.</li>
  <li>For the plots below choose 3-4 values of the wavenumber $k$ that shows modes that enter the horizon in different eras. We want to see the three main regimes: large-scales (i.e., unaffected by causal physics), small-scales (i.e., early oscillations with subsequent damping), and intermediate scales (i.e., scales that have just undergone a few oscillations).</li>
  <li>Plot of the density perturbations $\delta_\gamma = 4\Theta_0$, $\delta_{\rm CDM}$ and $\delta_b$ (and $\delta_\nu = 4\mathcal{N}_0$ if you include neutrinos) (20p).</li>
  <li>Plot of the velocity perturbations $v_\gamma=-3\Theta_1$, $v_{\rm CDM}$ and $v_b$ (and $v_\nu=-3\mathcal{N}_1$ if you include neutrinos) (20p).</li>
  <li>Plot of the photon quadrupole $\Theta_2$ (and $\mathcal{N}_2$ if you include neutrinos) (5p).</li>
  <li>Plot of the gravitational potential $\Phi$ and the sum $\Phi+\Psi$ (10p).</li>
  <li>Plot of the polarization multipoles $\Theta_{P0}$, $\Theta_{P1}$ and $\Theta_{P2}$ if you include polarization.</li>
</ul>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Milestone IV</h1>
</header>
<hr/>

<p style="border: 5px solid #FF0000; font-size: 11pt">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report:
<ul style="border: 5px solid #FF0000; font-size: 11pt">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement all the required functions in the template to solve for the multipoles and the power-spectra.</li>
  <li>Plot of the transfer function $\Theta_\ell(k)$ for a few different values of $\ell$. Hint: use an "appropriate" $x$-axis (e.g. $k\eta_0$) (10p).</li>
  <li>Plot of the integrand of the $C_\ell$ integral $|\Theta_\ell(k)|^2/k$ for a few different values of $\ell$ (10p).</li>
  <li>Plot of the CMB power-spectrum. Optional (but recommended as it's useful for debugging): include the contribution to $C_\ell$ from each individual components in the source function (SW, ISW, doppler and polarization term; you simply set the other terms to zero in your source function and run the code as usual) (20p).</li>
  <li>Plot of the matter power-spectrum today with the equality scale $k_{\rm eq}$ marked in (10p).</li>
  <li>Compare the results you get for the fiducial cosmology to the Planck spectrum (<a href="data/planck_cell_low.txt" style="display: inline">low $\ell$ TT data</a>, <a href="data/COM_PowerSpect_CMB-TT-binned_R3.01.txt" style="display: inline">high $\ell$ TT data</a>, <a href="data/COM_PowerSpect_CMB-EE-binned_R3.02.txt" style="display: inline">high $\ell$ EE data</a> and <a href="data/COM_PowerSpect_CMB-TE-binned_R3.02.txt" style="display: inline">high $\ell$ TE data</a> - see headerline for fileformat, the power-spectrum $D_\ell$ in those files are $\ell(\ell+1)C_\ell/(2\pi)$ in units of $\mu K^2$). Master students only need to compare to the low $\ell$ data (5p).</li>
  <li>Plot of the EE and TE polarization spectrum if you include polarization.</li>
</ul>
</p>
<p> 


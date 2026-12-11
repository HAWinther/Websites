<!DOCTYPE html>
<html lang="en-US">

  <head>

  <!-- Include head from file -->
  <?php include('head.php'); ?>

  <!-- Set title and description -->
  <title>Online Calculator for the Background, Recombination, Perturbations and Power Spectra</title>
  <meta name="description" content="Compute the background evolution, the recombination history, the perturbations and the CMB and matter power spectra of a FLRW universe in your browser and download the data">

  <style>
    .bgc-root { --surface-1:#ffffff; --text-primary:#191919; --text-secondary:#666666; --grid:#e6e6e6; --axis:#999999;
                --s1:#257de0; --s2:#f47230; --s3:#00b894; --s4:#f2a600; color: var(--text-primary); }
    .bgc-root table.bgc-in td { padding: 3px 8px; vertical-align: middle; }
    .bgc-root table.bgc-in input { width: 9em; }
    .bgc-root table.bgc-out { border-collapse: collapse; margin: 0.5em 0 1em 0; }
    .bgc-root table.bgc-out td, .bgc-root table.bgc-out th { padding: 3px 10px; border-bottom: 1px solid var(--grid); text-align: right; font-variant-numeric: tabular-nums; }
    .bgc-root table.bgc-out th { text-align: center; }
    .bgc-root table.bgc-out td:first-child { text-align: left; }
    .bgc-root .bgc-plot { position: relative; margin: 0 0 24px 0; }
    .bgc-root .bgc-plot h4 { margin: 0 0 4px 0; font-size: 15px; }
    .bgc-root .bgc-legend { font-size: 13px; color: var(--text-primary); margin-bottom: 2px; min-height: 18px; }
    .bgc-root .bgc-legend span.sw { display: inline-block; width: 18px; height: 0; border-top: 2px solid; vertical-align: middle; margin: 0 4px 0 10px; }
    .bgc-root .bgc-legend span.sw.dot { width: 8px; height: 8px; border: none; border-radius: 50%; }
    .bgc-root .bgc-caption { font-size: 13px; color: var(--text-secondary); margin-top: 2px; }
    .bgc-root svg { width: 100%; height: auto; display: block; background: var(--surface-1); font-family: inherit; }
    .bgc-root svg text { fill: var(--text-secondary); font-size: 12px; }
    .bgc-root .bgc-tip { position: absolute; pointer-events: none; background: rgba(255,255,255,0.96); border: 1px solid #ccc; border-radius: 4px;
                         padding: 4px 8px; font-size: 12px; color: var(--text-primary); white-space: nowrap; display: none; z-index: 5; box-shadow: 0 1px 4px rgba(0,0,0,0.15); }
    .bgc-root .bgc-tip i.sw { display: inline-block; width: 10px; height: 3px; margin-right: 5px; vertical-align: middle; }
    .bgc-root #bgc_error { color: #c0392b; font-weight: bold; }
    .bgc-root button { margin-right: 8px; }
  </style>

  </head>

  <body>

  <!-- Include page header from file -->
  <?php include('header.php'); ?>

  <div class="page-wrap">
    <main id="main" class="site-main" role="main">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12 body-text-markup bgc-root">

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="calc.php#run">1. Compute Background Evolution</a><br>
<a href="calc.php#recomb">2. Compute Recombination History</a><br>
<a href="calc.php#perturbations">3. Compute Perturbations (one k)</a><br>
<a href="calc.php#spectra">4. Compute the CMB and Matter Power Spectra</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="run">Compute Background Evolution</h1>
</header>
<hr/>

<p>
This calculator solves the background equations of <a href="milestone1.php" style="display: inline">Milestone I</a> directly in your browser (nothing is sent to a server, so it is instant). Use it to check your own code: run it with the same parameters as you use, download the data and compare it with your own output. The file has the same first ten columns as <code>cosmology.txt</code> in the template code, in the same SI units.
</p>

<p>
What is computed (with $x = \ln a$):
$$\mathcal{H}(x) = H_0\sqrt{(\Omega_{b}+\Omega_{\rm CDM})e^{-x} + (\Omega_\gamma+\Omega_\nu)e^{-2x} + \Omega_k + \Omega_{\Lambda}\,\frac{\rho_{\rm DE}(x)}{\rho_{\rm DE,0}}\,e^{2x}},$$
$$\frac{d\eta}{dx} = \frac{c}{\mathcal{H}},\qquad \frac{dt}{dx} = \frac{1}{H},\qquad \eta(x_{\rm start}) = \frac{c}{\mathcal{H}(x_{\rm start})},\qquad t(x_{\rm start}) = \frac{1}{2H(x_{\rm start})},$$
with $\Omega_\gamma = 2\cdot\frac{\pi^2}{30}\frac{(k_bT_{\rm CMB})^4}{\hbar^3c^5}\cdot\frac{8\pi G}{3H_0^2}$, $\Omega_\nu = N_{\rm eff}\frac{7}{8}\left(\frac{4}{11}\right)^{4/3}\Omega_\gamma$ (massless neutrinos) and $\Omega_\Lambda = 1 - \Omega_b - \Omega_{\rm CDM} - \Omega_k - \Omega_\gamma - \Omega_\nu$. The equations are integrated with a 4th order Runge-Kutta method from $a = 10^{-8}$ with step $\Delta x = 10^{-3}$. The comoving distance is $\chi = \eta_0 - \eta$, and the angular diameter and luminosity distances are $d_A = a\,r$ and $d_L = r/a$ with $r = \chi\,\frac{\sinh(\sqrt{|\Omega_k|}H_0\chi/c)}{\sqrt{|\Omega_k|}H_0\chi/c}$ ($\sin$ for $\Omega_k < 0$). As an extra we also solve for the linear growth factor of matter, $D'' + (1 + \frac{\mathcal{H}'}{\mathcal{H}})D' = \frac{3}{2}\Omega_{M}(x)D$, which you will need in Milestone III.
</p>

<p>
Dark energy is a cosmological constant by default. You can also use the <a href="theory_background.php#cpl" style="display: inline">CPL</a> parametrisation $w = w_0 + w_a(1-a)$, for which $\rho_{\rm DE}\propto e^{-3(1+w_0+w_a)x - 3w_a(1-e^x)}$.
</p>

<table class="bgc-in">
  <tr><td colspan="3"><h3>Parameters</h3></td></tr>
  <tr><td>$h$</td><td><input type="number" step="any" id="bgc_h" value="0.67"></td><td>Hubble parameter, $H_0 = 100h$ km/s/Mpc</td></tr>
  <tr><td>$\Omega_b$</td><td><input type="number" step="any" id="bgc_OmegaB" value="0.05"></td><td>Baryon density today</td></tr>
  <tr><td>$\Omega_{\rm CDM}$</td><td><input type="number" step="any" id="bgc_OmegaCDM" value="0.267"></td><td>Cold dark matter density today</td></tr>
  <tr><td>$\Omega_k$</td><td><input type="number" step="any" id="bgc_OmegaK" value="0.0"></td><td>Curvature density today, $\Omega_k = -kc^2/H_0^2$</td></tr>
  <tr><td>$N_{\rm eff}$</td><td><input type="number" step="any" id="bgc_Neff" value="3.046"></td><td>Effective number of (massless) neutrinos. Use 0 for no neutrinos</td></tr>
  <tr><td>$T_{\rm CMB}$ (K)</td><td><input type="number" step="any" id="bgc_TCMB" value="2.7255"></td><td>CMB temperature today</td></tr>
  <tr><td>$w_0$</td><td><input type="number" step="any" id="bgc_w0" value="-1.0"></td><td>Dark energy equation of state today</td></tr>
  <tr><td>$w_a$</td><td><input type="number" step="any" id="bgc_wa" value="0.0"></td><td>Time variation of $w$</td></tr>
  <tr><td>$\lambda$</td><td><input type="number" step="any" id="bgc_lambdaG" value="1.0"></td><td>Newton's constant $G\to\lambda^2 G$ at fixed physical densities $\omega_i = \Omega_i h^2$, so $H_0 = 100\lambda h$ km/s/Mpc (the <a href="milestone1.php#Models" style="display: inline">varying-$G$ variant</a>)</td></tr>
  <tr><td colspan="3"><h3>Output</h3></td></tr>
  <tr><td>$x_{\rm min}$</td><td><input type="number" step="any" id="bgc_xmin" value="-18.42"></td><td>First point in the plots and the file ($\ge \ln 10^{-8} \approx -18.42$)</td></tr>
  <tr><td>$x_{\rm max}$</td><td><input type="number" step="any" id="bgc_xmax" value="0.0"></td><td>Last point (up to 5 to see the future)</td></tr>
  <tr><td>Points</td><td><input type="number" step="1" id="bgc_npts" value="2000"></td><td>Number of points in the data file (evenly spaced in $x$)</td></tr>
</table>

<p>
<button id="bgc_run" type="button">Compute</button>
<button id="bgc_download" type="button" disabled>Download data</button>
<button id="bgc_reset" type="button">Reset to fiducial</button>
</p>
<p id="bgc_error"></p>

<h3>Key numbers</h3>
<div id="bgc_summary"></div>

<h3>Plots</h3>
<p class="bgc-caption">Move the mouse over a plot to read off the values. The dotted vertical lines mark radiation-matter equality, the onset of acceleration ($\ddot a = 0$, i.e. $\mathcal{H}' = 0$), matter-dark energy equality and today.</p>
<div class="row" id="bgc_plots">
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p1"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p2"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p3"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p4"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p5"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p6"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p7"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="bgc_p8"></div></div>
</div>

<h3>The data file</h3>
<p>
The downloaded file <code>cosmology.txt</code> has a header (lines starting with <code>#</code>) with the parameters, followed by one row per $x$ with the columns:
</p>
<ol>
<li>$x$</li>
<li>$\eta(x)$ (m)</li>
<li>$\mathcal{H}(x)$ (1/s)</li>
<li>$d\mathcal{H}/dx$ (1/s)</li>
<li>$\Omega_b(x)$</li>
<li>$\Omega_{\rm CDM}(x)$</li>
<li>$\Omega_\Lambda(x)$</li>
<li>$\Omega_\gamma(x)$</li>
<li>$\Omega_\nu(x)$</li>
<li>$\Omega_k(x)$</li>
<li>$d^2\mathcal{H}/dx^2$ (1/s)</li>
<li>$t(x)$ (s)</li>
<li>$\chi(x)$ (m)</li>
<li>$d_A(x)$ (m)</li>
<li>$d_L(x)$ (m)</li>
<li>$D(x)$, the growth factor normalised to $D(x=0) = 1$</li>
<li>$f(x) = d\ln D/dx$, the growth rate</li>
</ol>
<p>
The first ten columns are exactly what the template's <code>BackgroundCosmology::output</code> writes, so you can load both files in Python with <code>np.loadtxt</code> and plot your result on top of this one (remember to use the same $x$-range). Agreement to better than about $10^{-4}$ relative is what you should expect from a correct implementation.
</p>

<p>
The supernova data in the luminosity distance plot are the binned JLA data from <a href="https://arxiv.org/abs/1401.4064" style="display: inline">Betoule et al. 2014</a> (<a href="data/supernovadata.txt" style="display: inline">file</a>). In the project you will use the newer Pantheon+ sample.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="recomb">Compute Recombination History</h1>
</header>
<hr/>

<p>
This part solves the recombination history of <a href="milestone2.php" style="display: inline">Milestone II</a> for the cosmological parameters in the table above (all Compute buttons update all sections). As for the background, everything runs in your browser and the file you download can be compared directly with the <code>recombination.txt</code> that your own code writes.
</p>

<p>
What is computed: the free electron fraction $X_e = n_e/n_H$ with $n_H = (1-Y_p)\frac{3H_0^2\Omega_{b0}}{8\pi G m_H a^3}$, from the Saha equation as long as $X_e > 0.99$ and from the Peebles equation after that (no fudge factor, $T_b = T_{\rm CMB 0}/a$). With helium switched on, the Saha phase uses the three Saha equations for H, He and He$^+$ from the <a href="milestone2.php#SahaHelium" style="display: inline">appendix</a>, so $X_e$ starts at $1 + \frac{Y_p}{2(1-Y_p)}\approx 1.16$. With reionization switched on we add the tanh model of the <a href="milestone2.php#Reionization" style="display: inline">reionization appendix</a> (plus He$^{+}$ reionization when helium is on). Then
$$\tau' = -\frac{c\,n_e\sigma_T}{H},\qquad \tau_b' = R\,\tau',\qquad \tilde{g} = -\tau' e^{-\tau},\qquad \frac{ds}{dx} = \frac{c_s}{\mathcal{H}},\quad c_s = c\sqrt{\frac{R}{3(1+R)}},\quad R = \frac{4\Omega_{\gamma 0}}{3\Omega_{b 0}a},$$
with $\tau(0) = \tau_b(0) = 0$. The Peebles equation is integrated with 4th order Runge-Kutta with step $\Delta x = 2.5\cdot 10^{-4}$ and the optical depths are integrated backwards from $x = 0$. Following the Milestone II page, $z_*$ ($\tau = 1$), $z_d$ ($\tau_b = 1$) and the other key numbers are always computed <i>without</i> reionization.
</p>

<div class="table-responsive">
<table class="bgc-in">
  <tr><td colspan="3"><h3>Parameters</h3></td></tr>
  <tr><td>$Y_p$</td><td><input type="number" step="any" id="rec_Yp" value="0.245"></td><td>Primordial helium mass fraction (it always enters through $n_H = (1-Y_p)n_b$)</td></tr>
  <tr><td>Helium</td><td><input type="checkbox" id="rec_helium" checked></td><td>Use the three Saha equations with helium (off: hydrogen-only Saha)</td></tr>
  <tr><td>Reionization</td><td><input type="checkbox" id="rec_reion" checked></td><td>Add the tanh reionization model to $X_e$</td></tr>
  <tr><td>$z_{\rm reion}$</td><td><input type="number" step="any" id="rec_z_reion" value="8"></td><td>Redshift of hydrogen reionization</td></tr>
  <tr><td>$\Delta z_{\rm reion}$</td><td><input type="number" step="any" id="rec_dz_reion" value="0.5"></td><td>Width of hydrogen reionization</td></tr>
  <tr><td>$z_{\rm He\,reion}$</td><td><input type="number" step="any" id="rec_z_He" value="3.5"></td><td>Redshift of He$^{+}$ reionization (only with helium)</td></tr>
  <tr><td>$\Delta z_{\rm He\,reion}$</td><td><input type="number" step="any" id="rec_dz_He" value="0.5"></td><td>Width of He$^{+}$ reionization</td></tr>
  <tr><td>Fudge factor $f$</td><td><input type="number" step="any" id="rec_fudge" value="1.0"></td><td>Multiplies $\alpha^{(2)}$ in the Peebles equation (1 = no fudge; Recfast uses 1.14)</td></tr>
  <tr><td colspan="3"><h3>Output</h3></td></tr>
  <tr><td>$x_{\rm min}$</td><td><input type="number" step="any" id="rec_xmin" value="-18.42"></td><td>First point in the data file (the last point is $x = 0$)</td></tr>
  <tr><td>Points</td><td><input type="number" step="1" id="rec_npts" value="5000"></td><td>Number of points in the data file (evenly spaced in $x$)</td></tr>
</table>
</div>

<button id="rec_run" type="button">Compute</button>
<button id="rec_download" type="button" disabled>Download data</button>
<button id="rec_reset" type="button">Reset to fiducial</button>
<button id="rec_planck" type="button">Planck 2018 check</button>

<p id="rec_error" style="color: #c0392b; font-weight: bold;"></p>

<p>
The <i>Planck 2018 check</i> button sets $h = 0.6736$, $\omega_b = 0.02237$, $\omega_c = 0.1200$ in the background table, turns helium off and computes. You should then get the numbers in the table on the <a href="milestone2.php" style="display: inline">Milestone II</a> page: $z_* = 1090.0$, $z_d = 1060.1$, $r_s = 144.43$ Mpc, $r_d = 147.08$ Mpc and $100\,\theta_* = 1.0395$.
</p>

<h3>Key numbers (without reionization)</h3>
<div id="rec_summary"></div>

<h3>Plots</h3>
<div class="row" id="rec_plots">
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="rec_p1"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="rec_p2"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="rec_p3"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="rec_p4"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="rec_p5"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="rec_p6"></div></div>
</div>

<h3>The data file</h3>
<p>
The downloaded file <code>recombination.txt</code> has a header with the parameters, followed by one row per $x$ with the columns:
</p>
<ol>
<li>$x$</li>
<li>$X_e(x)$</li>
<li>$n_e(x)$ (1/m$^3$)</li>
<li>$\tau(x)$</li>
<li>$\tau'(x)$</li>
<li>$\tau''(x)$</li>
<li>$\tilde{g}(x)$</li>
<li>$\tilde{g}'(x)$</li>
<li>$\tilde{g}''(x)$</li>
<li>$X_e(x)$ from the Saha equation alone</li>
<li>$\tau(x)$ without reionization</li>
<li>$\tau_b(x)$ without reionization</li>
<li>$s(x)$, the sound horizon (m)</li>
</ol>
<p>
The first nine columns are what the template's <code>RecombinationHistory::output</code> writes (with derivatives taken with respect to $x$), so you can plot your own file on top of this one. Expect agreement to well below a percent; the largest differences are usually in $\tau''$ and $\tilde{g}''$ (which are sensitive to how you take derivatives) and in $X_e$ at late times.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="perturbations">Compute Perturbations (one k)</h1>
</header>
<hr/>

<p>
This part solves the Einstein-Boltzmann equations of <a href="milestone3.php" style="display: inline">Milestone III</a> for a single wavenumber $k$, using the background and the recombination history computed above (all Compute buttons update all sections). The equations, initial conditions and tight coupling approximation are exactly those on the Milestone III page, with $\Psi = -1/(\frac{3}{2}+\frac{2f_\nu}{5})$ initially. Tight coupling ends when $|\tau'| = 10\max(1, ck/\mathcal{H})$, but no later than $x = -8.3$. The ODEs are solved from $a = 10^{-8}$ with an adaptive implicit (Rosenbrock) method of fourth order with relative tolerance $10^{-5}$. The equations are linear, $y' = A(x)y$, so the Jacobian $A$ is known exactly. An implicit method is needed because the system is stiff (see the remark about stiff solvers on the Milestone III page): an explicit method like Runge-Kutta would have to take steps of order $(\mathcal{H}/ck)^2$ after tight coupling. Solving takes about 0.1 s for $k = 0.1/$Mpc and 1&ndash;2 s for $k = 0.5/$Mpc.
</p>

<div class="table-responsive">
<table class="bgc-in">
  <tr><td colspan="3"><h3>Parameters</h3></td></tr>
  <tr><td>$k$ (1/Mpc)</td><td><input type="number" step="any" id="pert_k" value="0.1"></td><td>Wavenumber, between $10^{-5}$ and $1$/Mpc (note: not $h$/Mpc)</td></tr>
  <tr><td>Polarization</td><td><input type="checkbox" id="pert_polarization" checked></td><td>Include the polarization multipoles $\Theta^P_\ell$</td></tr>
  <tr><td>Neutrinos</td><td><input type="checkbox" id="pert_neutrinos" checked></td><td>Include the neutrino multipoles $\mathcal{N}_\ell$ (without them, set $N_{\rm eff} = 0$ in the background as well)</td></tr>
  <tr><td>$\ell_{\rm max}+1$</td><td><input type="number" step="1" id="pert_lmax" value="8"></td><td>Number of photon (and neutrino) multipoles, $\ell = 0, 1, \ldots$ (at least 4)</td></tr>
  <tr><td colspan="3"><h3>Output</h3></td></tr>
  <tr><td>Points</td><td><input type="number" step="1" id="pert_npts" value="5000"></td><td>Number of points in the data file (evenly spaced in $x$ from $\ln 10^{-8}$ to 0)</td></tr>
</table>
</div>

<button id="pert_run" type="button">Compute</button>
<button id="pert_download" type="button" disabled>Download data</button>
<button id="pert_reset" type="button">Reset to default</button>

<p id="pert_error" style="color: #c0392b; font-weight: bold;"></p>

<h3>Key numbers</h3>
<div id="pert_summary"></div>

<h3>Plots</h3>
<div class="row" id="pert_plots">
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p1"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p2"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p3"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p4"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p5"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p6"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p7"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="pert_p8"></div></div>
</div>

<h3>The data file</h3>
<p>
The downloaded file <code>perturbations_k&lt;k&gt;.txt</code> has a header with the parameters, followed by one row per $x$ with the columns:
</p>
<ol>
<li>$x$</li>
<li>$\Theta_0$</li>
<li>$\Theta_1$</li>
<li>$\Theta_2$</li>
<li>$\Phi$</li>
<li>$\Psi$</li>
<li>$\Pi = \Theta_2 + \Theta^P_0 + \Theta^P_2$</li>
<li>$\tilde{S}_T(k,x)$, the temperature source function of Milestone IV</li>
<li>$\tilde{S}_T(k,x)\,j_5(k(\eta_0-\eta))$</li>
<li>$\tilde{S}_T(k,x)\,j_{50}(k(\eta_0-\eta))$</li>
<li>$\tilde{S}_T(k,x)\,j_{500}(k(\eta_0-\eta))$</li>
<li>$\delta_{\rm CDM}$</li>
<li>$\delta_b$</li>
<li>$v_{\rm CDM}$</li>
<li>$v_b$</li>
<li>$\Theta^P_0$</li>
<li>$\Theta^P_1$</li>
<li>$\Theta^P_2$</li>
<li>$\mathcal{N}_0$</li>
<li>$\mathcal{N}_1$</li>
<li>$\mathcal{N}_2$</li>
<li>$\Delta_M = \frac{c^2k^2\Phi}{\frac{3}{2}\Omega_{M0}H_0^2/a}$, the comoving matter density contrast</li>
</ol>
<p>
The first eleven columns are what the template's <code>Perturbations::output</code> writes. The perturbations themselves should agree with yours to better than a percent until well after recombination. The photon multipoles at late times depend on $\ell_{\rm max}$ (the truncation of the hierarchy reflects power back into the low multipoles), and the source function is more sensitive to numerical details than the rest because it contains derivatives.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="spectra">Compute the CMB and Matter Power Spectra</h1>
</header>
<hr/>

<p>
This part does all of <a href="milestone4.php" style="display: inline">Milestone IV</a> for the background and recombination history above: it solves the perturbations of section 3 (with polarization and neutrinos unless you turn them off below, $\ell_{\rm max}+1 = 8$) for many values of $k$, does the line-of-sight integrals and computes the CMB power spectra $C_\ell^{TT}$, $C_\ell^{EE}$, $C_\ell^{TE}$ and the matter power spectrum $P(k)$ today. It takes 5&ndash;30 seconds depending on your computer (about 10 s on a laptop with 4 cores), so it only runs when you press the button. The work is spread over all the cores of your computer (web workers).
</p>
<p>
The method is the one on the Milestone IV page:
</p>
<ul>
<li>The source functions $\tilde{S}_T(k,x)$ and $\tilde{S}_E(k,x)$ are computed for about 150 values of $k$ up to $k_{\rm max} = 0.3$/Mpc (more for $\ell_{\rm max} > 2000$). The values are spaced logarithmically at the lowest $k$, with $\Delta k = 1.5\cdot 10^{-4}$/Mpc up to $0.01$/Mpc (the late-time sources oscillate in $k$ with a period of about $2\pi/\eta$) and then evenly in $\sqrt{k}$. This is the time-consuming part. The ODEs are solved with relative tolerance $10^{-4}$.</li>
<li>The line-of-sight integrals $\Theta_\ell(k) = \int_{-8.3}^0 \tilde{S}_T(k,x)j_\ell(k(\eta_0-\eta))dx$ and $\Theta^E_\ell(k) = \sqrt{\frac{(\ell+2)!}{(\ell-2)!}}\int \tilde{S}_E(k,x)j_\ell(k(\eta_0-\eta))dx$ use the trapezoid rule with $\Delta x = 0.0025$. They are done for about 65 values of $\ell$ and on a fine $k$-grid with $\Delta k = 2\pi/(6\eta_0)$, interpolating the sources in $k$ with cubic polynomials. The Bessel functions are tabulated with $\Delta z = 0.05$.</li>
<li>$C_\ell = 4\pi\int_0^{k_{\rm max}} P_{\mathcal{R}}(k)\Theta_\ell(k)^2\frac{dk}{k}$ with $P_{\mathcal{R}} = A_s(k/k_{\rm pivot})^{n_s-1}$ and $k_{\rm pivot} = 0.05$/Mpc, and the result is splined to every $\ell$. If you change only $A_s$ or $n_s$ the spectra update instantly (press Enter), since $\Theta_\ell(k)$ does not depend on them.</li>
<li>$P(k) = |\Delta_M(k,x=0)|^2\frac{2\pi^2}{k^3}P_{\mathcal{R}}(k)$, using the same $k$-values plus some extra ones up to $k = 2$/Mpc (for these the radiation multipoles are solved with a loose tolerance, as they don't matter for $\Delta_M$ today).</li>
</ul>
<p>
For the fiducial cosmology the results agree with CAMB (same parameters, no lensing) to better than $1\%$ for TT, about $2\%$ for EE (CAMB uses a more accurate recombination history and a slightly different reionization model) and $0.5\%$ for $P(k)$. The spectra are unlensed, so at high $\ell$ they differ from the Planck data (which include lensing) by a few percent; lensing smooths out the peaks. Curvature is not included in the line-of-sight integrals (they use flat-space Bessel functions), so for $\Omega_K \neq 0$ the spectra are only approximate.
</p>

<div class="table-responsive">
<table class="bgc-in">
  <tr><td colspan="3"><h3>Parameters</h3></td></tr>
  <tr><td>$A_s$</td><td><input type="number" step="any" id="cl_As" value="2.1e-9"></td><td>Amplitude of the primordial power spectrum at $k_{\rm pivot} = 0.05$/Mpc</td></tr>
  <tr><td>$n_s$</td><td><input type="number" step="any" id="cl_ns" value="0.965"></td><td>Spectral index</td></tr>
  <tr><td>$\ell_{\rm max}$</td><td><input type="number" step="1" id="cl_lmax" value="2000"></td><td>Largest multipole, between 100 and 3000</td></tr>
  <tr><td>Accuracy</td><td><select id="cl_acc"><option value="0.8">Fast</option><option value="1" selected>Standard</option><option value="1.6">High</option></select></td><td>Scales the number of $k$-values in both grids</td></tr>
  <tr><td>Polarization</td><td><input type="checkbox" id="cl_polarization" checked></td><td>Include the polarization multipoles $\Theta^P_\ell$ in the perturbations. Without them $\Pi = \Theta_2$, and $C_\ell^{EE}$ and $C_\ell^{TE}$ are only a rough approximation (polarization feeds back on the quadrupole)</td></tr>
  <tr><td>Neutrinos</td><td><input type="checkbox" id="cl_neutrinos" checked></td><td>Include the neutrino multipoles $\mathcal{N}_\ell$ in the perturbations. Without them, set $N_{\rm eff} = 0$ in the background as well, otherwise the neutrinos are in the expansion but not in the perturbations</td></tr>
</table>
</div>

<button id="cl_run" type="button">Compute spectra</button>
<button id="cl_download" type="button" disabled>Download C<sub>&ell;</sub></button>
<button id="cl_pkdownload" type="button" disabled>Download P(k)</button>
<button id="cl_reset" type="button">Reset to default</button>
<span id="cl_progress" style="margin-left: 1em;"></span>

<p id="cl_error" style="color: #c0392b; font-weight: bold;"></p>

<h3>Key numbers</h3>
<div id="cl_summary"><p>Press <i>Compute spectra</i>.</p></div>

<h3>Plots</h3>
<div class="row" id="cl_plots">
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="cl_p1"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="cl_p2"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="cl_p3"></div></div>
  <div class="col-xs-12 col-md-6"><div class="bgc-plot" id="cl_p4"></div></div>
</div>

<h3>The data files</h3>
<p>
<code>cells.txt</code> has a header with the parameters and one row per $\ell$ with the columns $\ell$, $D_\ell^{TT}$, $D_\ell^{EE}$ and $D_\ell^{TE}$, where $D_\ell = \ell(\ell+1)C_\ell/(2\pi)$ in $\mu{\rm K}^2$ (the same units as the Planck data files). <code>pofk.txt</code> has the columns $k$ in $h$/Mpc and $P(k)$ in $({\rm Mpc}/h)^3$.
</p>

<script type="text/javascript">
// The computational core. It is a self-contained function so that it can also be run inside web workers.
function CMBCORE(){
  "use strict";

  //====================================================
  // Physical constants (same values as Utils.h in the template)
  //====================================================
  var C = { Mpc: 3.08567758e22, kb: 1.38064852e-23, c: 2.99792458e8, G: 6.67430e-11, hbar: 1.054571817e-34 };
  C.H0_over_h = 1e5 / C.Mpc;
  C.Gyr = 1e9 * 365.25 * 24 * 3600;
  C.Gpc = 1e3 * C.Mpc;
  var X_START = Math.log(1e-8);
  var DX = 1e-3;

  //====================================================
  // Background solver
  //====================================================
  function computeBackground(p){
    // G -> lambda^2 G at fixed physical densities omega_i = Omega_i h^2: H -> lambda H, and rho_crit = 3H0^2/(8 pi G) does not change
    var lambdaG = (p.lambdaG === undefined) ? 1.0 : p.lambdaG, Geff = lambdaG * lambdaG * C.G;
    var H0 = p.h * lambdaG * C.H0_over_h;
    var OmegaR  = 2.0 * Math.PI * Math.PI / 30.0 * Math.pow(C.kb * p.TCMB, 4) / (Math.pow(C.hbar, 3) * Math.pow(C.c, 5)) * 8.0 * Math.PI * Geff / (3.0 * H0 * H0);
    var OmegaNu = p.Neff * 7.0 / 8.0 * Math.pow(4.0 / 11.0, 4.0 / 3.0) * OmegaR;
    var OmegaLambda = 1.0 - p.OmegaB - p.OmegaCDM - p.OmegaK - OmegaR - OmegaNu;
    var OmegaM = p.OmegaB + p.OmegaCDM;
    var OmegaRtot = OmegaR + OmegaNu;

    // rho_DE(x)/rho_DE0 and its first two derivatives
    function de(x){
      var ex = Math.exp(x);
      var w = p.w0 + p.wa * (1.0 - ex);
      var f = Math.exp(-3.0 * (1.0 + p.w0 + p.wa) * x - 3.0 * p.wa * (1.0 - ex));
      var g = -3.0 * (1.0 + w), gp = 3.0 * p.wa * ex;
      return [f, f * g, f * (g * g + gp)];
    }
    // u = (Hp/H0)^2 and derivatives
    function u3(x){
      var d = de(x), e1 = Math.exp(-x), e2 = Math.exp(-2 * x), ep2 = Math.exp(2 * x);
      var u   = OmegaRtot * e2 + OmegaM * e1 + p.OmegaK + OmegaLambda * d[0] * ep2;
      var up  = -2 * OmegaRtot * e2 - OmegaM * e1 + OmegaLambda * (d[1] + 2 * d[0]) * ep2;
      var upp =  4 * OmegaRtot * e2 + OmegaM * e1 + OmegaLambda * (d[2] + 4 * d[1] + 4 * d[0]) * ep2;
      return [u, up, upp, d[0]];
    }
    function Hp(x){ return H0 * Math.sqrt(u3(x)[0]); }
    function dHpdx(x){ var q = u3(x); return H0 * q[1] / (2 * Math.sqrt(q[0])); }
    function ddHpddx(x){ var q = u3(x); return H0 * (q[2] / (2 * Math.sqrt(q[0])) - q[1] * q[1] / (4 * Math.pow(q[0], 1.5))); }
    function Omegas(x){
      var q = u3(x), u = q[0];
      return { B: p.OmegaB * Math.exp(-x) / u, CDM: p.OmegaCDM * Math.exp(-x) / u, L: OmegaLambda * q[3] * Math.exp(2 * x) / u,
               R: OmegaR * Math.exp(-2 * x) / u, Nu: OmegaNu * Math.exp(-2 * x) / u, K: p.OmegaK / u };
    }

    // Integrate y = [eta, t, D, D'] from X_START to x_end with RK4
    var x_end = Math.max(p.xmax, 0.0);
    var n = Math.ceil((x_end - X_START) / DX) + 1;
    var dx = (x_end - X_START) / (n - 1);
    function rhs(x, y){
      var q = u3(x);
      if(!(q[0] > 0)) throw new Error("H^2 becomes negative at x = " + x.toFixed(3) + " (z = " + (Math.exp(-x) - 1).toPrecision(4) + "). These parameters do not give an expanding universe over the whole range.");
      var hp = H0 * Math.sqrt(q[0]);
      var dlogHp = q[1] / (2 * q[0]);
      var OmM = OmegaM * Math.exp(-x) / q[0];
      return [C.c / hp, Math.exp(x) / hp, y[3], -(1 + dlogHp) * y[3] + 1.5 * OmM * y[2]];
    }
    var X = new Float64Array(n), ETA = new Float64Array(n), T = new Float64Array(n), D = new Float64Array(n), DP = new Float64Array(n);
    var dETA = new Float64Array(n), dT = new Float64Array(n), dDP = new Float64Array(n);
    var aeq = OmegaRtot / OmegaM;
    var y = [C.c / Hp(X_START), 0.5 * Math.exp(X_START) / Hp(X_START), 1.0, 0.0];
    if(OmegaM > 0 && OmegaRtot > 0){ var yy = Math.exp(X_START) / aeq; y[2] = yy + 2.0 / 3.0; y[3] = yy; } // Meszaros solution
    else { y[2] = Math.exp(X_START); y[3] = Math.exp(X_START); }
    for(var i = 0; i < n; i++){
      var x = X_START + i * dx;
      var k1 = rhs(x, y);
      X[i] = x; ETA[i] = y[0]; T[i] = y[1]; D[i] = y[2]; DP[i] = y[3];
      dETA[i] = k1[0]; dT[i] = k1[1]; dDP[i] = k1[3];
      if(i == n - 1) break;
      var y2 = [], y3 = [], y4 = [], j;
      for(j = 0; j < 4; j++) y2[j] = y[j] + 0.5 * dx * k1[j];
      var k2 = rhs(x + 0.5 * dx, y2);
      for(j = 0; j < 4; j++) y3[j] = y[j] + 0.5 * dx * k2[j];
      var k3 = rhs(x + 0.5 * dx, y3);
      for(j = 0; j < 4; j++) y4[j] = y[j] + dx * k3[j];
      var k4 = rhs(x + dx, y4);
      for(j = 0; j < 4; j++) y[j] += dx / 6.0 * (k1[j] + 2 * k2[j] + 2 * k3[j] + k4[j]);
    }
    // Cubic Hermite interpolation on the uniform grid
    function herm(Y, dY, xx){
      var s = (xx - X_START) / dx, i0 = Math.floor(s);
      if(i0 < 0) i0 = 0; if(i0 > n - 2) i0 = n - 2;
      var t = s - i0, t2 = t * t, t3 = t2 * t;
      return (2 * t3 - 3 * t2 + 1) * Y[i0] + (t3 - 2 * t2 + t) * dx * dY[i0] + (-2 * t3 + 3 * t2) * Y[i0 + 1] + (t3 - t2) * dx * dY[i0 + 1];
    }
    var eta  = function(xx){ return herm(ETA, dETA, xx); };
    var t_of = function(xx){ return herm(T, dT, xx); };
    var Dnorm = herm(D, DP, 0.0);
    var D_of  = function(xx){ return herm(D, DP, xx) / Dnorm; };
    var f_of  = function(xx){ return herm(DP, dDP, xx) / herm(D, DP, xx); };
    var eta0 = eta(0.0);
    function chi(xx){ return eta0 - eta(xx); }
    function r_of(xx){
      var ch = chi(xx);
      if(p.OmegaK == 0 || ch == 0) return ch;
      var arg = Math.sqrt(Math.abs(p.OmegaK)) * H0 * ch / C.c;
      return p.OmegaK > 0 ? ch * Math.sinh(arg) / arg : ch * Math.sin(arg) / arg;
    }
    function dA(xx){ return Math.exp(xx) * r_of(xx); }
    function dL(xx){ return r_of(xx) / Math.exp(xx); }

    // Bisection for a sign change of fun on [lo, hi]
    function root(fun, lo, hi){
      var flo = fun(lo), fhi = fun(hi);
      if(!(flo * fhi < 0)) return null;
      for(var it = 0; it < 200; it++){
        var mid = 0.5 * (lo + hi), fm = fun(mid);
        if(flo * fm <= 0){ hi = mid; } else { lo = mid; flo = fm; }
      }
      return 0.5 * (lo + hi);
    }
    var ev = {};
    ev.eq  = (OmegaM > 0 && OmegaRtot > 0) ? Math.log(aeq) : null;
    ev.acc = root(function(xx){ return u3(xx)[1]; }, -5.0, Math.min(x_end, 5.0));
    if(ev.acc === null) ev.acc = root(function(xx){ return u3(xx)[1]; }, -5.0, 5.0);
    ev.mL  = (OmegaLambda != 0) ? root(function(xx){ return OmegaM * Math.exp(-3 * xx) - OmegaLambda * de(xx)[0]; }, -10.0, 5.0) : null;

    return { p: p, H0: H0, Geff: Geff, hH: H0 / C.H0_over_h, OmegaR: OmegaR, OmegaNu: OmegaNu, OmegaLambda: OmegaLambda, OmegaM: OmegaM,
             Hp: Hp, dHpdx: dHpdx, ddHpddx: ddHpddx, Omegas: Omegas, eta: eta, t: t_of, chi: chi, dA: dA, dL: dL,
             D: D_of, f: f_of, eta0: eta0, events: ev };
  }

  //====================================================
  // Recombination solver (Milestone II)
  //====================================================
  // Extra constants (same values as Utils.h in the template)
  C.eV = 1.60217653e-19; C.m_e = 9.10938356e-31; C.m_H = 1.6735575e-27; C.sigma_T = 6.6524587158e-29;
  C.lambda_2s1s = 8.227; C.epsilon_0 = 13.605693122994 * C.eV; C.xhi0 = 24.587387 * C.eV; C.xhi1 = 4.0 * C.epsilon_0;
  C.alpha = 1.0 / 137.0359992; C.yr = 365.25 * 24 * 3600;

  // r = { Yp, helium (bool), reion (bool), z_reion, dz_reion, z_He, dz_He, fudge }
  function computeRecombination(bg, r){
    var H0 = bg.H0, OmegaB = bg.p.OmegaB, OmegaR = bg.OmegaR, TCMB = bg.p.TCMB, Yp = r.Yp;
    if(!(OmegaB > 0)) throw new Error("Recombination needs baryons (OmegaB > 0).");
    var nb0 = 3.0 * H0 * H0 * OmegaB / (8.0 * Math.PI * bg.Geff * C.m_H);
    var fHe = Yp / (4.0 * (1.0 - Yp));
    function nb(x){ return nb0 * Math.exp(-3 * x); }
    function nH(x){ return (1.0 - Yp) * nb(x); }
    function H(x){ return bg.Hp(x) * Math.exp(-x); }
    function kT(x){ return C.kb * TCMB * Math.exp(-x); }
    function Sfac(kt){ return Math.pow(C.m_e * kt / (2 * Math.PI * C.hbar * C.hbar), 1.5); }

    // Saha. Hydrogen only: Xe^2/(1-Xe) = K. With helium: three Saha equations solved for f_e = n_e/n_b by bisection.
    function sahaH(x){
      var kt = kT(x), K = Sfac(kt) * Math.exp(-C.epsilon_0 / kt) / nH(x);
      return K > 1e8 ? 1.0 : 2.0 / (1.0 + Math.sqrt(1.0 + 4.0 / K));
    }
    function sahaHe(x){
      var kt = kT(x), S = Sfac(kt), n = nb(x);
      var e0 = 4 * S * Math.exp(-C.xhi0 / kt), e1 = S * Math.exp(-C.xhi1 / kt), eH = S * Math.exp(-C.epsilon_0 / kt);
      function fe(f){
        var ne = f * n, a = e0 / ne, b = e1 / ne, c = eH / ne;
        var xHep = 1.0 / (1.0 / a + 1.0 + b), xHepp = 1.0 / (1.0 + (1.0 + a) / (a * b)), xHp = 1.0 / (1.0 + 1.0 / c);
        if(!isFinite(xHep)) xHep = 0; if(!isFinite(xHepp)) xHepp = 0;
        return (2 * xHepp + xHep) * Yp / 4 + xHp * (1 - Yp);
      }
      var lo = Math.log(1e-40), hi = Math.log(2.0);
      for(var it = 0; it < 80; it++){
        var m = 0.5 * (lo + hi), f = Math.exp(m);
        if(f - fe(f) > 0) hi = m; else lo = m;
      }
      return Math.exp(0.5 * (lo + hi)) / (1.0 - Yp);
    }
    var saha = (r.helium && Yp > 0) ? sahaHe : sahaH;

    // Peebles equation (no fudge factor unless asked for)
    function peebles(x, X){
      var kt = kT(x), h = H(x), n = nH(x), eps = C.epsilon_0;
      var alpha2 = r.fudge * 64 * Math.PI / Math.sqrt(27 * Math.PI) * C.alpha * C.alpha / (C.m_e * C.m_e) * C.hbar * C.hbar / C.c * Math.sqrt(eps / kt) * 0.448 * Math.log(eps / kt);
      var pref = Sfac(kt);
      var beta = alpha2 * pref * Math.exp(-eps / kt);
      var beta2 = alpha2 * pref * Math.exp(-eps / (4 * kt)); // beta * exp(3 eps/4kT) with the exponents combined
      var n1s = Math.max(1.0 - X, 1e-30) * n;
      var Lalpha = h * Math.pow(3 * eps, 3) / (64 * Math.PI * Math.PI * Math.pow(C.hbar * C.c, 3) * n1s);
      var Cr = (C.lambda_2s1s + Lalpha) / (C.lambda_2s1s + Lalpha + beta2);
      return Cr / h * (beta * (1.0 - X) - n * alpha2 * X * X);
    }
    function Xreion(x){
      if(!r.reion) return 0.0;
      var z = Math.exp(-x) - 1, y = Math.pow(1 + z, 1.5), yre = Math.pow(1 + r.z_reion, 1.5), dy = 1.5 * Math.sqrt(1 + r.z_reion) * r.dz_reion;
      var v = 0.5 * (1 + fHe) * (1 + Math.tanh((yre - y) / dy));
      if(r.helium && Yp > 0) v += 0.5 * fHe * (1 + Math.tanh((r.z_He - z) / r.dz_He));
      return v;
    }

    // Uniform grid in x from X_START to 0
    var n = Math.ceil(-X_START / DX) + 1, dx = -X_START / (n - 1), i, j;
    var X = new Float64Array(n), XE0 = new Float64Array(n), XES = new Float64Array(n), XE = new Float64Array(n);
    for(i = 0; i < n; i++){ X[i] = X_START + i * dx; XES[i] = Math.max(saha(X[i]), 1e-30); }
    var iswitch = n;
    for(i = 0; i < n; i++){ if(XES[i] < 0.99){ iswitch = i; break; } XE0[i] = XES[i]; }
    if(iswitch < n){
      var Xv = XES[iswitch], sub = 4, hs = dx / sub;
      XE0[iswitch] = Xv;
      for(i = iswitch; i < n - 1; i++){
        for(j = 0; j < sub; j++){
          var xx = X[i] + j * hs;
          var k1 = peebles(xx, Xv), k2 = peebles(xx + 0.5 * hs, Xv + 0.5 * hs * k1), k3 = peebles(xx + 0.5 * hs, Xv + 0.5 * hs * k2), k4 = peebles(xx + hs, Xv + hs * k3);
          Xv += hs / 6 * (k1 + 2 * k2 + 2 * k3 + k4);
        }
        if(!(Xv > 0) || !isFinite(Xv)) throw new Error("The Peebles equation became unstable at z = " + fmt(Math.exp(-X[i]) - 1) + ".");
        XE0[i + 1] = Xv;
      }
    }
    for(i = 0; i < n; i++) XE[i] = XE0[i] + Xreion(X[i]);

    // tau' = -c n_e sigma_T / H, tau_b' = R tau', and their integrals from x = 0 backwards
    function build(XEarr){
      var dt = new Float64Array(n), L = new Float64Array(n), ddt = new Float64Array(n), dddt = new Float64Array(n);
      for(i = 0; i < n; i++){ dt[i] = -C.c * XEarr[i] * nH(X[i]) * C.sigma_T / H(X[i]); L[i] = Math.log(-dt[i]); }
      // derivatives of L = ln(-tau') by finite differences (2nd order)
      var Lp = new Float64Array(n), Lpp = new Float64Array(n);
      for(i = 0; i < n; i++){
        if(i == 0){ Lp[i] = (-3 * L[0] + 4 * L[1] - L[2]) / (2 * dx); Lpp[i] = (L[0] - 2 * L[1] + L[2]) / (dx * dx); }
        else if(i == n - 1){ Lp[i] = (3 * L[i] - 4 * L[i - 1] + L[i - 2]) / (2 * dx); Lpp[i] = (L[i] - 2 * L[i - 1] + L[i - 2]) / (dx * dx); }
        else { Lp[i] = (L[i + 1] - L[i - 1]) / (2 * dx); Lpp[i] = (L[i + 1] - 2 * L[i] + L[i - 1]) / (dx * dx); }
        ddt[i] = dt[i] * Lp[i]; dddt[i] = dt[i] * (Lpp[i] + Lp[i] * Lp[i]);
      }
      // integrate (trapezoid with end correction) from x = 0 backwards: tau(x) = -int_x^0 tau' dx
      var tau = new Float64Array(n), taub = new Float64Array(n);
      tau[n - 1] = 0; taub[n - 1] = 0;
      for(i = n - 2; i >= 0; i--){
        var R0 = 4 * OmegaR / (3 * OmegaB * Math.exp(X[i])), R1 = 4 * OmegaR / (3 * OmegaB * Math.exp(X[i + 1]));
        var f0 = dt[i], f1 = dt[i + 1], g0 = ddt[i], g1 = ddt[i + 1];
        tau[i] = tau[i + 1] - dx / 2 * (f0 + f1) - dx * dx / 12 * (g0 - g1);
        var b0 = R0 * f0, b1 = R1 * f1, bp0 = R0 * (g0 - f0), bp1 = R1 * (g1 - f1);
        taub[i] = taub[i + 1] - dx / 2 * (b0 + b1) - dx * dx / 12 * (bp0 - bp1);
      }
      var g = new Float64Array(n), dg = new Float64Array(n), ddg = new Float64Array(n);
      for(i = 0; i < n; i++){
        var e = Math.exp(-tau[i]), t1 = dt[i], t2 = ddt[i], t3 = dddt[i];
        g[i] = -t1 * e; dg[i] = (t1 * t1 - t2) * e; ddg[i] = (-t3 + 3 * t1 * t2 - t1 * t1 * t1) * e;
      }
      return { dtau: dt, ddtau: ddt, tau: tau, taub: taub, g: g, dg: dg, ddg: ddg };
    }
    var full = build(XE);
    var nore = r.reion ? build(XE0) : full;

    // sound horizon s(x) = int c_s/Hp dx with s(x_start) = c_s/Hp(x_start)
    var S = new Float64Array(n);
    function cs(x){ var R = 4 * OmegaR / (3 * OmegaB * Math.exp(x)); return C.c * Math.sqrt(R / (3 * (1 + R))); }
    function dsdx(x){ return cs(x) / bg.Hp(x); }
    S[0] = dsdx(X[0]);
    for(i = 0; i < n - 1; i++){ var xa = X[i]; S[i + 1] = S[i] + dx / 6 * (dsdx(xa) + 4 * dsdx(xa + 0.5 * dx) + dsdx(xa + dx)); }

    // 4-point Lagrange interpolation on the uniform grid
    function interp(Y, x){
      var s = (x - X_START) / dx, i0 = Math.floor(s) - 1;
      if(i0 < 0) i0 = 0; if(i0 > n - 4) i0 = n - 4;
      var t = s - i0, y0 = Y[i0], y1 = Y[i0 + 1], y2 = Y[i0 + 2], y3 = Y[i0 + 3];
      return -y0 * (t - 1) * (t - 2) * (t - 3) / 6 + y1 * t * (t - 2) * (t - 3) / 2 - y2 * t * (t - 1) * (t - 3) / 2 + y3 * t * (t - 1) * (t - 2) / 6;
    }
    function interpLog(Y, x){ // for positive quantities spanning many decades
      var s = (x - X_START) / dx, i0 = Math.floor(s);
      if(i0 < 0) i0 = 0; if(i0 > n - 2) i0 = n - 2;
      var t = s - i0;
      return Math.exp((1 - t) * Math.log(Y[i0]) + t * Math.log(Y[i0 + 1]));
    }
    function F(arrs){
      return { tau: function(x){ return interp(arrs.tau, x); }, dtau: function(x){ return interp(arrs.dtau, x); }, ddtau: function(x){ return interp(arrs.ddtau, x); },
               taub: function(x){ return interp(arrs.taub, x); }, g: function(x){ return interp(arrs.g, x); }, dg: function(x){ return interp(arrs.dg, x); },
               ddg: function(x){ return interp(arrs.ddg, x); } };
    }
    var out = F(full), nr = F(nore);
    out.Xe = function(x){ return interpLog(XE, x); };
    out.Xe_noreion = function(x){ return interpLog(XE0, x); };
    out.Xe_saha = function(x){ return interpLog(XES, x); };
    out.ne = function(x){ return out.Xe(x) * nH(x); };
    out.s = function(x){ return interp(S, x); };
    out.noreion = nr;

    // Derived numbers (always without reionization, as on the Milestone II page)
    function findCross(Y, target, ilo, ihi){ // first crossing going backwards in time from ihi
      for(var k = ihi; k > ilo; k--){
        if((Y[k] - target) * (Y[k - 1] - target) <= 0 && Y[k] != Y[k - 1]){
          var lo = X[k - 1], hi = X[k], flo = interp(Y, lo) - target;
          for(var it = 0; it < 60; it++){ var m = 0.5 * (lo + hi), fm = interp(Y, m) - target; if(flo * fm <= 0) hi = m; else { lo = m; flo = fm; } }
          return 0.5 * (lo + hi);
        }
      }
      return null;
    }
    var i50 = Math.round((-Math.log(51.0) - X_START) / dx);
    var d = {};
    d.x_star = findCross(nore.tau, 1.0, 0, i50);
    d.x_drag = findCross(nore.taub, 1.0, 0, i50);
    var gmax = 0, ipk = 0;
    for(i = 0; i < i50; i++) if(nore.g[i] > gmax){ gmax = nore.g[i]; ipk = i; }
    // refine the peak with a parabola through the three points
    var gm1 = nore.g[ipk - 1], g0 = nore.g[ipk], gp1 = nore.g[ipk + 1], den = gm1 - 2 * g0 + gp1;
    d.x_peak = X[ipk] + (den != 0 ? 0.5 * dx * (gm1 - gp1) / den : 0);
    d.g_peak = g0;
    d.x_half_lo = findCross(nore.g, 0.5 * gmax, 0, ipk);
    var hiHalf = null;
    for(i = ipk; i < i50; i++) if(nore.g[i] < 0.5 * gmax){ hiHalf = findCross(nore.g, 0.5 * gmax, ipk, i); break; }
    d.x_half_hi = hiHalf;
    d.x_Xe_half = findCross(XE0, 0.5, iswitch > 0 ? iswitch - 1 : 0, i50);
    d.x_Xe_half_saha = findCross(XES, 0.5, 0, i50);
    d.x_switch = iswitch < n ? X[iswitch] : null;
    d.Xe_today = XE0[n - 1];
    d.Xe_today_reion = XE[n - 1];
    d.tau_reion = r.reion ? interp(full.tau, -Math.log(51.0)) : 0.0;
    d.rs = d.x_star !== null ? out.s(d.x_star) : null;
    d.rd = d.x_drag !== null ? out.s(d.x_drag) : null;
    d.theta = (d.x_star !== null) ? d.rs / (bg.dA(d.x_star) / Math.exp(d.x_star)) : null;
    // normalisation check of the visibility function: int g dx = 1 - exp(-tau(x_start))
    var I = 0; for(i = 0; i < n - 1; i++) I += 0.5 * dx * (full.g[i] + full.g[i + 1]);
    d.g_integral = I;
    out.derived = d; out.r = r; out.bg = bg; out.fHe = fHe;
    return out;
  }

  //====================================================
  // Perturbations for a single k (Milestone III)
  //====================================================
  // Spherical Bessel function j_l(x): upward recurrence for x > l, Miller's downward recurrence otherwise
  function sphBessel(l, x){
    if(x == 0) return l == 0 ? 1 : 0;
    var j0 = Math.sin(x) / x;
    if(l == 0) return j0;
    var j1 = Math.sin(x) / (x * x) - Math.cos(x) / x;
    if(l == 1) return j1;
    if(x > l){
      var jm = j0, jc = j1;
      for(var n = 1; n < l; n++){ var jp = (2 * n + 1) / x * jc - jm; jm = jc; jc = jp; }
      return jc;
    }
    if(x < 1e-3 * l) return 0; // underflows anyway
    var L = l + Math.ceil(Math.sqrt(40 * l)) + 20, fp = 0, f = 1e-300, res = 0;
    for(var m = L; m > 0; m--){
      var fm = (2 * m + 1) / x * f - fp; fp = f; f = fm;
      if(m - 1 == l) res = f;
      if(Math.abs(f) > 1e250){ f *= 1e-250; fp *= 1e-250; res *= 1e-250; }
    }
    return res * j0 / f;
  }

  // o = { k [1/Mpc], polarization, neutrinos, lmax (number of photon/neutrino multipoles) }
  function computePerturbations(bg, rc, o){
    var t0 = (typeof performance !== "undefined" ? performance.now() : Date.now());
    var c = C.c, H0 = bg.H0, k = o.k / C.Mpc;
    var Og = bg.OmegaR, On = o.neutrinos ? bg.OmegaNu : 0.0, Ob = bg.p.OmegaB, Oc = bg.p.OmegaCDM;
    var lT = o.lmax, lN = o.neutrinos ? o.lmax : 0, pol = o.polarization;
    var iT = 5, iP = 5 + lT, iN = 5 + 2 * lT, nv = 5 + 2 * lT + lN;
    var fnu = o.neutrinos ? bg.OmegaNu / (bg.OmegaR + bg.OmegaNu) : 0.0;

    function Psi_of(x, y){
      var a = Math.exp(x);
      return -y[4] - 12 * H0 * H0 / (c * c * k * k * a * a) * (Og * y[iT + 2] + (lN ? On * y[iN + 2] : 0));
    }
    function fillSlaved(x, y){
      var ckHt = c * k / (bg.Hp(x) * rc.dtau(x)), l;
      y[iT + 2] = (pol ? -8.0 / 15.0 : -20.0 / 45.0) * ckHt * y[iT + 1];
      for(l = 3; l < lT; l++) y[iT + l] = -l / (2 * l + 1) * ckHt * y[iT + l - 1];
      for(l = 0; l < lT; l++) y[iP + l] = 0;
      if(pol){
        y[iP] = 1.25 * y[iT + 2]; y[iP + 1] = -0.25 * ckHt * y[iT + 2]; y[iP + 2] = 0.25 * y[iT + 2];
        for(l = 3; l < lT; l++) y[iP + l] = -l / (2 * l + 1) * ckHt * y[iP + l - 1];
      }
    }
    function initial(x){
      var y = new Float64Array(nv), ckH = c * k / bg.Hp(x), a = Math.exp(x);
      var Psi = -1.0 / (1.5 + 0.4 * fnu);
      y[4] = -(1 + 0.4 * fnu) * Psi;
      y[0] = y[1] = -1.5 * Psi;
      y[2] = y[3] = -0.5 * ckH * Psi;
      y[iT] = -0.5 * Psi; y[iT + 1] = ckH / 6 * Psi;
      if(lN){
        y[iN] = -0.5 * Psi; y[iN + 1] = ckH / 6 * Psi;
        y[iN + 2] = -c * c * k * k * a * a * (y[4] + Psi) / (12 * H0 * H0 * On);
        for(var l = 3; l < lN; l++) y[iN + l] = ckH / (2 * l + 1) * y[iN + l - 1];
      }
      fillSlaved(x, y);
      return y;
    }

    // The equations are linear, y' = A(x) y. Build the matrix A (row-major, nv x nv).
    // tc = true: tight coupling system (Theta_l>=2 and Theta^P are slaved to Theta_1 and have zero rows).
    var psi = new Float64Array(nv), dphi = new Float64Array(nv), qv = new Float64Array(nv), r3 = new Float64Array(nv);
    function buildA(x, tc, A){
      A.fill(0); psi.fill(0); dphi.fill(0);
      var a = Math.exp(x), Hp = bg.Hp(x), ckH = c * k / Hp, dtau = rc.dtau(x), R = 4 * Og / (3 * Ob * a), l, j;
      var alpha = 12 * H0 * H0 / (c * c * k * k * a * a), beta = H0 * H0 / (2 * Hp * Hp);
      var s2 = (pol ? -8.0 / 15.0 : -20.0 / 45.0) * ckH / dtau; // Theta_2 = s2 Theta_1 in tight coupling
      // Psi and Phi'
      psi[4] = -1;
      if(tc) psi[iT + 1] = -alpha * Og * s2; else psi[iT + 2] = -alpha * Og;
      if(lN) psi[iN + 2] = -alpha * On;
      for(j = 0; j < nv; j++) dphi[j] = psi[j];
      dphi[4] += -ckH * ckH / 3;
      dphi[0] += beta * Oc / a; dphi[1] += beta * Ob / a; dphi[iT] += beta * 4 * Og / (a * a);
      if(lN) dphi[iN] += beta * 4 * On / (a * a);
      function row(i){ return i * nv; }
      for(j = 0; j < nv; j++){
        A[row(4) + j] = dphi[j];
        A[row(0) + j] = -3 * dphi[j]; A[row(1) + j] = -3 * dphi[j];
        A[row(2) + j] = -ckH * psi[j];
        A[row(iT) + j] = -dphi[j];
      }
      A[row(0) + 2] += ckH; A[row(1) + 3] += ckH; A[row(2) + 2] += -1;
      A[row(iT) + iT + 1] += -ckH;
      if(lN){
        var eta = bg.eta(x);
        for(j = 0; j < nv; j++){ A[row(iN) + j] = -dphi[j]; A[row(iN + 1) + j] = ckH / 3 * psi[j]; }
        A[row(iN) + iN + 1] += -ckH;
        A[row(iN + 1) + iN] += ckH / 3; A[row(iN + 1) + iN + 2] += -2 * ckH / 3;
        for(l = 2; l < lN - 1; l++){ A[row(iN + l) + iN + l - 1] = ckH * l / (2 * l + 1); A[row(iN + l) + iN + l + 1] = -ckH * (l + 1) / (2 * l + 1); }
        l = lN - 1; A[row(iN + l) + iN + l - 1] = ckH; A[row(iN + l) + iN + l] = -c * (l + 1) / (Hp * eta);
      }
      if(tc){
        var dHp = bg.dHpdx(x), ddtau = rc.ddtau(x), D = (1 + R) * dtau + dHp / Hp - 1;
        // q = [-((1-R)tau' + (1+R)tau'')(3 Theta_1 + v_b) - ckH Psi + (1 - Hp'/Hp) ckH (-Theta_0 + 2 Theta_2) - ckH Theta_0'] / D
        var cq = -((1 - R) * dtau + (1 + R) * ddtau);
        for(j = 0; j < nv; j++) qv[j] = (-ckH * psi[j] - ckH * A[row(iT) + j]) / D;
        qv[iT + 1] += (cq * 3 + (1 - dHp / Hp) * ckH * 2 * s2) / D;
        qv[3] += cq / D;
        qv[iT] += -(1 - dHp / Hp) * ckH / D;
        // v_b' = [-v_b - ckH Psi + R (q + ckH(-Theta_0 + 2 Theta_2) - ckH Psi)] / (1+R)
        for(j = 0; j < nv; j++) r3[j] = (-ckH * psi[j] + R * (qv[j] - ckH * psi[j])) / (1 + R);
        r3[3] += -1 / (1 + R);
        r3[iT] += -R * ckH / (1 + R);
        r3[iT + 1] += R * ckH * 2 * s2 / (1 + R);
        for(j = 0; j < nv; j++){ A[row(3) + j] = r3[j]; A[row(iT + 1) + j] = (qv[j] - r3[j]) / 3; }
      } else {
        var eta2 = bg.eta(x), last = c / (Hp * eta2);
        for(j = 0; j < nv; j++){ A[row(3) + j] = -ckH * psi[j]; A[row(iT + 1) + j] = ckH / 3 * psi[j]; }
        A[row(3) + 3] += -1 + dtau * R; A[row(3) + iT + 1] += 3 * dtau * R;
        A[row(iT + 1) + iT] += ckH / 3; A[row(iT + 1) + iT + 2] += -2 * ckH / 3; A[row(iT + 1) + iT + 1] += dtau; A[row(iT + 1) + 3] += dtau / 3;
        for(l = 2; l < lT - 1; l++){
          A[row(iT + l) + iT + l - 1] = ckH * l / (2 * l + 1); A[row(iT + l) + iT + l + 1] = -ckH * (l + 1) / (2 * l + 1); A[row(iT + l) + iT + l] = dtau;
        }
        l = lT - 1; A[row(iT + l) + iT + l - 1] = ckH; A[row(iT + l) + iT + l] = -(l + 1) * last + dtau;
        // Pi = Theta_2 + Theta^P_0 + Theta^P_2
        var Pi = [iT + 2]; if(pol){ Pi.push(iP); Pi.push(iP + 2); }
        Pi.forEach(function(jj){ A[row(iT + 2) + jj] += -dtau / 10; });
        if(pol){
          A[row(iP) + iP + 1] = -ckH; A[row(iP) + iP] = dtau; Pi.forEach(function(jj){ A[row(iP) + jj] += -dtau / 2; });
          for(l = 1; l < lT - 1; l++){
            A[row(iP + l) + iP + l - 1] = ckH * l / (2 * l + 1); A[row(iP + l) + iP + l + 1] = -ckH * (l + 1) / (2 * l + 1); A[row(iP + l) + iP + l] = dtau;
          }
          Pi.forEach(function(jj){ A[row(iP + 2) + jj] += -dtau / 10; });
          l = lT - 1; A[row(iP + l) + iP + l - 1] = ckH; A[row(iP + l) + iP + l] = -(l + 1) * last + dtau;
        }
      }
    }
    function matvec(A, y, out){
      for(var i = 0; i < nv; i++){ var s = 0, o = i * nv; for(var j = 0; j < nv; j++) s += A[o + j] * y[j]; out[i] = s; }
    }

    // Rosenbrock method (Kaps-Rentrop parameters, 4th order with 3rd order error estimate) with the exact
    // Jacobian A(x). Solutions at the output points are found by cubic Hermite interpolation within each step.
    var nsteps = 0, nrej = 0;
    // Groups for the error control: 0 = Phi, 1 = CDM, 2 = baryons, 3 = photon temperature, 4 = polarization, 5 = neutrinos
    var rf = o.radfac || 1, ngroup = 6, gmax = new Float64Array(6), grp = new Int32Array(nv), gfac = [1, 1, 1, rf, rf, rf];
    grp[4] = 0; grp[0] = 1; grp[2] = 1; grp[1] = 2; grp[3] = 2;
    for(var gi = 0; gi < lT; gi++){ grp[iT + gi] = 3; grp[iP + gi] = 3; }
    for(gi = 0; gi < lN; gi++) grp[iN + gi] = 5;
    function rosen(tc, y, x0, x1, xs, store){
      var GAM = 0.5, A21 = 2, A31 = 48 / 25, A32 = 6 / 25, C21 = -8, C31 = 372 / 25, C32 = 12 / 5,
          C41 = -112 / 125, C42 = -54 / 125, C43 = -2 / 5, B1 = 19 / 9, B2 = 0.5, B3 = 25 / 108, B4 = 125 / 108,
          E1 = 17 / 54, E2 = 7 / 36, E4 = 125 / 108, C1X = 0.5, C2X = -1.5, C3X = 121 / 50, C4X = 29 / 250, A2X = 1, A3X = 0.6;
      var rtol = o.rtol || 1e-5, i, j, kk;
      var J = new Float64Array(nv * nv), Jd = new Float64Array(nv * nv), Ab = new Float64Array(nv * nv), M = new Float64Array(nv * nv), piv = new Int32Array(nv);
      var f0 = new Float64Array(nv), fd = new Float64Array(nv), dfdx = new Float64Array(nv), dy = new Float64Array(nv);
      var g1 = new Float64Array(nv), g2 = new Float64Array(nv), g3 = new Float64Array(nv), g4 = new Float64Array(nv), yt = new Float64Array(nv), ynew = new Float64Array(nv), fnew = new Float64Array(nv);
      function lu(h){
        var s = 1 / (GAM * h);
        for(i = 0; i < nv * nv; i++) M[i] = -J[i];
        for(i = 0; i < nv; i++) M[i * nv + i] += s;
        for(kk = 0; kk < nv; kk++){
          var p = kk, mx = Math.abs(M[kk * nv + kk]);
          for(i = kk + 1; i < nv; i++) if(Math.abs(M[i * nv + kk]) > mx){ mx = Math.abs(M[i * nv + kk]); p = i; }
          piv[kk] = p;
          if(p != kk) for(j = 0; j < nv; j++){ var t = M[p * nv + j]; M[p * nv + j] = M[kk * nv + j]; M[kk * nv + j] = t; }
          var d = M[kk * nv + kk];
          for(i = kk + 1; i < nv; i++){
            var fct = M[i * nv + kk] / d; if(fct == 0) continue; M[i * nv + kk] = fct;
            for(j = kk + 1; j < nv; j++) M[i * nv + j] -= fct * M[kk * nv + j];
          }
        }
      }
      function solve(b){
        for(kk = 0; kk < nv; kk++){ var p = piv[kk]; if(p != kk){ var t = b[p]; b[p] = b[kk]; b[kk] = t; } for(i = kk + 1; i < nv; i++) b[i] -= M[i * nv + kk] * b[kk]; }
        for(i = nv - 1; i >= 0; i--){ var s = b[i]; for(j = i + 1; j < nv; j++) s -= M[i * nv + j] * b[j]; b[i] = s / M[i * nv + i]; }
      }
      var x = x0, h = 1e-3, io = 0;
      while(io < xs.length && xs[io] <= x0){ store(io, x0, y); io++; }
      buildA(x, tc, J); matvec(J, y, f0);
      while(x < x1){
        if(x + h > x1) h = x1 - x;
        var dxd = 1e-5 * h;
        buildA(x + dxd, tc, Jd); matvec(Jd, y, fd);
        for(i = 0; i < nv; i++) dfdx[i] = (fd[i] - f0[i]) / dxd;
        for(;;){
          lu(h);
          for(i = 0; i < nv; i++) g1[i] = f0[i] + h * C1X * dfdx[i];
          solve(g1);
          for(i = 0; i < nv; i++) yt[i] = y[i] + A21 * g1[i];
          buildA(x + A2X * h, tc, Ab); matvec(Ab, yt, dy);
          for(i = 0; i < nv; i++) g2[i] = dy[i] + h * C2X * dfdx[i] + C21 * g1[i] / h;
          solve(g2);
          for(i = 0; i < nv; i++) yt[i] = y[i] + A31 * g1[i] + A32 * g2[i];
          buildA(x + A3X * h, tc, Ab); matvec(Ab, yt, dy);
          for(i = 0; i < nv; i++) g3[i] = dy[i] + h * C3X * dfdx[i] + (C31 * g1[i] + C32 * g2[i]) / h;
          solve(g3);
          for(i = 0; i < nv; i++) g4[i] = dy[i] + h * C4X * dfdx[i] + (C41 * g1[i] + C42 * g2[i] + C43 * g3[i]) / h;
          solve(g4);
          var err = 0;
          for(i = 0; i < ngroup; i++) gmax[i] = 0;
          for(i = 0; i < nv; i++){
            ynew[i] = y[i] + B1 * g1[i] + B2 * g2[i] + B3 * g3[i] + B4 * g4[i];
            gmax[grp[i]] = Math.max(gmax[grp[i]], Math.abs(y[i]), Math.abs(ynew[i]));
          }
          for(i = 0; i < nv; i++){
            var ee = E1 * g1[i] + E2 * g2[i] + E4 * g4[i];
            // error relative to the size of the component itself, with a floor set by its group
            var sc = rtol * gfac[grp[i]] * Math.max(Math.abs(y[i]), Math.abs(ynew[i]), 1e-2 * gmax[grp[i]]) + 1e-30;
            err = Math.max(err, Math.abs(ee) / sc);
          }
          if(!isFinite(err)) err = 1e10;
          if(err <= 1) break;
          nrej++;
          h *= Math.max(0.1, 0.9 * Math.pow(err, -1 / 3));
          if(h < 1e-12) throw new Error("The perturbation ODE solver failed at x = " + x.toFixed(4) + ".");
        }
        nsteps++;
        var xn = x + h;
        buildA(xn, tc, J); matvec(J, ynew, fnew);
        // dense output with cubic Hermite interpolation
        while(io < xs.length && xs[io] <= xn + 1e-12){
          var t = (xs[io] - x) / h, t2 = t * t, t3 = t2 * t;
          var h00 = 2 * t3 - 3 * t2 + 1, h10 = t3 - 2 * t2 + t, h01 = -2 * t3 + 3 * t2, h11 = t3 - t2;
          for(i = 0; i < nv; i++) yt[i] = h00 * y[i] + h10 * h * f0[i] + h01 * ynew[i] + h11 * h * fnew[i];
          store(io, xs[io], yt); io++;
        }
        x = xn;
        for(i = 0; i < nv; i++){ y[i] = ynew[i]; f0[i] = fnew[i]; }
        h *= Math.min(4, Math.max(0.5, 0.9 * Math.pow(Math.max(err, 1e-10), -0.25)));
        if(nsteps > 2e6) throw new Error("Too many steps.");
      }
    }

    // Output grid: sparse early, dense from x = -10
    var xa = linspace(X_START, -10, 300), xb = linspace(-10, 0, 4001), X = xa.concat(xb.slice(1)), nx = X.length;
    // End of tight coupling: |tau'| = 10 max(1, ck/Hp), but no later than x = -8.3
    var x_tc = -8.3;
    for(var ii = 0; ii < 4000; ii++){
      var xx = X_START + (-8.3 - X_START) * ii / 3999;
      if(Math.abs(rc.dtau(xx)) < 10 * Math.max(1, c * k / bg.Hp(xx))){ x_tc = xx; break; }
    }
    var Y = new Array(nx);
    var itc = 0; while(itc < nx && X[itc] < x_tc) itc++;
    var y = initial(X_START);
    rosen(true, y, X_START, x_tc, X.slice(0, itc), function(i, x, yy){ var s = Float64Array.from(yy); fillSlaved(x, s); Y[i] = s; });
    fillSlaved(x_tc, y);
    rosen(false, y, x_tc, 0.0, X.slice(itc), function(i, x, yy){ Y[itc + i] = Float64Array.from(yy); });
    var nfev = 0;

    // Derived quantities on the grid
    var Q = { x: X, dcdm: [], db: [], vcdm: [], vb: [], Phi: [], Psi: [], Pi: [], T0: [], T1: [], T2: [], P0: [], P1: [], P2: [], N0: [], N1: [], N2: [], DeltaM: [], ST: [] };
    var OmegaM = Ob + Oc, i;
    for(i = 0; i < nx; i++){
      var yy = Y[i], x = X[i];
      Q.dcdm.push(yy[0]); Q.db.push(yy[1]); Q.vcdm.push(yy[2]); Q.vb.push(yy[3]); Q.Phi.push(yy[4]); Q.Psi.push(Psi_of(x, yy));
      Q.Pi.push(yy[iT + 2] + (pol ? yy[iP] + yy[iP + 2] : 0));
      Q.T0.push(yy[iT]); Q.T1.push(yy[iT + 1]); Q.T2.push(yy[iT + 2]);
      Q.P0.push(yy[iP]); Q.P1.push(yy[iP + 1]); Q.P2.push(yy[iP + 2]);
      Q.N0.push(lN ? yy[iN] : 0); Q.N1.push(lN ? yy[iN + 1] : 0); Q.N2.push(lN ? yy[iN + 2] : 0);
      Q.DeltaM.push(c * c * k * k * yy[4] / (1.5 * OmegaM * H0 * H0 * Math.exp(-x)));
    }
    // Derivative on the non-uniform grid (3-point)
    function deriv(F){
      var D = new Array(nx);
      for(var i = 0; i < nx; i++){
        var i0 = i == 0 ? 0 : (i == nx - 1 ? nx - 3 : i - 1);
        var xa_ = X[i0], xb_ = X[i0 + 1], xc_ = X[i0 + 2], fa = F[i0], fb = F[i0 + 1], fc = F[i0 + 2], xx = X[i];
        D[i] = fa * (2 * xx - xb_ - xc_) / ((xa_ - xb_) * (xa_ - xc_)) + fb * (2 * xx - xa_ - xc_) / ((xb_ - xa_) * (xb_ - xc_)) + fc * (2 * xx - xa_ - xb_) / ((xc_ - xa_) * (xc_ - xb_));
      }
      return D;
    }
    // Source functions (Milestone IV). x-derivatives of the perturbations are taken from the equations, y' = A y.
    var Am = new Float64Array(nv * nv), dyv = new Float64Array(nv), inner = new Array(nx), PmPd = new Array(nx), Hgvbd = new Array(nx);
    var eta0 = bg.eta0;
    for(i = 0; i < nx; i++){
      var xx2 = X[i], a2 = Math.exp(xx2), yy2 = Y[i];
      buildA(xx2, i < itc, Am); matvec(Am, yy2, dyv);
      var Hp = bg.Hp(xx2), dHp = bg.dHpdx(xx2), g = rc.g(xx2), dg = rc.dg(xx2);
      var al = 12 * H0 * H0 / (c * c * k * k * a2 * a2);
      var st = Og * yy2[iT + 2] + (lN ? On * yy2[iN + 2] : 0), dst = Og * dyv[iT + 2] + (lN ? On * dyv[iN + 2] : 0);
      var dPsi = -dyv[4] + 2 * al * st - al * dst;
      PmPd[i] = dPsi - dyv[4];
      var dPi = dyv[iT + 2] + (pol ? dyv[iP] + dyv[iP + 2] : 0);
      Hgvbd[i] = (dHp * g + Hp * dg) * yy2[3] + Hp * g * dyv[3];
      inner[i] = Hp * ((dHp * g + Hp * dg) * Q.Pi[i] + Hp * g * dPi);
    }
    var dinner = deriv(inner);
    Q.SE = [];
    for(i = 0; i < nx; i++){
      var g2 = rc.g(X[i]);
      Q.ST.push(g2 * (Q.T0[i] + Q.Psi[i] + Q.Pi[i] / 4) + Math.exp(-rc.tau(X[i])) * PmPd[i] - Hgvbd[i] / (c * k) + 3 / (4 * c * c * k * k) * dinner[i]);
      var chi = eta0 - bg.eta(X[i]);
      Q.SE.push(i < nx - 1 ? 3 * g2 * Q.Pi[i] / (4 * k * k * chi * chi) : 0);
    }
    Q.k = o.k; Q.x_tc = x_tc; Q.nsteps = nsteps; Q.nrej = nrej; Q.o = o; Q.bg = bg; Q.rc = rc;
    Q.ms = (typeof performance !== "undefined" ? performance.now() : Date.now()) - t0;
    // Interpolation (cubic Lagrange on the non-uniform grid; the grid is uniform in each part)
    Q.at = function(F, x){
      var lo = 0, hi = nx - 1;
      while(hi - lo > 1){ var m = (lo + hi) >> 1; if(X[m] <= x) lo = m; else hi = m; }
      var i0 = Math.min(Math.max(lo - 1, 0), nx - 4), s = 0;
      for(var a = 0; a < 4; a++){
        var w = 1; for(var b = 0; b < 4; b++) if(b != a) w *= (x - X[i0 + b]) / (X[i0 + a] - X[i0 + b]);
        s += w * F[i0 + a];
      }
      return s;
    };
    return Q;
  }

  //====================================================
  // CMB and matter power spectra (Milestone IV)
  //====================================================
  function linspace(a, b, n){ var out = new Array(n); for(var i = 0; i < n; i++) out[i] = a + (b - a) * i / (n - 1); return out; }

  // x-grid of the line-of-sight integrals: the part of the output grid of computePerturbations with x >= -8.3
  function losX(){ return linspace(-10, 0, 4001).filter(function(x){ return x >= -8.3 - 1e-9; }); }

  // Coarse k-grid [1/Mpc] on which the source functions are computed. acc = accuracy factor (1 = standard).
  // Logarithmic at the lowest k, dense up to k = 0.01/Mpc (the late-time sources oscillate in k with period ~ 2pi/eta),
  // then evenly spaced in sqrt(k) with a spacing of about 0.007/(acc)/Mpc at the top.
  function sourceKGrid(kmax, acc){
    var k = [], i, n;
    n = Math.round(12 * acc);
    for(i = 0; i < n; i++) k.push(1e-5 * Math.pow(50, i / n));
    var dk = 1.5e-4 / acc;
    for(var kk = 5e-4; kk < 0.01 - 0.5 * dk; kk += dk) k.push(kk);
    var a = Math.sqrt(0.01), b = Math.sqrt(kmax);
    n = Math.max(8, Math.round(1 + 2 * b * (b - a) / (0.007 / acc)));
    for(i = 0; i < n; i++) k.push(Math.pow(a + (b - a) * i / (n - 1), 2));
    return k;
  }

  // Fine k-grid for the C_ell integrals: spacing min(0.03 k, 2pi/(6 eta0) / acc)
  function cellKGrid(kmax, eta0Mpc, acc){
    var dk = 2 * Math.PI / (6 * eta0Mpc) / acc, k = [1e-5];
    while(k[k.length - 1] < kmax){ var kl = k[k.length - 1]; k.push(Math.min(kmax, kl + Math.min(dk, 0.03 * kl / acc))); }
    return k;
  }

  // The multipoles where Theta_ell(k) is computed; the spectra are splined in between
  function cellEllList(lmax){
    var l = [], v;
    for(v = 2; v <= 10; v++) l.push(v);
    [12, 15, 20, 25, 30, 40, 50, 60, 70, 80, 90, 100, 120, 140, 160, 180, 200, 225, 250, 275, 300].forEach(function(q){ if(q < lmax) l.push(q); });
    for(v = 350; v < lmax; v += 50) l.push(v);
    if(l[l.length - 1] != lmax) l.push(lmax);
    return l;
  }

  // Solve the perturbations for one k and keep what Milestone IV needs: Delta_M today and (optionally) the
  // source functions on the line-of-sight grid (the last nlos points of the output grid). S_E is stored times k^2,
  // which removes its explicit 1/k^2 and makes it smoother to interpolate in k.
  function sourcesForK(bg, rc, k, radfac, wantS, nlos, pol, nu){
    var Q = computePerturbations(bg, rc, { k: k, polarization: pol !== false, neutrinos: nu !== false, lmax: 8, rtol: 1e-4, radfac: radfac });
    var n = Q.x.length, out = { k: k, dM: Q.DeltaM[n - 1], ms: Q.ms, nsteps: Q.nsteps };
    if(wantS){
      out.ST = new Float64Array(nlos); out.SE = new Float64Array(nlos);
      for(var i = 0; i < nlos; i++){ out.ST[i] = Q.ST[n - nlos + i]; out.SE[i] = Q.SE[n - nlos + i] * k * k; }
    }
    return out;
  }

  // Line-of-sight integrals Theta_ell(k) = int S_T j_ell(k chi) dx and the same for S_E (without the factor
  // sqrt((l+2)!/(l-2)!)), for the k-values in job.kf. The sources are interpolated in k (cubic) from the coarse grid.
  // job = { ells, kc, ST: [Float64Array], SE: [Float64Array], kf: Float64Array, chi: Float64Array [Mpc], dx }
  function losChunk(job){
    var ells = job.ells, nl = ells.length, lmax = ells[nl - 1], kc = job.kc, nc = kc.length, kf = job.kf, nk = kf.length;
    var chi = job.chi, nx = chi.length, dx = job.dx, DZ = 0.05, invdz = 1 / DZ, il, i, ik;
    // Table of j_ell(z) for z = 0, DZ, 2DZ, ...: upward recurrence when z > lmax, Miller's method otherwise
    var nz = Math.ceil((kf[nk - 1] * chi[0] + 2 * DZ) / DZ) + 2, T = new Float32Array(nl * nz), jj = new Float64Array(lmax + 2);
    var Lcap = lmax + Math.ceil(Math.sqrt(40 * lmax)) + 20;
    for(var iz = 0; iz < nz; iz++){
      var z = iz * DZ;
      if(z == 0){ if(ells[0] == 0) T[0] = 1; continue; }
      var j0 = Math.sin(z) / z, j1 = Math.sin(z) / (z * z) - Math.cos(z) / z;
      if(z > lmax){
        var a0 = j0, a1 = j1; jj[0] = a0; jj[1] = a1;
        for(var nn = 1; nn < lmax; nn++){ var a2 = (2 * nn + 1) / z * a1 - a0; a0 = a1; a1 = a2; jj[nn + 1] = a2; }
        for(il = 0; il < nl; il++) T[il * nz + iz] = jj[ells[il]];
      } else {
        var Ls = Math.min(Lcap, Math.floor(z + 15 * Math.cbrt(z) + 30)), fp = 0, f = 1e-300, top = Math.min(lmax, Ls);
        for(i = 0; i <= lmax; i++) jj[i] = 0;
        for(var m = Ls; m > 0; m--){
          var fm = (2 * m + 1) / z * f - fp; fp = f; f = fm;
          if(m - 1 <= lmax) jj[m - 1] = f;
          if(Math.abs(f) > 1e250){ f *= 1e-250; fp *= 1e-250; for(var q = m - 1; q <= top; q++) jj[q] *= 1e-250; }
        }
        var norm = Math.abs(j0) > Math.abs(j1) ? j0 / jj[0] : j1 / jj[1];
        for(il = 0; il < nl; il++){ var l = ells[il]; T[il * nz + iz] = l <= Ls ? jj[l] * norm : 0; }
      }
    }
    // below z = nu - 8 (nu/2)^(1/3) the Bessel function is negligible
    var zc = ells.map(function(l){ var nu = l + 0.5; return Math.max(0, nu - 8 * Math.cbrt(nu / 2)); });
    var ThT = new Float64Array(nl * nk), ThE = new Float64Array(nl * nk), sT = new Float64Array(nx), sE = new Float64Array(nx), w = [0, 0, 0, 0], jc = 0;
    for(ik = 0; ik < nk; ik++){
      var k = kf[ik];
      while(jc < nc - 2 && kc[jc + 1] < k) jc++;
      var c0 = Math.min(Math.max(jc - 1, 0), nc - 4), aa, bb;
      for(aa = 0; aa < 4; aa++){ w[aa] = 1; for(bb = 0; bb < 4; bb++) if(bb != aa) w[aa] *= (k - kc[c0 + bb]) / (kc[c0 + aa] - kc[c0 + bb]); }
      var A0 = job.ST[c0], A1 = job.ST[c0 + 1], A2 = job.ST[c0 + 2], A3 = job.ST[c0 + 3];
      var E0 = job.SE[c0], E1 = job.SE[c0 + 1], E2 = job.SE[c0 + 2], E3 = job.SE[c0 + 3], ik2 = 1 / (k * k);
      for(i = 0; i < nx; i++){
        sT[i] = w[0] * A0[i] + w[1] * A1[i] + w[2] * A2[i] + w[3] * A3[i];
        sE[i] = (w[0] * E0[i] + w[1] * E1[i] + w[2] * E2[i] + w[3] * E3[i]) * ik2;
      }
      sT[0] *= 0.5; sE[0] *= 0.5; sT[nx - 1] *= 0.5; sE[nx - 1] *= 0.5; // trapezoid weights
      for(il = 0; il < nl; il++){
        var off = il * nz, cut = zc[il], sumT = 0, sumE = 0;
        for(i = 0; i < nx; i++){
          var zz = k * chi[i]; if(zz < cut) break;
          var jv, t = zz * invdz;
          if(t < 20) jv = sphBessel(ells[il], zz);
          else { var it = t | 0, fr = t - it; jv = T[off + it] + (T[off + it + 1] - T[off + it]) * fr; }
          sumT += sT[i] * jv; sumE += sE[i] * jv;
        }
        ThT[il * nk + ik] = sumT * dx; ThE[il * nk + ik] = sumE * dx;
      }
    }
    return { ThT: ThT, ThE: ThE };
  }

  // Natural cubic spline through (xs, ys); returns a function
  function cspline(xs, ys){
    var n = xs.length, M = new Float64Array(n), u = new Float64Array(n), i;
    for(i = 1; i < n - 1; i++){
      var sig = (xs[i] - xs[i - 1]) / (xs[i + 1] - xs[i - 1]), p = sig * M[i - 1] + 2;
      M[i] = (sig - 1) / p;
      u[i] = (6 * ((ys[i + 1] - ys[i]) / (xs[i + 1] - xs[i]) - (ys[i] - ys[i - 1]) / (xs[i] - xs[i - 1])) / (xs[i + 1] - xs[i - 1]) - sig * u[i - 1]) / p;
    }
    M[n - 1] = 0;
    for(i = n - 2; i >= 0; i--) M[i] = M[i] * M[i + 1] + u[i];
    return function(x){
      var lo = 0, hi = n - 1;
      while(hi - lo > 1){ var mm = (lo + hi) >> 1; if(xs[mm] > x) hi = mm; else lo = mm; }
      var h = xs[hi] - xs[lo], a = (xs[hi] - x) / h, b = (x - xs[lo]) / h;
      return a * ys[lo] + b * ys[hi] + ((a * a * a - a) * M[lo] + (b * b * b - b) * M[hi]) * h * h / 6;
    };
  }

  // C_ell = 4 pi int P_R(k) Theta_ell(k)^2 dk/k with P_R = As (k/kpivot)^(ns-1). Returns D_ell = l(l+1)C_ell/(2pi)
  // in muK^2 for every ell from 2 to lmax. S = { ells, kf, ThT, ThE, TCMB }
  function computeCells(S, As, ns, kpivot){
    var ells = S.ells, nl = ells.length, kf = S.kf, nk = kf.length, T2 = Math.pow(1e6 * S.TCMB, 2), il, ik;
    var wk = new Float64Array(nk);
    for(ik = 0; ik < nk; ik++){
      var dk = (ik < nk - 1 ? kf[ik + 1] - kf[ik] : 0) + (ik > 0 ? kf[ik] - kf[ik - 1] : 0);
      wk[ik] = 0.5 * dk * As * Math.pow(kf[ik] / kpivot, ns - 1) / kf[ik];
    }
    var tt = [], ee = [], te = [];
    for(il = 0; il < nl; il++){
      var l = ells[il], ef = Math.sqrt((l + 2) * (l + 1) * l * (l - 1)), a = 0, b = 0, c = 0, o = il * nk;
      for(ik = 0; ik < nk; ik++){ var T = S.ThT[o + ik], E = ef * S.ThE[o + ik]; a += wk[ik] * T * T; b += wk[ik] * E * E; c += wk[ik] * T * E; }
      var f = 4 * Math.PI * l * (l + 1) / (2 * Math.PI) * T2;
      tt.push(a * f); ee.push(b * f); te.push(c * f);
    }
    var sT = cspline(ells, tt), sE = cspline(ells, ee), sX = cspline(ells, te), out = { ell: [], TT: [], EE: [], TE: [] };
    for(var L = 2; L <= ells[nl - 1]; L++){ out.ell.push(L); out.TT.push(sT(L)); out.EE.push(sE(L)); out.TE.push(sX(L)); }
    return out;
  }

  // Matter power spectrum today, P(k) = |Delta_M|^2 2pi^2/k^3 P_R(k), in (Mpc/h)^3 against k in h/Mpc, and sigma_8
  function computePofk(kP, dM, As, ns, kpivot, h){
    var n = kP.length, lk = [], lp = [], out = { k: [], P: [] }, i;
    for(i = 0; i < n; i++){
      var k = kP[i], P = dM[i] * dM[i] * 2 * Math.PI * Math.PI / (k * k * k) * As * Math.pow(k / kpivot, ns - 1);
      out.k.push(k / h); out.P.push(P * h * h * h); lk.push(Math.log(k)); lp.push(Math.log(P));
    }
    var sp = cspline(lk, lp), R = 8 / h, s2 = 0, N = 4000, a = lk[0], b = lk[n - 1], d = (b - a) / N;
    for(i = 0; i <= N; i++){
      var kk = Math.exp(a + i * d), x = kk * R, W = x < 1e-3 ? 1 - x * x / 10 : 3 * (Math.sin(x) - x * Math.cos(x)) / (x * x * x);
      s2 += (i == 0 || i == N ? 0.5 : 1) * d * Math.exp(sp(Math.log(kk))) * W * W * kk * kk * kk / (2 * Math.PI * Math.PI);
    }
    out.sigma8 = Math.sqrt(s2);
    return out;
  }

  return { C: C, X_START: X_START, DX: DX, computeBackground: computeBackground, computeRecombination: computeRecombination,
           computePerturbations: computePerturbations, sphBessel: sphBessel, linspace: linspace, losX: losX,
           sourceKGrid: sourceKGrid, cellKGrid: cellKGrid, cellEllList: cellEllList, sourcesForK: sourcesForK,
           losChunk: losChunk, cspline: cspline, computeCells: computeCells, computePofk: computePofk };
}

(function(){
  "use strict";
  var core = CMBCORE(), C = core.C, X_START = core.X_START, DX = core.DX;
  var computeBackground = core.computeBackground, computeRecombination = core.computeRecombination,
      computePerturbations = core.computePerturbations, sphBessel = core.sphBessel, linspace = core.linspace;

  //====================================================
  // Small SVG plotting routine
  //====================================================
  var SVGNS = "http://www.w3.org/2000/svg";
  function el(tag, attrs, parent){
    var e = document.createElementNS(SVGNS, tag);
    for(var k in attrs) e.setAttribute(k, attrs[k]);
    if(parent) parent.appendChild(e);
    return e;
  }
  function linTicks(lo, hi, nt){
    var span = hi - lo, step = Math.pow(10, Math.floor(Math.log10(span / nt))), err = span / nt / step;
    if(err >= 7.5) step *= 10; else if(err >= 3.5) step *= 5; else if(err >= 1.5) step *= 2;
    var out = [];
    for(var v = Math.ceil(lo / step - 1e-9) * step; v <= hi + 1e-9 * span; v += step) out.push(Math.abs(v) < 1e-12 * step ? 0 : v);
    return out;
  }
  function logTicks(lo, hi){ // lo, hi are log10 values
    var a = Math.ceil(lo - 1e-9), b = Math.floor(hi + 1e-9), every = Math.max(1, Math.ceil((b - a + 1) / 7)), out = [];
    for(var v = a; v <= b; v++) if((v - a) % every == 0) out.push(v);
    return out;
  }
  function fmtTick(v){
    if(v == 0) return "0";
    var a = Math.abs(v);
    if(a >= 1e4 || a < 1e-3) return v.toExponential(0);
    return String(parseFloat(v.toPrecision(6)));
  }
  function fmt(v){
    if(!isFinite(v)) return String(v);
    var a = Math.abs(v);
    if(a != 0 && (a >= 1e5 || a < 1e-3)) return v.toExponential(3);
    return String(parseFloat(v.toPrecision(4)));
  }

  // spec: {title, xlabel, ylabel, xlog, ylog, series:[{name,x,y,color,dash}], points:{name,x,y,e,color},
  //        vlines:[{x,label}], hlines:[{y,label}], xlim:[a,b], ylim:[a,b], xinfo(x) -> string for tooltip}
  function plot(container, spec){
    container.innerHTML = "";
    var W = 560, H = 340, ml = 66, mr = 14, mt = 14, mb = 46, pw = W - ml - mr, ph = H - mt - mb;
    var h4 = document.createElement("h4"); h4.textContent = spec.title; container.appendChild(h4);
    var leg = document.createElement("div"); leg.className = "bgc-legend"; container.appendChild(leg);
    var named = spec.series.filter(function(s){ return s.name; });
    if(named.length + (spec.points ? 1 : 0) >= 2){
      named.forEach(function(s){
        var sw = document.createElement("span"); sw.className = "sw";
        sw.style.borderTopColor = s.color; if(s.dash) sw.style.borderTopStyle = "dashed";
        leg.appendChild(sw); leg.appendChild(document.createTextNode(s.name));
      });
      if(spec.points){
        var sw2 = document.createElement("span"); sw2.className = "sw dot"; sw2.style.background = spec.points.color;
        leg.appendChild(sw2); leg.appendChild(document.createTextNode(spec.points.name));
      }
    }
    var svg = el("svg", { viewBox: "0 0 " + W + " " + H, role: "img", "aria-label": spec.title }, container);
    var tx = function(v){ return spec.xlog ? Math.log10(v) : v; };
    var ty = function(v){ return spec.ylog ? Math.log10(v) : v; };

    // Limits
    var xlo = spec.xlim[0], xhi = spec.xlim[1];
    var ylo = Infinity, yhi = -Infinity;
    if(spec.ylim){ ylo = ty(spec.ylim[0]); yhi = ty(spec.ylim[1]); }
    else {
      spec.series.forEach(function(s){
        for(var i = 0; i < s.x.length; i++){
          if(s.x[i] < xlo || s.x[i] > xhi) continue;
          var v = s.y[i]; if(spec.ylog && !(v > 0)) continue; if(!isFinite(v)) continue;
          v = ty(v); if(v < ylo) ylo = v; if(v > yhi) yhi = v;
        }
      });
      if(spec.points) spec.points.x.forEach(function(xv, i){ var a = ty(spec.points.y[i] - spec.points.e[i]), b = ty(spec.points.y[i] + spec.points.e[i]); if(isFinite(a)) ylo = Math.min(ylo, a); if(isFinite(b)) yhi = Math.max(yhi, b); });
      (spec.hlines || []).forEach(function(hl){ var v = ty(hl.y); ylo = Math.min(ylo, v); yhi = Math.max(yhi, v); });
      if(!isFinite(ylo)){ ylo = 0; yhi = 1; }
      if(yhi - ylo < 1e-12 * Math.max(1, Math.abs(yhi))){ ylo -= 0.5; yhi += 0.5; }
      var pad = 0.05 * (yhi - ylo); ylo -= pad; yhi += pad;
      if(spec.yzero && !spec.ylog && ylo > 0 && ylo < 0.3 * yhi) ylo = 0;
    }
    var X0 = tx(xlo), X1 = tx(xhi);
    var sx = function(v){ return ml + (tx(v) - X0) / (X1 - X0) * pw; };
    var sy = function(v){ return mt + (1 - (ty(v) - ylo) / (yhi - ylo)) * ph; };

    // Grid and ticks
    var g = el("g", {}, svg);
    var xt = spec.xlog ? logTicks(X0, X1).map(function(v){ return Math.pow(10, v); }) : linTicks(xlo, xhi, 6);
    var yt = spec.ylog ? logTicks(ylo, yhi).map(function(v){ return Math.pow(10, v); }) : linTicks(ylo, yhi, 5);
    function tickLabel(parent, v, log, attrs){
      var t = el("text", attrs, parent);
      if(log){
        var e = Math.round(Math.log10(v));
        var a = el("tspan", {}, t); a.textContent = "10";
        var b = el("tspan", { dy: "-6", "font-size": "9" }, t); b.textContent = String(e);
      } else t.textContent = fmtTick(v);
    }
    yt.forEach(function(v){
      var yy = sy(v);
      el("line", { x1: ml, x2: ml + pw, y1: yy, y2: yy, stroke: "var(--grid)", "stroke-width": 1 }, g);
      tickLabel(g, v, spec.ylog, { x: ml - 6, y: yy + 4, "text-anchor": "end" });
    });
    xt.forEach(function(v){
      var xx = sx(v);
      el("line", { x1: xx, x2: xx, y1: mt + ph, y2: mt + ph + 4, stroke: "var(--axis)" }, g);
      tickLabel(g, v, spec.xlog, { x: xx, y: mt + ph + 18, "text-anchor": "middle" });
    });
    el("line", { x1: ml, x2: ml + pw, y1: mt + ph, y2: mt + ph, stroke: "var(--axis)" }, g);
    el("line", { x1: ml, x2: ml, y1: mt, y2: mt + ph, stroke: "var(--axis)" }, g);
    var xl = el("text", { x: ml + pw / 2, y: H - 6, "text-anchor": "middle" }, g); xl.textContent = spec.xlabel;
    var yl = el("text", { x: 14, y: mt + ph / 2, "text-anchor": "middle", transform: "rotate(-90 14 " + (mt + ph / 2) + ")" }, g); yl.textContent = spec.ylabel;

    var cid = "clip" + Math.random().toString(36).slice(2);
    var defs = el("defs", {}, svg), cp = el("clipPath", { id: cid }, defs);
    el("rect", { x: ml, y: mt, width: pw, height: ph }, cp);
    var body = el("g", { "clip-path": "url(#" + cid + ")" }, svg);

    // Reference lines
    (spec.hlines || []).forEach(function(hl){
      var yy = sy(hl.y);
      el("line", { x1: ml, x2: ml + pw, y1: yy, y2: yy, stroke: "#bbbbbb", "stroke-dasharray": "2 4", "stroke-width": 1 }, body);
      if(hl.label){ var t = el("text", { x: ml + pw - 4, y: yy - 4, "text-anchor": "end", "font-size": "11" }, body); t.textContent = hl.label; }
    });
    // Vertical event lines; lines closer than 40px share one label
    var vls = (spec.vlines || []).filter(function(vl){ return vl.x !== null && vl.x >= xlo && vl.x <= xhi; })
                                 .sort(function(a, b){ return a.x - b.x; });
    var groups = [];
    vls.forEach(function(vl){
      var xx = sx(vl.x);
      el("line", { x1: xx, x2: xx, y1: mt, y2: mt + ph, stroke: "#999999", "stroke-dasharray": "1 3", "stroke-width": 1 }, body);
      var gl = groups[groups.length - 1];
      if(gl && xx - gl.x1 < 40){ gl.x1 = xx; gl.labels.push(vl.label); } else groups.push({ x0: xx, x1: xx, labels: [vl.label] });
    });
    groups.forEach(function(gr){
      var label = gr.labels.join(", "), nearRight = gr.x0 + 7 * label.length > ml + pw;
      var t = el("text", { x: nearRight ? gr.x0 - 4 : gr.x1 + 4, y: mt + 12, "font-size": "11", "text-anchor": nearRight ? "end" : "start" }, svg);
      t.textContent = label;
    });

    // Lines
    spec.series.forEach(function(s){
      var d = "", pen = false;
      for(var i = 0; i < s.x.length; i++){
        var ok = isFinite(s.y[i]) && (!spec.ylog || s.y[i] > 0) && (!spec.xlog || s.x[i] > 0);
        if(!ok){ pen = false; continue; }
        d += (pen ? "L" : "M") + sx(s.x[i]).toFixed(2) + "," + sy(s.y[i]).toFixed(2);
        pen = true;
      }
      var a = { d: d, fill: "none", stroke: s.color, "stroke-width": 2, "stroke-linejoin": "round", "stroke-linecap": "round" };
      if(s.dash) a["stroke-dasharray"] = "6 4";
      el("path", a, body);
    });
    // Data points with error bars
    if(spec.points){
      var P = spec.points;
      for(var i = 0; i < P.x.length; i++){
        var xx = sx(P.x[i]);
        el("line", { x1: xx, x2: xx, y1: sy(P.y[i] - P.e[i]), y2: sy(P.y[i] + P.e[i]), stroke: P.color, "stroke-width": 1.2 }, body);
        el("circle", { cx: xx, cy: sy(P.y[i]), r: 2.5, fill: P.color, stroke: "var(--surface-1)", "stroke-width": 1 }, body);
      }
    }

    // Hover layer: crosshair + tooltip with all series at the nearest x
    var tip = document.createElement("div"); tip.className = "bgc-tip"; container.appendChild(tip);
    var cross = el("line", { y1: mt, y2: mt + ph, stroke: "#666666", "stroke-width": 1, visibility: "hidden" }, svg);
    var dots = spec.series.map(function(s){ return el("circle", { r: 4, fill: s.color, stroke: "var(--surface-1)", "stroke-width": 2, visibility: "hidden" }, svg); });
    var hit = el("rect", { x: ml, y: mt, width: pw, height: ph, fill: "transparent" }, svg);
    function nearest(arr, v){
      var lo = 0, hi = arr.length - 1, asc = arr[hi] >= arr[0];
      while(hi - lo > 1){ var m = (lo + hi) >> 1; if((arr[m] < v) == asc) lo = m; else hi = m; }
      return Math.abs(arr[lo] - v) < Math.abs(arr[hi] - v) ? lo : hi;
    }
    function move(ev){
      var r = svg.getBoundingClientRect(), scale = W / r.width;
      var px = (ev.clientX - r.left) * scale;
      if(px < ml || px > ml + pw){ leave(); return; }
      var xv = X0 + (px - ml) / pw * (X1 - X0); if(spec.xlog) xv = Math.pow(10, xv);
      cross.setAttribute("x1", px); cross.setAttribute("x2", px); cross.setAttribute("visibility", "visible");
      var html = spec.xinfo ? spec.xinfo(xv) : (spec.xlabel + " = " + fmt(xv));
      spec.series.forEach(function(s, k){
        var i = nearest(s.x, xv), yv = s.y[i];
        var cy = (isFinite(yv) && (!spec.ylog || yv > 0)) ? sy(yv) : NaN;
        if(cy >= mt && cy <= mt + ph){ dots[k].setAttribute("cx", sx(s.x[i])); dots[k].setAttribute("cy", cy); dots[k].setAttribute("visibility", "visible"); }
        else dots[k].setAttribute("visibility", "hidden");
        html += "<br><i class='sw' style='background:" + s.color + "'></i>" + (s.name || spec.ylabel) + ": " + fmt(yv);
      });
      tip.innerHTML = html; tip.style.display = "block";
      var cr = container.getBoundingClientRect(), left = ev.clientX - cr.left + 14;
      if(left + tip.offsetWidth > cr.width) left = ev.clientX - cr.left - tip.offsetWidth - 14;
      tip.style.left = left + "px"; tip.style.top = (ev.clientY - cr.top - tip.offsetHeight - 10) + "px";
    }
    function leave(){ tip.style.display = "none"; cross.setAttribute("visibility", "hidden"); dots.forEach(function(d){ d.setAttribute("visibility", "hidden"); }); }
    hit.addEventListener("mousemove", move);
    hit.addEventListener("mouseleave", leave);
    if(spec.caption){ var cap = document.createElement("div"); cap.className = "bgc-caption"; cap.innerHTML = spec.caption; container.appendChild(cap); }
  }

  //====================================================
  // Page logic
  //====================================================
  var FIDUCIAL = { h: 0.67, OmegaB: 0.05, OmegaCDM: 0.267, OmegaK: 0.0, Neff: 3.046, TCMB: 2.7255, w0: -1.0, wa: 0.0, lambdaG: 1.0, xmin: -18.42, xmax: 0.0, npts: 2000 };
  var KEYS = ["h", "OmegaB", "OmegaCDM", "OmegaK", "Neff", "TCMB", "w0", "wa", "lambdaG", "xmin", "xmax", "npts"];
  var supernovae = null, last = null;
  var COL = { s1: "#257de0", s2: "#f47230", s3: "#00b894", s4: "#f2a600", ink: "#191919" };

  function readParams(){
    var p = {}, bad = [];
    KEYS.forEach(function(k){
      var v = parseFloat(document.getElementById("bgc_" + k).value);
      if(!isFinite(v)) bad.push(k);
      p[k] = v;
    });
    if(bad.length) throw new Error("Not a number: " + bad.join(", "));
    if(!(p.h > 0 && p.h < 10)) throw new Error("h must be between 0 and 10.");
    if(p.OmegaB < 0 || p.OmegaCDM < 0) throw new Error("OmegaB and OmegaCDM must be non-negative.");
    if(!(p.OmegaB + p.OmegaCDM > 0)) throw new Error("You need some matter (OmegaB + OmegaCDM > 0).");
    if(!(p.TCMB > 0)) throw new Error("TCMB must be positive (the integration starts deep in the radiation era).");
    if(p.Neff < 0) throw new Error("Neff must be non-negative.");
    if(!(p.lambdaG > 0 && p.lambdaG < 10)) throw new Error("lambda must be between 0 and 10.");
    if(p.xmin < X_START - 1e-6) p.xmin = X_START;
    if(p.xmax > 5) throw new Error("xmax must be at most 5.");
    if(!(p.xmax > p.xmin)) throw new Error("xmax must be larger than xmin.");
    p.npts = Math.round(p.npts);
    if(!(p.npts >= 2 && p.npts <= 100000)) throw new Error("The number of points must be between 2 and 100000.");
    return p;
  }


  function summary(bg){
    var ev = bg.events, p = bg.p;
    function row(name, x){
      if(x === null || x === undefined) return "<tr><td>" + name + "</td><td colspan='4'>does not happen</td></tr>";
      return "<tr><td>" + name + "</td><td>" + x.toFixed(4) + "</td><td>" + fmt(Math.exp(-x) - 1) + "</td><td>" + fmt(bg.t(x) / C.Gyr) + "</td><td>" + fmt(bg.eta(x) / C.c / C.Gyr) + "</td></tr>";
    }
    var h = "<table class='bgc-out'><tr><th></th><th>x</th><th>z</th><th>t (Gyr)</th><th>&eta;/c (Gyr)</th></tr>";
    h += row("Radiation-matter equality", ev.eq);
    h += row("Acceleration starts", ev.acc);
    h += row("Matter-dark energy equality", ev.mL);
    h += row("Today", 0.0);
    h += "</table>";
    h += "<table class='bgc-out'>";
    h += "<tr><td>H<sub>0</sub></td><td>" + fmt(bg.H0) + " 1/s</td></tr>";
    h += "<tr><td>&Omega;<sub>&gamma;</sub></td><td>" + fmt(bg.OmegaR) + "</td></tr>";
    h += "<tr><td>&Omega;<sub>&nu;</sub></td><td>" + fmt(bg.OmegaNu) + "</td></tr>";
    h += "<tr><td>&Omega;<sub>&Lambda;</sub></td><td>" + bg.OmegaLambda.toPrecision(6) + "</td></tr>";
    h += "<tr><td>Age of the universe t<sub>0</sub></td><td>" + bg.t(0).toExponential(5) + " s = " + (bg.t(0) / C.Gyr).toFixed(4) + " Gyr</td></tr>";
    h += "<tr><td>Conformal time today &eta;<sub>0</sub>/c</td><td>" + (bg.eta0 / C.c / C.Gyr).toFixed(4) + " Gyr (&eta;<sub>0</sub> = " + (bg.eta0 / C.Mpc).toFixed(1) + " Mpc)</td></tr>";
    h += "<tr><td>Growth rate today f(0)</td><td>" + bg.f(0).toFixed(4) + "</td></tr>";
    h += "</table>";
    return h;
  }

  function plots(bg){
    var p = bg.p, nplot = 800;
    var xs = linspace(p.xmin, p.xmax, nplot);
    var ev = bg.events;
    var vl = [{ x: ev.eq, label: "eq" }, { x: ev.acc, label: "acc" }, { x: ev.mL, label: "m-\u039B" }, { x: 0.0, label: "today" }];
    var xinfo = function(x){ return "x = " + x.toFixed(3) + " (z = " + fmt(Math.exp(-x) - 1) + ")"; };
    var map = function(f){ return xs.map(f); };
    var xlim = [p.xmin, p.xmax];

    plot(document.getElementById("bgc_p1"), {
      title: "Derivatives of \u210B(x)", xlabel: "x = ln a", ylabel: "", xlim: xlim, xinfo: xinfo, vlines: vl,
      series: [{ name: "\u210B\u2032/\u210B", x: xs, y: map(function(x){ return bg.dHpdx(x) / bg.Hp(x); }), color: COL.s1 },
               { name: "\u210B\u2033/\u210B", x: xs, y: map(function(x){ return bg.ddHpddx(x) / bg.Hp(x); }), color: COL.s2 }],
      hlines: [{ y: -1, label: "" }, { y: -0.5, label: "" }, { y: 0.25, label: "" }, { y: 1, label: "" }],
      caption: "Dotted horizontal lines: the analytical values &minus;1 and 1 (radiation era), &minus;1/2 and 1/4 (matter era), 1 and 1 (&Lambda; era)."
    });
    plot(document.getElementById("bgc_p2"), {
      title: "\u03B7(x)\u210B(x)/c", xlabel: "x = ln a", ylabel: "\u03B7\u210B/c", xlim: xlim, xinfo: xinfo, vlines: vl, hlines: [{ y: 1, label: "" }],
      series: [{ name: "\u03B7\u210B/c", x: xs, y: map(function(x){ return bg.eta(x) * bg.Hp(x) / C.c; }), color: COL.s1 }],
      caption: "Equal to 1 in the radiation era. Errors in the initial condition for &eta; show up clearly here."
    });
    plot(document.getElementById("bgc_p3"), {
      title: "Conformal Hubble factor \u210B(x)", xlabel: "x = ln a", ylabel: "\u210B (100 km/s/Mpc)", ylog: true, xlim: xlim, xinfo: xinfo, vlines: vl,
      series: [{ name: "\u210B", x: xs, y: map(function(x){ return bg.Hp(x) / C.H0_over_h; }), color: COL.s1 }]
    });
    plot(document.getElementById("bgc_p4"), {
      title: "Cosmic time t(x) and conformal time \u03B7(x)/c", xlabel: "x = ln a", ylabel: "Gyr", ylog: true, xlim: xlim, xinfo: xinfo, vlines: vl,
      series: [{ name: "t", x: xs, y: map(function(x){ return bg.t(x) / C.Gyr; }), color: COL.s1 },
               { name: "\u03B7/c", x: xs, y: map(function(x){ return bg.eta(x) / C.c / C.Gyr; }), color: COL.s2 }]
    });
    var om = xs.map(bg.Omegas);
    var sOm = [{ name: "Relativistic (\u03B3 + \u03BD)", x: xs, y: om.map(function(o){ return o.R + o.Nu; }), color: COL.s1 },
               { name: "Matter (b + CDM)", x: xs, y: om.map(function(o){ return o.B + o.CDM; }), color: COL.s2 },
               { name: "Dark energy", x: xs, y: om.map(function(o){ return o.L; }), color: COL.s3 }];
    if(p.OmegaK != 0) sOm.push({ name: "Curvature", x: xs, y: om.map(function(o){ return o.K; }), color: COL.s4 });
    plot(document.getElementById("bgc_p5"), {
      title: "Density parameters \u03A9(x) of each component", xlabel: "x = ln a", ylabel: "\u03A9(x)", xlim: xlim, xinfo: xinfo, vlines: vl, series: sOm
    });

    // Distances versus redshift: build arrays in increasing z
    var zmax = Math.min(Math.exp(-p.xmin) - 1, 1e4), zmin = 1e-3;
    var zs = [], i;
    for(i = 0; i < nplot; i++) zs.push(Math.pow(10, Math.log10(zmin) + (Math.log10(zmax) - Math.log10(zmin)) * i / (nplot - 1)));
    var xz = zs.map(function(z){ return -Math.log(1 + z); });
    if(zmax > zmin){
      plot(document.getElementById("bgc_p6"), {
        title: "Cosmological distances", xlabel: "z", ylabel: "Gpc", xlog: true, ylog: true, xlim: [zmin, zmax],
        xinfo: function(z){ return "z = " + fmt(z); },
        series: [{ name: "Comoving \u03C7", x: zs, y: xz.map(function(x){ return bg.chi(x) / C.Gpc; }), color: COL.s1 },
                 { name: "Angular diameter d_A", x: zs, y: xz.map(function(x){ return bg.dA(x) / C.Gpc; }), color: COL.s2 },
                 { name: "Luminosity d_L", x: zs, y: xz.map(function(x){ return bg.dL(x) / C.Gpc; }), color: COL.s3 }]
      });
    } else document.getElementById("bgc_p6").innerHTML = "";

    var zl = linspace(0, 1.5, 300), xl = zl.map(function(z){ return -Math.log(1 + z); });
    var specSN = {
      title: "Luminosity distance and supernova data", xlabel: "z", ylabel: "d_L (Gpc)", xlim: [0, 1.5], yzero: true,
      xinfo: function(z){ return "z = " + fmt(z); },
      series: [{ name: "Model", x: zl, y: xl.map(function(x){ return bg.dL(x) / C.Gpc; }), color: COL.s1 }]
    };
    if(supernovae) specSN.points = { name: "JLA supernovae (Betoule et al. 2014)", x: supernovae.z, y: supernovae.d, e: supernovae.e, color: COL.ink };
    plot(document.getElementById("bgc_p7"), specSN);

    var xg = xs.filter(function(x){ return x >= Math.max(p.xmin, -9); });
    if(xg.length < 2) xg = xs;
    plot(document.getElementById("bgc_p8"), {
      title: "Linear growth of matter perturbations", xlabel: "x = ln a", ylabel: "", xlim: [xg[0], xg[xg.length - 1]], xinfo: xinfo, vlines: vl,
      series: [{ name: "D(x)/D(0)", x: xg, y: xg.map(bg.D), color: COL.s1 },
               { name: "f = dlnD/dx", x: xg, y: xg.map(bg.f), color: COL.s2 }],
      caption: "Assumes only matter clusters (radiation and dark energy are smooth). f &asymp; 1 in the matter era and f(0) &asymp; &Omega;<sub>M</sub><sup>0.55</sup>."
    });
  }

  function makeFile(bg){
    var p = bg.p, lines = [];
    lines.push("# Background cosmology computed with https://cmb.wintherscoming.no/calc.php");
    lines.push("# h = " + p.h + "  OmegaB = " + p.OmegaB + "  OmegaCDM = " + p.OmegaCDM + "  OmegaK = " + p.OmegaK + "  Neff = " + p.Neff + "  TCMB = " + p.TCMB + " K  w0 = " + p.w0 + "  wa = " + p.wa + "  lambda = " + p.lambdaG);
    lines.push("# Derived: OmegaR (photons) = " + bg.OmegaR.toExponential(8) + "  OmegaNu = " + bg.OmegaNu.toExponential(8) + "  OmegaLambda = " + bg.OmegaLambda.toPrecision(10) + "  H0 = " + bg.H0.toExponential(8) + " 1/s");
    lines.push("# Columns (SI units): 1:x  2:eta [m]  3:Hp [1/s]  4:dHp/dx [1/s]  5:OmegaB  6:OmegaCDM  7:OmegaLambda  8:OmegaR  9:OmegaNu  10:OmegaK");
    lines.push("#                     11:d2Hp/dx2 [1/s]  12:t [s]  13:chi [m]  14:d_A [m]  15:d_L [m]  16:D (D(x=0)=1)  17:f = dlnD/dx");
    var xs = linspace(p.xmin, p.xmax, p.npts);
    xs.forEach(function(x){
      var o = bg.Omegas(x);
      var v = [x, bg.eta(x), bg.Hp(x), bg.dHpdx(x), o.B, o.CDM, o.L, o.R, o.Nu, o.K, bg.ddHpddx(x), bg.t(x), bg.chi(x), bg.dA(x), bg.dL(x), bg.D(x), bg.f(x)];
      lines.push(v.map(function(a, k){ return k == 0 ? a.toFixed(8) : a.toExponential(9); }).join(" "));
    });
    return lines.join("\n") + "\n";
  }

  function run(){
    var err = document.getElementById("bgc_error");
    err.textContent = "";
    try {
      var p = readParams();
      last = computeBackground(p);
      document.getElementById("bgc_summary").innerHTML = summary(last);
      plots(last);
      document.getElementById("bgc_download").disabled = false;
      if(document.getElementById("rec_run")) recRun();
    } catch(e){
      err.textContent = e.message;
      document.getElementById("bgc_download").disabled = true;
      last = null;
    }
  }

  function download(){
    if(!last) return;
    var blob = new Blob([makeFile(last)], { type: "text/plain" });
    var a = document.createElement("a");
    a.href = URL.createObjectURL(blob); a.download = "cosmology.txt";
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    setTimeout(function(){ URL.revokeObjectURL(a.href); }, 1000);
  }

  function reset(){
    KEYS.forEach(function(k){ document.getElementById("bgc_" + k).value = FIDUCIAL[k]; });
    run();
  }

  //====================================================
  // Recombination: page logic
  //====================================================
  var REC_FIDUCIAL = { Yp: 0.245, helium: true, reion: true, z_reion: 8, dz_reion: 0.5, z_He: 3.5, dz_He: 0.5, fudge: 1.0, xmin: -18.42, npts: 5000 };
  var REC_NUM = ["Yp", "z_reion", "dz_reion", "z_He", "dz_He", "fudge", "xmin", "npts"], REC_BOOL = ["helium", "reion"];
  var lastRec = null;

  function readRecParams(){
    var r = {}, bad = [];
    REC_NUM.forEach(function(k){ var v = parseFloat(document.getElementById("rec_" + k).value); if(!isFinite(v)) bad.push(k); r[k] = v; });
    REC_BOOL.forEach(function(k){ r[k] = document.getElementById("rec_" + k).checked; });
    if(bad.length) throw new Error("Not a number: " + bad.join(", "));
    if(!(r.Yp >= 0 && r.Yp < 1)) throw new Error("Yp must be between 0 and 1.");
    if(r.reion && !(r.z_reion > 0 && r.dz_reion > 0)) throw new Error("z_reion and dz_reion must be positive.");
    if(r.reion && r.helium && !(r.z_He > 0 && r.dz_He > 0)) throw new Error("z_He and dz_He must be positive.");
    if(!(r.fudge > 0)) throw new Error("The fudge factor must be positive.");
    if(r.xmin < X_START - 1e-6) r.xmin = X_START;
    if(!(r.xmin < 0)) throw new Error("xmin must be negative.");
    r.npts = Math.round(r.npts);
    if(!(r.npts >= 2 && r.npts <= 100000)) throw new Error("The number of points must be between 2 and 100000.");
    return r;
  }

  function recSummary(rc){
    var d = rc.derived, bg = rc.bg;
    function row(name, x){
      if(x === null || x === undefined) return "<tr><td>" + name + "</td><td colspan='3'>does not happen</td></tr>";
      return "<tr><td>" + name + "</td><td>" + x.toFixed(4) + "</td><td>" + (Math.exp(-x) - 1).toFixed(2) + "</td><td>" + fmt(bg.t(x) / C.yr) + "</td></tr>";
    }
    var h = "<table class='bgc-out'><tr><th></th><th>x</th><th>z</th><th>t (years)</th></tr>";
    h += row("Saha &rarr; Peebles (X<sub>e</sub> = 0.99)", d.x_switch);
    h += row("Recombination, X<sub>e</sub> = 0.5 (Peebles)", d.x_Xe_half);
    h += row("X<sub>e</sub> = 0.5 from Saha alone", d.x_Xe_half_saha);
    h += row("Last scattering, &tau; = 1", d.x_star);
    h += row("Peak of the visibility function g&#771;", d.x_peak);
    h += row("Drag epoch, &tau;<sub>b</sub> = 1", d.x_drag);
    h += "</table>";
    h += "<table class='bgc-out'>";
    if(d.x_half_lo !== null && d.x_half_hi !== null){
      h += "<tr><td>Width of last scattering (FWHM of g&#771;)</td><td>&Delta;z = " + (Math.exp(-d.x_half_lo) - Math.exp(-d.x_half_hi)).toFixed(1) +
           ", &Delta;&chi; = " + ((bg.chi(d.x_half_lo) - bg.chi(d.x_half_hi)) / C.Mpc).toFixed(2) + " Mpc</td></tr>";
    }
    if(d.rs !== null) h += "<tr><td>Sound horizon at last scattering r<sub>s</sub> = s(x<sub>*</sub>)</td><td>" + (d.rs / C.Mpc).toFixed(3) + " Mpc</td></tr>";
    if(d.rd !== null) h += "<tr><td>Sound horizon at the drag epoch r<sub>d</sub> = s(x<sub>d</sub>)</td><td>" + (d.rd / C.Mpc).toFixed(3) + " Mpc</td></tr>";
    if(d.theta !== null) h += "<tr><td>100&theta;<sub>*</sub> = 100 r<sub>s</sub>/D<sub>M</sub>(z<sub>*</sub>)</td><td>" + (100 * d.theta).toFixed(5) + "</td></tr>";
    h += "<tr><td>X<sub>e</sub> today (Peebles, no reionization)</td><td>" + d.Xe_today.toExponential(4) + "</td></tr>";
    if(rc.r.reion){
      h += "<tr><td>X<sub>e</sub> today with reionization</td><td>" + d.Xe_today_reion.toFixed(5) + "</td></tr>";
      h += "<tr><td>Optical depth to reionization &tau;(z = 50)</td><td>" + d.tau_reion.toFixed(5) + "</td></tr>";
    }
    h += "<tr><td>Normalisation check &int;g&#771; dx</td><td>" + d.g_integral.toFixed(6) + "</td></tr>";
    h += "</table>";
    return h;
  }

  // Scale factor that makes max|y| of a series about max|g| (a "nice" number)
  function niceScale(ref, y){
    var a = 0, b = 0;
    ref.forEach(function(v){ a = Math.max(a, Math.abs(v)); }); y.forEach(function(v){ b = Math.max(b, Math.abs(v)); });
    if(!(a > 0 && b > 0)) return 1;
    var s = b / a, e = Math.pow(10, Math.floor(Math.log10(s))), m = s / e;
    m = m < 1.5 ? 1 : m < 3.5 ? 2 : m < 7.5 ? 5 : 10;
    return m * e;
  }
  function recPlots(rc){
    var d = rc.derived, nplot = 800;
    var xinfo = function(x){ return "x = " + x.toFixed(3) + " (z = " + fmt(Math.exp(-x) - 1) + ")"; };
    var xs = linspace(-12, 0, nplot), map = function(f){ return xs.map(f); };
    var vl = [{ x: d.x_star, label: "τ = 1" }];
    if(rc.r.reion) vl.push({ x: -Math.log(1 + rc.r.z_reion), label: "reion" });

    var Xe = map(rc.Xe), XeS = map(rc.Xe_saha);
    var Xmin = Math.min(1e-4, d.Xe_today / 3);
    plot(document.getElementById("rec_p1"), {
      title: "Free electron fraction Xₑ(x)", xlabel: "x = ln a", ylabel: "Xₑ", ylog: true, xlim: [-12, 0], ylim: [Xmin, 2], xinfo: xinfo, vlines: vl,
      series: [{ name: "Saha + Peebles" + (rc.r.reion ? " + reionization" : ""), x: xs, y: Xe, color: COL.s1 },
               { name: "Saha only", x: xs, y: XeS, color: COL.s2, dash: true }],
      caption: "Saha fails as soon as X<sub>e</sub> drops below 1: recombination is delayed by the Lyman-&alpha; and 2s&rarr;1s bottlenecks and X<sub>e</sub> freezes out at a few &times; 10<sup>&minus;4</sup>."
    });

    var tau = map(rc.tau), mdt = map(function(x){ return -rc.dtau(x); }), ddt = map(rc.ddtau);
    var tmax = 0; [tau, mdt, ddt].forEach(function(a){ a.forEach(function(v){ if(v > tmax) tmax = v; }); });
    plot(document.getElementById("rec_p2"), {
      title: "Optical depth τ(x) and its derivatives", xlabel: "x = ln a", ylabel: "", ylog: true, xlim: [-12, 0], ylim: [1e-8, 2 * tmax], xinfo: xinfo, vlines: vl,
      hlines: [{ y: 1, label: "" }],
      series: [{ name: "τ", x: xs, y: tau, color: COL.s1 }, { name: "−τ′", x: xs, y: mdt, color: COL.s2 }, { name: "τ″", x: xs, y: ddt, color: COL.s3 }],
      caption: "Gaps in &tau;&Prime; are where it is negative (log axis)."
    });

    function gplot(id, title, xa, xb, fns, caption){
      var xg = linspace(xa, xb, nplot);
      var g = xg.map(fns.g), dg = xg.map(fns.dg), ddg = xg.map(fns.ddg);
      var s1 = niceScale(g, dg), s2 = niceScale(g, ddg);
      plot(document.getElementById(id), {
        title: title, xlabel: "x = ln a", ylabel: "", xlim: [xa, xb], xinfo: xinfo, vlines: vl, hlines: [{ y: 0, label: "" }],
        series: [{ name: "g̃", x: xg, y: g, color: COL.s1 },
                 { name: "g̃′" + (s1 != 1 ? " / " + fmtTick(s1) : ""), x: xg, y: dg.map(function(v){ return v / s1; }), color: COL.s2 },
                 { name: "g̃″" + (s2 != 1 ? " / " + fmtTick(s2) : ""), x: xg, y: ddg.map(function(v){ return v / s2; }), color: COL.s3 }],
        caption: caption
      });
    }
    var xc = d.x_peak;
    gplot("rec_p3", "Visibility function around recombination", xc - 0.6, xc + 0.6, rc,
          "The derivatives are divided by the numbers shown so that all three fit in the same plot. &int;g&#771; dx = 1: g&#771; is the probability that a CMB photon last scattered at x.");
    if(rc.r.reion){
      var xr = -Math.log(1 + rc.r.z_reion);
      gplot("rec_p4", "Visibility function around reionization", Math.max(xr - 1.0, -4), 0, rc,
            "The bump from reionization. The fraction of CMB photons that scattered here is about &tau;<sub>reion</sub> &asymp; " + d.tau_reion.toFixed(3) + ".");
    } else {
      var c4 = document.getElementById("rec_p4");
      c4.innerHTML = "<h4>Visibility function around reionization</h4><div class='bgc-caption'>Reionization is switched off.</div>";
    }

    var xs5 = linspace(-14, 0, nplot);
    plot(document.getElementById("rec_p5"), {
      title: "Sound horizon s(x)", xlabel: "x = ln a", ylabel: "s (Mpc)", ylog: true, xlim: [-14, 0], xinfo: xinfo,
      vlines: [{ x: d.x_star, label: "τ = 1" }],
      series: [{ name: "s", x: xs5, y: xs5.map(function(x){ return rc.s(x) / C.Mpc; }), color: COL.s1 }],
      caption: "The comoving distance a sound wave in the photon-baryon plasma has travelled. It keeps growing after decoupling, but only r<sub>s</sub> = s(x<sub>*</sub>) and r<sub>d</sub> = s(x<sub>d</sub>) matter."
    });

    var x6a = d.x_star - 0.5, x6b = d.x_star + 0.5, xs6 = linspace(x6a, x6b, nplot);
    plot(document.getElementById("rec_p6"), {
      title: "Photon and baryon optical depths (no reionization)", xlabel: "x = ln a", ylabel: "", ylog: true, xlim: [x6a, x6b], xinfo: xinfo,
      vlines: [{ x: d.x_star, label: "z∗" }, { x: d.x_drag, label: "z_d" }], hlines: [{ y: 1, label: "" }],
      series: [{ name: "τ", x: xs6, y: xs6.map(rc.noreion.tau), color: COL.s1 }, { name: "τ_b", x: xs6, y: xs6.map(rc.noreion.taub), color: COL.s2 }],
      caption: "The baryons feel the photons less than the photons feel the baryons (&tau;<sub>b</sub> = R&tau; integrated, R &lt; 1), so the drag epoch z<sub>d</sub> comes after last scattering z<sub>*</sub>."
    });
  }

  function makeRecFile(rc){
    var r = rc.r, p = rc.bg.p, d = rc.derived, lines = [];
    lines.push("# Recombination history computed with https://cmb.wintherscoming.no/calc.php");
    lines.push("# h = " + p.h + "  OmegaB = " + p.OmegaB + "  OmegaCDM = " + p.OmegaCDM + "  OmegaK = " + p.OmegaK + "  Neff = " + p.Neff + "  TCMB = " + p.TCMB + " K  w0 = " + p.w0 + "  wa = " + p.wa + "  lambda = " + p.lambdaG);
    lines.push("# Yp = " + r.Yp + "  helium = " + (r.helium ? "yes" : "no") + "  reionization = " + (r.reion ? "yes (z_reion = " + r.z_reion + ", dz = " + r.dz_reion + (r.helium ? ", z_He = " + r.z_He + ", dz_He = " + r.dz_He : "") + ")" : "no") + "  fudge = " + r.fudge);
    var z = function(x){ return x === null ? "none" : (Math.exp(-x) - 1).toFixed(3); };
    lines.push("# Without reionization: z* (tau=1) = " + z(d.x_star) + "  z_d (tau_b=1) = " + z(d.x_drag) + "  r_s = " + (d.rs / C.Mpc).toFixed(4) + " Mpc  r_d = " + (d.rd / C.Mpc).toFixed(4) + " Mpc  100theta* = " + (100 * d.theta).toFixed(6));
    lines.push("# Columns: 1:x  2:Xe  3:ne [1/m^3]  4:tau  5:dtau/dx  6:d2tau/dx2  7:g  8:dg/dx  9:d2g/dx2");
    lines.push("#          10:Xe (Saha only)  11:tau (no reionization)  12:tau_b (no reionization)  13:s [m]");
    linspace(r.xmin, 0.0, r.npts).forEach(function(x){
      var v = [x, rc.Xe(x), rc.ne(x), rc.tau(x), rc.dtau(x), rc.ddtau(x), rc.g(x), rc.dg(x), rc.ddg(x), rc.Xe_saha(x), rc.noreion.tau(x), rc.noreion.taub(x), rc.s(x)];
      lines.push(v.map(function(a, k){ return k == 0 ? a.toFixed(8) : a.toExponential(9); }).join(" "));
    });
    return lines.join("\n") + "\n";
  }

  function recRun(){
    var err = document.getElementById("rec_error");
    err.textContent = "";
    try {
      var p = readParams();
      var r = readRecParams();
      var bg = computeBackground(p);
      lastRec = computeRecombination(bg, r);
      document.getElementById("rec_summary").innerHTML = recSummary(lastRec);
      recPlots(lastRec);
      document.getElementById("rec_download").disabled = false;
      if(document.getElementById("pert_run")) pertRun();
      clStale();
    } catch(e){
      err.textContent = e.message;
      document.getElementById("rec_download").disabled = true;
      lastRec = null;
    }
  }
  function recDownload(){
    if(!lastRec) return;
    var blob = new Blob([makeRecFile(lastRec)], { type: "text/plain" });
    var a = document.createElement("a");
    a.href = URL.createObjectURL(blob); a.download = "recombination.txt";
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    setTimeout(function(){ URL.revokeObjectURL(a.href); }, 1000);
  }
  function recSet(vals){
    REC_NUM.forEach(function(k){ document.getElementById("rec_" + k).value = vals[k]; });
    REC_BOOL.forEach(function(k){ document.getElementById("rec_" + k).checked = vals[k]; });
  }
  function recReset(){ recSet(REC_FIDUCIAL); recRun(); }
  function recPlanck(){
    var h = 0.6736, bgv = { h: h, OmegaB: +(0.02237 / (h * h)).toPrecision(10), OmegaCDM: +(0.1200 / (h * h)).toPrecision(10), OmegaK: 0, Neff: 3.046, TCMB: 2.7255, w0: -1, wa: 0, lambdaG: 1 };
    for(var k in bgv) document.getElementById("bgc_" + k).value = bgv[k];
    var r = {}; for(var q in REC_FIDUCIAL) r[q] = REC_FIDUCIAL[q];
    r.helium = false; recSet(r);
    run();
  }

  //====================================================
  // Perturbations: page logic
  //====================================================
  var PERT_DEFAULT = { k: 0.1, polarization: true, neutrinos: true, lmax: 8, npts: 5000 };
  var PERT_NUM = ["k", "lmax", "npts"], PERT_BOOL = ["polarization", "neutrinos"];
  var lastPert = null;

  function readPertParams(){
    var o = {}, bad = [];
    PERT_NUM.forEach(function(k){ var v = parseFloat(document.getElementById("pert_" + k).value); if(!isFinite(v)) bad.push(k); o[k] = v; });
    PERT_BOOL.forEach(function(k){ o[k] = document.getElementById("pert_" + k).checked; });
    if(bad.length) throw new Error("Not a number: " + bad.join(", "));
    if(!(o.k >= 1e-5 && o.k <= 1.0)) throw new Error("k must be between 1e-5 and 1 (1/Mpc).");
    o.lmax = Math.round(o.lmax);
    if(!(o.lmax >= 4 && o.lmax <= 50)) throw new Error("The number of multipoles must be between 4 and 50.");
    o.npts = Math.round(o.npts);
    if(!(o.npts >= 2 && o.npts <= 100000)) throw new Error("The number of points must be between 2 and 100000.");
    return o;
  }

  function pertEvents(Q){
    var bg = Q.bg, k = Q.k / C.Mpc, X = Q.x, ev = { tc: Q.x_tc, star: Q.rc.derived.x_star, entry: null };
    for(var i = 1; i < X.length; i++){
      var a = C.c * k / bg.Hp(X[i - 1]) - 1, b = C.c * k / bg.Hp(X[i]) - 1;
      if(a < 0 && b >= 0){ ev.entry = X[i - 1] + (X[i] - X[i - 1]) * a / (a - b); break; }
    }
    return ev;
  }

  function pertSummary(Q){
    var ev = pertEvents(Q), bg = Q.bg;
    function row(name, x){
      if(x === null || x === undefined) return "<tr><td>" + name + "</td><td colspan='2'>does not happen before today</td></tr>";
      return "<tr><td>" + name + "</td><td>" + x.toFixed(4) + "</td><td>" + fmt(Math.exp(-x) - 1) + "</td></tr>";
    }
    var h = "<table class='bgc-out'><tr><th></th><th>x</th><th>z</th></tr>";
    h += row("Horizon entry, ck = &#8459;", ev.entry);
    h += row("End of tight coupling", ev.tc);
    h += row("Last scattering, &tau; = 1", ev.star);
    h += "</table><table class='bgc-out'>";
    h += "<tr><td>k</td><td>" + fmt(Q.k) + " /Mpc = " + fmt(Q.k / bg.hH) + " h/Mpc</td></tr>";
    h += "<tr><td>Wavelength 2&pi;/k</td><td>" + fmt(2 * Math.PI / Q.k) + " Mpc</td></tr>";
    h += "<tr><td>ck/H<sub>0</sub></td><td>" + fmt(C.c * Q.k / C.Mpc / bg.H0) + "</td></tr>";
    h += "<tr><td>&Phi; today / &Phi; initial</td><td>" + (Q.Phi[Q.Phi.length - 1] / Q.Phi[0]).toFixed(5) + "</td></tr>";
    h += "<tr><td>&delta;<sub>CDM</sub> today</td><td>" + fmt(Q.dcdm[Q.dcdm.length - 1]) + "</td></tr>";
    h += "<tr><td>Time to solve</td><td>" + Q.ms.toFixed(0) + " ms (" + Q.nsteps + " Rosenbrock steps, " + Q.nrej + " rejected)</td></tr>";
    h += "</table>";
    return h;
  }

  function pertPlots(Q){
    var X = Q.x, ev = pertEvents(Q), x0 = -15;
    var vl = [{ x: ev.entry, label: "ck = ℋ" }, { x: ev.tc, label: "tc end" }, { x: ev.star, label: "τ = 1" }];
    var xinfo = function(x){ return "x = " + x.toFixed(3) + " (z = " + fmt(Math.exp(-x) - 1) + ")"; };
    var sel = [], i;
    for(i = 0; i < X.length; i++) if(X[i] >= x0) sel.push(i);
    var xs = sel.map(function(i){ return X[i]; });
    function S(F, f){ return sel.map(function(i){ return f ? f(F[i], i) : F[i]; }); }
    var ab = function(v){ return Math.abs(v); };
    var kt = " (k = " + fmt(Q.k) + "/Mpc)";
    plot(document.getElementById("pert_p1"), {
      title: "Density perturbations" + kt, xlabel: "x = ln a", ylabel: "|δ|", ylog: true, xlim: [x0, 0], xinfo: xinfo, vlines: vl,
      series: [{ name: "δ_CDM", x: xs, y: S(Q.dcdm, ab), color: COL.s1 }, { name: "δ_b", x: xs, y: S(Q.db, ab), color: COL.s2, dash: true },
               { name: "δ_γ = 4Θ₀", x: xs, y: S(Q.T0, function(v){ return Math.abs(4 * v); }), color: COL.s3 }],
      caption: "Absolute values on a log axis (the dips are zero crossings). The baryons oscillate with the photons until decoupling and then fall into the dark matter potential wells."
    });
    plot(document.getElementById("pert_p2"), {
      title: "Velocity perturbations" + kt, xlabel: "x = ln a", ylabel: "|v|", ylog: true, xlim: [x0, 0], xinfo: xinfo, vlines: vl,
      series: [{ name: "v_CDM", x: xs, y: S(Q.vcdm, ab), color: COL.s1 }, { name: "v_b", x: xs, y: S(Q.vb, ab), color: COL.s2, dash: true },
               { name: "v_γ = −3Θ₁", x: xs, y: S(Q.T1, function(v){ return Math.abs(3 * v); }), color: COL.s3 }]
    });
    plot(document.getElementById("pert_p3"), {
      title: "Photon temperature multipoles" + kt, xlabel: "x = ln a", ylabel: "", xlim: [x0, 0], xinfo: xinfo, vlines: vl, hlines: [{ y: 0, label: "" }],
      series: [{ name: "Θ₀", x: xs, y: S(Q.T0), color: COL.s1 }, { name: "Θ₁", x: xs, y: S(Q.T1), color: COL.s2 }, { name: "Θ₂", x: xs, y: S(Q.T2), color: COL.s3 }]
    });
    plot(document.getElementById("pert_p4"), {
      title: "Metric perturbations" + kt, xlabel: "x = ln a", ylabel: "", xlim: [x0, 0], xinfo: xinfo, vlines: vl, hlines: [{ y: 0, label: "" }],
      series: [{ name: "Φ", x: xs, y: S(Q.Phi), color: COL.s1 }, { name: "Ψ", x: xs, y: S(Q.Psi), color: COL.s2 },
               { name: "Φ + Ψ", x: xs, y: S(Q.Phi, function(v, i){ return v + Q.Psi[i]; }), color: COL.s3 }],
      caption: "&Phi; + &Psi; is nonzero only through the anisotropic stress of photons and neutrinos (&Theta;<sub>2</sub>, N<sub>2</sub>)."
    });
    if(Q.o.neutrinos){
      plot(document.getElementById("pert_p5"), {
        title: "Neutrino multipoles" + kt, xlabel: "x = ln a", ylabel: "", xlim: [x0, 0], xinfo: xinfo, vlines: vl, hlines: [{ y: 0, label: "" }],
        series: [{ name: "𝒩₀", x: xs, y: S(Q.N0), color: COL.s1 }, { name: "𝒩₁", x: xs, y: S(Q.N1), color: COL.s2 }, { name: "𝒩₂", x: xs, y: S(Q.N2), color: COL.s3 }]
      });
    } else document.getElementById("pert_p5").innerHTML = "<h4>Neutrino multipoles</h4><div class='bgc-caption'>Neutrinos are switched off.</div>";
    if(Q.o.polarization){
      plot(document.getElementById("pert_p6"), {
        title: "Polarization multipoles" + kt, xlabel: "x = ln a", ylabel: "", xlim: [x0, 0], xinfo: xinfo, vlines: vl, hlines: [{ y: 0, label: "" }],
        series: [{ name: "Θᴾ₀", x: xs, y: S(Q.P0), color: COL.s1 }, { name: "Θᴾ₁", x: xs, y: S(Q.P1), color: COL.s2 },
                 { name: "Θᴾ₂", x: xs, y: S(Q.P2), color: COL.s3 }, { name: "Π", x: xs, y: S(Q.Pi), color: COL.s4 }],
        caption: "Polarization is generated by the quadrupole &Theta;<sub>2</sub> when tight coupling starts to break down around recombination."
      });
    } else document.getElementById("pert_p6").innerHTML = "<h4>Polarization multipoles</h4><div class='bgc-caption'>Polarization is switched off.</div>";
    var sel7 = [], xa = Math.max(ev.star - 1.0, -9);
    for(i = 0; i < X.length; i++) if(X[i] >= xa) sel7.push(i);
    var xs7 = sel7.map(function(i){ return X[i]; });
    plot(document.getElementById("pert_p7"), {
      title: "Temperature source function S̃_T(k,x)" + kt, xlabel: "x = ln a", ylabel: "S̃_T", xlim: [xa, 0], xinfo: xinfo, vlines: vl, hlines: [{ y: 0, label: "" }],
      series: [{ name: "S̃_T", x: xs7, y: sel7.map(function(i){ return Q.ST[i]; }), color: COL.s1 }],
      caption: "The source function of Milestone IV. The large peak is the last scattering surface; the late-time contribution (&propto; e<sup>&minus;&tau;</sup>(&Psi; &minus; &Phi;)&prime;) is the integrated Sachs-Wolfe effect."
    });
    plot(document.getElementById("pert_p8"), {
      title: "Comoving matter density contrast Δ_M" + kt, xlabel: "x = ln a", ylabel: "|Δ_M|", ylog: true, xlim: [x0, 0], xinfo: xinfo, vlines: vl,
      series: [{ name: "Δ_M", x: xs, y: S(Q.DeltaM, ab), color: COL.s1 }, { name: "δ_CDM", x: xs, y: S(Q.dcdm, ab), color: COL.s2, dash: true }],
      caption: "&Delta;<sub>M</sub> = c<sup>2</sup>k<sup>2</sup>&Phi;/((3/2)&Omega;<sub>M0</sub>H<sub>0</sub><sup>2</sup>/a) is the gauge-invariant density used for the matter power spectrum in Milestone IV. Inside the horizon it agrees with &delta;<sub>CDM</sub> (up to the baryon fraction)."
    });
  }

  function makePertFile(Q){
    var bg = Q.bg, p = bg.p, r = Q.rc.r, o = Q.o, lines = [];
    var eta0 = bg.eta0, k = Q.k / C.Mpc;
    lines.push("# Perturbations computed with https://cmb.wintherscoming.no/calc.php");
    lines.push("# k = " + Q.k + " /Mpc  polarization = " + (o.polarization ? "yes" : "no") + "  neutrinos = " + (o.neutrinos ? "yes" : "no") + "  number of multipoles = " + o.lmax);
    lines.push("# h = " + p.h + "  OmegaB = " + p.OmegaB + "  OmegaCDM = " + p.OmegaCDM + "  OmegaK = " + p.OmegaK + "  Neff = " + p.Neff + "  TCMB = " + p.TCMB + " K  w0 = " + p.w0 + "  wa = " + p.wa + "  lambda = " + p.lambdaG);
    lines.push("# Yp = " + r.Yp + "  helium = " + (r.helium ? "yes" : "no") + "  reionization = " + (r.reion ? "yes (z_reion = " + r.z_reion + ", dz = " + r.dz_reion + ")" : "no") + "  fudge = " + r.fudge);
    lines.push("# Columns: 1:x  2:Theta0  3:Theta1  4:Theta2  5:Phi  6:Psi  7:Pi  8:S_T  9:S_T*j_5  10:S_T*j_50  11:S_T*j_500");
    lines.push("#          12:delta_cdm  13:delta_b  14:v_cdm  15:v_b  16:ThetaP0  17:ThetaP1  18:ThetaP2  19:Nu0  20:Nu1  21:Nu2  22:Delta_M");
    linspace(X_START, 0.0, o.npts).forEach(function(x){
      var A = function(F){ return Q.at(F, x); }, arg = k * (eta0 - bg.eta(x)), st = A(Q.ST);
      var v = [x, A(Q.T0), A(Q.T1), A(Q.T2), A(Q.Phi), A(Q.Psi), A(Q.Pi), st, st * sphBessel(5, arg), st * sphBessel(50, arg), st * sphBessel(500, arg),
               A(Q.dcdm), A(Q.db), A(Q.vcdm), A(Q.vb), A(Q.P0), A(Q.P1), A(Q.P2), A(Q.N0), A(Q.N1), A(Q.N2), A(Q.DeltaM)];
      lines.push(v.map(function(a, j){ return j == 0 ? a.toFixed(8) : a.toExponential(9); }).join(" "));
    });
    return lines.join("\n") + "\n";
  }

  function pertRun(){
    var err = document.getElementById("pert_error");
    err.textContent = "";
    try {
      if(!lastRec) throw new Error("Fix the recombination section first.");
      lastPert = computePerturbations(lastRec.bg, lastRec, readPertParams());
      document.getElementById("pert_summary").innerHTML = pertSummary(lastPert);
      pertPlots(lastPert);
      document.getElementById("pert_download").disabled = false;
    } catch(e){
      err.textContent = e.message;
      document.getElementById("pert_download").disabled = true;
      lastPert = null;
    }
  }
  function pertDownload(){
    if(!lastPert) return;
    var blob = new Blob([makePertFile(lastPert)], { type: "text/plain" });
    var a = document.createElement("a");
    a.href = URL.createObjectURL(blob); a.download = "perturbations_k" + lastPert.k + ".txt";
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    setTimeout(function(){ URL.revokeObjectURL(a.href); }, 1000);
  }
  function pertReset(){
    PERT_NUM.forEach(function(k){ document.getElementById("pert_" + k).value = PERT_DEFAULT[k]; });
    PERT_BOOL.forEach(function(k){ document.getElementById("pert_" + k).checked = PERT_DEFAULT[k]; });
    pertRun();
  }

  //====================================================
  // CMB and matter power spectra: page logic
  //====================================================
  var CL_DEFAULT = { As: 2.1e-9, ns: 0.965, lmax: 2000, acc: "1", pol: true, nu: true }, KPIVOT = 0.05;
  var CLres = null, clPool = null, clBusy = false, clData = null;

  function readClParams(){
    var o = { As: parseFloat(document.getElementById("cl_As").value), ns: parseFloat(document.getElementById("cl_ns").value),
              lmax: Math.round(parseFloat(document.getElementById("cl_lmax").value)), acc: parseFloat(document.getElementById("cl_acc").value),
              pol: document.getElementById("cl_polarization").checked, nu: document.getElementById("cl_neutrinos").checked };
    if(!(o.As > 0)) throw new Error("A_s must be positive.");
    if(!isFinite(o.ns)) throw new Error("n_s is not a number.");
    if(!(o.lmax >= 100 && o.lmax <= 3000)) throw new Error("l_max must be between 100 and 3000.");
    return o;
  }

  // The worker: it gets the core as source code and runs tasks
  function clWorkerMain(){
    var bg = null, rc = null;
    self.onmessage = function(e){
      var d = e.data;
      try {
        if(d.type == "init"){ bg = core.computeBackground(d.p); rc = core.computeRecombination(bg, d.r); self.postMessage({ id: -1 }); return; }
        if(d.type == "src"){ var s = core.sourcesForK(bg, rc, d.k, d.radfac, d.wantS, d.nlos, d.pol, d.nu); self.postMessage({ id: d.id, res: s }, s.ST ? [s.ST.buffer, s.SE.buffer] : []); return; }
        if(d.type == "los"){ var r = core.losChunk(d.job); self.postMessage({ id: d.id, res: r }, [r.ThT.buffer, r.ThE.buffer]); return; }
      } catch(err){ self.postMessage({ id: d.id, error: String((err && err.message) || err) }); }
    };
  }
  function clMakePool(){
    if(clPool !== null) return clPool;
    try {
      var n = Math.max(1, Math.min(16, navigator.hardwareConcurrency || 4));
      var src = "var core = (" + CMBCORE.toString() + ")();\n(" + clWorkerMain.toString() + ")();\n";
      var url = URL.createObjectURL(new Blob([src], { type: "text/javascript" })), ws = [];
      for(var i = 0; i < n; i++) ws.push(new Worker(url));
      clPool = { workers: ws };
    } catch(e){ clPool = false; }
    return clPool;
  }

  // Run tasks on the workers (or on the main thread if there are none); resolves with the results in task order
  function clRunTasks(init, tasks, progress){
    return new Promise(function(resolve, reject){
      var res = new Array(tasks.length), next = 0, done = 0, failed = false, pool = clMakePool();
      if(tasks.length == 0){ resolve(res); return; }
      function finish(id, r){ res[id] = r; done++; progress(done, tasks.length); if(done == tasks.length) resolve(res); }
      if(pool){
        pool.workers.forEach(function(w){
          w.onmessage = function(e){
            var d = e.data; if(failed) return;
            if(d.error){ failed = true; reject(new Error(d.error)); return; }
            if(d.id >= 0) finish(d.id, d.res);
            if(next < tasks.length){ var t = tasks[next]; t.id = next++; w.postMessage(t); }
          };
          w.onerror = function(ev){ if(failed) return; failed = true; ev.preventDefault(); var e = new Error("worker"); e.worker = true; reject(e); };
          if(init) w.postMessage(init); else w.onmessage({ data: { id: -1 } });
        });
      } else {
        var bg = init ? computeBackground(init.p) : null, rc = init ? computeRecombination(bg, init.r) : null;
        (function step(){
          if(next >= tasks.length) return;
          var t = tasks[next++];
          try { finish(next - 1, t.type == "src" ? core.sourcesForK(bg, rc, t.k, t.radfac, t.wantS, t.nlos, t.pol, t.nu) : core.losChunk(t.job)); }
          catch(err){ reject(err); return; }
          setTimeout(step, 0);
        })();
      }
    });
  }

  function clCompute(){
    var p = readParams(), r = readRecParams(), o = readClParams();
    if(!lastRec) throw new Error("Fix the recombination section first.");
    var bg = core.computeBackground(p), prog = document.getElementById("cl_progress"), t0 = performance.now();
    var xs = core.losX(), nlos = xs.length, kmax = 0.3 * Math.max(1, o.lmax / 2000);
    var kc = core.sourceKGrid(kmax, o.acc), kx = [], i, nx = Math.round(10 * o.acc);
    for(i = 1; i <= nx; i++) kx.push(kmax * Math.pow(2.0 / kmax, i / nx));
    var tasks = [];
    kc.forEach(function(k){ tasks.push({ type: "src", k: k, radfac: 1, wantS: true, nlos: nlos, pol: o.pol, nu: o.nu }); });
    kx.forEach(function(k){ tasks.push({ type: "src", k: k, radfac: 1e4, wantS: false, nlos: 0, pol: o.pol, nu: o.nu }); });
    var order = tasks.map(function(t, j){ return j; }).sort(function(a, b){ return tasks[b].k - tasks[a].k; }); // expensive (large k) first
    var sorted = order.map(function(j){ return tasks[j]; }), out = { o: o, p: p, r: r, bg: bg, kmax: kmax };
    out.workers = clMakePool() ? clPool.workers.length : 1;
    return clRunTasks({ type: "init", id: -1, p: p, r: r }, sorted, function(d, n){ prog.textContent = "Perturbations: " + d + " of " + n + " k-values"; })
    .then(function(rs){
      var R = new Array(tasks.length); order.forEach(function(j, q){ R[j] = rs[q]; });
      out.tpert = performance.now() - t0; out.nk = tasks.length;
      out.nsteps = R.reduce(function(s, q){ return s + q.nsteps; }, 0);
      var S = R.slice(0, kc.length);
      out.kP = kc.concat(kx); out.dM = R.map(function(q){ return q.dM; });
      var chi = new Float64Array(nlos); for(i = 0; i < nlos; i++) chi[i] = (bg.eta0 - bg.eta(xs[i])) / C.Mpc;
      var kf = core.cellKGrid(kmax, bg.eta0 / C.Mpc, o.acc), ells = core.cellEllList(o.lmax);
      out.kf = kf; out.ells = ells; out.nkf = kf.length;
      // chunks of the fine k-grid, largest k first
      var nch = Math.max(1, 2 * out.workers), per = Math.ceil(kf.length / nch), jobs = [];
      var STs = S.map(function(q){ return q.ST; }), SEs = S.map(function(q){ return q.SE; });
      for(var c = nch - 1; c >= 0; c--){
        var a = c * per, b = Math.min(kf.length, a + per); if(a >= b) continue;
        jobs.push({ type: "los", a: a, job: { ells: ells, kc: kc, ST: STs, SE: SEs, kf: Float64Array.from(kf.slice(a, b)), chi: chi, dx: xs[1] - xs[0] } });
      }
      var t1 = performance.now();
      return clRunTasks(null, jobs, function(d, n){ prog.textContent = "Line-of-sight integrals: " + d + " of " + n + " parts"; }).then(function(ls){
        var nl = ells.length, nk = kf.length, ThT = new Float64Array(nl * nk), ThE = new Float64Array(nl * nk);
        ls.forEach(function(L, q){
          var a = jobs[q].a, m = jobs[q].job.kf.length;
          for(var il = 0; il < nl; il++) for(var ik = 0; ik < m; ik++){ ThT[il * nk + a + ik] = L.ThT[il * m + ik]; ThE[il * nk + a + ik] = L.ThE[il * m + ik]; }
        });
        out.ThT = ThT; out.ThE = ThE; out.tlos = performance.now() - t1; out.ttot = performance.now() - t0;
        return out;
      });
    });
  }

  function clSpectra(R){
    var o = R.o, As = parseFloat(document.getElementById("cl_As").value), ns = parseFloat(document.getElementById("cl_ns").value);
    if(!(As > 0) || !isFinite(ns)) throw new Error("A_s must be positive and n_s a number.");
    R.As = As; R.ns = ns;
    R.cl = core.computeCells({ ells: R.ells, kf: R.kf, ThT: R.ThT, ThE: R.ThE, TCMB: R.p.TCMB }, As, ns, KPIVOT);
    R.pk = core.computePofk(R.kP, R.dM, As, ns, KPIVOT, R.bg.hH);
  }

  function clSummary(R){
    var cl = R.cl, ip = 0, i;
    for(i = 0; i < cl.ell.length; i++) if(cl.ell[i] >= 100 && cl.ell[i] <= 400 && cl.TT[i] > cl.TT[ip]) ip = i;
    var h = "<table class='bgc-out'>";
    h += "<tr><td>&sigma;<sub>8</sub></td><td>" + R.pk.sigma8.toFixed(4) + "</td></tr>";
    h += "<tr><td>First TT peak</td><td>&ell; = " + cl.ell[ip] + ", D<sub>&ell;</sub> = " + cl.TT[ip].toFixed(1) + " &mu;K<sup>2</sup></td></tr>";
    h += "<tr><td>D<sub>&ell;</sub><sup>TT</sup> at &ell; = 10</td><td>" + cl.TT[8].toFixed(1) + " &mu;K<sup>2</sup></td></tr>";
    h += "<tr><td>Included</td><td>" + (R.o.pol ? "polarization" : "no polarization") + ", " + (R.o.nu ? "neutrinos" : "no neutrino perturbations") + (!R.o.nu && R.p.Neff > 0 ? " (but N<sub>eff</sub> = " + R.p.Neff + " in the background)" : "") + "</td></tr>";
    h += "<tr><td>k<sub>max</sub> for C<sub>&ell;</sub></td><td>" + fmt(R.kmax) + " /Mpc</td></tr>";
    h += "<tr><td>Perturbations</td><td>" + R.nk + " k-values, " + (R.tpert / 1000).toFixed(1) + " s (" + R.nsteps + " steps in total)</td></tr>";
    h += "<tr><td>Line of sight</td><td>" + R.ells.length + " values of &ell; &times; " + R.nkf + " values of k, " + (R.tlos / 1000).toFixed(1) + " s</td></tr>";
    h += "<tr><td>Total time</td><td>" + (R.ttot / 1000).toFixed(1) + " s on " + R.workers + (R.workers > 1 ? " cores" : " core") + "</td></tr>";
    h += "</table>";
    return h;
  }

  function clPlots(R){
    var cl = R.cl, pk = R.pk, D = clData || {};
    var lt = " (A_s = " + fmt(R.As) + ", n_s = " + R.ns + ")";
    var li = function(x){ return "ℓ = " + Math.round(x); };
    plot(document.getElementById("cl_p1"), { title: "CMB temperature power spectrum", xlabel: "ℓ", ylabel: "ℓ(ℓ+1)C_ℓ/2π (μK²)", xlog: true, xlim: [2, R.o.lmax], yzero: true,
      series: [{ name: "This calculator (unlensed)", x: cl.ell, y: cl.TT, color: COL.s1 }], points: D.TT ? { name: "Planck 2018", x: D.TT.x, y: D.TT.y, e: D.TT.e, color: COL.ink } : null, xinfo: li });
    plot(document.getElementById("cl_p2"), { title: "E-mode polarization power spectrum", xlabel: "ℓ", ylabel: "ℓ(ℓ+1)C_ℓ/2π (μK²)", xlog: true, ylog: true, xlim: [2, R.o.lmax],
      series: [{ name: "This calculator (unlensed)", x: cl.ell, y: cl.EE, color: COL.s2 }], points: D.EE ? { name: "Planck 2018", x: D.EE.x, y: D.EE.y, e: D.EE.e, color: COL.ink } : null, xinfo: li });
    plot(document.getElementById("cl_p3"), { title: "Temperature-polarization cross spectrum", xlabel: "ℓ", ylabel: "ℓ(ℓ+1)C_ℓ/2π (μK²)", xlog: true, xlim: [2, R.o.lmax],
      series: [{ name: "This calculator (unlensed)", x: cl.ell, y: cl.TE, color: COL.s3 }], points: D.TE ? { name: "Planck 2018", x: D.TE.x, y: D.TE.y, e: D.TE.e, color: COL.ink } : null, hlines: [{ y: 0 }], xinfo: li });
    var bg = R.bg, keq = bg.events.eq !== null ? bg.Hp(bg.events.eq) / C.c * C.Mpc / R.bg.hH : null; // k_eq = a_eq H(a_eq)/c
    plot(document.getElementById("cl_p4"), { title: "Matter power spectrum today", xlabel: "k (h/Mpc)", ylabel: "P(k) (Mpc/h)³", xlog: true, ylog: true, xlim: [pk.k[0], pk.k[pk.k.length - 1]],
      series: [{ name: "This calculator (linear)", x: pk.k, y: pk.P, color: COL.s1 }], points: D.PK ? { name: "SDSS DR7 LRG, WMAP/ACT", x: D.PK.x, y: D.PK.y, e: D.PK.e, color: COL.ink } : null,
      vlines: keq ? [{ x: keq, label: "k_eq" }] : [], xinfo: function(x){ return "k = " + fmt(x) + " h/Mpc"; } });
  }

  // Planck spectra and the galaxy P(k) (same folder on the server), loaded once
  function clLoadData(){
    if(clData) return Promise.resolve(clData);
    function get(f){ return fetch("data/" + f).then(function(r){ if(!r.ok) throw new Error(); return r.text(); }).then(function(t){
      return t.split("\n").map(function(s){ return s.trim(); }).filter(function(s){ return s && s[0] != "#"; }).map(function(s){ return s.split(/\s+/).map(parseFloat); });
    }).catch(function(){ return null; }); }
    return Promise.all([get("planck_cell_low.txt"), get("COM_PowerSpect_CMB-TT-binned_R3.01.txt"), get("COM_PowerSpect_CMB-EE-binned_R3.02.txt"),
                        get("COM_PowerSpect_CMB-TE-binned_R3.02.txt"), get("reid_DR7.txt"), get("wmap_act.txt")]).then(function(a){
      var D = {};
      function binned(rows){ return rows ? { x: rows.map(function(c){ return c[0]; }), y: rows.map(function(c){ return c[1]; }), e: rows.map(function(c){ return 0.5 * (c[2] + c[3]); }) } : null; }
      D.TT = binned(a[1]);
      if(D.TT && a[0]){ var low = a[0].filter(function(c){ return c[0] < 30; }); D.TT = { x: low.map(function(c){ return c[0]; }).concat(D.TT.x), y: low.map(function(c){ return c[1]; }).concat(D.TT.y), e: low.map(function(c){ return 0.5 * (c[2] + c[3]); }).concat(D.TT.e) }; }
      D.EE = binned(a[2]); D.TE = binned(a[3]);
      if(D.EE){ // log axis: keep positive points and cut the error bars at zero
        var ok = D.EE.y.map(function(y){ return y > 0; }), f = function(arr){ return arr.filter(function(v, i){ return ok[i]; }); };
        D.EE = { x: f(D.EE.x), y: f(D.EE.y), e: f(D.EE.e) };
        D.EE.e = D.EE.e.map(function(e, i){ return Math.min(e, 0.95 * D.EE.y[i]); });
      }
      if(a[4]){
        D.PK = { x: a[4].map(function(c){ return c[0]; }), y: a[4].map(function(c){ return c[1]; }), e: a[4].map(function(c){ return c[2]; }) };
        if(a[5]) a[5].forEach(function(c){ D.PK.x.push(c[0]); D.PK.y.push(c[1]); D.PK.e.push(c[2] - c[1]); });
      }
      clData = D; return D;
    });
  }

  function clShow(){
    var err = document.getElementById("cl_error");
    err.textContent = "";
    try {
      clSpectra(CLres);
      document.getElementById("cl_summary").innerHTML = clSummary(CLres);
      clPlots(CLres);
      document.getElementById("cl_download").disabled = false; document.getElementById("cl_pkdownload").disabled = false;
    } catch(e){ err.textContent = e.message; }
  }

  function clRun(){
    if(clBusy) return;
    var err = document.getElementById("cl_error"), btn = document.getElementById("cl_run"), prog = document.getElementById("cl_progress");
    err.textContent = "";
    var pr;
    try { pr = clCompute(); } catch(e){ err.textContent = e.message; return; }
    clBusy = true; btn.disabled = true;
    Promise.all([pr, clLoadData()]).then(function(a){ CLres = a[0]; prog.textContent = ""; clShow(); })
    .catch(function(e){
      if(e && e.worker && clPool){ // workers not allowed here: fall back to the main thread
        clPool.workers.forEach(function(w){ w.terminate(); }); clPool = false; clBusy = false; btn.disabled = false; clRun(); return;
      }
      err.textContent = "The computation failed: " + e.message; prog.textContent = "";
    })
    .then(function(){ clBusy = false; btn.disabled = false; });
  }

  function clStale(){
    if(CLres && !clBusy) document.getElementById("cl_progress").textContent = "The parameters above have changed: press Compute spectra to update.";
  }

  function clDownload(){
    if(!CLres) return;
    var R = CLres, p = R.p, r = R.r, lines = [];
    lines.push("# CMB power spectra from cmb.wintherscoming.no/calc.php (unlensed). D_ell = ell(ell+1)C_ell/(2pi) in muK^2");
    lines.push("# h = " + p.h + "  OmegaB = " + p.OmegaB + "  OmegaCDM = " + p.OmegaCDM + "  OmegaK = " + p.OmegaK + "  Neff = " + p.Neff + "  TCMB = " + p.TCMB + " K  w0 = " + p.w0 + "  wa = " + p.wa + "  lambda = " + p.lambdaG);
    lines.push("# Yp = " + r.Yp + "  reionization = " + (r.reion ? "yes (z_reion = " + r.z_reion + ", dz = " + r.dz_reion + ")" : "no") + "  A_s = " + R.As + "  n_s = " + R.ns + "  k_pivot = " + KPIVOT + "/Mpc");
    lines.push("# Perturbations: polarization " + (R.o.pol ? "yes" : "no") + ", neutrinos " + (R.o.nu ? "yes" : "no"));
    lines.push("# Columns: 1:ell  2:TT  3:EE  4:TE");
    R.cl.ell.forEach(function(l, i){ lines.push(l + " " + R.cl.TT[i].toExponential(6) + " " + R.cl.EE[i].toExponential(6) + " " + R.cl.TE[i].toExponential(6)); });
    clSave(lines.join("\n") + "\n", "cells.txt");
  }
  function clPkDownload(){
    if(!CLres) return;
    var R = CLres, p = R.p, lines = [];
    lines.push("# Linear matter power spectrum today from cmb.wintherscoming.no/calc.php. sigma_8 = " + R.pk.sigma8.toFixed(5));
    lines.push("# h = " + p.h + "  OmegaB = " + p.OmegaB + "  OmegaCDM = " + p.OmegaCDM + "  OmegaK = " + p.OmegaK + "  Neff = " + p.Neff + "  A_s = " + R.As + "  n_s = " + R.ns);
    lines.push("# Columns: 1:k (h/Mpc)  2:P(k) (Mpc/h)^3");
    var idx = R.pk.k.map(function(k, i){ return i; }).sort(function(a, b){ return R.pk.k[a] - R.pk.k[b]; });
    idx.forEach(function(i){ lines.push(R.pk.k[i].toExponential(6) + " " + R.pk.P[i].toExponential(6)); });
    clSave(lines.join("\n") + "\n", "pofk.txt");
  }
  function clSave(text, name){
    var blob = new Blob([text], { type: "text/plain" }), a = document.createElement("a");
    a.href = URL.createObjectURL(blob); a.download = name;
    document.body.appendChild(a); a.click(); document.body.removeChild(a);
    setTimeout(function(){ URL.revokeObjectURL(a.href); }, 1000);
  }
  function clReset(){
    ["As", "ns", "lmax"].forEach(function(k){ document.getElementById("cl_" + k).value = CL_DEFAULT[k]; });
    document.getElementById("cl_acc").value = CL_DEFAULT.acc;
    document.getElementById("cl_polarization").checked = CL_DEFAULT.pol; document.getElementById("cl_neutrinos").checked = CL_DEFAULT.nu;
    if(CLres) clShow();
  }

  // Exposed for testing outside the browser
  if(typeof window !== "undefined"){ window.bgcCompute = computeBackground; window.recCompute = computeRecombination; window.pertCompute = computePerturbations; }
  if(typeof document === "undefined" || !document.getElementById("bgc_run")) return;

  document.getElementById("bgc_run").addEventListener("click", run);
  document.getElementById("bgc_download").addEventListener("click", download);
  document.getElementById("bgc_reset").addEventListener("click", reset);
  KEYS.forEach(function(k){ document.getElementById("bgc_" + k).addEventListener("keydown", function(e){ if(e.key === "Enter") run(); }); });
  document.getElementById("rec_run").addEventListener("click", recRun);
  document.getElementById("rec_download").addEventListener("click", recDownload);
  document.getElementById("rec_reset").addEventListener("click", recReset);
  document.getElementById("rec_planck").addEventListener("click", recPlanck);
  REC_NUM.forEach(function(k){ document.getElementById("rec_" + k).addEventListener("keydown", function(e){ if(e.key === "Enter") recRun(); }); });
  document.getElementById("pert_run").addEventListener("click", recRun);
  document.getElementById("pert_download").addEventListener("click", pertDownload);
  document.getElementById("pert_reset").addEventListener("click", pertReset);
  document.getElementById("cl_run").addEventListener("click", clRun);
  document.getElementById("cl_download").addEventListener("click", clDownload);
  document.getElementById("cl_pkdownload").addEventListener("click", clPkDownload);
  document.getElementById("cl_reset").addEventListener("click", clReset);
  ["cl_As", "cl_ns"].forEach(function(id){ document.getElementById(id).addEventListener("keydown", function(e){ if(e.key === "Enter"){ if(CLres) clShow(); else clRun(); } }); });
  document.getElementById("cl_lmax").addEventListener("keydown", function(e){ if(e.key === "Enter") clRun(); });
  PERT_NUM.forEach(function(k){ document.getElementById("pert_" + k).addEventListener("keydown", function(e){ if(e.key === "Enter") recRun(); }); });

  // Load the supernova data (same folder on the server) and compute with the default parameters
  fetch("data/supernovadata.txt").then(function(r){ if(!r.ok) throw new Error(); return r.text(); }).then(function(txt){
    var z = [], d = [], e = [];
    txt.split("\n").forEach(function(line){
      line = line.trim(); if(!line || line[0] == "#") return;
      var c = line.split(/\s+/).map(parseFloat);
      if(c.length >= 3 && c.every(isFinite)){ z.push(c[0]); d.push(c[1]); e.push(c[2]); }
    });
    supernovae = { z: z, d: d, e: e };
    if(last) plots(last);
  }).catch(function(){ /* no data: plot the model only */ });
  run();
})();
</script>

          <hr/>
        </div>
      </div>
    </div>
    </main>
  </div>

  <!-- Include page footer from file -->
  <?php include('footer.php'); ?>

  </body>
</html>

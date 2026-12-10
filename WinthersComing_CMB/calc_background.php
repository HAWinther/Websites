<!DOCTYPE html>
<html lang="en-US">

  <head>

  <!-- Include head from file -->
  <?php include('head.php'); ?>

  <!-- Set title and description -->
  <title>Online Calculator for Background Evolution in $\Lambda$CDM</title>
  <meta name="description" content="Compute the background evolution of a FLRW universe in your browser and download the data">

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
<a href="calc_background.php#run">1. Compute Background Evolution</a><br>
<a href="calc_recombination.php#run">2. Compute Recombination History</a><br>
<a href="calc_perturbations.php#run">3. Compute Perturbations</a><br>
<a href="calc_powerspectrum.php#run">4. Compute Powerspectrum</a><br>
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

<script type="text/javascript">
(function(){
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
    var H0 = p.h * C.H0_over_h;
    var OmegaR  = 2.0 * Math.PI * Math.PI / 30.0 * Math.pow(C.kb * p.TCMB, 4) / (Math.pow(C.hbar, 3) * Math.pow(C.c, 5)) * 8.0 * Math.PI * C.G / (3.0 * H0 * H0);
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

    return { p: p, H0: H0, OmegaR: OmegaR, OmegaNu: OmegaNu, OmegaLambda: OmegaLambda, OmegaM: OmegaM,
             Hp: Hp, dHpdx: dHpdx, ddHpddx: ddHpddx, Omegas: Omegas, eta: eta, t: t_of, chi: chi, dA: dA, dL: dL,
             D: D_of, f: f_of, eta0: eta0, events: ev };
  }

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
  var FIDUCIAL = { h: 0.67, OmegaB: 0.05, OmegaCDM: 0.267, OmegaK: 0.0, Neff: 3.046, TCMB: 2.7255, w0: -1.0, wa: 0.0, xmin: -18.42, xmax: 0.0, npts: 2000 };
  var KEYS = ["h", "OmegaB", "OmegaCDM", "OmegaK", "Neff", "TCMB", "w0", "wa", "xmin", "xmax", "npts"];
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
    if(p.xmin < X_START - 1e-6) p.xmin = X_START;
    if(p.xmax > 5) throw new Error("xmax must be at most 5.");
    if(!(p.xmax > p.xmin)) throw new Error("xmax must be larger than xmin.");
    p.npts = Math.round(p.npts);
    if(!(p.npts >= 2 && p.npts <= 100000)) throw new Error("The number of points must be between 2 and 100000.");
    return p;
  }

  function linspace(a, b, n){ var out = new Array(n); for(var i = 0; i < n; i++) out[i] = a + (b - a) * i / (n - 1); return out; }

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
    lines.push("# Background cosmology computed with https://cmb.wintherscoming.no/calc_background.php");
    lines.push("# h = " + p.h + "  OmegaB = " + p.OmegaB + "  OmegaCDM = " + p.OmegaCDM + "  OmegaK = " + p.OmegaK + "  Neff = " + p.Neff + "  TCMB = " + p.TCMB + " K  w0 = " + p.w0 + "  wa = " + p.wa);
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

  // Exposed for testing outside the browser
  if(typeof window !== "undefined") window.bgcCompute = computeBackground;
  if(typeof document === "undefined" || !document.getElementById("bgc_run")) return;

  document.getElementById("bgc_run").addEventListener("click", run);
  document.getElementById("bgc_download").addEventListener("click", download);
  document.getElementById("bgc_reset").addEventListener("click", reset);
  KEYS.forEach(function(k){ document.getElementById("bgc_" + k).addEventListener("keydown", function(e){ if(e.key === "Enter") run(); }); });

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

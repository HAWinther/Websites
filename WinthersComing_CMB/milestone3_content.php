<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#Overview">1. Overview: Milestone III</a><br>
<a href="#Theory">2. Theoretical background</a><br>
<a href="#Implementation">3. What you have to do</a><br>
<a href="#Testing">4. Testing your code</a><br>
<a href="#Appendix">5. Appendix</a><br>
<a href="#TightCouplingTime" class="toc-sub">5.1 Tight coupling time</a><br>
<a href="#TightCouplingEq" class="toc-sub">5.2 Tight coupling equations</a><br>
<a href="#Openmp" class="toc-sub">5.3 Parallelizing the integration</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Overview: Milestone III</h1>
</header>
<hr/>

<p>
The topic of the third milestone of this project is the
evolution of structure in the universe: how did small fluctuations in
the baryon-photon-dark-matter fluid grow from shortly after inflation
until today? The ultimate goal of this part is to construct 
two-dimensional functions - of time and Fourier scale, $x$ and $k$ - for each
of the main physical quantities of interest, $\Phi(x,k)$, $\Psi(x,k)$,
$\delta_{\rm CDM}(x,k)$, $\delta_b(x,k)$, $v_{\rm CDM}(x,k)$, $v_b(x,k)$, $\Theta_\ell(x,k)$.
</p>

<p style="border: 5px solid #FF0000;">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report:
<ul style="border: 5px solid #FF0000;">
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
<!-- Change for 2026: plot all the density perturbations together, all velocity perturbations together. plot Theta0+Psi and plot theta2 (if polarization plot theta2 and Pi together). Plot Theta0 and ThetaP0 together. Maybe some plots of g*Theta0 as in LOS? -->
</p>

<p>
The project splits into two branches, one for
Ph.D. students and one for Master students. The difference is that
Ph. D. students have to consider also neutrinos and polarization,
while Master students only need to take into account photons, baryons
and dark matter, and only temperature fluctuations. So make sure to
choose the one appropriate for you. (But of course, if you are a
Master student and want to go for the more advanced problem, you are
more than welcome to do so)
</p>

<p>
There might be typos in the equations here so make sure you double-check with those in <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">Callin (2006)</a>. Also note that the template contains so-called "source functions" that is part of Milestone IV (and the equations for how to compute those will be given there).
</p>

<p> 
A short introduction to the milestone can be found in <a href="pdfs/ast5220_milestone_3.pdf" style="display: inline">this PDF</a> (<a href="pdfs/ast5220_milestone_3.key" style="display: inline">keynote</a>) shown below.
</p>

<p>
<div align="center" id="the-container">
  <span>Page: <span id="page_num"></span> / <span id="page_count"></span></span>
  <br>
  <canvas id="the-canvas"></canvas>
  <br>
  <button id="prev">Previous</button>
  <button id="next">Next</button>
  <button id="start">First page</button>
  <button id="last">Last page</button>
  <button id="zoomin">Zoom in</button>
  <button id="zoomout">Zoom out</button>
</div>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Theory">Theoretical background</h1>
</header>
<hr/>

<p>
See the <a href="literature.php" style="display: inline">lecture notes</a> for the theory you should know for this milestone.
</p>

<p>
During the lectures, we have derived (or will derive) the linearized
Einstein and Boltzmann equations for photons, baryons and dark
matter, and their respective inflationary initial conditions. The task
of the current part of the project is to solve these equations
numerically. The good news is that the numerical solution of these
equations follows in exactly the same path as when solving for
instance the Peebles' equation or the equation for the conformal time. 
The bad news is that the expressions for the equations are somewhat more
complicated. But if one is just a little careful about typing these in
correctly, everything should work just fine.
</p>

<p>
But before we write down the equations, there are a few issues that
should be pointed out. First, at early times the optical depth,
$\tau$, is very large. The ODE we solve for the perturbations 
becomes numerically unstable in this regime and we must deal with this. 
Large $\tau$ means that electrons at a given place only
observe temperature fluctuations that are very nearby. This, in turn,
implies that it will only see very smooth fluctuations, since the full
system is in thermodynamic equilibrium, and all gradients are
efficiently washed out. The only relevant quantities in this regime
are therefore 1) the monopole, $\Theta_0$, which measures the mean
temperature 2) the dipole,
$\Theta_1$, which is given by the velocity of the fluid due to the
Doppler effect, and 3) the quadrupole, $\Theta_2$, which is the only
relevant source of polarization signals. The regime where this is the
case is called <i>tight coupling</i>. 
</p>

<p>
At later times, though, the fluid becomes thinner, and the electrons
start seeing further away, and then become sensitive to
higher-ordered multipoles, $\Theta_l$. Fortunately, because of a very
nice computational trick due to Zaldarriaga and Seljak called 
<i>line of sight integration</i>, we only need to take into account a relatively
small number of these (six is enough), and so the system of relevant
equations is therefore still tractable. Note that before 1996 or so,
people actually included thousands of variables, to trace multipoles
for the full range. Needless to say, this was slow, and other
approximations were required.
</p>

<p>
A second issue is the very large value of $\tau^{\prime}$ at early
times, which multiplies $(3\Theta_1 + v_b)$ in the Boltzmann
equations. The latter factor is very small early on, and the product
of the two is therefore numerically extremely unstable. The result is
that the standard Boltzmann equation set is completely unstable if one simply
implements the full expressions at early times. The solution to this
problem is to use a proper approximation for $(3\Theta_1 + v_b)$ at
early times. See the appendix for a derivation.
</p>

<p>
<header class="entry-header text-center">
  <h3 class="entry-title">The full system</h3>
</header>
Photon temperature multipoles:
$$
\boxed{
\begin{align}
\Theta^\prime_0 &= -\frac{ck}{\mathcal{H}} \Theta_1 - \Phi^\prime, \\
\Theta^\prime_1 &=  \frac{ck}{3\mathcal{H}}\left[\Theta_0 - 2\Theta_2 + \Psi\right] + \tau^\prime\left[\Theta_1 + \frac{1}{3}v_b\right], \\
\Theta^\prime_\ell &= \frac{ck}{(2\ell+1)\mathcal{H}}\left[\ell\Theta_{\ell-1} - (\ell+1)\Theta_{\ell+1}\right] + \tau^\prime\left[\Theta_\ell - \frac{1}{10}\Pi
\delta_{\ell,2}\right], \quad\quad 2 \le \ell \lt \ell_{\textrm{max}} \\
\Theta_{\ell}^\prime &= \frac{ck}{\mathcal{H}}\left[
\Theta_{\ell-1}-\frac{\ell+1}{k\eta(x)}\Theta_\ell\right]+\tau^\prime\Theta_\ell,
\quad\quad \ell = \ell_{\textrm{max}}\\
\end{align}
}
$$
Photon polarization multipoles:
$$
\boxed{
\begin{align}
\Theta^\prime_{P0} &= -\frac{ck}{\mathcal{H}}\Theta_{P1} + \tau^\prime\left[\Theta_{P0} -
\frac{1}{2}\Pi \right]\\
\Theta_{P\ell}^\prime &= \frac{ck}{(2\ell+1)\mathcal{H}}\left[ \ell\Theta_{\ell-1}^P - (\ell+1) \Theta_{\ell+1}^P\right] + \tau^\prime\left[\Theta_\ell^P -
\frac{1}{10}\Pi\delta_{\ell,2}\right],\quad\quad 1 \le \ell \lt \ell_{\textrm{max}} \\
\Theta_{P,\ell}^\prime &= \frac{ck}{\mathcal{H}}\left[\Theta_{\ell-1}^P-\frac{\ell+1}{k\eta(x)}\Theta_\ell^P\right]+\tau^\prime\Theta_\ell^P,
\quad\quad \ell = \ell_{\textrm{max}}\\
\end{align}
}
$$
Neutrino multipoles:
$$
\boxed{
\begin{align}
\mathcal{N}^\prime_0 &= -\frac{ck}{\mathcal{H}} \mathcal{N}_1 - \Phi^\prime, \\
\mathcal{N}^\prime_1 &=  \frac{ck}{3\mathcal{H}}\left[\mathcal{N}_0 - 2\mathcal{N}_2 + \Psi\right] \\
\mathcal{N}^\prime_\ell &= \frac{ck}{(2\ell+1)\mathcal{H}}\left[\ell\mathcal{N}_{\ell-1} - (\ell+1)\mathcal{N}_{\ell+1}\right],\quad\quad 2 \le \ell \lt
\ell_{\textrm{max},\nu} \\
\mathcal{N}_{\ell}^\prime &= \frac{ck}{\mathcal{H}}\left[\mathcal{N}_{\ell-1}-\frac{\ell+1}{k\eta(x)}\mathcal{N}_{\ell}\right],
\quad\quad \ell = \ell_{\textrm{max},\nu}\\
\end{align}
}
$$
<div id="cdmeq"></div>
Cold dark matter and baryons:
$$
\boxed{
\begin{align}
\delta_{\rm CDM}^\prime &= \frac{ck}{\mathcal{H}} v_{\rm CDM} - 3\Phi^\prime \\
v_{\rm CDM}^\prime &= -v_{\rm CDM} -\frac{ck}{\mathcal{H}} \Psi \\
\delta_b^\prime &= \frac{ck}{\mathcal{H}}v_b -3\Phi^\prime \\
v_b^\prime &= -v_b - \frac{ck}{\mathcal{H}}\Psi + \tau^\prime R(3\Theta_1 + v_b) \\
\end{align}
}
$$
Metric perturbations:
$$
\boxed{
\begin{align}
\Phi^\prime &= \Psi - \frac{1}{3}\left(\frac{ck}{\mathcal{H}}\right)^2 \Phi + \frac{H_0^2}{2\mathcal{H}^2}
\left[\Omega_{\rm CDM 0} a^{-1} \delta_{\rm CDM} + \Omega_{b 0} a^{-1} \delta_b + 4\Omega_{\gamma 0}
a^{-2}\Theta_0 + 4\Omega_{\nu 0}a^{-2}\mathcal{N}_0\right] \\
\Psi &= -\Phi - \frac{12H_0^2}{c^2k^2a^2}\left[\Omega_{\gamma 0}\Theta_2 + \Omega_{\nu 0}\mathcal{N}_2\right] \\
\end{align}
}
$$
In the equations above $\Pi = \Theta_2 + \Theta_0^P + \Theta_2^P$ and $R = \frac{4\Omega_{\gamma 0}}{3\Omega_{b 0} a}$ (note that our $R$ is $1/R$ in Dodelson). Note that only one of the potentials is dynamical - $\Psi$ follows from $\Phi$ so you don't have to solve this. If you are a master student you don't have to implement neutrinos and polarization. In that case just ignore the neutrino and polarization equations and put $\mathcal{N}_\ell = 0$ and $\Theta^P_\ell = 0$ in all the other equations above.
</p>

<p>
<header class="entry-header text-center">
  <h3 class="entry-title">The tight coupling regime</h3>
</header>
Ideally we would just solve the original ODE system for all times, however this does not work 
as the system is very stiff and numerically unstable when $\tau$ is very large. We therefore have to 
solve some slightly different equations in the tight coupling regime. 

In the tight coupling regime, the only differences are 1) that one
should only include $\ell = 0$ and 1 for $\Theta_\ell$ (and none for polarization) - all higher
moments are given by those, and 2) that the expressions for
$\Theta'_1$ and $v_b'$ are quite a bit more involved (see the appendix for how to derive this):
$$
\boxed{
\begin{align}
q &= \frac{-[(1-R)\tau^\prime + (1+R)\tau^{\prime\prime}](3\Theta_1+v_b) -
\frac{ck}{\mathcal{H}}\Psi + (1-\frac{\mathcal{H}^\prime}{\mathcal{H}})\frac{ck}{\mathcal{H}}(-\Theta_0 +
2\Theta_2) - \frac{ck}{\mathcal{H}}\Theta_0^\prime}{(1+R)\tau^\prime + \frac{\mathcal{H}^\prime}{\mathcal{H}} -
1}\\
v_b^\prime &= \frac{1}{1+R} \left[-v_b - \frac{ck}{\mathcal{H}}\Psi + R(q +
\frac{ck}{\mathcal{H}}(-\Theta_0 + 2\Theta_2) - \frac{ck}{\mathcal{H}}\Psi)\right]\\
\Theta^\prime_1 &= \frac{1}{3} (q - v_b^\prime)
\end{align}
}
$$
In the tight coupling regime, we get the same expressions for
the higher-ordered photon moments as given by the initial conditions,
$$
\boxed{
\begin{align}
\Theta_2 &= \left\{
\begin{array}{l}
-\frac{8ck}{15\mathcal{H}\tau^\prime} \Theta_1, \quad\quad \textrm{(with polarization)} \\
-\frac{20ck}{45\mathcal{H}\tau^\prime} \Theta_1, \quad\quad \textrm{(without polarization)}
\end{array}\right. \\ 
\Theta_\ell &= -\frac{\ell}{2\ell+1} \frac{ck}{\mathcal{H}\tau'} \Theta_{\ell-1}, \quad\quad \ell \gt 2\\
\Theta_0^P &= \frac{5}{4}\Theta_2 \\
\Theta_1^P &= -\frac{ck}{4\mathcal{H}\tau'}\Theta_2 \\
\Theta_2^P &= \frac{1}{4}\Theta_2 \\
\Theta_\ell^P &= -\frac{\ell}{2\ell+1} \frac{ck}{\mathcal{H}\tau'} \Theta_{\ell-1}^P, \quad\quad \ell \gt 2 
\end{align}
}
$$
</p>

<p>
<header class="entry-header text-center">
  <h3 class="entry-title">Initial conditions</h3>
</header>
The initial conditions are given by:
$$
\boxed{
\begin{align}
\Psi &= -\frac{1}{\frac{3}{2} + \frac{2f_\nu}{5}}\\
\Phi &= -(1+\frac{2f_\nu}{5})\Psi \\
\delta_{\rm CDM} &= \delta_b = -\frac{3}{2} \Psi \\
v_{\rm CDM} &= v_b = -\frac{ck}{2\mathcal{H}} \Psi\\
&\text{Photons:}\\
\Theta_0 &= -\frac{1}{2} \Psi \\
\Theta_1 &= +\frac{ck}{6\mathcal{H}}\Psi \\
\Theta_2 &= \left\{
\begin{array}{l}
-\frac{8ck}{15\mathcal{H}\tau^\prime} \Theta_1, \quad\quad \textrm{(with polarization)} \\
-\frac{20ck}{45\mathcal{H}\tau^\prime} \Theta_1, \quad\quad \textrm{(without polarization)}
\end{array}\right. \\
\Theta_\ell &= -\frac{\ell}{2\ell+1} \frac{ck}{\mathcal{H}\tau^\prime} \Theta_{\ell-1}\\
&\text{Photon  Polarization:}\\
\Theta_0^P &= \frac{5}{4} \Theta_2 \\
\Theta_1^P &= -\frac{ck}{4\mathcal{H}\tau'} \Theta_2 \\
\Theta_2^P &= \frac{1}{4}\Theta_2 \\
\Theta_\ell^P &= -\frac{\ell}{2\ell+1} \frac{ck}{\mathcal{H}\tau^\prime} \Theta_{\ell-1}^P \\
&\text{Neutrinos:}\\
\mathcal{N}_0 &= -\frac{1}{2} \Psi \\
\mathcal{N}_1 &= +\frac{ck}{6\mathcal{H}}\Psi \\
\mathcal{N}_2 &= -\frac{c^2k^2 a^2 (\Phi+\Psi)}{12H_0^2\Omega_{\nu 0}}\\
\mathcal{N}_\ell &= \frac{ck}{(2\ell+1)\mathcal{H}} \mathcal{N}_{\ell-1}, \quad\quad \ell \ge 3
\end{align}
}
$$
where $f_{\nu} = \frac{\Omega_{\nu 0}}{\Omega_{\gamma 0} + \Omega_{\nu 0}}$. If you don't include neutrinos then you can just put $f_\nu = 0$ (and ignore all the neutrino equations and take $\mathcal{N}_\ell = 0$ in the $\Phi,\Psi$ equations). Also if you don't have neutrinos its best to run with neutrinos off in the background (i.e. run with $N_{\rm eff} = 0$) as otherwise there is a source to the gravitational potentials missing which leads to $\Phi$ dropping off right from the moment we start integrating. Note that $\Psi$ is not a dynamical variable in the code and is only used here to set the rest of the variables. Since the equation system is linear we are free to choose the normalization of $\Psi$ as we want when we solve it (the normalization can be done in the end). The particular normalization we use here is such that when we in the next milestone are to compute power-spectra then $\Psi_{\rm true}^2 = \Psi_{\rm ours}^2 \mathcal{P}_\mathcal{R}$ where $\mathcal{P}_\mathcal{R}$ is the usual curvature perturbation power-spectrum, the perturbations set up by inflation, $\mathcal{P}_\mathcal{R}(k) = A_s(k/k_{\rm pivot})^{n_s-1}$ with $A_s,n_s,k_{\rm pivot}$ (primordial amplitude, spectral index and the pivot scale) are the same parameters as is standard in the literature (and used in codes like CAMB and CLASS).
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Implementation">What you have to do</h1>
</header>
<hr/>

<p>
Implement a class/module (<a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Perturbations.h" style="display: inline">Perturbations.h</a> if you use the C++ template) that takes in a BackgroundCosmology and RecombinationHistory object - the ones you created in the previous two milestones - and use this to evolve the perturbations of the Universe.
</p>

<p>
"All" you have to do is to set up the initial conditions, make the function that sets the right hand side of the coupled ODE system and then solve it and store the solution. However one thing that complicates it is that when integrating the perturbations you can't just integrate the full system directly - it is unstable due to the tight coupling between photons and baryons in the very early Universe. You therefore have to start off solving the tight coupling system: here we only have to include two photon multipoles $\Theta_0$ and $\Theta_1$ (and no polarization multipoles). Once tight coupling ends you have to switch to the full system. When doing this you will have to set the initial conditions from the tight coupling solution + you have to give a value to the multipoles we have in the full system, but don't include in the tight-coupling regime (the value of these are given by the same relations as we have in the initial conditions, e.g. $\Theta_2$ is given by the value of $\Theta_1$). This means you will need to make two functions to set initial conditions to your ODE vector - one at the start and one after tight coupling end - and you will have to implement two functions that sets the right hand side of the ODE system - one for tight coupling and one for the full system. Once you have this you will have to make a vector of $k$-values for which we will solve the system and integrate the perturbations from the start till today for all these $k$-values. You have to extract and store the results of the ODE and spline $f(x,k)$ for all of the quantities ($\delta_b, v_b, \Phi,\Theta_0$ etc.) that are required in the line-of-sight integrals.
</p>

<p>
The vector of the perturbations that we integrate will have between $10$ and $30$ or so elements depending on how many multipoles we include (and this vector will be different in the two regimes). This means it's very important to keep track over which index in the vector corresponds to which quantity. For example if we don't have polarization or neutrinos then one possible way to do this is to place (for the full system): $\delta_{\rm CDM}$ is $[0]$, $v_{\rm CDM}$ is $[1]$, $\delta_b$ is $[2]$, $v_b$ is $[3]$, $\Phi$, is $[4]$ and $\Theta_\ell$ is $[5+\ell]$ for $\ell = 0,1,\ldots,\ell_{\rm max}$ for a total of $6+\ell_{\rm max}$ components. And in the tight coupling regime we just have $7$. You can choose to do this "by hand", however it's easy to make a mistake. A much better way, less prone to making index mistakes (plus it would make it much easier to add new components if you needed to do that), is to precompute indices for the different components (in both regimes) and have variables that tells us what is the index of each component. Thus to access $\Phi$ we write something like $y[$index_Phi$]$. In the code template I have added such a system with examples for how to use it, but do what you think is best (and understand!).
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Testing">Testing your code</h1>
</header>
<hr/>

<p>
The most useful thing for you is probably going to be comparing to plots shown below, but we can also do some more quantitative checks by comparing to analytical solutions. We don't have exact analytical solutions to the full equation set - it's way too complicated for that - however we can derive some analytical approximation for some of the quantities in certain regimes that we can use to check that we are computing things correctly. Here are just some simple examples:
</p>

<p>
We can check that the temperature multipoles are integrated correctly by comparing it with the analytical approximation we derived in the lectures. In its very simplest form we have (before recombination) $\Theta_0 + \Psi \propto \cos(k\eta/\sqrt{3})$. This is not perfect, but you should find similar looking oscillations. A full analytical approximation is derived in <a href="https://arxiv.org/abs/astro-ph/9510117" style="display: inline">Hu &amp; Sugiyama (1995)</a> which is good to $\sim 10-20\%$.
</p>

<p>
We can check that the gravitational potential is solved correctly by comparing this to analytical expectations (see Dodelson or Baumann for expressions). For example one simple and concrete test: if we make a run with just matter and radiation then on super-horizon scales (e.g. $k \lesssim 0.001/$Mpc) the gravitational potential in the radiation dominated regime is related to the gravitational potential in the matter dominated regime via $\Phi_{\rm matter-era} = \frac{9}{10}\Phi_{\rm radiation-era}$. We also have $\Phi \approx \Phi_{\rm ini} \frac{\sin(y) -y \cos(y)}{y^3/3}$ with $y = k\eta/\sqrt{3}$ for small scale modes that enter the horizon in the radiation era ($k\gtrsim 0.1/Mpc$) and we expect $\Phi \approx $ constant in the matter era.
</p>

<p>
We can check that the dark matter perturbations are integrated correctly by comparing to analytical approximations (the Meszaros equation, see Dodelson or Baumann for equations). For example on subhorizon scales $ck\gg \mathcal{H}$ we should have $\delta \propto a = e^x$ in the matter era and $\delta\propto \log(a)$ (so basically frozen) in the radiation era. Another useful analytical approximation is that the growth rate of matter perturbations satisfy $f \equiv \frac{1}{\delta}\frac{d\delta}{dx} \approx \Omega_M(x)^{0.55}$ in the matter era.
</p>

<p align="center">
<img src="images/delta.png" width="30%"><img src="images/v.png" width="30%"><br>
<img src="images/theta0.png" width="30%"><img src="images/theta1.png" width="30%"><br>
<img src="images/phi.png" width="30%"><br>
<ul></ul>
Figure 1: Here are some plots to compare your results to. We show the evolution of the perturbation for a toy-cosmology with parameters $\Omega_{b 0} = 0.05$, $\Omega_{\rm CDM 0} = 0.45$, $\Omega_{\Lambda 0} = 0.5$, $\Omega_{\nu 0} = 0$, $Y_p = 0$ and $h=0.7$. Polarization and neutrinos are not included. You can also run my code online <a href="calc_perturbations.php" style="display: inline">here</a> to get results to compare to (NB: cannot guarantee there are no bugs in that code). For the baryon overdensity and velocity we plot the absolute value above (as it can be negative).
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Appendix">Appendix</h1>
</header>
<hr/>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="TightCouplingTime">Appendix: Tight coupling time</h3>
</header>
<hr/>

<p>
Tight coupling should be used when all the following conditions holds: 1)  $\left|\frac{d\tau}{dx}\right| &gt; 10$, 2) $\left|\frac{d\tau}{dx}\right| &gt; 10\cdot \frac{ck}{\mathcal{H}}$ and 3) we are not past the onset of recombination which we here just take to be $x=-8.3$ ($z=4000$).

You should make a routine that, for a given $k$, starts at the initial time and then searches for when tight coupling ends. This would be the time when $\left|\frac{d\tau}{dx}\right| = 10 \cdot \text{max}(1, \frac{ck}{\mathcal{H}})$ and if the time you find has $x &gt; -8.3$ then set the end time of tight coupling to be $-8.3$. Note that it will only be for the very smallest-scale modes ($k \gtrsim 0.3 /$ Mpc or so) that you will find that tight coupling ends earlier than this so if we use $k_{\rm max} \lesssim 0.3/$Mpc for the perturbations then this function will always return the minimal time $x=-8.3$.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="TightCouplingEq">Appendix: Tight coupling equations</h3>
</header>
<hr/>

<p>
The aim here is to derive an (numerically stable) equation for $[3\Theta_1 + v_b]$ in the tight coupling regime. The equations for $\Theta_1$ and $v_b$ are given by
$$3\Theta^\prime_1 =  \frac{ck}{\mathcal{H}}\left( \Theta_0 - 2\Theta_2 + \Psi \right) + \tau^\prime\left[3\Theta_1 + v_b\right], \\
v_b^\prime = -v_b - \frac{ck}{\mathcal{H}}\Psi + \tau^\prime R[3\Theta_1 + v_b]$$
Summing these gives us
$$[3\Theta_1 + v_b]^\prime = \frac{ck}{\mathcal{H}}( \Theta_0 - 2\Theta_2) + \tau^\prime(1+R)\left[3\Theta_1 + v_b\right] - v_b\tag{A}$$
Taking the derivative of this expression, using $R^\prime = - R$, gives us
$$[3\Theta_1 + v_b]^{\prime\prime} = -\frac{ck}{\mathcal{H}}\frac{\mathcal{H}^\prime}{\mathcal{H}}( \Theta_0 - 2\Theta_2) + \frac{ck}{\mathcal{H}}( \Theta_0 - 2\Theta_2)^\prime + (\tau^{\prime\prime}(1+R) - R\tau^\prime)\left[3\Theta_1 + v_b\right] + (\tau^\prime(1+R) - 1)\left[3\Theta_1 + v_b\right]^\prime + 3\Theta_1^\prime$$
where we have used $-v_b^\prime  = -[3\Theta_1 + v_b]^\prime + 3\Theta_1^\prime$ to get rid of the $-v_b^\prime$ term. Substituting in the equation for $\Theta_1^\prime$ in this last term we arrive at
$$[3\Theta_1 + v_b]^{\prime\prime} = (\tau^{\prime\prime}(1+R) + (1-R)\tau^\prime)\left[3\Theta_1 + v_b\right] + (\tau^\prime(1+R) - 1)\left[3\Theta_1 + v_b\right]^\prime + \frac{ck}{\mathcal{H}}\left( \Theta_0 - 2\Theta_2 + \Psi + \Theta_0' - 2\Theta_2' - \frac{\mathcal{H}^\prime}{\mathcal{H}}(\Theta_0 - 2\Theta_2)\right)$$
Now comes the approximation. Note that the first derivative $[3\Theta_1 + v_b]^\prime$ appears in the equation above multiplied by the large factor $\tau^\prime(1+R)$, while the second derivative only has a coefficient $1$. We therefore only need a rough estimate of $[3\Theta_1 + v_b]^{\prime\prime}$: an error of order $[3\Theta_1 + v_b]^\prime$ in it only changes the result for $[3\Theta_1 + v_b]^\prime$ by a relative amount of order $1/|\tau^\prime(1+R)|$. A convenient choice (the one used by Callin) is to take $\frac{d^2}{d\eta^2}(3\Theta_1 + v_b) \approx 0$, or in terms of $x$
$$[3\Theta_1 + v_b]^{\prime\prime} \approx -\frac{\mathcal{H}^\prime}{\mathcal{H}}[3\Theta_1 + v_b]^{\prime}$$
This is not exact. To leading order in $1/\tau^\prime$ equation (A) gives $\tau^\prime(1+R)(3\Theta_1 + v_b) \approx v_b - \frac{ck}{\mathcal{H}}(\Theta_0 - 2\Theta_2)$, and in the radiation era $\frac{ck}{\mathcal{H}}\propto a$, $v_b \propto a$ and $\tau^\prime \propto 1/a$, so $3\Theta_1 + v_b \propto a^2 \propto \eta^2$ (on super-horizon scales the leading terms cancel and the power is even higher). For $3\Theta_1 + v_b\propto a^n$ we have $[3\Theta_1 + v_b]^{\prime\prime} = n[3\Theta_1 + v_b]^\prime$ while the approximation above gives $[3\Theta_1 + v_b]^\prime$ (as $\mathcal{H}^\prime/\mathcal{H} = -1$ in the radiation era). By the argument above the resulting relative error in $q$ is of order $(n-1)/|\tau^\prime(1+R)|$, which is $\lesssim 10^{-3}$ for modes where tight coupling ends at $x = -8.3$ (where $|\tau^\prime|\sim 500-700$) and below $\mathcal{H}/(10ck)$ for the smallest scales. Since $q$ is itself a small term (of order $1/\tau^\prime$ compared to the other terms in the equations for $\Theta_1^\prime$ and $v_b^\prime$) this is more than accurate enough.
Using this approximation in the expression above and solving for $q\equiv \left[3\Theta_1 + v_b\right]^\prime \to \Theta_1' = \frac{q-v_b'}{3}$ we arrive at
$$q = \frac{-(\tau^{\prime\prime}(1+R) + (1-R)\tau^\prime)\left[3\Theta_1 + v_b\right] - \frac{ck}{\mathcal{H}}\left(\Psi + \Theta_0' - 2\Theta_2' + (1- \frac{\mathcal{H}^\prime}{\mathcal{H}})(\Theta_0 - 2\Theta_2)\right)}{\tau^\prime(1+R) + \frac{\mathcal{H}^\prime}{\mathcal{H}} - 1}$$
Further we can show that $\Theta_2^\prime \sim 3\Theta_2 \ll \Theta_0$ so this term can be ignored. Finally using (A) to solve for $\tau^\prime\left[3\Theta_1 + v_b\right]$ we get
$$\tau^\prime\left[3\Theta_1 + v_b\right] = \frac{q - \frac{ck}{\mathcal{H}}( \Theta_0 - 2\Theta_2) + v_b}{1+R}$$
which can be substituted into the equation for $v_b^\prime$ to give us
$$v_b^\prime = \frac{1}{1+R} \left[-v_b - \frac{ck}{\mathcal{H}}\Psi + R(q + \frac{ck}{\mathcal{H}}(-\Theta_0 + 2\Theta_2) - \frac{ck}{\mathcal{H}}\Psi)\right]$$
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Openmp">Appendix: Parallelizing the integration</h3>
</header>
<hr/>

<p>
The integration is the thing that will take most of the time. If the integration is slow and you want to make it go faster here is one very 'easy' way to speed it up by parallelizing it. Most computers these days have more than one core that can do work so we can take advantage of that. The loop over $k$ where we integrate can be done in parallel and adding this to the code is fairly easy: add the compiler flag -fopenmp and before the loop add a OpenMP tag telling the compiler to do it parallel:
</p>

<div style="text-align: center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">
#pragma omp parallel for schedule(dynamic, 1)
for(int i = 0; i &lt; n_k_values; i++){
  //... do some work
  //... do some work
  //... do some work
}</pre>

  </div>
</div>

<p>
That's it. But... you will have to be very careful with what you do inside that loop or things can go very wrong. You have to make sure that the multiple threads you start don't write to the same place in memory - if that happens things will go wrong. If you want to try this now is the time to go and read an introduction to OpenMP so that you understand what is going on. And for debugging (does not work on a Mac) you can add the compiler flag -fsanitize=thread and it will check for errors. In any case: if you want to try this then only do this when you have made it work. That way you have something to compare to and you won't waste time you don't have.
</p>

<script id="script">
  var url = 'pdfs/ast5220_milestone_3.pdf';
  var pdfjsLib = window['pdfjs-dist/build/pdf'];
  pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
  var pdfDoc = null,
      pageNum = 1,
      pageRendering = false,
      pageNumPending = null,
      canvas = document.getElementById('the-canvas'),
      ctx = canvas.getContext('2d');
  var global_scale = 0.9;
  
  function renderPage(num) {
    pageRendering = true;
    pdfDoc.getPage(num).then(function(page) {

      var container = document.getElementById('the-container');
      var viewport = page.getViewport({scale: 1.0});
      var scale = global_scale * container.clientWidth / viewport.width;

      viewport = page.getViewport({scale: scale});
      canvas.height = viewport.height;
      canvas.width = viewport.width;
  
      var renderContext = {
        canvasContext: ctx,
        viewport: viewport
      };
      var renderTask = page.render(renderContext);
  
      renderTask.promise.then(function() {
        pageRendering = false;
        if (pageNumPending !== null) {
          renderPage(pageNumPending);
          pageNumPending = null;
        }
      });
    });
    document.getElementById('page_num').textContent = num;
  }
  
  function queueRenderPage(num) {
    if (pageRendering) {
      pageNumPending = num;
    } else {
      renderPage(num);
    }
  }
  
  function onZoomInPage() {
    global_scale *= 1.5;
    queueRenderPage(pageNum);
  }
  document.getElementById('zoomin').addEventListener('click', onZoomInPage);
  function onZoomOutPage() {
    global_scale /= 1.5;
    queueRenderPage(pageNum);
  }
  document.getElementById('zoomout').addEventListener('click', onZoomOutPage);
  
  function onStartPage() {
    pageNum = 1;
    queueRenderPage(pageNum);
  }
  document.getElementById('start').addEventListener('click', onStartPage);
 
  function onPrevPage() {
    if (pageNum <= 1) {
      return;
    }
    pageNum--;
    queueRenderPage(pageNum);
  }
  document.getElementById('prev').addEventListener('click', onPrevPage);
  
  function onNextPage() {
    if (pageNum >= pdfDoc.numPages) {
      return;
    }
    pageNum++;
    queueRenderPage(pageNum);
  }
  document.getElementById('next').addEventListener('click', onNextPage);
  
  function onLastPage() {
    pageNum = pdfDoc.numPages;
    queueRenderPage(pageNum);
  }
  document.getElementById('last').addEventListener('click', onLastPage);
  
  pdfjsLib.getDocument(url).promise.then(function(pdfDoc_) {
    pdfDoc = pdfDoc_;
    document.getElementById('page_count').textContent = pdfDoc.numPages;
    renderPage(pageNum);
  });
</script>

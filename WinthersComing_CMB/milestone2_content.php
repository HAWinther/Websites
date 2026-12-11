<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#Overview">1. Overview: Milestone II</a><br>
<a href="#Theory">2. Theoretical background</a><br>
<a href="#Implementation">3. What you have to do</a><br>
<a href="#Derived" class="toc-sub">3.1 Derived numbers and sensitivity study</a><br>
<a href="#FitsH0" class="toc-sub">3.2 Measuring H<sub>0</sub> with the sound horizon</a><br>
<a href="#Variants" class="toc-sub">3.3 Your recombination variant</a><br>
<a href="#Questions" class="toc-sub">3.4 Interpretation questions</a><br>
<a href="#Testing">4. Testing your code</a><br>
<a href="#Appendix">5. Appendix</a><br>
<a href="#SahaHelium" class="toc-sub">5.1 Saha equation with helium</a><br>
<a href="#Reionization" class="toc-sub">5.2 Reionization</a><br>
<a href="#DimAnal" class="toc-sub">5.3 Dimensional analysis</a><br>
<a href="#More" class="toc-sub">5.4 More things one can compute...</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Overview: Milestone II</h1>
</header>
<hr/>

<p>
The topic of the second milestone is the
recombination history of the universe: how did the baryons go from
being ionized (consisting only of free electron and protons) to being
neutral (consisting of neutral hydrogen atoms)? The final goal of this
part is to compute the optical depth as a function of $x$, the
logarithm of the scale factor, $a$, and its derivatives, and the
visibility function, $g$, and its derivatives.
</p>

<p style="border: 5px solid #FF0000;">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report. As in Milestone I, fewer points go to the plots that show the code works and more go to using it: the numbers that come out of recombination, how they depend on the parameters, and a measurement of $H_0$ with the fitting code you wrote in Milestone I. Every figure needs a caption or paragraph saying what it shows and why, and every number from a fit needs an uncertainty.
<ul style="border: 5px solid #FF0000;">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement the Saha equation, the RHS of the Peebles equation and solve the ODE to get $X_e$. Solve the ODEs for $\tau$, $\tau_b$ and the sound horizon $s$, and compute the visibility function $\tilde{g}$.</li>
  <li><b>Plots (20p).</b> $X_e(x)$ from the Peebles equation compared with the Saha equation; $\tau(x)$, $-\tau^{\prime}(x)$ and $\tau^{\prime\prime}(x)$; $\tilde{g}(x)$, $\tilde{g}^{\prime}(x)$ and $\tilde{g}^{\prime\prime}(x)$ (scaled so that they fit into the same plot).</li>
  <li><b>Derived numbers (5p).</b> A table (see <a href="#Derived" style="display: inline">below</a>) with $z_*$, $z_d$, the redshift where $X_e = 0.5$ (and where Saha alone gives $X_e = 0.5$), $X_e$ today, the width of the last scattering surface, $r_s = s(z_*)$, $r_d = s(z_d)$ and $\theta_* = r_s/D_M(z_*)$, all for the fiducial cosmology with reionization turned off, and compared with the reference values.</li>
  <li><b>Sensitivity study (10p).</b> How $z_*$, $z_d$, $r_s$, $r_d$, $\theta_*$ and $X_e$ today change when you change $\omega_b$, $\omega_c$, $N_{\rm eff}$ and $Y_p$ one at a time, with an explanation of the sign and size of each change.</li>
  <li><b>Measuring $H_0$ (12p).</b> Use the sound horizon from your code to calibrate the BAO data from Milestone I and fit for $H_0$ (BAO + a BBN prior on $\omega_b$), then add the CMB acoustic scale $\theta_*$ and the supernovae. Compare the result with the local value from SH0ES and quote the tension in $\sigma$ (see <a href="#FitsH0" style="display: inline">Measuring $H_0$</a>).</li>
  <li><b>Your recombination variant (8p).</b> Implement the variant you are assigned (see <a href="#Variants" style="display: inline">the variant table</a>), show what it does to $X_e$ and $\tilde{g}$, give its row in the sensitivity table, and redo the $H_0$ fit with the variant parameter free: how far does $H_0$ move, and at what cost in $\chi^2$?</li>
  <li>In the discussion, answer two of the <a href="#Questions" style="display: inline">interpretation questions</a>.</li>
</ul>
</p>

<p>
A short introduction to the milestone can be found in <a href="pdfs/ast5220_milestone_2_2027.pdf" style="display: inline">this PDF</a> and shown below.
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
The problem of this part of the project is to compute the optical
depth, $\tau(x)$, and the so-called visibility function, $g(x)$, which
is needed for integrating the Boltzmann-Einstein equations later on,
and computing the CMB power spectrum. Physical descriptions and
derivations will not be given here, but can be found in the lecture notes above, in <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">Callin (2006)</a>, Baumann or Dodelson. Here only the required definitions will be
presented.
</p>

<p>
Light that travels through a medium can be absorbed by the medium. If we have a source emiting an intensity $I_0$ then an observer a distance $x$ away from the source will observe an intensity $I(x) = I_0  e^{-\tau(x)}$. The quantity $\tau$ is called the optical depth. If $\tau \ll 1$ then the medium does nothing (we say it's optically thin) and if $\tau \gg 1$ then we will see nothing (the medium is optically thick). The transition between these two regimes is when $\tau \sim 1$. In cosmology the main 'absorption' is Thomson scattering of photons off free electrons. The optical depth is defined as 
$$\tau(\eta) = \int_{\eta}^{\eta_0} n_e \sigma_T a d\eta'$$
and quantifies the probability for scattering a photon between some
previous time and today (the number of scatterings of photons by electrons per unit time is $cn_e\sigma_T$). The components involved in this expression are: $n_e=n_e(\eta)$; the electron density (ie., the number of free electrons per cubic meter) at time $\eta$, $\sigma_T = \frac{8\pi}{3}\frac{\alpha^2\hbar^2}{m_e^2c^2}$; the Thomson cross-section (Constants.sigma_T) and the scale factor $a$. The transition between the Universe being optically thick and optically thin happens around recombination when most of the free electrons are captured by free protons to form neutral hydrogen.
</p>

<p>
The expression for $\tau$ may also be written on an differential form,
such that
$$\boxed{\tau' = \frac{d\tau}{dx} = -\frac{c n_e \sigma_T }{H}.}$$
This implies that we can use existing routines for solving
differential equations to compute $\tau$, if we can only somehow
compute $n_e$ at any time. And that's the difficult part.
</p>

<p>
Instead of actually computing $n_e$, we rather focus on the fractional
electron density, $X_e \equiv n_e / n_H$, where $n_H$ is the proton
density. If we will assume that all baryons are protons (ie., no
helium or heavier elements), then 
$$n_H = n_b \approx \frac{\rho_b}{m_H} = \frac{\Omega_{b0} \rho_{c0}}{m_H a^3}$$
where $\rho_{c0} \equiv \frac{3H_0^2}{8\pi G}$ is the critical density of
the universe today. If we do include Helium then only a (mass) fraction $1-Y_p$ of the baryons are hydrogen so
$$n_H = (1-Y_p)n_b = (1-Y_p) \frac{\Omega_{b0} \rho_{c0}}{m_H a^3}$$
where $m_H$ is the hydrogen mass and $Y_p$ is the Helium fraction and is a new cosmological parameter (BBN gives us $Y_p \approx 0.24$ and observational constraints are consistent with this -  our fiducial value in this project is $Y_p = 0.245$). If you are a master student then you can take $Y_p = 0$ and ignore Helium altogether in this project. If you are a PhD student you must include this. Note that this is the first time we actually use
cosmological parameters for computing observables -- from now on, we
will at least be sensitive to $\Omega_{b 0}$, $H_0$ and $Y_p$.
</p>

<p>
Now, we have two different equations available for $X_e$ as a function
of temperature and density, namely the so-called Saha and Peebles'
equations. If we ignore Helium then the first one of these reads
$$\boxed{\frac{X_e^2}{1-X_e} = \frac{1}{n_b} \left(\frac{m_e
T_b}{2\pi}\right)^{3/2} e^{-\epsilon_0/T_b},}$$
<!--
$$\frac{X_e^2}{(1 - X_e)} = \frac{1}{n_b}\left(\frac{k_bT m_e}{2\pi c^2\hbar^2}\right)^{3/2} e^{-\frac{\epsilon_0}{k_bT}}$$
-->
where $T_b$ is the baryon temperature of the universe, and $\epsilon_0 =
13.6$ eV is the ionization energy of hydrogen (ie., the energy a
photon needs in order to rip an electron away from a proton). In
principle, one would have to solve separately for both $T_b$ and the
photon temperature, $T_\gamma$, but in practice it is an excellent
approximation to set these equal (see the appendix for how the baryon temperature evolves). We can therefore assume that $T_b =
T_\gamma = T_{\rm CMB 0} / a$. With the above information, Saha's equation reduces to a standard
second-order equation in $X_e$, and can be solved directly using the
normal formula, $y = (-b \pm \sqrt{b^2 - 4ac})/2a$. If we include helium ($Y_p \not = 0$) then it becomes a bit more complicated, see the appendix for more details.
</p>

<p>
Saha's equation is an excellent approximation when $X_e \approx
1$. When $X_e$ is noticeably smaller than one, better approximations
are required, and one such approximation is the Peebles' equation,
$$\boxed{\frac{dX_e}{dx} = \frac{C_r(T_b)}{H} \left[\beta(T_b)(1-X_e) - n_H
\alpha^{(2)}(T_b)X_e^2\right],}$$
where
$$
\boxed{
\begin{align}
C_r(T_b) &= \frac{\Lambda_{2s\rightarrow1s} + \Lambda_{\alpha}}{\Lambda_{2s\rightarrow1s} + \Lambda_{\alpha} + \beta^{(2)}(T_b)}, \,\,{\rm (dimensionless)},\\
H &,  \,\,{\rm (dimension~1/s)}\\
\Lambda_{2s\rightarrow1s} &= 8.227 \textrm{s}^{-1}, \,\,{\rm (dimension~1/s)}\\
\Lambda_{\alpha} &= H\frac{(3\epsilon_0)^3}{(8\pi)^2 n_{1s}}, \,\,{\rm (dimension~1/s)}\\
n_{1s} &= (1-X_e)n_H, \,\,{\rm (dimension~1/m^3)}\\
n_H &= (1-Y_p)\frac{3H_0^2\Omega_{b0}}{8\pi G m_H a^3}, \,\,{\rm (dimension~1/m^3)}\\
\beta^{(2)}(T_b) &= \beta(T_b) e^{3\epsilon_0/4T_b}, \,\,{\rm (dimension~1/s)}\\
\beta(T_b) &= \alpha^{(2)}(T_b) \left(\frac{m_eT_b}{2\pi}\right)^{3/2} e^{-\epsilon_0/T_b}, \,\,{\rm (dimension~1/s)} \\
\alpha^{(2)}(T_b) &= \frac{64\pi}{\sqrt{27\pi}}\frac{\alpha^2}{m_e^2}\sqrt{\frac{\epsilon_0}{T_b}}\phi_2(T_b), \,\,{\rm (dimension~m^3/s)}\\
\phi_2(T_b) &= 0.448\ln(\epsilon_0/T_b), \,\,{\rm (dimensionless)}.
\end{align}
}
$$
where $\alpha \simeq \frac{1}{137.0359992}$ in the expression for $\alpha^{(2)}$ is the <a href="https://en.wikipedia.org/wiki/Fine-structure_constant" style="display: inline">fine-structure constant</a> (it can also be expressed by the Thomson cross-section $\sigma_T = \frac{8\pi}{3}\frac{\alpha^2}{m_e^2}\,\,({\rm dimension~m^2})$ that is available in the constants we provide). This looks a bit scary, but it's not too bad, really. First of all,
the various constants are simply physical constants describing simple
atomic physics; Peebles' equation takes into account the transition
rates between the ground-state ($1s$) and the first excited state
($2s$) of the hydrogen atom. For even higher-accurate work, many more
states should be included, and also other atoms, most notably the
helium atom. But here we will be satisfied with the Peebles'
equation. Second, the Peebles' equation is simply yet another (non-linear)
first-order differential equation -- which by now is something we know
how to solve. The fact that the right-hand side is slightly more
complicated than previous examples doesn't really make things that
much harder.
</p>

<p>
Next, we must decide when to switch from Saha's equation to Peebles'
equation. For simplicity, we simply say that when $X_e \gt 0.99$, we use
Saha; when $X_e \lt 0.99$, we use Peebles. 
</p>

<p>
When we have computed $n_e$, the next step is to
spline it, such that you can evaluate it at arbitrary values of
$x$. One thing: Because $n_e$ varies over many, many orders of
magnitude, it is useful to spline $\log n_e$ rather than $n_e$ itself;
this function varies much more slowly with $x$, and is therefore
easier to interpolate. But do remember to exponentiate the resulting
splined function value, after interpolating to the desired $x$.
</p>

<p>
We are now ready to compute the optical depth, by solving the ODE for $\tau$ mentioned above. For initial conditions, remember that the optical depth at our place in the universe today is precisely zero.
</p>

<p>
The final item to compute is the so-called visibility function,
$$
\boxed{
\tilde{g}(x) = -\tau' e^{-\tau}
}
$$
which has the property that $\int_{-\infty}^{0} \tilde{g}(x)dx = 1$.
This function is therefore a true probability distribution, and
describes the probability density for a given photon to last time having scattered at
time $x$. As you will see, this function is sharply peaked around
$x=-7$, corresponding to redshifts of $z\sim 1100$. The fact that this
is so sharply peaked is the reason why we often refer to the
recombination period as the <i>surface of last scattering</i>: This
process happened during a very thin shell around us, at a redshift of
$z \sim 1100$. The first- and second-order derivatives of $\tilde{g}$ will be
also required, and so these must also be properly splined, just as
$\tau$ was.
</p>

<p>
The final thing you have to compute is the so-called <i>sound-horizon at decoupling</i> - the total distance a sound-wave in the photon-baryon plasma can propagate from the Big Bang and until photons decouple. This quantity is not so relevant to theory we have gone through so far, but we will see later in this course that this length scale is imprinted in the CMB and the distribution of dark matter and galaxies in our Universe so it's important to know how big it is. The sound-speed of the coupled photon-baryon plasma is slightly lower than the sound-speed of photons ($c/\sqrt{3}$) and given by $c_s = c \sqrt{\frac{R}{3(1+R)}}$ where $R = \frac{4\Omega_{\gamma 0}}{3\Omega_{b 0} a}$ so the sound-horizon is
$$\boxed{s(x) = \int_0^{t} \frac{c_s dt}{a} = \int_{-\infty}^{x} \frac{c_s dx}{\mathcal{H}} \to \frac{ds(x)}{dx} = \frac{c_s}{\mathcal{H}}\,\,\,\text{with}\,\,\,s(x_{\rm ini}) = \frac{c_s(x_{\rm ini})}{\mathcal{H}(x_{\rm ini})} }$$
This should be computed and splined (it will be useful to have in the next milestone) and evaluating it at $x = x_{\rm decoupling}$ gives us the sound-horizon at decoupling $r_s \equiv s(x_{\rm decoupling})$.
We define the time of photon decoupling (last scattering), $x_*$ or $z_*$, by $\tau = 1$, and the sound horizon there is the scale we will see in the CMB, $r_s \equiv s(x_*)$.
</p>

<p>
The baryons feel the photons for a bit longer than the photons feel the baryons, since there are about $10^9$ photons per baryon. The corresponding <i>baryon optical depth</i> is
$$\frac{d\tau_b}{dx} = R\frac{d\tau}{dx},\qquad R = \frac{4\Omega_{\gamma 0}}{3\Omega_{b 0} a},$$
and the <i>drag epoch</i>, $x_d$ or $z_d$, is when $\tau_b = 1$. The sound horizon at the drag epoch, $r_d \equiv s(x_d)$, is the scale imprinted in the distribution of galaxies: this is the $r_d$ in the BAO data you fitted in Milestone I. Finally the angle the sound horizon subtends on the sky today is
$$\theta_* = \frac{r_s}{D_M(z_*)}$$
where $D_M$ is the transverse comoving distance from Milestone I (equal to $\chi$ for a flat universe). Planck measures this angle to $0.03\%$; it sets the positions of the CMB peaks.
</p>

<p>
<b>Important: define $z_*$ and $z_d$ without reionization.</b> If you include reionization (PhD students), the optical depth from the reionized Universe, $\tau_{\rm reion} \approx 0.05$, is added to $\tau$ at all times before $z\sim 8$. If you then look for $\tau = 1$ you find $z_* \approx 1085$ instead of $1090$, which shifts $r_s$ and $\theta_*$ by $0.3\%$, ten times Planck's error bar. The standard convention (used by Planck, CAMB and CLASS) is to use only the optical depth from recombination: either solve for a separate $\tau_{\rm noreion}$ (and $\tau_b$) using $X_e$ without the reionization term, or use $\tau(x) - \tau(z = 50) = 1$. Do the same for $\tau_b$ and $z_d$.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Implementation">What you have to do</h1>
</header>
<hr/>

<p>
Implement a class/module (<a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/RecombinationHistory.h" style="display: inline">RecombinationHistory.h</a> if you use the C++ template) that takes in recombination parameters (the helium abundance $Y_p$ - if you are a master student you won't need this so just put it to $0$ or remove it completely from the code) and a BackgroundCosmology object - the one you created in the previous milestone - and use this to solve the recombination history of the Universe.
</p>

<p>
I have added a few of the splines you will create to RecombinationHistory.h See this header for the names. If you need more splines then you can add them there. It's useful to know that <a href="about.php#deriv" style="display: inline">it is possible</a> to compute derivatives directly from a spline.
</p>

<p>
Note that in all the equations in the lectures we are using units where $\hbar = c = k_b = 1$. You have to do dimensional analysis to restore these constants in these equations (or at least check that the dimensions are correct). 
<!--For example in $e^{-\epsilon_0/T_b}$ the expression in the exponential has to be dimensionless ($e^x= 1 + x + x^2 \ldots$ so taking the exponential of something with units gives nonsense as $x$ has different units than $x^2$ and so on). We have that $\epsilon_0 \sim 13.6056$ eV is an energy. To get this in Joules we can use that $1$ eV $ = 1.60217653\cdot 10^{-19}$ J. The only constant that is related to temperature is $k_b$ which has units of Joules per Kelvin. Thus $k_b T_b$ when $T_b$ is given in Kelvin is an energy so the correct expression is $e^{-\epsilon_0 / (k_b T_b)}$ with $\epsilon_0$ expressed in Joules and $T_b$ in Kelvin. -->
All the physical constants you will need are placed in the Constants struct in <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/Utils.h" style="display: inline">Utils.h</a> (for example write <b>Constants.k_b</b> to get the Boltzmann constant). Note that all of these constants are in SI units. See the appendix for more info about this.
</p>

<p>
Start by solving for the electron density $n_e$ ($X_e$) by solving the Saha and Peebles equations. The former is easy: it's just a quadratic equation for $X_e$ so it's easy to solve (but be careful: the analytical solution at early times will be on the form "huge" - "huge" which should give approximately $1$ so you might need to use the approximation $\sqrt{1+x} \approx 1 + \frac{x}{2}$ when $|x|\ll 1$). The Saha equation is only valid as long as $X_e \approx 1$ so you will have to switch to the Peebles equation when $X_e \lt 0.99$. Spline the result for $X_e$ and $n_e$ as this will be needed when computing $\tau$.
</p>

<p>
Once you have computed $n_e$ you can integrate the ODE for $\tau$ (again remember units). Remember to fix the integration constant by ensuring $\tau(x=0) = 0$. You can solve it with any initial condition and subtract from $\tau$ the value you get at $x=0$. This however likely leads to truncation errors close to $x=0$ (manifesting as noise). A better solution is to solve it from $x=0$ and going back in time. The easiest way to do this with a standard ODE solver is to change variable to $u = -x$, so that $d\tau/du = -d\tau/dx$ and you integrate forward in $u$ from $u=0$ (today) with $\tau = 0$. Solve for $\tau_b$ in the same way and at the same time. From $\tau$ compute the visibility function $\tilde{g}$. Spline all of these functions. Then find $x_*$ and $x_d$ (e.g. by bisection on the splines), solve the ODE for $s(x)$, and compute $r_s$, $r_d$ and $\theta_*$.
</p>

<p>
<b>Grids.</b> The visibility function has a width of only $\Delta x\approx 0.2$, and its second derivative is needed in Milestone IV. Use a non-uniform $x$-grid with many points (several hundred) in $-8 \lt x \lt -6$ and fewer elsewhere, or a uniform grid with enough points that $\tilde{g}''$ is smooth.
</p>

<p>
<b>No fudge factor.</b> Recfast multiplies the recombination rate $\alpha^{(2)}$ by a "fudge factor" of $1.14$ to mimic physics left out of the simple three-level atom. This was calibrated for a code that includes helium and a few other effects; for our hydrogen-only Peebles equation we find that the result is closer to the full calculation (CAMB) <i>without</i> it. Use no fudge factor (or keep it as a parameter set to $1$; one of the variants studies it).
</p>

<p>One thing to be careful about: at late times $T_b$ becomes small so $\epsilon_0/T_b$ becomes huge and $e^{\epsilon_0/T_b}$ becomes enormous and can overflow (the maximum double is $\sim 10^{300}$). For $e^{-\epsilon_0/T_b}$ this is not an issue as this will underflow to $0$ which is fine, but if you compute it as the equations are given (i.e. first compute $\beta$ and then use this to compute $\beta_2$) then you must be careful to avoid overflow for $\beta_2$. Either write out the full expression for $\beta_2$ and combine the exponentials or check if $\epsilon_0/T_b$ is larger than say $200$ or so and if it is then simply put $\beta_2 = 0$ instead of computing the exponential.
</p>

<p>
If you are a PhD student you will have to include helium and reionization. The only difference for the latter is that you must correct the result for $X_e$ that you get from the Peebles equation before solving for $\tau$. It is important to have enough points in your $x$-arrays used to store $\tau$ and $g$ before splining them as to be able to capture the reionization process ($X_e$ goes from $\sim 0$ up to $\sim 1$ in a very narrow $z$-range).
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Derived">Derived numbers and sensitivity study</h3>
</header>
<hr/>

<p>
<b>Derived numbers.</b> Give a table with the following numbers for the fiducial cosmology, with reionization turned off: $z_*$ ($\tau = 1$) and the redshift where $\tilde{g}$ peaks; $z_d$ ($\tau_b = 1$); the redshift where $X_e = 0.5$ from the Peebles equation and from the Saha equation alone; $X_e$ today; the width of the last scattering surface (the full width at half maximum of $\tilde{g}$, in redshift and in comoving Mpc); $r_s$; $r_d$; and $100\,\theta_*$. Also give the times $t$ (in years) of last scattering and recombination. To check your code, run it also for the Planck 2018 best fit ($h = 0.6736$, $\omega_b \equiv \Omega_{b0}h^2 = 0.02237$, $\omega_c \equiv \Omega_{\rm CDM 0}h^2 = 0.1200$, $T_{\rm CMB 0} = 2.7255$ K, $N_{\rm eff} = 3.046$ massless, no fudge factor, no helium in $X_e$) where our own implementation gives
<table style="margin-left:auto;margin-right:auto;" border="1" cellpadding="5">
<tr><th>Quantity</th><th>Our code</th><th>CAMB / Planck 2018</th></tr>
<tr><td>$z_*$</td><td>1090.0</td><td>1089.9</td></tr>
<tr><td>$z_d$</td><td>1060.1</td><td>1059.9</td></tr>
<tr><td>$r_s$</td><td>144.43 Mpc</td><td>144.43 Mpc</td></tr>
<tr><td>$r_d$</td><td>147.08 Mpc</td><td>147.09 Mpc</td></tr>
<tr><td>$100\,\theta_*$</td><td>1.0395</td><td>1.0396 (CAMB, massless $\nu$); 1.04110 (Planck, with one $0.06$ eV neutrino)</td></tr>
<tr><td>$X_e$ today</td><td>a few $\times 10^{-4}$</td><td></td></tr>
<tr><td>FWHM of $\tilde{g}$</td><td>$\Delta z\approx 200$, about 40 comoving Mpc</td><td></td></tr>
</table>
You should be able to reach this level of agreement (better than $0.1\%$ for $z_*$ and the sound horizons). If you are far off, check the units and the definitions of $z_*$ and $z_d$ above.
</p>

<p>
<b>Sensitivity study.</b> A good way to understand what a calculation depends on is to change one input at a time and see what happens to the outputs. Change $\omega_b$ by $+2\%$, $\omega_c$ by $+2\%$ (keeping $h$ fixed), $N_{\rm eff}$ from $3.046$ to $4.046$ and $Y_p$ from $0.245$ to $0.25$, one at a time, and give the percentage change in $z_*$, $z_d$, $r_s$, $r_d$, $\theta_*$ and $X_e$ today in a table (one row per change). As a check: increasing $\omega_b$ by $2\%$ should decrease $r_d$ by about $0.3\%$. Then explain each row: which changes affect <i>when</i> recombination happens, and which affect <i>how far sound travels</i> before it? You should find that $z_*$ is set almost entirely by atomic physics and the photon temperature, while $r_s$ and $r_d$ are set by the expansion rate and sound speed before recombination. This is the key to the next section: only changes that move $r_d$ can change the $H_0$ we infer from BAO.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="FitsH0">Measuring $H_0$ with the sound horizon</h3>
</header>
<hr/>

<p>
In Milestone I the BAO data only measured the combination $h\,r_d$, because we did not know $r_d$. Now we can compute it. This turns BAO into a measurement of $H_0$ that uses a ruler calibrated by early-Universe physics, completely independent of the local distance ladder (Cepheids and supernovae) behind the SH0ES value $H_0 = 73.0\pm 1.0$ km/s/Mpc. The difference between these two kinds of measurements is the famous "Hubble tension".
</p>

<p>
Use the fitting code (likelihoods and MCMC sampler) from Milestone I and do these fits, all in flat $\Lambda$CDM:
<ol>
  <li><b>BAO + BBN.</b> Free parameters $h$, $\Omega_{M0}$ (or $\omega_c$) and $\omega_b$. For each step in the chain compute $r_d$ with your recombination code and use it in the BAO $\chi^2$ (instead of fitting $h\,r_d$). The sound horizon depends on $\omega_b$, which BAO alone cannot pin down, so add a prior from Big Bang nucleosynthesis (the deuterium abundance): $\omega_b = 0.02218\pm 0.00055$. A prior like this is just one more term in the $\chi^2$: $\chi^2_{\rm BBN} = (\omega_b - 0.02218)^2/0.00055^2$.</li>
  <li><b>+ CMB acoustic scale.</b> Add the Planck measurement $100\,\theta_* = 1.04110\pm 0.00031$ as one more data point, $\chi^2_{\theta} = (100\theta_* - 1.04110)^2/0.00031^2$, with $\theta_*$ computed by your code.</li>
  <li><b>+ Supernovae.</b> Add the Pantheon+ likelihood from Milestone I.</li>
</ol>
For each fit show the posterior of $H_0$ (all in one plot, together with the SH0ES value), and the $\Omega_{M0}$-$H_0$ contours. Give the tension with SH0ES in units of $\sigma$: for two independent Gaussian measurements $a\pm\sigma_a$ and $b\pm\sigma_b$ this is $|a-b|/\sqrt{\sigma_a^2+\sigma_b^2}$.
</p>

<p>
<b>Speed.</b> One run of your recombination code takes of order $10$-$50$ ms in C++, so a chain of $10^4$-$10^5$ steps takes minutes. Make sure you only solve what you need (you don't need $\tilde{g}''$ in the chain, and you can use a coarser grid as long as $r_d$ does not change by more than $\sim 0.01\%$). An elegant alternative is to compute $r_d$ and $r_s$, $z_*$ on a grid in $(\omega_b, \omega_c)$ once, and interpolate (spline) in the chain. Either way, check that the fast version agrees with the full calculation.
</p>

<p>
<b>What you should roughly find.</b> Our implementation gives $H_0 = 68.7\pm 0.6$ km/s/Mpc from BAO + BBN, $68.7\pm 0.5$ when adding $\theta_*$ and $68.4\pm 0.5$ when also adding supernovae. That is about $4\sigma$ below SH0ES.
</p>

<p>
Two things worth discussing in the report: (1) $\theta_*$ on its own constrains roughly the combination $\Omega_{M0}h^3$, so it is the <i>combination</i> with BAO that gives $H_0$; show this with the contours. (2) Our code has massless neutrinos, while the Planck value of $\theta_*$ assumes one neutrino with mass $0.06$ eV, which changes $D_M(z_*)$ by about $0.15\%$. How large is that compared with the error bar on $\theta_*$, and how would it affect your $H_0$?
</p>

<p>
<b>PhD students (reionization):</b> also find the value of $z_{\rm reion}$ that gives the Planck optical depth to reionization, $\tau_{\rm reion} = 0.054\pm 0.007$ (a one-parameter fit, a grid or bisection is enough), and give the fraction of CMB photons that scattered again after reionization.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Variants">Your recombination variant</h3>
</header>
<hr/>

<p>
Each of you (or each pair) gets one change to the recombination physics. Each one is a few lines in your Saha or Peebles functions, or one parameter of the background. Several of them have been proposed as solutions of the Hubble tension. Make the change a parameter of your class (so you can run the standard and the modified case with the same code), plot $X_e$ and $\tilde{g}$ for both, add the row for your parameter to the sensitivity table, and redo the "all data" $H_0$ fit with your parameter free.
</p>

<table style="margin-left:auto;margin-right:auto;" border="1" cellpadding="5">
<tr><th>Variant</th><th>What changes in the code</th><th>Things to find and explain</th></tr>
<tr><td>Varying electron mass $m_e$</td><td>$\epsilon_0 \propto m_e$; $\sigma_T\propto m_e^{-2}$; $\alpha^{(2)}\propto m_e^{-2}$; $\Lambda_{2s\to 1s}\propto m_e$; the $(m_eT)^{3/2}$ in Saha and $\beta$</td><td>$z_*\propto m_e$; $r_d$ shrinks so BAO gives a higher $H_0$. How large a change in $m_e$ would remove the tension, and what else would it break?</td></tr>
<tr><td>Varying fine-structure constant $\alpha$</td><td>$\epsilon_0 \propto \alpha^2$; $\sigma_T\propto\alpha^2$; $\alpha^{(2)}\propto\alpha^2$; $\Lambda_{2s\to 1s}\propto\alpha^8$</td><td>$z_*\propto\alpha^2$. Your bound on $\alpha$ at $z\approx 1100$ compared with laboratory and quasar bounds.</td></tr>
<tr><td>Baryon clumping</td><td>Multiply the recombination term in the Peebles equation by $(1+b)$</td><td>Earlier recombination and much lower $X_e$ today. Why was this proposed for the Hubble tension?</td></tr>
<tr><td>Extra radiation</td><td>$N_{\rm eff}$ (background only)</td><td>$r_s$ and $r_d$ drop by about $3\%$ per extra species while $z_*$ barely moves. How much $N_{\rm eff}$ would the SH0ES value need?</td></tr>
<tr><td>A different CMB temperature</td><td>$T_{\rm CMB 0}$</td><td>Recombination happens at a fixed temperature (about $0.26$ eV), so $z_*\propto 1/T_{\rm CMB 0}$, while $r_d$ hardly changes. Why?</td></tr>
<tr><td>No Lyman-$\alpha$ bottleneck</td><td>Set $C_r = 1$</td><td>How much faster recombination proceeds without the bottlenecks, and what this does to $z_*$ and $X_e$ today.</td></tr>
<tr><td>Fudge factor and accuracy</td><td>Multiply $\alpha^{(2)}$ by $f$ from $1.0$ to $1.2$</td><td>The shift in $\theta_*$ relative to the Planck error bar. How accurate does recombination need to be for Planck?</td></tr>
<tr><td>Dark-matter annihilation</td><td>Extra ionisation from energy injection (<a href="https://arxiv.org/abs/astro-ph/0503486" style="display: inline">Padmanabhan &amp; Finkbeiner 2005</a>) with a parameter $p_{\rm ann}$</td><td>Higher $X_e$ after recombination and a broader visibility function. Why does the CMB bound this?</td></tr>
<tr><td>Varying Newton's constant (from Milestone I)</td><td>$H\to\lambda H$ at fixed $\omega_i$: this enters the Peebles equation (the $1/H$ and $\Lambda_\alpha\propto H$) and $\tau' = -n_e\sigma_Tc/H$. The Saha equation, $n_b$ and the Thomson rate $n_e\sigma_Tc$ do not change</td><td>$r_s$ and $r_d$ scale almost exactly as $1/\lambda$ while $z_*$ hardly moves, so BAO with your $r_d$ gives $H_0\propto\lambda$. Which $\lambda$ removes the Hubble tension? Why do $X_e$ today and $\tau_{\rm reion}$ change, and why is the scaling not exact?</td></tr>
<tr><td>Helium in full (PhD)</td><td>Three Saha equations plus helium in $n_e$ and $\tau$ (see appendix)</td><td>The helium steps in $X_e$; small effect on $z_*$ but important for the damping of the CMB later.</td></tr>
<tr><td>Reionization history (PhD)</td><td>The tanh shape versus another shape with the same $\tau_{\rm reion}$</td><td>The CMB measures mainly $\tau_{\rm reion}$, not the shape of the history.</td></tr>
</table>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Questions">Interpretation questions</h3>
</header>
<hr/>

<p>Answer two of these in your discussion.</p>
<ol>
  <li><b>Why so late?</b> Hydrogen has a binding energy of $13.6$ eV, but recombination happens at $T\approx 0.26$ eV. Rerun the Saha equation with a photon-to-baryon ratio of $1$ instead of about $1.6\cdot 10^9$ and explain the difference.</li>
  <li><b>Why does Saha fail?</b> Plot $C_r(x)$ and explain the Lyman-$\alpha$ and $2s\to 1s$ bottlenecks. Where does $X_e$ from Peebles differ from Saha by $10\%$?</li>
  <li><b>Freeze-out.</b> Compare the recombination rate $n_e\alpha^{(2)}$ with $H$. Estimate $X_e$ today analytically from where their ratio is $1$ and compare with your code.</li>
  <li><b>Thickness of the last scattering surface.</b> The width is $\Delta z\approx 200$, about 40 comoving Mpc, compared with $r_s\approx 144$ Mpc. What does this imply for CMB anisotropies on small scales? (We will come back to this as "damping" in Milestones III and IV.)</li>
  <li><b>Three "recombination redshifts".</b> Explain why $z(X_e = 0.5)$, the peak of $\tilde{g}$ and $\tau = 1$ differ, and why the baryons decouple later than the photons ($z_d \lt z_*$).</li>
  <li><b>Reionization.</b> What fraction of CMB photons scattered again after reionization, and on which angular scales does this affect the CMB?</li>
</ol>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Testing">Testing your code</h1>
</header>
<hr/>

<p>
In this module you will have to work with the root of all evil - physical units. The only nice thing here is that if you get any of the equations wrong then the result will be completely wrong and the code will likely crash (it's hard to do a mistake and get a small error which is good). But make sure you triple-check your equations before implementing them.
</p>

<p>
If you include helium then I suggest you implement it without helium first (so just the one Saha equation) before including helium (the three Saha equations) and keep them as separate methods. This gives you something to compare to and you should check that you get the same result in your helium solver when $Y_p = 0$ as your hydrogen-only solver. For the Peebles equation the inclusion of Helium is just a change to $n_H$.
</p>

<p>
If you include reionization be sure to plot the results for $\tau$ and $g$ (and all the derivatives we need) in the critical regions around $z_{\rm recombination}$ and $z_{\rm reionization}$. Make sure that these curves are nice and smooth here. If they are not then you are likely not including enough points in your arrays to capture the reionization process.
</p>

<p>
To test that the visibility function is correct remember that this is a PDF so if you integrate it over all $x$'s from the past till today then that should give $1$, i.e. $\int_{x_{\rm min}}^0 \tilde{g}(x)\,dx = 1$.
</p>

<p>
Compare your results to the plots below and those in <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">Callin (2006)</a>.
</p>

<p align="center">
<img src="images/fid_m2_Xe.png" width="45%"><img src="images/fid_m2_tau.png" width="45%"><br>
<img src="images/fid_m2_g.png" width="45%"><img src="images/fid_m2_dg.png" width="45%"><br>
<img src="images/fid_m2_ddg.png" width="45%"><br>
<ul></ul>
Figure 1: Plots to compare your results to, all for the fiducial cosmology: $h = 0.674$, $\Omega_{b0} = 0.05$, $\Omega_{\rm CDM 0} = 0.267$, $\Omega_{k0} = 0$, $T_{\rm CMB 0} = 2.7255$ K, $N_{\rm eff} = 3.046$, $Y_p = 0.245$, reionization at $z = 8$ ($\Delta z = 0.5$) with helium reionization at $z = 3.5$, $A_s = 2.1\cdot 10^{-9}$, $n_s = 0.965$ ($k_{\rm pivot} = 0.05$/Mpc). We show the free electron fraction $X_e(x)$ (with the Saha approximation for comparison), the optical depth $\tau$ and its derivatives, and the visibility function $\tilde{g}$ and its first two derivatives around recombination, with the reionization bump in the insets. Without helium $X_e$ ends at $1$ instead of $1+Y_p/(2(1-Y_p))\approx 1.16$ after reionization. This run includes helium, neutrinos and polarization. If you leave some of them out (as is fine for AST5220) your curves will differ slightly, typically by a few percent, and $h = 0.67$ instead of $0.674$ only shifts things by a fraction of a percent.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Appendix">Appendix</h1>
</header>
<hr/>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="SahaHelium">Appendix: Saha equation with helium</h3>
</header>
<hr/>

<p>
Above we introduced the primordial mass fraction of $^4$ Helium, $Y_p$, and noted that this is defined as the ratio between the total mass of helium and the total baryon mass. If we define a baryon as a proton or a neutron with mass $m_b = m_H$ - the mass of a hydrogen atom then since each helium atom has $4$ baryons we have
$$Y_p = \frac{m_{\rm He}n_{\rm He}}{m_bn_b} = \frac{4n_{\rm He}}{n_b}$$
This gives us $\frac{n_H}{n_b} = \frac{n_b - 4n_{\rm He}}{n_b} = 1 - Y_p$ which is the relation we quoted in the main text. We can compute the recombination history of helium in the same way as for hydrogen using the Saha equation. Defining
$$x_{\rm He+} = \frac{n_{\rm He+}}{n_{\rm He}},\,\,\,
x_{\rm He++} = \frac{n_{\rm He++}}{n_{\rm He}},\,\,\,
x_{\rm H+} = \frac{n_{\rm H+}}{n_{\rm H}},\,\,\,$$
we can derive three Saha equations
$$n_e\frac{x_{\rm He+}}{1-x_{\rm He+}-x_{\rm He++}} = 4\left(\frac{m_eT_b}{2\pi}\right)^{3/2}e^{-\chi_0/T_b}$$
$$n_e\frac{x_{\rm He++}}{x_{\rm He+}} = \left(\frac{m_eT_b}{2\pi}\right)^{3/2}e^{-\chi_1/T_b}$$
$$n_e\frac{x_{\rm H+}}{1-x_{\rm H+}} = \left(\frac{m_eT_b}{2\pi}\right)^{3/2}e^{-\epsilon_0/T_b}$$
where $m_e$ is the electron mass, $\chi_0 = 24.5874$eV is the <a href="https://en.wikipedia.org/wiki/Ionization_energies_of_the_elements_(data_page)" style="display: inline">ionization energy</a> of neutral helium and $\chi_1 = 4\epsilon_0 = 54.42279$ eV the ionization energy of $He^+$ (this latter is given by the same expression as for hydrogen, the one that follows from Bohr's model $E\propto q^2e^2$ and the helium core has $q = 2e$ instead of $q=e$ for hydrogen so the energy is therefore $4$ times as large). The free electron number density is $n_e = 2n_{\rm He++} + n_{\rm He+} + n_{\rm H+}$ or
$$\frac{n_e}{n_b} = (2x_{\rm He++} + x_{\rm He+})\frac{Y_p}{4} + x_{\rm H+}(1-Y_p) \equiv f_e \implies X_e = \frac{f_e}{1-Y_p}$$
This is a bit more complicated to solve than for just hydrogen, but not much. One simple algorithm is to do it iteratively. We pick a value for $f_e \sim 1$ which gives us $n_e = f_e n_b$ and allows us to solve algebraically for $x_{\rm He++},x_{\rm He+},x_{\rm H+}$ using the three Saha equations. Then in the end we compute what value for $f_e$ this corresponds to from the definition of $f_e$ above and use this as the starting value for the next iteration. The solution quickly converges in a few steps (use a stopping criterion like for example $|f_e - f_{e,old}| \lt 10^{-10}$).
</p>

<p>
Note that the Peebles equation with helium is just as we quoted it in the main text, but with using $n_H = (1-Y_p)n_b$ (in the equation and in the expression for $n_{1s}$) instead of simply $n_H = n_b$ as we did for hydrogen only.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Reionization">Appendix: Reionization</h3>
</header>
<hr/>

<p>
Around redshift of $z\sim 10$ stars are made in large numbers and high energy radiation from these stars hits hydrogen and helium atoms and kicks loose the electrons. This is a complicated process and we will not get into details about it here. What we are mainly interested in is how this affects the propagation of CMB photons and how that again affects the CMB spectrum. For this purpose we can put up a very simple model that turns out to work very well: what happens is that free electron fraction $X_e$ quickly rises from its Peebles's equation prediction ($X_e \sim 10^{-4}$ at late times) - the one we solved for above - to a value close to $1$. A simple model that described this is (the same as used in CAMB):
$$X_e = X_e^{\rm Peebles} + \frac{1+f_{\rm He}}{2}\left(1+\tanh\frac{y_{\rm reion}-y}{\Delta y_{\rm reion}}\right)$$
where $y = (1+z)^{3/2} = e^{-3x/2}$, $f_{\rm He} = \frac{Y_p}{4(1-Y_p)}$, $y_{\rm reion} = (1+z_{\rm reion})^{3/2}$, $\Delta y_{\rm reion} = \frac{3}{2}\sqrt{1+z_{\rm reion}}\Delta z_{\rm reion}$ (to be complete we should add another parameter telling us what fraction of the atoms gets reionized, but we will assume that this value is $1$). This then has two free parameters: $z_{\rm reion}$ and $\Delta z_{\rm reion}$ that depends on when and how fast this process happens that we don't know a priori but can be fitted to the CMB data (as we will see later on one clear signal of this is a bump in the polarization $E$ mode spectrum at low $\ell$). In addition to this Helium probably gets doubly reionized at late redshifts which we can model by adding a term (again just using CAMB's model)
$$\frac{f_{\rm He}}{2}\left(1 + \tanh \frac{z_{\rm He reion}-z}{\Delta z_{\rm He reion}}\right)$$
to the equation above. The fiducial values we'll use for the free parameters here are (close to) best-fit values from Planck 2018: $z_{\rm reion} = 8$, $\Delta z_{\rm reion} = 0.5$, $z_{\rm He reion} = 3.5$ and $\Delta z_{\rm He reion} = 0.5$.
</p>

<p>
See the plots below for how $X_e$ and $\tau$ are affected by reionization. Notice in particular that we get a plateau in the graph for $\tau$ and the value of $\tau$ here, $\tau(z = z_{\rm reion})$, is what is most commonly used to describe reionization (i.e. instead of talking about when reionization happened, $z_{\rm reion}$, we instead talk about the value of the optical depth at this plateau).
</p>

<p>
If you include reionization its useful (but not required) to compute $\tau$ with and without reionization as $\tau$ as we compute it defined from our perspective ($\tau = 0$ today), but the early Universe don't know about reionization. If we for example want to figure out when the Universe becomes opaque (define this to be $\tau = 1$) then we should use $\tau_{\rm noreion}$ for this. Computing this can be done in the same ODE as that for $\tau$, just add another equation to the system.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="DimAnal">Appendix: Dimensional analysis</h3>
</header>
<hr/>

<p>
In this course we often use natural units for which $c = \hbar = k_b = 1$. When we need to solve our equations numerically we will sometimes need to go back to normal units. Here is how you can do this.
</p>

<p>
Note that $[c] = m / s$, $[\hbar] = Js = kg\cdot m^2/s$ and $[k_b] = J / K$. If you have an equation like
$$\frac{d\tau}{dx} = -\frac{n_e \sigma_T}{H}$$
and you want to introduce the missing constants then since $\tau$ and $x$ is dimensionless the right hand side must be dimensionless. $[\sigma_T] = m^2$, $[n_e] = 1/m^3$ and $[H] = 1/s$ so the right hand side currently has units of $m^{-3} \cdot m^2 \cdot s = s/m$. You can do this mechanically by putting up the equation
$$1 = [\hbar]^N [c]^M [k_b]^P \cdot [n_e \sigma_T /  H] = (kg m^2 s^{-1})^N (m s^{-1})^M (kg m^2 s^{-2} K^{-1})^P \cdot \frac{s}{m}$$
And then solving the linear system that arises when requiring each of the units to match up. In this example
$$0 = 2N + M + 2P-1 \,\,\,(\text{the power of 'm' on the RHS})$$
$$0 = -N - M - 2P+1 \,\,\,(\text{the power of 's' on the RHS})$$
$$0 = N + P \,\,\,(\text{the power of 'kg' on the RHS})$$
$$0 = -P \,\,\,(\text{the power of 'K' on the RHS})$$
The solution is $N=0$, $M=1$ and $P=0$ so the equation with the constants reintroduced is simply $\tau' = -\frac{cn_e\sigma_T}{H}$. This is very tedious, but it will always work if you do it correctly. However in this simple example its quite easy to see directly that we need to multiply it with $c$ as this automatically cancels the $s/m$ unit we already have.
</p>

<p>
There are some further simplifications one can do. For example temperature only enters through the Boltzmann constant $k_b$ (Joules per Kelvin) so whenever you have a $T$ in a dimensionless expression you automatically know you have to add $k_b$ in front. It is also useful to note that $[\hbar] = Js$, $[mc^2] = J$ and $[k_bT] = J$. Thus if you have a mass $m$ you can change it into $mc^2/\hbar$ to get a quantity that has simple units of $1/s$. If you have a temperature you can change it into $k_bT/\hbar$ to get a quantity that also has simple units of $1/s$ and so on. This way you can often simplify the problem down to just having to find the correct powers of $c$ to get the correct units. As an example if we have $mT$ and this expression should have units of $1/m^2$ then we can use the points above to write the expression as $(mc^2/\hbar)\cdot (k_bT /\hbar)$ to get units of $1/s^2$ and from this form we see that if we simply divide by $c^2$ (giving us $\frac{mk_bT}{\hbar^2}$) then we get the units we want.
</p>

<p>
Note that we cannot apply a (non-linear) function to something with units so whenever you have something like  $e^{-\frac{\epsilon}{T}}$ you know that the argument of the exponential must be dimensionless so $[\epsilon/T] = 1$ and since $\epsilon$ is an energy (and so is $k_bT$) the expression with units introduced is simply $e^{-\frac{\epsilon}{k_bT}}$.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="More">Appendix: More things one can compute...</h3>
</header>
<hr/>

<p>
These things are optional, but here are some extra things one can compute.
</p>

<p><b>Baryon temperature: </b>We have made the approximation that the baryon temperature is always the same as the photon temperature. This is a very good approximation for recombination, but if you want to do it more properly then we can compute this. In the absence of interactions the temperature of a plasma of non-relativistic particles goes down as $T\propto 1/a^2$ (as non-relativistic kinetic energy is $\frac{p^2}{2m}$ compared to $p$ for photons and $p \propto 1/a$), but in the early Universe interactions with photons keep it having the same temperature as photons. We can compute the temperature from the Boltzmann equation (just as we did for photons as the 0th order solution), but it <a href="https://arxiv.org/pdf/astro-ph/9506072.pdf#page=23" style="display: inline">also follows</a> (see also <a href="https://arxiv.org/pdf/astro-ph/9508126.pdf#page=59" style="display: inline">this</a> plus Eq. A.32-33 on page 211 for exact expressions) from the first law of thermodynamics. The result is
$$\frac{dT_b}{dx} + 2T_b = -2\frac{\mu}{m_e}R\frac{d\tau}{dx}(T  - T_b)$$
<!--
$$\mu \approx m_H(1 - 3Y_p/4 + (1-Y_p)(X_e))^{-1}$$
-->
where the last term is energy injection from interactions with the photons and $R = \frac{4\Omega_{\gamma 0}}{3a\Omega_{b 0}}$. When $|\tau^\prime| \gg 1$ the equation forces $T_b \approx T$. Above $\mu$ is the mean molecular weight of baryons including free electrons and all ions of H and He as function of time (but its fine to just take $\mu = m_H$). This equation has to be solved together with the Peebles equation (which depends on $T_b$) with the initial condition $T_b(x_{\rm ini}) = T(x_{\rm ini}) = T_{\rm CMB 0} e^{-x_{\rm ini}}$. You will find that the baryon temperature only starts to diverge from the photon temperature at $z\lesssim 300$ (when $X_e\sim 10^{-3}$) so it will not be important for the CMB anisotropies. When solving this equation numerically then it might be useful to introduce $y = T_b/T-1$, derive an ODE for $y$, and then solve this. You might also need to adjust the accuracy parameters of the ODE solver to get it to work ($\epsilon_{\rm rel} = \epsilon_{\rm abs} = 10^{-12}$ seems to work fine).
</p>

<p>
<b>Improving recombination accuracy: </b>One way to improve the accuracy of the recombination calculation is to include a fudge factor in the Peebles equation (this is what Recfast does). The value of this has been found by comparing to more accurate calculations (which take way too long to be used in a Boltzmann code). This amounts to replacing $\alpha_2$ with $f\alpha_2$ where $f$ is the so-called fudge factor. The best value for this is around $1.14$ for Recfast. Note that this value assumes the rest of the Recfast physics (helium, the baryon temperature, ...); with only the hydrogen Peebles equation we find that $f = 1$ gives $z_*$ and $r_s$ closer to CAMB, which is why we use $f = 1$ as the default. Including this and the point above you should be able to match the Recfast results for $X_e$ and $T_b$ very well. There will still be some discrepancies though around the time when Helium becomes neutral since our treatment of Helium is done with the approximative Saha equations. If you want to compare with Recfast you can download and run it from <a href="http://www.jb.man.ac.uk/~jchluba/Science/CosmoRec/Recfast++.html" style="display: inline">this page</a>. The output of this code is $X_e$ and $T_b$ which can be directly compared to your results.
</p>

<p>
<b>Baryon optical depth (now part of the main milestone, repeated here for reference): </b>In addition to the optical depth for the photons we can likewise compute an optical depth for the baryons:
$$\frac{d\tau_b}{dx}  = -\frac{cR\sigma_Tn_e}{H} = R\frac{d\tau}{dx}$$
where $R = \frac{4\Omega_{\gamma 0}}{3\Omega_{b 0} a}$. When $\tau = 1$ the photons decouple and stop noticing the baryons and when $\tau_b = 1$ (we call this time $x_{\rm drag}$) the baryons stop noticing the photons. This happens a bit later since there are so many more photons than baryons. The time between photon decoupling and baryon decoupling is called the baryon-drag era (baryons gets dragged along even though photons have decoupled - we call this the "drag epoch"). If you include reionization you must compute these with the no-reionization $\tau$ (just compute both at the same time).
</p>

<p>
<b>The sound-horizon:</b>
$$s(x) = \int_0^t \frac{c_s dt}{a} = \int_{-\infty}^x \frac{c_s dx}{\mathcal{H}}$$
where $c_s = c \sqrt{\frac{R}{3(1+R)}}$ is the sound-speed of the photon-baryon fluid and $R = \frac{4\Omega_{\gamma 0}}{3\Omega_{b 0} a}$. Evaluating this when $x = x_{\rm decoupling}$ ($\tau(x_{\rm decoupling}) = 1$) we get the sound-horizon at the last scattering surface $r_s$ (the scale that is imprinted in the CMB). Likewise we can evaluate this in the baryon-drag epoch ($x_{\rm drag}$) to get the scale that is imprinted in the large scale structure of the Universe (these two numbers are very similar though). 
</p>

<script id="script">
  var url = 'pdfs/ast5220_milestone_2_2027.pdf';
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

<!--
$$
\begin{align}
C_r(T_b) &amp;= \frac{\Lambda_{2s\rightarrow1s} +
\Lambda_{\alpha}}{\Lambda_{2s\rightarrow1s} + \Lambda_{\alpha} +
\beta^{(2)}(T_b)}, \,\,{\rm (dimensionless)}\\
\Lambda_{2s\rightarrow1s} &amp;= 8.227 \textrm{s}^{-1},\\
\Lambda_{\alpha} &amp;= H\frac{(3\epsilon_0)^3}{(8\pi)^2 c^3\hbar^3 n_{1s}}, \,\,{\rm (dimension~1/s)}\\
n_{1s} &amp;= (1-X_e)n_H, \,\,{\rm (dimension~1/m^3)}\\
n_H &amp;= (1-Y_p)n_b, \,\,{\rm (dimension~1/m^3)}\\
n_b &amp;= (1-Y_p)\frac{3H_0^2 \Omega_{b0}}{8\pi G m_H a^3}, \,\,{\rm (dimension~1/m^3)}\\
\beta^{(2)}(T_b) &amp;= \beta(T_b) e^{\frac{3\epsilon_0}{4k_bT_b}}, \,\,{\rm (dimension~1/s)}\\
\beta(T_b) &amp;= \alpha^{(2)}(T_b) \left(\frac{m_e k_b
T_b}{2\pi \hbar^2}\right)^{3/2} e^{-\frac{\epsilon_0}{k_bT_b}}, \,\,{\rm (dimension~1/s)}\\
\alpha^{(2)}(T_b) &amp;= \frac{8}{\sqrt{3\pi}}
c\sigma_T\sqrt{\frac{\epsilon_0}{k_bT_b}}\phi_2(T_b), \,\,{\rm (dimension~m^3/s)}\\
\phi_2(T_b) &amp;= 0.448\ln\left(\frac{\epsilon_0}{k_bT_b}\right), \,\,{\rm (dimensionless)}
\end{align}
$$
-->

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#Overview">1. Overview: Milestone I</a><br>
<a href="#Theory">2. Theoretical background</a><br>
<a href="#Implementation">3. What you have to do</a><br>
<a href="#Data" class="toc-sub">3.1 The data</a><br>
<a href="#Models" class="toc-sub">3.2 Your assigned model</a><br>
<a href="#Questions" class="toc-sub">3.3 Interpretation questions</a><br>
<a href="#Fitting">4. Fitting a model to data (a practical introduction)</a><br>
<a href="#Testing">5. Testing your code</a><br>
<a href="#Appendix">6. Appendix</a><br>
<a href="#More" class="toc-sub">6.1 More things one can compute...</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Overview: Milestone I</h1>
</header>
<hr/>

<p>
The goal of this whole project is to be able to predict the CMB (and matter) fluctuations - described by the so-called power-spectrum - from first principles and learn about all the different physical processes that go on to be able to explain the results.
</p>

<p align="center">
<img src="images/physics_cmb.png" width="50%">
<ul></ul>
Figure 1: The CMB power-spectrum and the physical effects that leaves its imprints on different scales.
</p>

<p>We will do this step by step and the topic of the first project is the evolution of the uniform background in the Universe. The goal here is to make a class/module that takes in the cosmological parameters and has functions for getting the Hubble parameter, conformal time and distance measures as function of scale factor and the variable $x = \log(a)$ which will be our main time variable in this course.</p>

<p style="border: 5px solid #FF0000;">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report. Compared with earlier years fewer points go to "show that the code works" and more go to <b>using</b> the code: fitting it to real data and explaining what the data tell us. Two rules apply to everything you hand in: every figure needs a caption or paragraph saying what it shows and <i>why</i> it looks the way it does, and every number you quote from a fit needs an uncertainty and the data it came from.
<ul style="border: 5px solid #FF0000;">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement all the required functions in the template: $H(x)$, $\mathcal{H}(x)$, $\frac{d\mathcal{H}(x)}{dx}$, $\frac{d^2\mathcal{H}(x)}{dx^2}$, $\eta(x)$, $t(x)$, $\Omega_i(x)$ (for b,CDM,$\gamma$,$\nu$,$\Lambda$,$k$) and the distance functions $d_L$ (luminosity distance), $d_A$ (angular diameter distance) and $\chi$ (comoving distance), including curvature. Solve ODEs and make splines for $\eta(x)$ and $t(x)$.</li>
  <li><b>Code verification (15p).</b> Plots that demonstrate that your code works: $\frac{1}{\mathcal{H}}\frac{d\mathcal{H}(x)}{dx}$, $\frac{1}{\mathcal{H}}\frac{d^2\mathcal{H}(x)}{dx^2}$ and $\frac{\eta(x)\mathcal{H}(x)}{c}$ compared with the analytical expectations in the radiation, matter and dark energy eras; $\mathcal{H}(x)$; $t(x)$ and $\eta(x)/c$; and $\Omega_b(x) + \Omega_{\rm CDM}(x)$, $\Omega_\gamma(x) + \Omega_\nu(x)$ and $\Omega_{\Lambda}(x)$ together. Feel free to combine these into one or two multi-panel figures. Use sensible units (e.g. 100km/s/Mpc for $H$, Mpc/Gpc for distances and Gyr for times).</li>
  <li><b>Key times (5p).</b> A table with the times (both $x$, redshift $z$ and $t$) of 1) radiation-matter equality 2) matter-dark energy equality and 3) when the Universe starts to accelerate, plus the age of the Universe today ($t(x=0)$) and the conformal time today ($\eta(x=0)/c$). Matter means baryons+CDM and radiation means photons+massless neutrinos. You can find the expressions for these times analytically or solve numerically. Mark them as vertical lines in the plots where it helps the discussion. These values will be useful in the later milestones.</li>
  <li><b>Fits of $\Lambda$CDM to data (15p).</b> Fit $\Lambda$CDM with curvature to supernovae, BAO and cosmic chronometers (see <a href="#Data" style="display: inline">The data</a> and <a href="#Fitting" style="display: inline">Fitting a model to data</a>): 1) each dataset on its own and 2) all three combined. Show a plot of $d_L(z)$ (or the distance modulus) with the supernova data and your best fit, the constraints from the three datasets and their combination together in one $\Omega_{M0}$ vs $\Omega_{\Lambda 0}$ (or $\Omega_{k0}$) plot, a triangle plot (1D and 2D marginalised posteriors) for the combined fit, and the posterior for $H_0$. Give a table of the mean and $68\%$ interval of each parameter, the best-fit $\chi^2_{\rm min}$ and the number of data points, and the numbers that show your chains have converged.</li>
  <li><b>Your assigned model (12p).</b> Implement the background model you are assigned (see <a href="#Models" style="display: inline">the model table</a>), fit it to the combined data, and compare it with $\Lambda$CDM: $\Delta\chi^2_{\rm min}$, AIC and BIC. Give the model's derived quantities ($t_0$, $q_0$, the redshift where acceleration starts and $w(z)$ where relevant) with uncertainties, and conclude whether the data prefer it, allow it or rule it out.</li>
  <li><b>Interpretation (8p).</b> Answer two or three of the <a href="#Questions" style="display: inline">interpretation questions</a> below.</li>
</ul>
</p>

<!--            -->

<p>
The fiducial cosmology we are going to use in this course - which is the one you are going to use for all the results in the paper - is the best-fit cosmology found from fits to <a href="https://arxiv.org/pdf/1807.06209.pdf" style="display: inline">Planck 2018 data</a>: 
$$
\begin{align}
h &= 0.67, \\
T_{\rm CMB 0} &= 2.7255\,K, \\
N_{\rm eff} &= 3.046, \\
\Omega_{\rm b 0} &= 0.05, \\
\Omega_{\rm CDM 0} &= 0.267,\\
\Omega_{k 0} &= 0, \\
\Omega_{\nu 0} &= N_{\rm eff}\cdot \frac{7}{8}\left(\frac{4}{11}\right)^{4/3}\Omega_{\gamma 0}, \\
\Omega_{\Lambda 0} &= 1 - (\Omega_{k 0}+\Omega_{b 0}+\Omega_{\rm CDM 0}+\Omega_{\gamma 0}+\Omega_{\nu 0}),\\
n_s &= 0.965, \\
A_s &= 2.1\cdot 10^{-9}, \\
Y_p &= 0.245, \\
z_{\rm reion} &= 8, \\
\Delta z_{\rm reion} &= 0.5, \\
z_{\rm He reion} &= 3.5, \\
\Delta z_{\rm He reion} &= 0.5.
\end{align}
$$
where $n_s,A_s$ will not be relevant until the last milestone and the last few parameters are only relevant for the next milestone (and only for PhD students that have to include neutrino perturbations, helium and the effects of reionization - but the rest of you should still keep neutrinos in the background). The radiation and neutrino density parameters follows from the above as
$$\Omega_{\gamma 0} = 2\cdot \frac{\pi^2}{30} \frac{(k_bT_{\rm CMB 0})^4}{\hbar^3 c^5} \cdot \frac{8\pi G}{3H_0^2},\,\,\,\Omega_{\nu 0} = N_{\rm eff}\cdot \frac{7}{8}\cdot \left(\frac{4}{11}\right)^{4/3}\Omega_{\gamma 0}$$
</p>

<p>
NB: Even if we are going to work with $\Omega_k = 0$ then you still need to implement curvature to work as this is required when doing the supernova fits.
</p>

<p>
One note about the $\Omega$'s: often in the literature people use $\Omega_X$ where they really mean $\Omega_{X0}$. I have tried to be consistent with this, but there might be some omissions. To make it more clear I have also tried to use the convention to always include the argument (i.e. write $\Omega_X(a)$) if I mean the function and not the value today, but always double-check the equations and ask if something is not clear (I mention this as its been a common source of confusion).
</p>

<p>
If you haven't done so already read <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">Callin (2006)</a>. It goes through all the things we are going to do in this course, it has all the equations and it has some notes on possible algorithms to use for the different tasks. It also have many plots that are useful to compare to (just remember that it uses a slightly different cosmology than our fiducial one). Another very good paper (though it's written on a much higher level) is <a href="https://arxiv.org/pdf/astro-ph/9506072v1.pdf" style="display: inline">this one</a>. A short introduction to the project can be found in <a href="pdfs/ast5220_milestone_1_2027.pdf" style="display: inline">this PDF</a> which is displayed below.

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
Lets review the theory basics and you can find more details in the lecture notes mentioned above. The task in this project is to compute the expansion history of the
universe, and look at the uniform background densities of the various
matter and energy components. Let us first define the
Friedmann-Robertson-Walker metric (here for a flat space where $k=0$),
$$
\begin{align}
ds^2 &= -c^2 dt^2 + a^2(t) \left(dr^2 + r^2 (d\theta^2 + \sin^2\theta 
d\phi^2)\right) \\
&= a^2(t) (-d\eta^2 + dr^2 + r^2 (d\theta^2 + \sin^2\theta 
d\phi^2))
\end{align}
$$
or in Cartesian coordinates
$$
\begin{align}
ds^2 &= -c^2dt^2 + a^2(t)(dx^2 + dy^2 + dz^2)\\
&= a^2(t)(-d\eta^2 + dx^2 + dy^2 + dz^2)
\end{align}
$$
where $a(t)$ is the scale factor, which measures the size of the
universe relative to today ($a_0 = a(\textrm{today}) = 1$), and $\eta$
is called conformal time. One thing to note: it's called conformal <i>time</i>, but it's usually given in units of length for it to have the same dimension as the spatial coordinates. The conversion factor for this is the speed of light $c$. In this course the conformal time is a distance (and the corresponding time is this distance divided by the speed of light). As we will be looking at phenomena that
varies strongly over a wide range of time scales, we will mostly be
using the logarithm of the scale factor, $x \equiv \ln a $, as our
time variable. A fifth time variable is the redshift, $z$, which is
defined as $1+z = a_0 / a(t)$.
</p>

<p>
Einstein's General Relativity describes how the metric evolves with
time, given some matter and density components. The relevant equation
for our purposes here is the Friedmann equation, which may be written - when we don't assume $k=0$ - on the following form (see the <a href="theory_background.php" style="display: inline">theory page</a> for some notes on how to do this derivation),
$$
\begin{equation}
\boxed{H = H_0 \sqrt{(\Omega_{b0}+\Omega_{\rm CDM 0})a^{-3} + (\Omega_{\gamma 0} + \Omega_{\nu 0}) a^{-4} + \Omega_{k 0} a^{-2} + \Omega_{\Lambda 0}}},
\end{equation}
$$
where $H\equiv \dot{a}/{a}$ is the Hubble parameter (and dot denotes
derivatives with respect to physical time, $\dot{} = d/dt$), and
$\Omega_{b 0}$, $\Omega_{\rm CDM 0}$, $\Omega_{\gamma 0}$, $\Omega_{\nu 0}$, and
$\Omega_{\Lambda 0}$ are the present day relative densities of baryonic matter, dark
matter, radiation, neutrinos and dark energy, respectively. A subscript $0$ denotes the value at the present time. The term $\Omega_{k 0} = -\frac{kc^2}{H_0^2}$ denotes curvature and acts in the Friedmann equation as if it were a normal matter fluid with equation of state $\omega = -1/3$. This term follows from the other density parameters which can be seen from taking $a=1$ to get $\Omega_{k 0} = 1 - (\Omega_{b 0}+\Omega_{\rm CDM 0}) - (\Omega_{\gamma 0} + \Omega_{\nu 0}) - \Omega_{\Lambda 0}$ (Recall
that $\Omega_x = \rho_x / \rho_c$, where $\rho_c = 3H^2/8\pi G$.) We also introduce a scaled Hubble parameter, $\mathcal{H}\equiv aH$ ("H prime" or "Hp" for short).
</p>

<p>
In this project we don't include curvature, but you still have to implement it in Milestone I. 
</p>

<p>
The Friedmann equations also describe how each component evolve with
time
$$\dot{\rho} + 3H(\rho + P) = 0$$
where $P$ is the pressure. It's useful to define the <i>equation of state</i> $\omega \equiv P/\rho$ (which is constant for the fluids we consider in this course). In terms of this the solution reads $\rho \propto a^{-3(1+\omega)}$. For cold dark matter and baryons we have $\omega = 0$, for relativistic matter (radiation and massless neutrinos) we have $\omega = 1/3$ and for a cosmological constant we have $\omega = -1$.
</p>

<p>
This gives us:
$$
\begin{align}
\rho_{\rm CDM} &= \rho_{{\rm CDM},0} a^{-3} \\
\rho_b &= \rho_{b,0} a^{-3} \\
\rho_\gamma &= \rho_{\gamma,0} a^{-4} \\
\rho_{\nu} &= \rho_{\nu,0} a^{-4} \\
\rho_{\Lambda} &= \rho_{\Lambda,0}.
\end{align}
$$
Here, quantities with subscripts 0 indicate today's values. The density parameters $\Omega_X(a) = \rho_X / \rho_c$ can be written
$$
\boxed{
\begin{align}
\Omega_{k}(a) &= \frac{\Omega_{k0}}{a^2H(a)^2/H_0^2}\\
\Omega_{\rm CDM}(a) &= \frac{\Omega_{\rm CDM 0}}{a^3H(a)^2/H_0^2} \\
\Omega_b(a) &= \frac{\Omega_{b 0}}{a^3H(a)^2/H_0^2} \\
\Omega_\gamma(a) &= \frac{\Omega_{\gamma 0}}{a^4H(a)^2/H_0^2} \\
\Omega_{\nu}(a) &= \frac{\Omega_{\nu 0}}{a^4H(a)^2/H_0^2} \\
\Omega_{\Lambda}(a) &= \frac{\Omega_{\Lambda 0}}{H(a)^2/H_0^2}.
\end{align}
}
$$
</p>
<p id="omegar">
Two of the density parameters above follows from the observed temperature of the CMB. We have that $\Omega_{\gamma 0}$ and $\Omega_{\nu 0}$ are given by
$$\boxed{
\begin{align}
\Omega_{\gamma 0} &= 2\cdot \frac{\pi^2}{30} \frac{(k_bT_{\rm CMB 0})^4}{\hbar^3 c^5} \cdot \frac{8\pi G}{3H_0^2},\\
\Omega_{\nu 0} &= N_{\rm eff}\cdot \frac{7}{8}\cdot \left(\frac{4}{11}\right)^{4/3}\Omega_{\gamma 0},
\end{align}
}$$
where $T_{\rm CMB 0} = 2.7255$K is the temperature of the CMB today and  $N_{\rm eff} = 3.046$ is the effective number of massless neutrinos (slightly larger than $3$ due to the fact that neutrinos had not completely decoupled when electrons and positrons annihilate and the $0.046$ accounts for the extra energy pumped into the neutrinos). We define matter-radiation equality as the time when $\Omega_b + \Omega_{\rm CDM} = \Omega_\gamma + \Omega_{\nu}$ and the matter-dark energy transition as the time when $\Omega_b + \Omega_{\rm CDM} = \Omega_{\Lambda}$. The onset of acceleration is the time when $\ddot{a} = 0$.
</p>

<p>
Another crucial concept for CMB computations is that of the
<i>horizon</i>. This is simply the distance that light may have travelled
since the Big Bang, $t=0$. If the universe was static, this would
simply have been $ct$, but since the universe also expands, it will be
somewhat larger. Note that the horizon is a strictly increasing
quantity with time, and we can therefore use it as a time
variable. This is often called <i>conformal time</i>, and is denoted
$\eta$.
</p>

<p>
To find a computable expression for $\eta$, we note that
$$\frac{d\eta}{dt} = \frac{c}{a}.$$
The left-hand side of this equation may be rewritten into
$$\frac{d\eta}{dt} = \frac{d\eta}{da}\frac{da}{dt} = \frac{d\eta}{da} aH,$$
such that
$$\frac{d\eta}{da} = \frac{c}{a^2H} = \frac{c}{a\mathcal{H}}$$
and
$$
\boxed{
\begin{align}
\frac{d\eta}{dx} = \frac{da}{dx}\frac{d\eta}{da} = \frac{c}{\mathcal{H}}
\end{align}
}
$$
This is a differential equation for $\eta$, that can either be solved
numerically by direct integration, i.e. $\eta(x) = \int_{-\infty}^x \frac{c dx'}{\mathcal{H}(x')}$ , or by plugging the expression into
an ordinary differential equation solver. The initial condition is $\eta(-\infty) = 0$. We can't integrate from $-\infty$ so in practice we pick some very early time $x_{\rm start}$ and use the analytical approximation $\eta(x_{\rm start}) = \frac{c}{\mathcal{H}(x_{\rm start})}$ (we can solve the ODE analytically in the radiation dominated era).
</p>

<p>
We also need some distance measures. Consider the line-element in spherical coordinates 
$$ds^2 = -c^2dt^2 + a^2(\frac{dr^2}{1-kr^2} + r^2d\theta^2 + r^2\sin^2\theta\, d\phi^2).$$ 
Photons move on $0$-geodesics $ds^2 = 0$ so if we consider a radially moving photon ($d\theta=d\phi=0$), traveling from $(t,r)$ to us today at $(t=t_{\rm today},r=0)$ we get 
$$cdt = \frac{adr}{\sqrt{1-kr^2}}\implies \int_t^{t_{\rm today}}\frac{cdt}{a} = \int_{0}^{r}\frac{dr'}{\sqrt{1-kr'^2}} $$
The left hand side is what we call the co-moving distance and is closely related to the conformal time
$$
\boxed{
\begin{align}
\chi = \eta_0 - \eta
\end{align}
}
$$
Evaluating the integral on the right the full equation above can then be written
$$
\boxed{
\begin{align}
r &= \begin{cases}
\chi \cdot \frac{\sin \left( \sqrt{|\Omega_{k 0}|} H_0 \chi /c \right)}{\left(\sqrt{|\Omega_{k 0}|}H_0\chi / c\right)} & \Omega_{k 0} &lt; 0\\
\chi & \Omega_{k 0} =0 \\
\chi \cdot \frac{\sinh \left( \sqrt{|\Omega_{k 0}|} H_0 \chi / c\right)}{\left(\sqrt{|\Omega_{k 0}|}H_0\chi / c\right) } & \Omega_{k 0} &gt; 0
\end{cases}
\end{align}
}
$$
For a flat Universe we simply have $r = \chi = \eta_0 - \eta$. With this in hand we can compute all the standard distance measures we have in cosmology. If we know an object's physical size, $D$, and its angular size, $\theta$, as viewed from earth then the angular diameter distance is defined as $d_A = \frac{D}{\theta}$. From the line-element we see that the angular distance when we move in the $\theta$-direction is $dD = a r d\theta$ so
$$
\boxed{
\begin{align}
d_A &= \frac{D}{\theta} = ar
\end{align}
}
$$
Note that for a flat Universe the angular diameter distance reduces to $d_A = a\chi = a(\eta_0 - \eta)$. The last distance we need is the luminosity distance. If we know the intrinsic luminosity of a source and measure its flux then we can define the distance to the source via $F = \frac{L}{4\pi d_L^2}$ which is simply
$$
\boxed{
\begin{align}
d_L = \frac{r}{a} = \frac{d_A}{a^2}
\end{align}
}
$$
We see that all distance measures are given directly from the conformal time, the scale-factor and the curvature so you only need to implement the functions $r(\chi)$, $\chi(x)$, $d_A(x)$, $d_L(x)$ as given above.
</p>

<!--
<p>
From the knowledge of the distances we can compute the angular size of the horizon 
$$\theta = \frac{\eta}{d_A}.$$ 
This represents the angular size of a patch of the sky which could have been in causal contact at some point. Said differenty: if two objects at the same redshift are separated by an angle greater than $\theta$ then no information could have been transmitted from one to the other (in the tradiational Big Bang picture without inflation). 
</p>
-->

<p>
The final thing to compute is the relation between cosmic time $t$ and our time-coordinate $x$. From $H = \frac{1}{a}\frac{d a}{dt} \to dt = \frac{da}{aH}$ we get
$$
t(x) = \int_0^a \frac{da}{aH} = \int_{-\infty}^x \frac{dx}{H(x)}
$$
We can solve this just as we did for $\eta$ by evolving the ODE
$$
\boxed{
\begin{align}
\frac{dt}{dx} = \frac{1}{H}
\end{align}
}
$$
and splining the result. In the radiation dominated era we have $t(x) = \frac{1}{2H(x)}$ so the initial condition is $t(x_{\rm start}) = \frac{1}{2H(x_{\rm start})}$. Evaluating this at $x = 0$ (today) gives us the age of the Universe. 
</p>
<p>
After everything is implemented we would like to use our code to get constraints on the cosmological parameters by comparing to data. The data we will use are described in <a href="#Data" style="display: inline">The data</a> below and the statistics needed to do the fits are explained step by step in <a href="#Fitting" style="display: inline">Fitting a model to data</a>. If you have not done parameter fitting before, read that section carefully: it is written for you.
</p>


<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Implementation">What you have to do</h1>
</header>
<hr/>

<p>
Implement a class that takes in all the cosmological parameters $h,\Omega_{b 0},\Omega_{\rm CDM 0},\Omega_{k 0},T_{\rm CMB 0},N_{\rm eff}$ - and compute $\Omega_{\gamma 0}$, $\Omega_{\nu 0}$ and $\Omega_{\Lambda 0}$ from these - and stores them. Make functions that are able to give you the cosmological parameters, the Hubble function and $\mathcal{H} = aH$ "Hp" plus the first two derivatives (these can be computed analytically) together with the different distance measures (comoving, luminosity and angular diameter distance). 
</p>

<p>
Once this is done compute $\eta(x)$, spline the result and make a function that returns this function. The spline eta_of_x_spline is already defined in the header BackgroundCosmology.h so to create it all you have to do is to call eta_of_x_spline.create(x_array,eta_array,"eta_of_x") with your x_array and eta_array you got from the ODE solver. 
</p>

<p>
Then finally compute the times asked for: equality times and acceleration time (compute this analytically) plus the age of the Universe. You can do this in the same way as you did for the conformal time by solving an ODE and making a spline of $t(x)$ (useful for computing the time at any $x$ later on if you need that even though we only ask for the time today here). Evaluating the spline at $x=0$ gives you the time of the Universe in seconds (if you use SI units), but convert it to a more sensible unit like gigayears ($10^9\cdot 365 \cdot 24 \cdot 60\cdot 60$ seconds) when presenting the results.
</p>

<p>
Once the distance measures are working you are ready to do the parameter fits. Do it in this order:
<ol>
  <li>Plot the luminosity distance of the fiducial cosmology together with the supernova data (plotting $d_L/z$ or the distance modulus $\mu$ makes the comparison much easier to see; if you divide the model by $z$ you must do the same with the data and the error bars).</li>
  <li>Write one function per dataset that takes the parameters and returns $\chi^2$ (see <a href="#Fitting" style="display: inline">below</a>), and a function that adds them up. Test each of them: evaluate $\chi^2$ at the fiducial cosmology and at a clearly wrong one (e.g. $\Omega_{M0} = 1$, $\Omega_{\Lambda 0} = 0$) and check that the wrong one is much worse.</li>
  <li>Run the MCMC sampler on each dataset alone, check convergence, and make the plots. Then run it on the combination.</li>
  <li>Implement your assigned model as a change to $H(x)$ (and nothing else), check that it reduces to $\Lambda$CDM for the right parameter values, and fit it.</li>
</ol>
The template ships the data files, a $\chi^2$ function for each dataset and an MCMC sampler (see the header files for how to use them). If you don't use the template you need to implement these yourself; everything you need is described on this page. To analyse the chains (histograms, contours, triangle plots) we recommend the Python packages <a href="https://getdist.readthedocs.io" style="display: inline">GetDist</a> or <a href="https://corner.readthedocs.io" style="display: inline">corner</a>.
</p>

<p>
<b>A tip on speed:</b> an MCMC needs $10^4$-$10^5$ evaluations of $\chi^2$. If each one solves the $\eta$ ODE from $a = 10^{-8}$ this is slow. For the late-time data used here (all at $z \lt 2.5$) it is enough to compute $\chi(z) = \int_0^z c\,dz'/H(z')$ on a grid in $z$ up to the highest data redshift (a few hundred points and a simple trapezoidal or Simpson rule). Check once that this agrees with your full $\eta(x)$ to much better than the data errors. With this a $\chi^2$ evaluation takes milliseconds.
</p>

<p>
If you choose to work with the C++ template take a look at BackgroundCosmology class. The file <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/BackgroundCosmology.h" style="display: inline">BackgroundCosmology.h</a> contains the definition of this class, the variables (and splines) and functions it contains. See the TODO's in <a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/BackgroundCosmology.cpp" style="display: inline">BackgroundCosmology.cpp</a> for hints on what to do in each routine. 
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Data">The data</h3>
</header>
<hr/>

<p>
We use three kinds of late-time data. They all measure the expansion history $H(z)$, but in different ways. That is why they constrain different combinations of the parameters, and why combining them is so powerful. All the files come with the template (in the data folder); the links below are to the papers they come from.
</p>

<p>
<b>1. Type Ia supernovae: <a href="https://arxiv.org/abs/2202.04077" style="display: inline">Pantheon+</a>.</b> Supernovae of type Ia are "standardisable candles": after a correction for how fast they fade and their colour, they all have (almost) the same absolute magnitude $M$. Their observed (apparent) magnitude $m$ therefore tells us the luminosity distance via
$$m = M + \mu(z),\qquad \mu(z) = 5\log_{10}\left(\frac{d_L(z)}{10\,{\rm pc}}\right) = 5\log_{10}\left(\frac{d_L(z)}{\rm Mpc}\right) + 25.$$
The file contains, for each supernova, the redshift <tt>zHD</tt> (corrected for our own motion and used for the distance), the heliocentric redshift <tt>zHEL</tt> and the corrected apparent magnitude <tt>m_b_corr</tt>. The model prediction is $m_i = M + 5\log_{10}[(1+z_{{\rm HEL},i})\,\chi(z_{{\rm HD},i})/{\rm Mpc}] + 25$ (for a flat universe; with curvature replace $\chi$ by $r$, see above). Only use the supernovae with <tt>zHD</tt> $\gt 0.01$ (1590 of them): at lower redshift the peculiar velocities of the host galaxies are as large as the Hubble flow. The errors are correlated (many supernovae share the same calibration), so the data comes with a $1701\times 1701$ covariance matrix; keep the rows and columns of the supernovae you use. The absolute magnitude $M$ is not known from the supernovae themselves. It is exactly degenerate with $H_0$ (multiplying $d_L$ by a constant shifts all $\mu$ by a constant), so <b>supernovae alone cannot measure $H_0$</b>, only the shape of $d_L(z)$. We deal with this by marginalising over $M$, see <a href="#Nuisance" style="display: inline">nuisance parameters</a>.
</p>

<p>
<b>2. Baryon acoustic oscillations: <a href="https://arxiv.org/abs/2503.14738" style="display: inline">DESI DR2</a>.</b> The sound waves in the early Universe (Milestone II-IV) left a preferred separation between galaxies, the sound horizon at the drag epoch $r_d \approx 147$ Mpc. Measuring this separation along and across the line of sight at redshift $z$ gives
$$\frac{D_M(z)}{r_d},\qquad \frac{D_H(z)}{r_d}\quad{\rm with}\quad D_H = \frac{c}{H(z)},$$
and at low redshift the combination $D_V/r_d$ with $D_V = \left[z D_M^2(z)D_H(z)\right]^{1/3}$,
where $D_M = r$ is the transverse comoving distance (equal to $\chi$ for a flat universe). The file has 13 numbers at 7 redshifts between $z = 0.3$ and $2.3$, with a covariance matrix. In this milestone we do not yet know $r_d$ (we compute it in Milestone II). Since $D_M$ and $D_H$ are both proportional to $1/H_0$, the data only depend on the product $H_0 r_d$; we therefore fit for the combination $h\,r_d$ as one free parameter. This is called <i>uncalibrated</i> BAO. It still measures $\Omega_{M0}$ (and curvature) very well from the shape of the distances.
</p>

<p>
<b>3. Cosmic chronometers: <a href="https://arxiv.org/abs/2201.07241" style="display: inline">Moresco et al.</a></b> If you can measure the age difference $dt$ between two populations of old, passively evolving galaxies at slightly different redshifts, you get $H(z)$ directly from $H = -\frac{1}{1+z}\frac{dz}{dt}$. The file contains 15 measurements of $H(z)$ for $0.18 \lt z \lt 2$ with errors that we treat as uncorrelated. These data measure $H_0$ directly, but with larger errors than the other two datasets.
</p>

<p>
<b>Parameters.</b> For the fits in this milestone the free parameters are $h$, $\Omega_{M0} = \Omega_{b0}+\Omega_{\rm CDM 0}$ and $\Omega_{k0}$ (and $h\,r_d$ when BAO is included), with $\Omega_{\Lambda 0}$ following from $\sum_i\Omega_{i0} = 1$. Keep radiation as in the fiducial model and the ratio $\Omega_{b0}/\Omega_{M0}$ fixed (at late times only the sum matters). Use flat priors with generous ranges, e.g. $0.5 \lt h \lt 1$, $0 \lt \Omega_{M0} \lt 1$, $-1 \lt \Omega_{k0} \lt 1$, $80 \lt h r_d/{\rm Mpc} \lt 120$.
</p>

<p>
<b>What you should roughly find.</b> To help you check your fits, here is what our own implementation gives for $\Lambda$CDM with curvature (mean and $68\%$ interval):
<table style="margin-left:auto;margin-right:auto;" border="1" cellpadding="5">
<tr><th>Data</th><th>$\Omega_{M0}$</th><th>$\Omega_{k0}$</th><th>$h$</th><th>other</th><th>$\chi^2_{\rm min}$ / $N$</th></tr>
<tr><td>Supernovae</td><td>$0.29\pm 0.06$</td><td>$0.10 \pm 0.13$</td><td>not constrained</td><td></td><td>1402 / 1590</td></tr>
<tr><td>BAO (uncalibrated)</td><td>$0.293\pm 0.011$</td><td>$0.02 \pm 0.04$</td><td>not constrained</td><td>$h\,r_d = 101.2\pm 0.9$ Mpc</td><td></td></tr>
<tr><td>SN + BAO + chronometers</td><td></td><td>$0.05 \pm 0.04$</td><td>$0.676\pm 0.019$</td><td></td><td></td></tr>
</table>
The supernova $\chi^2_{\rm min}$ is lower than $N$; this is a known property of the Pantheon+ covariance (the errors are slightly conservative), not a problem with your code.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Models">Your assigned model</h3>
</header>
<hr/>

<p>
Each of you (or each pair) gets one alternative background model to test against $\Lambda$CDM. Each model only changes $H(x)$, so the rest of your code and the fitting machinery stay the same. Below $E(a) = H/H_0$ is given for late times; always keep radiation, $\Omega_{r0}a^{-4}$, in $E^2$ as in the fiducial model. Remember that you then also need $\mathcal{H}'$ and $\mathcal{H}''$: you can compute these numerically (by finite differences or by splining) if the analytic expressions get messy.
</p>

<table style="margin-left:auto;margin-right:auto;" border="1" cellpadding="5">
<tr><th>Model</th><th>$E^2(a) = H^2/H_0^2$ (late times)</th><th>New parameters</th><th>Things to find and explain</th></tr>
<tr><td>wCDM</td><td>$\Omega_{M0}a^{-3} + \Omega_{k0}a^{-2} + \Omega_{\rm DE 0}a^{-3(1+w)}$</td><td>$w$</td><td>Is $w = -1$ allowed? The $\Omega_{M0}$-$w$ degeneracy in supernovae alone and how BAO breaks it.</td></tr>
<tr><td>CPL ($w_0w_a$)</td><td>$\Omega_{M0}a^{-3} + \Omega_{\rm DE 0}a^{-3(1+w_0+w_a)}e^{-3w_a(1-a)}$, i.e. $w(a) = w_0 + w_a(1-a)$</td><td>$w_0$, $w_a$</td><td>DESI reports a preference for $w_0 \gt -1$, $w_a \lt 0$. Do you find it, how significant is it, and which dataset drives it?</td></tr>
<tr><td>Curvature</td><td>Already in your code</td><td>$\Omega_{k0}$</td><td>Why supernovae alone barely constrain $\Omega_{k0}$; how much BAO and the combination help.</td></tr>
<tr><td>DGP (self-accelerating braneworld)</td><td>$E = \sqrt{\Omega_{rc}} + \sqrt{\Omega_{rc} + \Omega_{M0}a^{-3}}$ with $\Omega_{rc} = \left(\frac{1-\Omega_{M0}}{2}\right)^2$ (flat)</td><td>none beyond $\Omega_{M0}$</td><td>Same number of parameters as flat $\Lambda$CDM. How much worse is the fit, and which data rule it out?</td></tr>
<tr><td>Generalised Chaplygin gas</td><td>$\Omega_{b0}a^{-3} + (1-\Omega_{b0})\left[A + (1-A)a^{-3(1+\alpha)}\right]^{1/(1+\alpha)}$ (flat)</td><td>$A$, $\alpha$</td><td>One fluid playing the role of both dark matter and dark energy; it is $\Lambda$CDM for $\alpha = 0$. How tightly is $\alpha$ constrained?</td></tr>
<tr><td>Thawing quintessence</td><td>A scalar field with $V = V_0e^{-\lambda\phi/M_p}$: solve $\phi'' + (3 + H'/H)\phi' + V_{,\phi}/H^2 = 0$ together with $H^2 = (\rho_M + \rho_r + V)/(3M_p^2 - \phi'^2/2)$ (here $' = d/dx$)</td><td>$\lambda$ ($V_0$ set by flatness)</td><td>$w(z)$ from a physical model. The upper limit on $\lambda$, and a comparison with CPL. (Needs an extra ODE and a shooting step for $V_0$: for students who want a challenge.)</td></tr>
<tr><td>$R_h = ct$, Milne, Einstein-de Sitter</td><td>$E = 1+z$; $\Omega_{k0} = 1$; $\Omega_{M0} = 1$</td><td>none</td><td>"Straw man" models. Quantify how strongly each is excluded and which dataset does the excluding.</td></tr>
<tr><td>Varying Newton's constant, $G\to\lambda^2G$</td><td>$E(a)$ is unchanged, but at fixed physical densities $\omega_i = \Omega_{i0}h^2$ (which the CMB and BBN measure) $H(a)\to\lambda H(a)$, so $H_0 = 100\lambda h$ km/s/Mpc. Compute $n_b$ (and $\Omega_{r0}$) with $\lambda^2G$ so that they do not change</td><td>$\lambda$</td><td>With the $\Omega_{i0}$ free, $\lambda$ is exactly degenerate with $h$: explain why. Fix $\omega_b$ and $\omega_{\rm CDM}$ to the Planck values and find the $\lambda$ that $H_0 = 73$ km/s/Mpc would need, and how $t_0$ and the distances scale. You carry this variant through Milestones II-IV (the <a href="calc.php" style="display: inline">calculator</a> has $\lambda$ as a parameter).</td></tr>
<tr><td>Massive neutrinos</td><td>Use the $B(y)$ integral from the <a href="#More" style="display: inline">appendix</a></td><td>$\sum m_\nu$</td><td>Why late-time distances are almost insensitive to $\sum m_\nu$, and what kind of data would be needed instead.</td></tr>
</table>

<p>
For your model, report $\chi^2_{\rm min}$, $\Delta\chi^2 = \chi^2_{\rm min} - \chi^2_{\rm min,\Lambda CDM}$, AIC and BIC (defined in <a href="#ModelComparison" style="display: inline">Comparing models</a>), and the derived quantities $t_0$, $q_0$, the redshift $z_{\rm acc}$ where the expansion starts to accelerate and $w(z)$ where it makes sense. Then answer the question: do the data prefer your model over $\Lambda$CDM, allow it, or rule it out?
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Questions">Interpretation questions</h3>
</header>
<hr/>

<p>Answer two or three of these. Short and clear answers backed by a plot or a number are better than long ones.</p>
<ol>
  <li><b>Predict, then compute.</b> Before running your code, sketch $d_L(z)$ for $\Omega_{\Lambda 0} = 0$ and $0.7$, and for $h = 0.67$ and $0.73$. Then compare with what the code gives and explain any surprises.</li>
  <li><b>Sensitivity.</b> Plot $\partial\ln d_L/\partial p$, $\partial\ln D_M/\partial p$ and $\partial\ln H/\partial p$ against $z$ for each parameter $p$ (finite differences are fine). Use them to explain the orientation of each dataset's contours in the $\Omega_{M0}$-$\Omega_{\Lambda 0}$ plane, and at which redshifts each dataset has most leverage.</li>
  <li><b>Mock data.</b> Generate 100 fake supernova (or chronometer) datasets from the fiducial cosmology by adding Gaussian noise with the real error bars, fit each, and check that the $68\%$ intervals contain the true value about $68\%$ of the time. Also check that $\chi^2_{\rm min}$ follows a $\chi^2$ distribution with $N - k$ degrees of freedom.</li>
  <li><b>Angular sizes.</b> $d_A$ has a maximum near $z \approx 1.6$. Explain why objects further away than this look <i>larger</i> again.</li>
  <li><b>Horizons.</b> Compute the particle horizon, the Hubble radius and the event horizon today. What fraction of the galaxies we can see today could we still reach with a light signal sent now?</li>
  <li><b>Acceleration from data.</b> Give the posterior of $q_0$ and $z_{\rm acc}$ (not just their values in the fiducial model) and say which dataset drives the result.</li>
  <li><b>Age and $H_0$.</b> Compute $H_0 t_0$ for your model and for $\Lambda$CDM and confront it with the ages of the oldest stars ($t_0 \gtrsim 13.5$ Gyr) and with the local measurement $H_0 = 73.0\pm 1.0$ km/s/Mpc (<a href="https://arxiv.org/abs/2112.04510" style="display: inline">SH0ES</a>).</li>
</ol>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Fitting">Fitting a model to data (a practical introduction)</h1>
</header>
<hr/>

<p>
Many of you have not done parameter fitting before, so this section goes through everything you need, step by step. The same ideas are used in all the later milestones, so it pays off to understand them well now. A very readable longer introduction is <a href="https://arxiv.org/abs/1008.4686" style="display: inline">Hogg, Bovy &amp; Lang (2010)</a> and, for MCMC in particular, <a href="https://arxiv.org/abs/1710.06068" style="display: inline">Hogg &amp; Foreman-Mackey (2018)</a>.
</p>

<p>
<b>The question we ask.</b> We have a model with parameters $\vec{p} = (h, \Omega_{M0}, \Omega_{k0}, \ldots)$ that predicts observable quantities, and we have measurements of these quantities with error bars. We want to know: which parameter values are compatible with the data, and how well do we know them? The answer is not a single number per parameter but a <i>probability distribution</i> over the parameters (the <i>posterior</i>), which we summarise by a best value and an uncertainty.
</p>

<h4>Step 1: the likelihood and $\chi^2$</h4>
<p>
Suppose we have $N$ measurements $d_i$ (e.g. $H(z_i)$ from chronometers) with Gaussian errors $\sigma_i$ that are independent of each other, and our model predicts $m_i(\vec{p})$. The probability of getting the data we got if the model with parameters $\vec{p}$ is true is the <i>likelihood</i>
$$\mathcal{L}(\vec{p}) \propto \prod_{i=1}^N \exp\left(-\frac{(d_i - m_i(\vec{p}))^2}{2\sigma_i^2}\right) = e^{-\chi^2(\vec{p})/2},\qquad \chi^2(\vec{p}) = \sum_{i=1}^N\frac{(d_i - m_i(\vec{p}))^2}{\sigma_i^2}.$$
So $\chi^2$ simply counts how many error bars the model is away from the data, squared and summed. A small $\chi^2$ means a good fit. Each point that is $1\sigma$ off contributes $1$, so for a good model we expect $\chi^2 \approx N$.
</p>
<p>
<b>Correlated errors.</b> For supernovae and BAO the errors are correlated: if one supernova is measured too bright, others calibrated the same way probably are too. This is described by a covariance matrix $C_{ij} = \langle \delta d_i\, \delta d_j\rangle$ whose diagonal is $\sigma_i^2$. With $\Delta_i = d_i - m_i(\vec{p})$ the $\chi^2$ becomes
$$\chi^2 = \Delta^T C^{-1}\Delta = \sum_{i,j}\Delta_i (C^{-1})_{ij}\Delta_j,$$
which reduces to the sum above when $C$ is diagonal. Compute $C^{-1}$ (or better, a Cholesky decomposition of $C$) <b>once</b> when you read the data, not at every evaluation of $\chi^2$.
</p>
<p>
<b>Independent datasets add.</b> If the datasets are independent the likelihoods multiply, so the $\chi^2$'s add: $\chi^2_{\rm tot} = \chi^2_{\rm SN} + \chi^2_{\rm BAO} + \chi^2_{\rm CC}$. That is all there is to "combining data".
</p>

<h4 id="Nuisance">Step 2: nuisance parameters</h4>
<p>
Sometimes the model contains parameters that we don't care about but don't know, like the supernova absolute magnitude $M$. Such parameters are called <i>nuisance parameters</i>. The honest thing is to treat them as free parameters and integrate (marginalise) over them at the end. For $M$ this integral can be done analytically, because $M$ enters as a constant shift of all the magnitudes. Writing $\Delta_i = m_i^{\rm obs} - \mu_i(\vec{p})$ (i.e. the residual <i>without</i> $M$) and integrating $e^{-\chi^2/2}$ over $M$ with a flat prior gives (up to a constant)
$$\chi^2_{\rm SN}(\vec{p}) = A - \frac{B^2}{F},\qquad A = \Delta^TC^{-1}\Delta,\quad B = \sum_{ij}(C^{-1})_{ij}\Delta_j,\quad F = \sum_{ij}(C^{-1})_{ij},$$
where $C$ is the covariance matrix.
Derive this yourself (complete the square in $M$); it is a nice exercise. Note that $h$ drops out completely: this is the mathematical way of saying that supernovae alone do not measure $H_0$. For BAO we handle the unknown $r_d$ by fitting the product $h\,r_d$ as an extra parameter, which is the same idea.
</p>

<h4>Step 3: from likelihood to posterior</h4>
<p>
What we really want is the probability of the parameters given the data. Bayes' theorem gives
$$P(\vec{p}\,|\,{\rm data}) \propto \mathcal{L}(\vec{p})\,\pi(\vec{p}),$$
where $\pi(\vec{p})$ is the <i>prior</i>: what we knew before looking at the data. We use flat priors in generous ranges (the posterior is zero outside them), plus physical requirements such as $E^2(a) \gt 0$ for all $a$ in the range we need. The point with the largest likelihood (smallest $\chi^2$) is the <b>best fit</b>. The posterior tells us how far from it we can go and still be compatible with the data.
</p>
<p>
With one or two parameters you could compute $\chi^2$ on a grid and look at it. With three or more parameters a grid becomes very expensive ($100^d$ evaluations), and this is where Markov chain Monte Carlo comes in.
</p>

<h4>Step 4: the Metropolis algorithm (MCMC)</h4>
<p>
The idea of MCMC is to produce a long list (a <i>chain</i>) of parameter points $\vec{p}_1, \vec{p}_2, \ldots$ such that the density of points in any region is proportional to the posterior there. Once you have such a list, all questions are answered by counting: the histogram of the $h$ values in the chain <i>is</i> the posterior of $h$. The simplest algorithm that does this is the Metropolis algorithm:
<ol>
  <li>Start at some point $\vec{p}$ and compute $\chi^2(\vec{p})$.</li>
  <li>Propose a new point $\vec{p}^{\,\prime} = \vec{p} + \delta\vec{p}$, where $\delta\vec{p}$ is a random Gaussian step (step size $s_i$ in each parameter direction).</li>
  <li>If $\vec{p}^{\,\prime}$ is outside the prior, reject it. Otherwise compute $\chi^2(\vec{p}^{\,\prime})$ and accept the new point with probability $\min\left(1, e^{-(\chi^2(\vec{p}^{\,\prime}) - \chi^2(\vec{p}))/2}\right)$: always accept if the fit got better, and sometimes accept if it got worse (in practice: draw a uniform random number $u$ in $[0,1]$ and accept if $u \lt e^{-\Delta\chi^2/2}$).</li>
  <li>If accepted, set $\vec{p} = \vec{p}^{\,\prime}$. <b>Whether accepted or not, write the current point $\vec{p}$ to the chain.</b> A rejected step means the current point is written again. This is essential: points in high-likelihood regions are "sticky" and appear many times, and that is exactly how the chain gets more weight there. If you only write accepted points the posterior comes out wrong (too wide, and shifted towards low-likelihood regions).</li>
  <li>Go back to 2 and repeat many times ($10^4$-$10^5$ steps).</li>
</ol>
Some practical points:
<ul>
  <li><b>Step size and acceptance rate.</b> If the steps are too small almost everything is accepted but the chain moves very slowly; if they are too large almost everything is rejected. Aim for an acceptance rate of roughly $20$-$40\%$. A good start is a step size of about the expected error of each parameter.</li>
  <li><b>Adaptive proposal.</b> Parameters are often strongly correlated (the posterior is a long thin "banana"), and steps along the parameter axes then mix badly. A simple and very effective fix: after a short first run, compute the covariance matrix $\Sigma$ of the points in the chain and from then on draw the steps from a Gaussian with covariance $(2.38^2/d)\,\Sigma$, where $d$ is the number of parameters. (Use a Cholesky decomposition $\Sigma = LL^T$ and take $\delta\vec{p} = (2.38/\sqrt{d})\,L\vec{g}$ with $\vec{g}$ a vector of independent standard normal numbers.) Only update $\Sigma$ during the burn-in; keep the proposal fixed while you collect the samples you use.</li>
  <li><b>Burn-in.</b> The first part of the chain remembers where you started. Throw away the first part (e.g. $10$-$30\%$, or until $\chi^2$ has dropped to its typical value) before you analyse the chain.</li>
  <li><b>Work with $\chi^2$ (or $\ln\mathcal{L}$), never $\mathcal{L}$ itself.</b> $e^{-\chi^2/2}$ with $\chi^2 \sim 1500$ is zero in double precision.</li>
</ul>
</p>

<h4>Step 5: has the chain converged?</h4>
<p>
A chain is only useful if it has explored the whole posterior. Two simple checks:
<ul>
  <li><b>Several chains.</b> Run 4 chains from different random starting points. If they have converged they give the same means and widths. The Gelman-Rubin statistic compares the spread <i>between</i> the chain means with the spread <i>within</i> each chain: $R = \sqrt{\hat V/W}$ with $W$ the mean of the chain variances, $B$ the variance of the chain means times the chain length $n$, and $\hat V = \frac{n-1}{n}W + \frac{B}{n}$. A common requirement is $R - 1 \lt 0.01$ for every parameter.</li>
  <li><b>Effective number of samples.</b> Consecutive points in a chain are strongly correlated, so $10^4$ points are not $10^4$ independent samples. The autocorrelation time $\tau$ (how many steps it takes to "forget") gives the effective number $N_{\rm eff} = N/\tau$. You want at least a few hundred effective samples for good histograms. The Python package <a href="https://emcee.readthedocs.io/en/stable/tutorials/autocorr/" style="display: inline">emcee</a> has a function to estimate $\tau$ from a chain.</li>
</ul>
Report these numbers in your paper.
</p>

<h4>Step 6: from chain to results</h4>
<p>
<ul>
  <li><b>1D results.</b> Make the histogram of each parameter (this is the <i>marginalised</i> posterior: you have automatically integrated over all the other parameters). Quote the mean and standard deviation, or better the median and the $68\%$ interval between the 16th and 84th percentiles of the samples.</li>
  <li><b>2D results.</b> Plot contours in the plane of two parameters that contain $68\%$ and $95\%$ of the samples. Packages like GetDist or corner make these "triangle plots" (all 1D histograms on the diagonal, all 2D contours below) in one line.</li>
  <li><b>Derived parameters.</b> For any quantity that depends on the parameters, like $\Omega_{\Lambda 0}$, $t_0$ or $q_0$, compute it for every point in the chain; the histogram of those values is its posterior. This is one of the big advantages of MCMC.</li>
</ul>
A remark on a recipe you may see (and that was used on this page in earlier years): taking all points with $\chi^2 - \chi^2_{\rm min} \lt 3.53$ as the "$1\sigma$ region". The number 3.53 is the right threshold for the joint region of all <i>three</i> parameters together, which is not the same as the $68\%$ contour of two of them after marginalising over the third. Use the contours of the sample density instead.
</p>

<h4>Step 7: is the fit any good?</h4>
<p>
The best fit is the point in the chain with the lowest $\chi^2$ (you can refine it with a minimiser, but this is usually not needed). If the model is right and the errors are right, $\chi^2_{\rm min}$ follows a $\chi^2$ distribution with $\nu = N - k$ degrees of freedom ($N$ data points, $k$ fitted parameters), which has mean $\nu$ and standard deviation $\sqrt{2\nu}$. So $\chi^2_{\rm min}/\nu \approx 1$ is a good fit, $\chi^2_{\rm min}/\nu \gg 1$ means the model (or the errors) is wrong, and $\chi^2_{\rm min}/\nu \ll 1$ usually means the errors are overestimated. The <i>p-value</i>, the probability of getting a $\chi^2$ at least this large by chance (e.g. <tt>scipy.stats.chi2.sf(chi2min, nu)</tt>), makes this precise.
</p>

<h4 id="ModelComparison">Step 8: comparing models</h4>
<p>
A model with more parameters always fits at least as well as a simpler model it contains (wCDM with $w = -1$ is $\Lambda$CDM), so a lower $\chi^2_{\rm min}$ alone is not enough. Is the improvement larger than what you would expect from just adding freedom? Simple and widely used measures that penalise extra parameters are the Akaike and Bayesian information criteria
$${\rm AIC} = \chi^2_{\rm min} + 2k,\qquad {\rm BIC} = \chi^2_{\rm min} + k\ln N.$$
The model with the lower value is preferred. As a rule of thumb, a difference of less than 2 is not significant, 2-6 is positive evidence, and more than 10 is very strong evidence. For nested models (one extra parameter), $\sqrt{\Delta\chi^2}$ is roughly the number of "sigmas" by which the simpler model is disfavoured.
</p>


<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Testing">Testing your code</h1>
</header>
<hr/>

<p>
The most important thing about coding is to test your code. There are always bugs and more bugs. The more tests you have the better. Here are some tips (which does not cover everything) about things you can do to ensure that your code is working correctly:
</p>

<p>
Print out the variables you entered (and the ones you computed) and check that they are set correctly inside the class. You can use the info() method for this (just add whatever you want to print here). A more concrete test is to compute the sum of all the density parameters today. Check that this sum is $1$ (or very close to $1$). This tests fails if you failed to initialize the parameter correctly. Try evaluating the function you have made and check that they work and give reasonable results.
</p>

<p>
For testing $\eta$: you can show analytically that in the radiation dominated era (when you can ignore energy in matter and dark energy so that $H^2 \propto 1/a^4$) then we have $\eta \simeq \frac{c}{\mathcal{H}}$. Plot $\eta \mathcal{H}/c$ and show that it converges to $1$ the further back in time you go. A more direct test is to compute and spline $\eta$ and use the spline-routines to get $\eta'$ and check that $\frac{\eta'\mathcal{H}}{c} \equiv 1$. 
</p>

<p>
For testing $\mathcal{H}$ and it derivatives: you can derive an expression for what $\frac{\mathcal{H}^\prime}{\mathcal{H}}$ should be when the Universe is dominated by a fluid with equation of state $w$. Check that you get results that agrees with the expectations in the radiation, matter and dark energy dominated regimes (or run the code with only one energy component having non-zero $\Omega$ at the time and check that you get the expected result). Do a similar thing with $\frac{\mathcal{H}^{\prime\prime}}{\mathcal{H}}$.
</p>

<p align="center">
<img src="images/fid_m1_Hp.png" width="45%"><img src="images/fid_m1_eta.png" width="45%"><br>
<img src="images/fid_m1_etaHp.png" width="45%"><img src="images/fid_m1_Hp_derivatives.png" width="45%"><br>
<img src="images/fid_m1_omegas.png" width="45%"><img src="images/fid_m1_distances.png" width="45%"><br>
<ul></ul>
Figure 2: Plots to compare your results to, all for the fiducial cosmology: $h = 0.674$, $\Omega_{b0} = 0.05$, $\Omega_{\rm CDM 0} = 0.267$, $\Omega_{k0} = 0$, $T_{\rm CMB 0} = 2.7255$ K, $N_{\rm eff} = 3.046$, $Y_p = 0.245$, reionization at $z = 8$ ($\Delta z = 0.5$) with helium reionization at $z = 3.5$, $A_s = 2.1\cdot 10^{-9}$, $n_s = 0.965$ ($k_{\rm pivot} = 0.05$/Mpc). We show $\mathcal{H}(x)$, $\eta(x)$, $\eta\mathcal{H}/c$, the derivatives $\mathcal{H}'/\mathcal{H}$ and $\mathcal{H}''/\mathcal{H}$ with their analytic plateaus, the density parameters and the distances. Dotted vertical lines mark matter-radiation equality, the start of acceleration and today. You can also use the <a href="calc.php" style="display: inline">online calculator</a> to compute the background for any parameters and download the data.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Appendix">Appendix</h1>
</header>
<hr/>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="More">Appendix: More things one can compute...</h3>
</header>
<hr/>

<p>
These things are optional, but here are some extra things one can compute.
</p>

<p>
<b>Scalefactor as function of time: </b> Once you have $t(x)$ (that we compute above) you can spline $(t(x), x)$ (opposed to $(x, t(x))$) to get the inverse function $x(t) = \log(a(t))$. This can be compared to the analytical approximation $a \propto t^{\frac{2}{3(1+w)}}$ for when the Universe is dominated by a fluid with equation of state $w$.
</p>

<p>
<b>Massive neutrinos:</b> 
We treat neutrinos as massless, however <a href="https://en.wikipedia.org/wiki/Neutrino_oscillation" style="display: inline">oscillation experiments</a> have revealed that neutrinos have a small mass $\lesssim 0.1$ eV (experiments are only sensitive to mass differences so we cannot tell exactly their masses - but the growth of structures is very sensitive to the sum of the masses). They are relativistic in the early Universe and non-relativistic close to today ($T_0 \sim 10^{-4}$ eV). Neutrinos decouple when they are still relativistic and consequently they maintain their distribution function $f\propto \frac{1}{e^{\frac{p}{T_\nu}}+1}$ with the temperature decreasing as $T_\nu = T_{\nu 0}/a$ where $T_{\nu 0} = (3.046/3)^{1/4}\cdot (4/11)^{1/3}T_{\rm CMB 0}$ (see problem set). The energy density of a single massive neutrino can be written
$$\frac{\rho_\nu}{\rho_{c0}} = \frac{\Omega_{\nu 0}}{a^4} \frac{B(y)}{B(0)}$$
where $\Omega_{\nu 0} = \frac{7}{8}\Omega_{\gamma 0}\left(T_{\nu 0}/T_{\rm CMB 0}\right)^4$ is the density parameter of a single massless neutrino species (neutrino plus antineutrino) and
$$B(y) \equiv \int_0^\infty \frac{x^2\sqrt{x^2 + y^2}}{e^{x}+1} dx$$
with $y(a) = \frac{m}{T_\nu(a)}$. If we have $N_\nu = 3$ neutrinos with mass $m_i$ the total energy density is likewise
$$\frac{\rho_\nu}{\rho_{c0}} = \frac{\Omega_{\nu 0}}{a^4} \sum_i\frac{B(y_i)}{B(0)}$$
When we have massless neutrinos $y\equiv 0$ and we get the expected result $\frac{\rho_\nu}{\rho_{c0}} = \frac{N_\nu\Omega_{\nu 0}}{a^4}$, i.e. $N_\nu\Omega_{\nu 0}$ is the total neutrino density parameter that we use in this project. On the other hand if $y\gg 1$ (the non-relativistic limit) then
$$B \approx y\int_0^\infty \frac{x^2}{e^{x}+1} dx$$
so $\rho_\nu \propto 1/a^3$. The amount of massive non-relativistic neutrinos (assuming all of them are non-relativistic today) is
$$\Omega_{m\nu 0} \approx \Omega_{\nu 0}\frac{\sum m_i}{T_{\nu 0}} \frac{\int_0^\infty \frac{x^2}{e^{x}+1}dx}{\int_0^\infty \frac{x^3}{e^{x}+1} dx}$$
and evaluating the integrals ($\frac{3\zeta(3)}{2}$ and $\frac{7\pi^4}{120}$) we get 
$$\Omega_{m\nu 0}h^2 = \frac{16\zeta(3)}{11\pi}\left(\frac{(k_bT_{\rm CMB 0})^3G({1 \rm eV})}{\hbar^3 c^5 (H_0/h)^2}\right)\frac{\sum m_i}{{1 \rm eV}}\left(\frac{N_{\rm eff}}{3}\right)^{3/4} = \frac{\sum m_i}{93.05 eV} \left(\frac{T_{\rm CMB 0}}{2.725 K}\right)^3 \left(\frac{N_{\rm eff}}{3.046}\right)^{3/4}$$
so for $T_{\rm CMB 0} = 2.725$ K, $N_{\rm eff} = 3.046$ and $h=0.674$ we get $\Omega_{m\nu 0} \approx \frac{\sum m_i}{42 {\rm eV}}$. This estimate assumes the distribution function is exactly the Fermi-Dirac one, however there are some tiny distortions produced when electrons and positrons annihilate after neutrinos have almost (but not fully) decoupled and a much more <a href="https://arxiv.org/abs/hep-ph/0506164" style="display: inline">detailed analysis</a> gives $93.14$ eV instead of $93.05$ eV (and $94.12$ eV if we assumed instantaneous decoupling with $N_{\rm eff} = 3$) so the result above is very accurate (to $0.1\%$).
</p>

<p>
Note that this lets us constrain the mass of the neutrinos directly from what we know about the background. We know that at most $\sim 0.3$ of the energy budget of our Universe is mass so it follows directly that $\sum m_i \lt 12$ eV. We can of course do much better than this with a more detailed analysis (the best constraints from cosmology today gives us $\sum m_i \lesssim 0.1-0.2$ eV), but it's remarkable that such a simple theoretical calculation like we did above is enough to get a constraint that is of the same order of magnitude as particle physics experiments can currently provide!

A common way of including neutrinos in a CMB code is to take $\Omega_{m\nu 0}$ as a free parameter, use this to compute $\sum m_i$ and compute the energy density from the above using $N_\nu$ neutrinos with mass $\sum m_i / N_\nu$. Alternatively take in the three masses directly. Also note that with massive neutrinos the total matter density parameter $\Omega_{M 0} = \Omega_{b 0} + \Omega_{\rm CDM 0} + \Omega_{m\nu 0}$. Why we don't bother to include the mass of the neutrinos will become more clear when we do perturbations - it's significantly harder with massive neutrinos as we are forced to sample the full $p$-dependence of the distribution function and then integrate it to just get things like the number density or energy density perturbations.
</p>
<!--
$\frac{153\zeta(3)}{7\pi^4} \Omega_{\nu 0}h^2\frac{c^2}{k_b T_{\nu 0}} = 1/m_*$
-->

<script id="script">
  var url = 'pdfs/ast5220_milestone_1_2027.pdf';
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

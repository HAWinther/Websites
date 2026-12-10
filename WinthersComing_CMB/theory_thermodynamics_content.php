<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#thermo">1. Thermodynamics and statistical mechanics</a><br>
<a href="#distfunc" class="toc-sub">1.1 Distribution function</a><br>
<a href="#boltzgr" class="toc-sub">1.2 Boltzmann equation in general relativity</a><br>
<a href="#moments" class="toc-sub">1.3 Moments of the Boltzmann equation</a><br>
<a href="#bsmooth" class="toc-sub">1.4 Boltzmann equation in a smooth Universe</a><br>
<a href="#bndens" class="toc-sub">1.5 Boltzmann equation for the number density in a smooth Universe</a><br>
<a href="#decoup" class="toc-sub">1.6 Decoupling, freeze-out and the Saha approximation</a><br>
<a href="#history">2. Thermal history of the Universe</a><br>
<a href="#recon" class="toc-sub">2.1 Recombination</a><br>
<a href="#optical" class="toc-sub">2.2 The optical depth and the visibility function</a><br>
<a href="#saha" class="toc-sub">2.3 Hydrogen Recombination: Saha approximation</a><br>
<a href="#peebles" class="toc-sub">2.4 Hydrogen Recombination: Peebles equation</a><br>
<a href="#reconsummary" class="toc-sub">2.5 Summary</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="thermo">Thermodynamics and statistical mechanics</h1>
</header>
<hr/>

<p>
Here is a brief summary of the thermodynamics / statistical mechanics we need in this course. For more details see <a href="pdfs/baumann.pdf" style="display: inline">Baumann</a> (for equilibrium and close to equilibrium thermodynamics in an expanding Universe) and Dodelson (for the out of equilibrium thermodynamics and the treatment of the Boltzmann equation). If you want a more basic introduction to statistical mechanics see for example <a href="https://www.youtube.com/watch?v=D1RzvXDXyqA" style="display: inline">Statistical mechanics lectures by Leonard Susskind</a> on YouTube. 
</p>

<p>
The Universe contains an enormous number of particles and photons that interact with each other in complicated ways. Such interactions (like a proton catching an electron and becoming a hydrogen atom) are very important to take into account in order to understand how our Universe evolves. Obviously we cannot follow each and every one of the particles, so to describe the Universe we need a statistical framework that can describe large collections of particles while including the effect of interactions. This is where statistical mechanics and thermodynamics come into play in cosmology and in particular the Boltzmann equation which describes the statistical behaviour of a thermodynamic system out of thermal equilibrium. The key quantity in the Boltzmann formalism is the distribution function.
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="distfunc">Distribution function</h2>
</header>
<hr/>

<p>
The <a href="https://en.wikipedia.org/wiki/Boltzmann_equation#The_phase_space_and_density_function" style="display: inline">distribution function</a> $f(t, \vec{x}, \vec{p})$ tells us how many particles (of a particular type - we have one distribution function for each species) we have in a small phase space volume (Video: <a href="https://www.youtube.com/watch?v=FsXPbmrL3nw" style="display: inline">Introduction to the distribution function in kinetic theory)</a>)
$$\Delta N = \frac{g}{(2\pi)^3} f(t, \vec{x}, \vec{p}) (\Delta \vec{x})^3 (\Delta \vec{p})^3$$
where $g$ is the number of internal degrees of freedom (spin/polarization). Why is this the "right" quantity to work with? We can obtain the usual macroscopic quantities (number-density, energy density, pressure) as weighted integrals (expectation values) over the distribution function:
$$n = \frac{g}{(2\pi)^3}\int f d^3p$$
$$\rho = \frac{g}{(2\pi)^3}\int Ef d^3p$$
$$P = \frac{g}{(2\pi)^3}\int \frac{p^2}{3E}f d^3p$$
and in general the average of some quantity $Q$ is given as
$$\left\lt Q \right\gt = \frac{1}{n}\frac{g}{(2\pi)^3}\int Q f d^3 p = \frac{\int Q f d^3 p}{\int f d^3 p}$$
In thermal equilibrium it turns out the distribution function has a simple form that allows us to compute what $n,\rho,P$ are as functions of temperature and going beyond thermal equilibrium we can find how the distribution function evolves by solving the Boltzmann equation
$$
\frac{df_{\rm particle~A}}{dt} = C_{\rm interactions}(f_{\rm particle~A},f_{\rm particle~B},\ldots)
$$
where the right hand side contains information about interactions (inputs from quantum field theory). This is what makes it perfect for the job!
</p>

<!--
<p>
The formulas above are all we need when looking at what happens in a smooth Universe, but later on when looking at perturbation theory we will need the general expression for the full energy momentum tensor which is given by
$$
T^\mu_\nu = \frac{g}{(2\pi)^3} \int \frac{dP_1 dP_2 dP_3}{\sqrt{-\det g}} \frac{P^\mu P_\nu}{P^0} f
$$
where $P^\mu = \frac{dx^\mu}{d\lambda}$ is the 4-momentum and $\det g$ is the determinant of the metric. For now you don't need to care too muc about this, we'll get back to this when we get to that point.
</p>
-->

<p>
As mentioned above, in thermal equilibrium the distribution function is known and takes the simple form
$$f = \left(e^{\frac{E-\mu}{T}} \pm 1\right)^{-1}$$
where $E =\sqrt{p^2 + m^2}$ is the relativistic energy relation, $\mu$ is the <a href="https://en.wikipedia.org/wiki/Chemical_potential" style="display: inline">chemical potential</a>, $T$ is the temperature of the system and $-$ is for bosons like photons (<a href="https://en.wikipedia.org/wiki/Bose%E2%80%93Einstein_statistics" style="display: inline">Bose-Einstein distribution</a>) and $+$ is for fermions like electrons (<a href="https://en.wikipedia.org/wiki/Fermi%E2%80%93Dirac_statistics" style="display: inline">Fermi-Dirac distribution</a>). The exact form of the chemical potential (in general temperature dependent) will not play a big role in this course, but its important to know a few key facts:
<ul>
<li>The chemical potential of a species is energy that can be absorbed or released due to a change of the particle number of the given species, e.g. in a chemical reaction or phase transition.</li>
<li>If we have an interaction $1+2\leftrightarrow 3+4$ then in chemical equilibrium the chemical potential of each of the species involved has to satisfy $\mu_1 + \mu_2 = \mu_3 + \mu_4$</li>
<li>$\mu = 0$ for photons. This is a consequence of the definition and the fact that photon numbers are not conserved</li>
<li>The chemical potential of an antiparticle is minus that of a particle. This is a consequence of the former two points: the interaction $a + \overline{a} \leftrightarrow \gamma + \gamma$ gives $\mu + \overline{\mu} = 0 + 0$ so $\overline{\mu} = -\mu$.</li>
</ul>
If you want a more detailed overview of this quantity see e.g. Video: <a href="https://www.youtube.com/watch?v=GKPLE3i4EKY" style="display: inline">Lecture Chemical Potential</a>
</p>

<p>
In the low temperature limit both these distributions approach the classical <a href="https://en.wikipedia.org/wiki/Maxwell%E2%80%93Boltzmann_statistics" style="display: inline">Maxwell-Boltzmann distribution</a>
$$f \approx e^{-\frac{E-\mu}{T}}$$
For our study of recombination in this course this approximation is excellent.

<!--
Example: the air molecules in the room follow a Maxwell-Boltzmann distribution. The energy of the molecules is (non-relativistic) $E = \frac{1}{2}mv^2$ so we can compute the root-mean-square velocity of the molecules as
$$\left\lt v^2\right\gt = \frac{\int_0^\infty v^2 e^{-\frac{mv^2}{2k_bT}} (4\pi v^2) dv}{\int_0^\infty e^{-\frac{mv^2}{2kT}}(4\pi v^2) dv} = \frac{3 k_bT}{2 m}$$
The calculation can then be used to <a href="https://en.wikipedia.org/wiki/Kinetic_theory_of_gases#Pressure_and_kinetic_energy" style="display: inline">derive</a> the ideal gas law $PV = Nk_bT$.
-->
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="boltzgr">Boltzmann equation in general relativity</h2>
</header>
<hr/>

<p>
The <a href="https://en.wikipedia.org/wiki/Boltzmann_equation" style="display: inline">Boltzmann equation</a> tells us how the distribution function of some particle species evolves. This is a beast: it depends on time $t$, position $\vec{x}$ and momentum $\vec{p}$ so it is a seven-dimensional function. Not always easy to work with, but it is a very general framework that allows us to construct a macroscopic description from knowledge of the (stochastic) microscopic interactions that takes place.
</p>

<p>
The general relativistic Boltzmann equation reads (note that Dodelson simplifies the discussion of this by phrasing it directly in term of $\frac{df}{dt}$. The difference to this is a factor $\frac{dt}{d\lambda} = P^0 \sim p$ which he has included in his definition of the collision term which has a prefactor $1/p$ compared to what we have here)
$$\frac{df}{d\lambda} = C(f)$$
where $\lambda$ is an affine parameter and $C$ is the <a href="https://en.wikipedia.org/wiki/Boltzmann_equation#The_collision_term_(Stosszahlansatz)_and_molecular_chaos" style="display: inline">collision term</a> which contains information about interactions.
</p>

<p>
Introducing <a href="https://en.wikipedia.org/wiki/Phase_space" style="display: inline">phase space</a> coordinates ($x^\mu, P^\mu$), where $x^\mu$ is the position spacetime-coordinates and $P^\mu = \frac{dx^\mu}{d\lambda}$ is the momentum-coordinates that satisfy $g_{\mu\nu}P^\mu P^\nu = -m^2$ and follows the geodesic equation
$$\frac{dP^\mu}{d\lambda} + \Gamma^\mu_{\alpha\beta}P^\alpha P^\beta = 0$$
We define the usual 3-momentum via $p^2 \equiv g_{ij}P^i P^j$ and the direction $\hat{p}^i \propto P^i$ normalized such that $\hat{p}^i\hat{p}^j\delta_{ij} = 1$. We also have the relativistic energy relation $E = \sqrt{p^2 + m^2}$. We will choose to work with $E$ and $\hat{p}$ instead of $\vec{p}$ as our variables. Both ways are equivalent and the reason for this split is convenience. Note that for photons we simply have $E = p$. 
</p>

<p>
The first thing we need is to express $P^0$ and $P^i$ in terms of $E,p,\hat{p}^i$ and the metric components. For this we can use the relations $p^2 \equiv g_{ij}P^i P^j$ and $g_{\mu\nu}P^\mu P^\nu = -m^2$. For example for a diagonal metric we find $P^0 = E(-g_{00})^{-1/2}$ and $P^i = p\hat{p}^i(g_{ii})^{-1/2}$. 
</p>

<p>
The distribution function depends on $(t,\vec{x},E,\hat{p})$ so we can expand the left hand side of the Boltzmann equation as
$$\frac{df}{d\lambda} = \frac{\partial f}{\partial t} \frac{dt}{d\lambda} + \frac{\partial f}{\partial x^i} \frac{dx^i}{d\lambda} + \frac{\partial f}{\partial E}\frac{dE}{d\lambda} + \frac{\partial f}{\partial \hat{p}^i}\frac{d\hat{p}^i}{d\lambda}$$
which gives
$$\frac{df}{d\lambda} = \frac{\partial f}{\partial t} P^0 + \frac{\partial f}{\partial x^i} P^i + \frac{\partial f}{\partial E}\frac{dE}{d\lambda} + \frac{\partial f}{\partial \hat{p}^i}\frac{d\hat{p}^i}{d\lambda}$$
and finally
$$\frac{df}{d\lambda} = P^0\left[\frac{\partial f}{\partial t} + \frac{\partial f}{\partial x^i} \frac{P^i}{P^0} + \frac{\partial f}{\partial E}\frac{1}{P^0}\frac{dE}{d\lambda} + \frac{\partial f}{\partial \hat{p}^i}\frac{1}{P^0}\frac{d\hat{p}^i}{d\lambda}\right]$$
Why did we do this? It's because when we know the distribution function we can easily compute the partial derivatives and the prefactors are just terms that tell us how the particles move in the Universe, i.e. these terms ($\frac{dE}{d\lambda}$ and $\frac{d\hat{p}^i}{d\lambda}$) are determined by the geodesic equation. The advantage of the chosen set of coordinates will be seen once we look at this equation to first order in perturbation theory we will see that the last term won't contribute as it is a second order term (photons don't change direction if there are no perturbations so this is a first order term and the distribution function in the smooth background does not depend on direction so this is also a first order term) so this makes the math a bit easier.
</p>

<p>
So how do we compute $\frac{dE}{d\lambda}$? We take the geodesic equation for $\mu = 0$ 
$$\frac{dP^0}{d\lambda} + \Gamma^0_{\alpha\beta} P^\alpha P^\beta = 0$$
which used with the expression for $P^0$ in terms of $E$ gives us an equation for $\frac{dE}{d\lambda}$ and the $i$'th component
$$\frac{dP^i}{d\lambda} + \Gamma^i_{\alpha\beta} P^\alpha P^\beta = 0$$
gives us an equation for $\frac{d\hat{p}^i}{d\lambda}$ (which turns out we won't need in this course, but it's useful to know how to derive this). One thing to note is that the derivative in the first term is a total derivative so we need to use that $\frac{dA(t,x)}{d\lambda} = \frac{\partial A(t,x)}{\partial t}P^0 + \frac{\partial A(t,x)}{\partial x^i}P^i$ when evaluating this in calculations (this is just the chain rule together with the definition of $P^\mu$).
</p>

<p>
The last ingredient we need to understand is the collision term. This is where most of the complications of the Boltzmann equation enters. The most common process we will encounter is a $1+2\leftrightarrow 3+4$ process (e.g. $e^- + \gamma \leftrightarrow e^- + \gamma$ or $p^+ + e^- \leftrightarrow H + \gamma$) and for particle type $1$ this then reads
$$\begin{align}
C(f_1) &amp;= \frac{1}{2}\int \frac{d^3p_2}{(2\pi)^32E_2}\int \frac{d^3p_3}{(2\pi)^32E_3}\int \frac{d^3p_4}{(2\pi)^32E_4} \times\\
&amp; \times |\mathcal{M}|^2 (2\pi)\delta(E_1 + E_2 - E_3 - E_4)(2\pi)^3 \delta^{(3)}(\vec{p}_1 + \vec{p}_2 - \vec{p}_3 - \vec{p}_4) \times \\
&amp; \times[f_3f_4(1\pm f_1)(1\pm f_2) - f_1f_2 (1\pm f_3)(1\pm f_4)]
\end{align}
$$
where $E_i = \sqrt{m_i^2 + p_i^2}$, $f_i = f_i(t,\vec{x},E_i,\hat{p}_i)$ and the $\pm$ is a $+$ for bosons and $-$ for fermions (these $1\pm f$ factors represents quantum effects like stimulated emission and Pauli blocking respectively - the latter being the fact that two fermions cannot be in the same quantum state; $|\mathcal{M}|^2$ is summed over the spins of all particles, and the overall normalisation of $C$ differs between textbooks, e.g. Dodelson writes $\frac{df}{dt} = \frac{1}{2E_1}\int\cdots$, which is the same as the expression above since $\frac{df}{d\lambda} = E_1\frac{df}{dt}$). To first order in perturbation theory these quantum effects will not be important and we can approximate $1\pm f_i \approx 1$. Note the form of the equation above: an integral over all the momenta involved in the process (apart from the momenta $p_1$ that we are considering), delta functions enforcing energy-momentum conservation, the <a href="https://en.wikipedia.org/wiki/Feynman_diagram" style="display: inline">Feynman amplitude</a> $|\mathcal{M}|^2$ describing the probability/efficiency of the interaction (this follows from quantum field theory calculations) and the two terms $f_3f_4$ and $-f_1f_2$ describing the interaction going to the left and right respectively (creation of particles $1$ and $2$ and destruction of particles $1$ and $2$). It's a beast of an equation, but its form is quite intuitive and its not hard to see how this should be generalized to other types of processes.
</p>

<p align="center">
<img src="images/yoda_collision_term.jpg" width="33%"><br>
Figure: we won't have time to cover the calculations of the different collision terms in this course and will take the results as input while focusing on the physical understanding; but see Dodelson Chapter 3 for how to deal with them — it's great practice to have worked through at least one of the calculations.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="moments">Moments of the Boltzmann equation</h2>
</header>
<hr/>

<p>
The distribution function provides a complete statistical description of the system in question, but can seem a bit abstract. The thermodynamical quantities we have much better intuition about like pressure, velocity, energy and number-density can be computed as weighted integrals of the distribution function:
$$n = \frac{g}{(2\pi)^3}\int f d^3p$$
$$\rho = \frac{g}{(2\pi)^3}\int Ef d^3p$$
$$P = \frac{g}{(2\pi)^3}\int \frac{p^2}{3E}f d^3p$$
The Boltzmann equation tells us how the distribution function evolves in time and <i>integrals of the Boltzmann equation</i>, i.e. integrals on the form $\int Q\frac{df}{d\lambda} d^3p = \int Q C d^3p $ for some function $Q$ of momenta, will tell us how the number density, velocity, velocity dispersion and so on evolve. This is as you can imagine super useful and its also helps with understanding the physics better as the distribution function can be a bit abstract while conservation equations (normal fluid equations) are something we have a lot more experience with.
</p>

<p>
Multiplying the Boltzmann equation by certain combinations of momenta and then integrating it over all momenta is called <i>taking moments</i> of the Boltzmann equation (this is similar to when we take moments of a random distribution in statistics). This will give us useful equations that generally describes conservation of certain quantities like mass, momentum, energy and so on. 
</p>

<p>
To see how this works let's simplify and forget about general relativity for a moment and focus on a fluid of non-relativistic particles moving under Newtons laws. We have a set of particles with mass $m$ that are affected by some forces $\vec{F}$. The equation of motion is good old $m\vec{a} = \vec{F}$ or in terms of the momentum $\frac{d\vec{p}}{dt} = \vec{F}$. Since velocity is just momentum over mass the fluid velocity is therefore the average of $\vec{v} = \frac{\vec{p}}{m}$ over the distribution function:
$$\vec{V} = \frac{1}{n}\frac{g}{(2\pi)^3}\int \frac{\vec{p}}{m} f d^3 p$$
Having introduced this let's look at the Boltzmann equation. The Boltzmann equation (ignoring collisions) for the distribution function of our particles $f = f(t,\vec{x},\vec{p})$ can be written
$$\frac{df}{dt} = \frac{\partial f}{\partial t} + \frac{\partial f}{\partial \vec{x}} \cdot \frac{d\vec{x}}{dt}+ \frac{\partial f}{\partial \vec{p}} \cdot  \frac{d\vec{p}}{dt} = 0$$
We can simplify this a bit by using the equation of motion for the particles making up the fluid: $\frac{d\vec{x}}{dt} = \frac{\vec{p}}{m}$ and $\frac{d\vec{p}}{dt} = \vec{F}$. We will also simplify the notation a bit by introducing the gradient $\nabla_x = \frac{d}{d\vec{x}}$ and similar for $\vec{p}$ which gives us
$$\frac{\partial f}{\partial t} + \nabla_x f \cdot \frac{\vec{p}}{m}+ \nabla_p f \cdot \vec{F} = 0$$
Now we multiply this equation by some quantity $Q = Q(\vec{p})$ depending on momenta and integrate it over all momenta. We will start by doing it for a general $Q$ and then specify to some concrete examples in the end. When we integrate the first term in the Boltzmann equation is simply
$$\frac{g}{(2\pi)^3}\int \frac{\partial f}{\partial t} Q d^3p = \frac{\partial}{\partial t}(n\left\lt Q\right\gt)$$
since we can pull the derivative outside the integral as $Q$ has no explicit time-dependence + we used the definition of the average. For the second term the same holds true for $x$ so
$$\frac{g}{(2\pi)^3}\int Q \nabla_x f \cdot \frac{\vec{p}}{m} d^3p =  \nabla_x\cdot (n\left\lt \frac{Q\vec{p}}{m}\right\gt)$$
For the third term we note that the force only depends on position so can be pulled out of the integral and it becomes
$$\frac{g}{(2\pi)^3} \int Q\nabla_p f \cdot \vec{F} d^3p = -\frac{g}{(2\pi)^3} \int f \nabla_p Q d^3p \cdot \vec{F} = -(n\left\lt \nabla_p Q \right\gt) \cdot \vec{F}$$
where we performed an integration by parts to move the $\nabla_p$-derivative over to the $Q$-term. Putting it all together we get
$$\frac{\partial}{\partial t}(n\left\lt Q\right\gt) + \nabla_x\cdot (n\left\lt \frac{Q\vec{p}}{m}\right\gt) - (n\left\lt \nabla_p Q \right\gt) \cdot \vec{F} = 0$$
Now we can start to look at some simple cases and extract some useful equations. If we take $Q=1$ then we get
$$\frac{\partial n}{\partial t} + \nabla_x\cdot (n\vec{V}) = 0$$
Finally something we recognize! This is the well-known <a href="https://en.wikipedia.org/wiki/Continuity_equation#Differential_form" style="display: inline">continuity equation</a> that describes conservation of particle number (conservation of mass). If we take $Q = \vec{p}_i$ (the $i$'th component of the momentum) then the equation becomes
$$\frac{\partial}{\partial t}(\rho \vec{V}_i) + \frac{\partial}{\partial x_j}(\rho \vec{V}_i\vec{V}_j) = - \frac{\partial}{\partial x_j}P_{ij}  + n\vec{F}$$
where $\rho = mn$ and $P_{ij} \equiv \rho\left\lt (\vec{V}-\vec{v})_i(\vec{V}-\vec{v})_j \right\gt$ is the so-called pressure tensor. To make it a bit more familiar this can further be massaged into (after using the continuity equation to simplify)
$$\frac{\partial \vec{V}}{\partial t} + (\vec{V} \cdot \nabla)\vec{V} = -\frac{\nabla_j P_{ij}}{\rho} + \frac{\vec{F}}{m}$$
This is the well-known <a href="https://en.wikipedia.org/wiki/Euler_equations_(fluid_dynamics)" style="display: inline">Euler equation</a> and describes conservation of momentum! <a href="https://en.wikipedia.org/wiki/Boltzmann_equation#Conservation_equations" style="display: inline">We could go further</a> and take $Q = \frac{p_ip_j}{2m}$ and get an equation for conservation of energy and there is no stop to the number of conservation equations we can extract. These equations have one annoying property: the equations for the $n$'th moment (taking $Q$ to be $n$ products of momenta $p_ip_j\cdots$) generally depends on the $n+1$'th moment! The mass equation tells us how the number density changes if we know the fluid velocity. The momentum equation tells us how the fluid velocity evolves however this requires knowledge of the velocity dispersion (in the pressure tensor) and so on and so on. The system usually never closes. However a good things is that in most systems of interest these higher order moments usually becomes smaller and smaller and we can often truncate this infinite hierarchy and get a closed system. We will encounter this later in the course.
</p>

<p>
The two equations we mention above, the continuity equation and the Euler equation, will play a big role in this course so remember them and remember what they represent physically as being conservation laws for mass and momentum. A lot of what we will do with the Boltzmann equation in this course will be the same as is done above just for the case of particles and photons in an expanding Universe described by General Relativity. This complicates the algebra a bit, but the physics is largely the same (though we will also get some GR specific effects) so keep these examples in mind.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="bsmooth">Boltzmann equation in a smooth Universe</h2>
</header>
<hr/>

<p>
In a smooth Universe - as long as the particles remain in thermal equilibrium with the thermal bath - the collision term is zero. The distribution function only depends on $p$ and $t$ (isotropy and homogenity = no directional or positional dependence).
For photons moving in the FLRW metric we have
$$P^0 = E$$
$$P^i = p\hat{p}^i a^{-1}$$
These follow from the general diagonal-metric formula above with $g_{00}=-1$ and $g_{ii}=a^2$.
where $E=p$. The geodesic equation reads
$$\frac{dE}{d\lambda} = -\Gamma^0_{\alpha\beta} P^\alpha P^\beta$$
Evaluating the right hand side the Boltzmann equation becomes
$$\frac{df}{d\lambda} = P^0\left[\frac{\partial f}{\partial t} + \frac{\partial f}{\partial E}\frac{1}{E}\frac{dE}{d\lambda}\right] = 0$$
and this reduces to
$$\frac{1}{T}\frac{dT}{dt} = -\frac{1}{a}\frac{da}{dt}$$
The solution is a fact we already know: $T \propto 1/a$.
</p>

<p>
What about the integrated Boltzmann equation (taking the 0'th moment)? In the absence of interactions this simply becomes (see exercise)
$$\frac{1}{a^3}\frac{d(n a^3)}{dt} = 0 \implies n \propto \frac{1}{a^3}$$
and as we would have expected from the example in the previous section this describes conservation of mass (number of particles), but here in an expanding Universe. In the next section we'll look at what this becomes when we finally include some interactions. What about higher moments? The first order moment is to multiply by the momentum and integrate, but for a smooth Universe this gives us nothing interesting (there are no peculiar velocities by definition so we just gets $0=0$). 
</p>

<p>
See <a href="pdfs/baumann.pdf" style="display: inline">Baumann</a> for a more complete discussion.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="bndens">Boltzmann equation for the number density in a smooth Universe</h2>
</header>
<hr/>

<p>
The Boltzmann equation can describe any type of interaction. However in cosmology the main type of interaction that we will encounter is a so-called  $1+2\leftrightarrow 3+4$ process. Some simple examples are electron-position annihilation / pair-production $e^- + e^+ \leftrightarrow \gamma + \gamma$ or hydrogen recombination / ionization $e^- + p^+ \leftrightarrow H + \gamma$. For such a process the Boltzmann equation in a smooth Universe can be written on the form
$$\frac{1}{a^3}\frac{d(n_1 a^3)}{dt} = -\alpha n_1n_2 + \beta n_3n_4$$
where $\alpha = \left&lt;\sigma v\right&gt;$ is the <i>thermally averaged cross-section</i> coming from the collision term. A full derivation from the collision term gives you what $\beta$ is, but we can see what it has to be in terms of $\alpha$ just from studying this equation. If we are in equilibrium then the left hand side vanishes and so must the right hand side. $n_i$ takes their equilibrium values so
$$\beta = \alpha \left(\frac{n_1n_2}{n_3n_4}\right)_{\rm eq}$$
and we get
$$\frac{1}{a^3}\frac{d(n_1 a^3)}{dt} = -\left&lt;\sigma v\right&gt;  \left(n_1n_2 - n_3 n_4 \left(\frac{n_1n_2}{n_3n_4}\right)_{\rm eq}\right)$$
This equation is very important and will play a big role in this course. Some examples of interactions of this type that we will encounter are
$$e^- + p^+ \rightleftharpoons e^- + p^+$$
$$e^- + \gamma \rightleftharpoons e^- + \gamma$$
$$e^- + p^+ \rightleftharpoons H + \gamma$$
The first one, Coulomb scattering, is key to keeping electrons and protons in equilibrium with each other (this is this interactions main "job" in cosmology). The second one, Thomson scattering, is key for understanding the CMB as its the main form of scattering of CMB photons (we also have the same interaction with protons, but the interactions efficiency is $\propto 1/m^2$ and electrons are much less massive than protons) and the last one described how electrons and protons can go together and from a hydrogen atom (and the reverse: how light hitting a hydrogen atom can ionize it) and will be crucial for understanding how the Universe became transparent via a process we call recombination. There are many more, but most these ones are for sure the most important ones for our purposes. For each of these interactions there is a corresponding cross-section $\left&lt;\sigma v\right&gt;$ given by QFT that we (luckily; though its a very nice calculation that you learn how to do if you take a QFT course) will just take the result from and use for our purposes of understanding the CMB.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="decoup">Decoupling, freeze-out and the Saha approximation</h2>
</header>
<hr/>

<p>
The Boltzmann equation we introduced in the previous section
$$\frac{1}{a^3}\frac{d(n_1 a^3)}{dt} = -\left&lt;\sigma v\right&gt;  \left(n_1n_2 - n_3 n_4 \left(\frac{n_1n_2}{n_3n_4}\right)_{\rm eq}\right)$$
can be rewritten on a more suggestive form
$$\frac{1}{n_1a^3}\frac{d(n_1 a^3)}{d x} = - \frac{\Gamma_1}{H}\left(1 - \frac{n_3 n_4}{n_1n_2} \left(\frac{n_1n_2}{n_3n_4}\right)_{\rm eq}\right)$$
where $\Gamma_1 \equiv n_2\left&lt;\sigma v\right&gt;$ is the interaction rate, $H$ the expansion rate and the second factor just tells us how close we are to equilibrium. Lets try to understand the solution of this general equation a bit better which will reveal a few concepts like <a href="https://en.wikipedia.org/wiki/Decoupling_(cosmology)" style="display: inline">decoupling</a> and <a href="https://en.wikipedia.org/wiki/Relic_abundance" style="display: inline">freeze-out</a> that will be very useful later on. 

If $\Gamma_1 \gg H$ then the prefactor on the right hand side is huge and the system is efficiently driven towards chemical equilibrium. This is not hard to see from the form of the equation and is also easy to understand physically: if the interaction rate is large relative to the expansion rate of the Universe then we have many interactions in the time it takes the Universe to double in size and we are easily able to maintain equilibrium $n_i \approx n_i^{\rm eq}$ even though the number density of each species gets smaller and smaller. 

However this cannot last forever. Remember that the equilibrium distribution for massive particles $n_i^{\rm eq} \propto e^{-\frac{m}{T}}$ gets exponentially suppressed when the temperature goes down (so if equilibrium had lasted we would have no more massive particles left in the Universe today). 

Thus the equilibrium we have must eventually fail. Once $\Gamma_1$ drops below $H$ then the interactions are no longer efficient enough to maintain equilibrium and we say that it <i>decouples</i>. After it decouples the interaction is no longer relevant so knowing when ($\Gamma_1 \sim H$) this happens already gives us important information. If a particle species has no more efficient interactions that ties it to the rest of the primordial plasma then it can no longer stay in equilibrium with it and will evolve on its own like all the other stuff wasn't there (and if anything happens in the plasma that changes, say, its temperature then that change will not be reflected in stuff that has decoupled - see the problem of computing the neutrino temperature today for an example).

As we reach $\Gamma_1 \ll H$ the right hand side is practically zero and in this regime the equation reduces to $\frac{d(n_1 a^3)}{d x} \approx 0 \implies n_1 \propto 1/a^3$ which is just normal volume dilution in an expanding Universe (i.e. the number of particles in a co-moving volume stays constant, its the physical volume that gets bigger $\propto a^3$) which is what we would expect if there was no interactions at all. When this happens for a massive particle species we say that it <i>freezes out</i>. The evolution is exponential decay of $n_1 a^3$ until decoupling, $\Gamma_1 \sim H$, and then it flattens out and leaves us with a freeze-out abundance $n_1a^3 \approx $ constant. Computing this freeze-out abundance accurately typically requires a numerical solution of the Boltzmann equation (though we shall see an example of dark matter production where we can do some analytical estimates).

We will encounter freeze-out in two main situations 1) when we look at recombination we will see that not all of the free electrons and protons will end up in atoms 2) freeze-out is one of the most common production mechanisms for producing dark matter (for example <a href="https://en.wikipedia.org/wiki/Weakly_interacting_massive_particles" style="display: inline">WIMPs</a>).
</p>

<p>
The discussion above shows how we can qualitatively understand the solution to the Boltzmann equation, but we can also get a bit more quantitative understanding by extracting a very useful equation. Recall that if the interactions are efficient then we will be close to equilibrium and $\left(1 - \frac{n_3 n_4}{n_1n_2} \left(\frac{n_1n_2}{n_3n_4}\right)_{\rm eq}\right) \approx 0$. This gives us to the <a href="https://en.wikipedia.org/wiki/Saha_ionization_equation" style="display: inline">Saha approximation</a>
$$\frac{n_1n_2}{n_3n_4} \approx \left(\frac{n_1n_2}{n_3n_4}\right)_{\rm eq}$$
and the right hand side we know how to compute in terms of the temperature and the particle masses. This equation tells us that each of the $n_i$'s may change, but this particular combination must stay roughly constant. One of the most important interaction we will encounter in this course is $e^- + p^+ \leftrightarrow H + \gamma$ and we will use this equation to tell us how the number density of free electrons will evolve in time, i.e. how fast the Universe goes from a plasma to a transparent Universe with atoms. The Saha approximation is great in that it's simple, doesn't require detailed knowledge of the interactions (QFT calculations) and allows us to get a better understanding for how the number density evolves in the presence of interactions. However it can only do so much, it will eventually break down and when the Saha approximation is no longer valid then we have no other option than solving the full Boltzmann equation above to be able to accurately pin down the evolution (and for our purposes of using this to study recombination to understand the CMB, for which observables are now known to subpercent accuracy, we can no longer get away with simple approximation when confronting theories with data so we will do it properly). 
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="history">Thermal history of the Universe</h1>
</header>
<hr/>

<p>
Look through the slides below (or download the <a href="https://github.com/HAWinther/LectureNotes/blob/master/Theoretical_Cosmology_Lecture_2.pdf" style="display: inline">PDF</a> if it doesn't show) to get an overview over the thermal history of the Universe (the new stuff starts at page 14) and some key events like: 
<ul>
<li><a href="https://en.wikipedia.org/wiki/Inflation_(cosmology)" style="display: inline">Inflation and reheating</a> (we'll go through this later in the course)</li>
<li><a href="https://en.wikipedia.org/wiki/Electroweak_epoch" style="display: inline">Electroweak phase transition</a> <br>$T\sim 100$ GeV, $z\sim 10^{15}$, $x=\log a \sim -35$, $t\sim 10^{-12}$ sec</li>
<li><a href="https://en.wikipedia.org/wiki/Quark_epoch" style="display: inline">Quark hadron phase transition</a> <br>$T\sim 150$ MeV, $z\sim 10^{12}$, $x=\log a \sim -28$, $t\sim 10^{-5}$ sec</li>
<li><a href="https://en.wikipedia.org/wiki/Neutrino_decoupling" style="display: inline">Neutrino decoupling</a> <br>$T\sim 1$ MeV, $z\sim 10^{10}$, $x=\log a \sim -23$, $t\sim 1$ sec</li>
<li><a href="https://en.wikipedia.org/wiki/Electron%E2%80%93positron_annihilation" style="display: inline">Electron-positron annihilation</a> <br>$T\sim 0.5$ MeV, $z\sim 10^{9}$, $x=\log a \sim -21$, $t\sim 5$ sec. After neutrino decoupling at $T\sim1$ MeV the neutrinos no longer share in the entropy released when $e^+e^-$ pairs annihilate into photons. Entropy conservation in the photon-electron-positron fluid then gives $T_\gamma \propto (g_*)^{-1/3}\,a^{-1}$ before vs. after annihilation, leading to the ratio $T_\nu/T_\gamma = (4/11)^{1/3}\approx 0.714$ that persists to today.</li>
<li><a href="https://en.wikipedia.org/wiki/Big_Bang_nucleosynthesis" style="display: inline">Big Bang Nucleosynthesis (BBN)</a> <br>$T\sim 0.1$ MeV, $z\sim 10^{8}$, $x=\log a \sim -18$, $t\sim 180$ sec</li>
<li><a href="https://en.wikipedia.org/wiki/Recombination_(cosmology)" style="display: inline">Recombination</a> and the release of the <a href="https://en.wikipedia.org/wiki/Cosmic_microwave_background" style="display: inline">CMB</a> <br>$T\sim 0.3$ eV, $z\sim 1100$, $x=\log a \sim -7$, $t\sim 380{,}000$ years</li>
</ul>
</p>
<p>
For this course we won't go through and do the calculations for BBN (even though we have all the mathematical tools to do so — the Boltzmann language is great in that it is super general; see <a href="pdfs/baumann.pdf?page=72" style="display: inline">Baumann Chapter 3.3.4</a> for this). It is enough to know the events mentioned above and the key observational predictions: the primordial helium mass fraction $Y_p \approx 0.245$, the deuterium-to-hydrogen ratio D/H $\approx 2.5\times10^{-5}$, and tiny amounts of ${}^3$He and ${}^7$Li. These abundances depend sensitively on the baryon-to-photon ratio (equivalently $\Omega_b h^2$), making BBN one of the most powerful probes of the baryon content of the Universe. The agreement between the predicted and measured abundances (especially D/H) is one of the great successes of the hot Big Bang model. The next topic (recombination) we will go through in much more detail.
</p>

<p>
Even though we will not do the full BBN calculation, the basic estimate of the helium abundance only needs the tools from above:
<ul>
<li><b>Neutron-proton freeze-out.</b> Neutrons and protons are kept in equilibrium by weak interactions like $n + \nu_e \rightleftharpoons p + e^-$ and $n + e^+ \rightleftharpoons p + \overline{\nu}_e$. As long as these are efficient the Saha approximation gives $\left(\frac{n_n}{n_p}\right)_{\rm eq} = e^{-Q/T}$ with $Q = m_n - m_p = 1.293$ MeV. The weak interaction rate drops below $H$ at $T_f\approx 0.8$ MeV (the same physics as neutrino decoupling) which leaves $\frac{n_n}{n_p} \approx e^{-1.293/0.8} \approx 1/5$ (a more careful calculation gives $\approx 1/6$).</li>
<li><b>The deuterium bottleneck.</b> The first step in building nuclei is $n + p \rightleftharpoons D + \gamma$. The binding energy of deuterium is $B_D = 2.2$ MeV, but just like for hydrogen recombination the enormous number of photons per baryon delays the formation: the Saha approximation gives $\frac{n_D}{n_b} \sim \eta_b \left(\frac{T}{m_p}\right)^{3/2} e^{B_D/T}$ which only becomes of order unity at $T\approx 0.07$ MeV, i.e. after $t\approx 4$ minutes.</li>
<li><b>Neutron decay.</b> While waiting for deuterium to form, free neutrons decay ($\tau_n \approx 880$ s) so that $\frac{n_n}{n_p} \approx 1/7$ when nucleosynthesis finally starts.</li>
<li><b>Helium.</b> Once deuterium forms, essentially all the remaining neutrons end up in $^4$He, the most tightly bound light nucleus. With two neutrons per helium nucleus this gives
$$Y_p \equiv \frac{\rho_{\rm He}}{\rho_b} \approx \frac{4n_{\rm He}}{n_b} = \frac{2 n_n/n_p}{1 + n_n/n_p} \approx \frac{2/7}{1+1/7} = 0.25$$
in good agreement with the observed $Y_p\approx 0.245$.</li>
</ul>
A larger baryon-to-photon ratio $\eta_b$ opens the deuterium bottleneck earlier (more helium) and burns deuterium more efficiently (less deuterium), and extra relativistic species increase $H$ so that neutrons freeze out earlier (more helium). This is how BBN measures $\Omega_b h^2$ and constrains the number of neutrino species.
</p>

<p>
<div align="center" id="the-container2">
  <span>Page: <span id="page_num2"></span> / <span id="page_count2"></span></span>
  <br>
  <canvas id="the-canvas2"></canvas>
  <br>
  <button id="prev2">Previous</button>
  <button id="next2">Next</button>
  <button id="start2">First page</button>
  <button id="last2">Last page</button>
  <button id="zoomin2">Zoom in</button>
  <button id="zoomout2">Zoom out</button>
</div>
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="recon">Recombination</h2>
</header>
<hr/>

<p>
When the temperature of the primordial plasma starts to get lower than the binding energy of hydrogen then we can finally start making hydrogen atoms without them being broken up again immediately by energetic photons. This process in which the Universe goes from being a tightly coupled plasma of electrons and protons to having most of these elements tied up in hydrogen is called <a href="https://en.wikipedia.org/wiki/Recombination_(cosmology)" style="display: inline">recombination</a> (a slight misnomer: in the hot early Universe electrons and protons were never combined in the first place — this is the <i>first</i> combination). After this is completed photons are able to travel freely without constantly scattering off electrons and the cosmic microwave background is released. For the numerical code we are making the most important thing is to learn how to compute the free electron fraction which is the basis for computing the optical depth and the visibility function.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="optical">The optical depth and the visibility function</h2>
</header>
<hr/>

<p>
Light that travels through a medium can be absorbed by the medium. If we have a source emiting an intensity $I_0$ then an observer a distance $r$ away from the source will observe an intensity 
$$I(r) = I_0  e^{-\tau(r)}.$$ 
The (dimensionless) quantity $\tau$ is called the <a href="https://en.wikipedia.org/wiki/Optical_depth" style="display: inline">optical depth</a>. If $\tau \ll 1$ then the medium does nothing (we say its optically thin) and if $\tau \gg 1$ then we will see nothing (the medium is optically thick). The transition between these two regimes is when $\tau \sim 1$. In cosmology the main 'absorption' is <a href="https://en.wikipedia.org/wiki/Thomson_scattering" style="display: inline">Thomson scattering</a> of photons of free electrons. The optical depth is defined as 
$$\tau(\eta) = \int_{\eta}^{\eta_0} n_e \sigma_T a\,d\eta'$$
and quantifies the probability for scattering a photon between some
previous time and today (the number of scatterings of a photon by electrons per unit time is $cn_e\sigma_T$, so the number of scatterings from $t$ to today is $\int_t^{t_0} cn_e\sigma_T\,dt'$; with conformal time $\eta$ in units of length, $d\eta = c\,dt/a$, this becomes the expression above). The components involved in this expression are: $n_e=n_e(\eta)$; the electron density (i.e. the number of free electrons per cubic meter) at time $\eta$, $\sigma_T = \frac{8\pi}{3}\frac{\alpha^2\hbar^2}{m_e^2c^2}$; the <a href="https://scienceworld.wolfram.com/physics/ThomsonCrossSection.html" style="display: inline">Thomson cross-section</a> (dimension ${\rm m}^2$) and the scale factor $a$. The transition between the Universe being optically thick and optically thin happens around recombination when most of the free electrons are captured by free protons to form neutral hydrogen.
</p>

<p>
The expression for $\tau$ may also be written on an differential form (useful for when we are going to numerically solve it) which after restoring $c$ reads
$$\frac{d\tau}{dx} = -\frac{c n_e \sigma_T}{H}$$
where $x = \log a$ (here $H$ carries units of $1/$s, $n_e$ in $1/$m$^3$, $\sigma_T$ in m$^2$, and $c$ in m/s so the ratio $cn_e\sigma_T/H$ is dimensionless as required). 
</p>

<p>
Another important quantity is the so-called visibility function,
$$
\tilde{g}(x) = \frac{d}{dx}e^{-\tau} = -\frac{d\tau}{dx}e^{-\tau},\,\,\,\,\,\,\int_{-\infty}^{0} \tilde{g}(x)dx = 1.
$$
This function is a true probability distribution, and
describes the probability density for a given photon to last time having scattered at
time $x$. As you will see, this function is sharply peaked around
$x=-7$, corresponding to redshifts of $z\sim 1100$. The fact that this
is sharply peaked is the reason why we often refer to the
recombination period as the <i>surface of last scattering</i>: this
process happened during a thin shell all around us, at a redshift of
$z \sim 1100$. The conformal time at which $\tilde{g}$ peaks, $\eta_*$, also defines the <i>sound horizon</i> $r_s = \int_0^{\eta_*} c_s\,d\eta$ (where $c_s$ is the time-dependent sound speed of the photon-baryon fluid): the maximum distance a sound wave could have travelled from the Big Bang to recombination. This scale is imprinted as the characteristic angular scale of the CMB acoustic peaks and we will compute it carefully in a later part of the course.
</p>

<p>
To be able to compute the optical depth we need to know what the electron fraction is at all times which we will look at next.
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="saha">Hydrogen Recombination: Saha approximation</h2>
</header>
<hr/>

<p>
The relevant interaction keeping electrons and protons in equilibrium with photons is 
$$e^- + p^+ \rightleftharpoons H + \gamma$$

Let $n_i$ be the number-density of species $i$ then the Saha approximation we derived above tells us that as long as we are close to equilibrium then
$$\frac{n_en_p}{n_{H^0} n_\gamma} = \left(\frac{n_en_p}{n_{H^0} n_\gamma}\right)_{\rm eq}$$
Let's massage this into a simpler form starting with the left hand side. The Universe is electrically neutral so we must have $n_e = n_p$. Photons are still in equilibrium with the primordial plasma at these times so $n_\gamma = n_\gamma^{\rm eq}$. If we assume that the only baryons is hydrogen (i.e. no helium and heavier elements) then $n_b \approx \frac{\rho_b}{m_H}$ where $m_H$ is the mass of hydrogen. The baryon density is given as $\rho_b = \rho_{c0}\frac{\Omega_{b0}}{a^3}$ where $\rho_{c0} = \frac{3H_0^2}{8\pi G}$ so given the cosmological parameters we can compute this.

Finally we define the free electron fraction as
$$X_e = \frac{n_e}{n_b}$$
where $n_b \approx n_p + n_{H^0} = n_e + n_{H^0}$ is the total baryon number density and $n_{H^0}$ is the number density of neutral hydrogen atoms (we write $H^0$ here to distinguish it from $n_H$ in the Peebles equation below, which denotes all hydrogen nuclei, free and bound). When $X_e = 1$ then there is no hydrogen and when $X_e = 0$ all of the free electrons have been tied up in hydrogen atoms.

Using all of this the Saha equation gives us
$$n_b\frac{X_e^2}{(1 - X_e)} = \left(\frac{n_en_p}{n_{H^0}}\right)_{\rm eq}$$
(Since $n_\gamma = n_\gamma^{\rm eq}$ the photon density appears on both sides of the Saha equation $\frac{n_en_p}{n_{H^0} n_\gamma} = \left(\frac{n_en_p}{n_{H^0} n_\gamma}\right)_{\rm eq}$ and cancels, leaving the $n_\gamma$-free form above.)
Now let's deal with the right hand side. At the relevant temperatures the electrons, protons and hydrogen are non-relativistic so that
$$n_i^{\rm eq} = g_i\left(\frac{T m_i}{2\pi}\right)^{3/2}e^{-\frac{m_i}{T}}$$
which gives us
(the degeneracy factors $g_e = g_p = 2$ and $g_{H^0} = 4$ combine to $g_eg_p/g_{H^0} = 1$)
$$\left(\frac{n_en_p}{n_{H^0}}\right)_{\rm eq} = \left(\frac{T m_em_p}{2\pi m_H}\right)^{3/2} e^{-\frac{m_e + m_p - m_H}{T}} $$
The expression in the exponential is nothing but the binding energy of hydrogen $\epsilon_0 =  m_e + m_p - m_H \approx 13.6$ eV and $\frac{m_p}{m_H} \approx 1$ since the electron is much less massive which gives us the final result (with the constants $c,\hbar,k_b$ restored)
$$\frac{X_e^2}{(1 - X_e)} = \frac{1}{n_b}\left(\frac{k_bT m_e}{2\pi \hbar^2}\right)^{3/2} e^{-\frac{\epsilon_0}{k_bT}}$$
This is a quadratic equation for $X_e$ that is easily solved (as we shall do numerically).

We leave it as an exercise to deal with the case where we also have helium in the Universe (which we do). This is just slightly more complicated as we have three interactions to deal with instead of just the one above:
$$e^- + {\rm He}^{++} \rightleftharpoons {\rm He}^{+} + \gamma$$
$$e^- + {\rm He}^{+} \rightleftharpoons {\rm He}^{0} + \gamma$$
$$e^- + p^{+} \rightleftharpoons H + \gamma$$
See the exercises for doing this calculation.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="peebles">Hydrogen Recombination: Peebles equation</h2>
</header>
<hr/>

<p>
When $X_e$ moves away from $1$ then the Saha approximation fails to be accurate and we must resort to the full Boltzmann equation. This leads to what is known as the Peebles equation. To understand how this equation comes about lets start with the general form for the Boltzmann equation for the number density for a $e^- + p^+ \rightleftharpoons H + \gamma$ process
$$\frac{1}{a^3}\frac{d(n_e a^3)}{dt} = -\left&lt;\sigma v\right&gt;  \left(n_e n_p - n_{H^0} n_\gamma \left(\frac{n_en_p}{n_{H^0}n_\gamma}\right)_{\rm eq}\right)$$
Recall what we did when deriving the Saha approximation: $n_e = n_p$, $n_\gamma = n_\gamma^{\rm eq}$, introducing $X_e = \frac{n_e}{n_b}$ also noting that $n_ba^3 \approx$ constant. Doing this to the equation above gives us
$$\frac{dX_e}{dx} = \frac{1}{H}  \left((1 - X_e) \beta - n_b \alpha^{(2)} X_e^2\right)$$
where $\alpha^{(2)}$ is the effective recombination cross-section to excited states (i.e.\ the specific combination $\langle\sigma v\rangle$ summed over all $n\geq2$ states; see the equation block below for the explicit form) and $\beta = \alpha^{(2)}\left(\frac{k_bT m_em_p}{2\pi m_H}\right)^{3/2} e^{-\frac{m_e + m_p - m_H}{k_bT}}$ is the corresponding photoionisation rate.
As a check of the calculation we can set the right hand side to $0$ and check that we obtain the Saha approximation (which we do). This wasn't too hard, but its a bit misleading as all the complications (the atomic physics - which we don't derive) is hidden inside the $\left&lt;\sigma v\right&gt;$ factor. Recombination in the Saha approximation is very easy; going beyond it suddenly gets much more complicated.
</p>

<p>
The first thing that complicates things is that there is no such thing as <b>the</b> hydrogen atom. The electron in the atom can be in many different energy and spin states (but will over time decay down to the ground state) and depending on the energy of the photon we can end up in any one of these states. For recombination we cannot recombine directly into the ground state of hydrogen. This process will emit a photon that has energy larger than the ground state (quantum number $n=1$) energy of hydrogen, $13.6$ eV, so even though we have created a new hydrogen atom this photon will likely ionize another atom so the net effect will be close to zero. This process is therefore too inefficient to recombine the Universe. Electrons therefore only efficiently recombine to the excited states of hydrogen, from which they decay quickly down to the first excited state with quantum number $n=2$. From this first excited state, electrons can reach the ground state in two ways: 1) decay from the $2p$ state by emitting a photon. This photon will likely hit another hydrogen atom in its ground state. However, cosmological redshifting systematically decreases the photon frequency, so there is a small chance that it escapes reabsorption if it gets redshifted far enough before encountering another hydrogen atom. 2) decay from the $2s$ state by emitting two photons. This process is very slow (for atomic physics), with a rate of $\Lambda_{2s\to 1s} = 8.227\,{\rm s}^{-1}$.

What complicates things further is that atoms in the first excited state may also be reionized before they reach the ground state. When this is the case, it is as if the recombination to the excited state did not happen in the first place. To account for this possibility, Peebles defines a factor $C_r$ as the probability that an atom in the first excited state reaches the ground state through either of the two pathways described above before being photoionized. 

This is the basic elements of the Peebles model of recombination. It was first proposed in 1968 by Jim Peebles (<a href="https://www.nobelprize.org/prizes/physics/2019/summary/" style="display: inline">Nobel prize in 2019</a>) and <a href="https://en.wikipedia.org/wiki/Yakov_Zeldovich" style="display: inline">Zel'dovich</a> et al. in the USSR who independently computed the non-equilibrium recombination history of hydrogen for the first time. Putting it all together and doing the atomic physics calculations the resulting equation, the <a href="https://en.wikipedia.org/wiki/Recombination_(cosmology)#The_effective_three-level_atom" style="display: inline">Peebles equation</a>, reads
$$\frac{dX_e}{dx} = \frac{C_r(T_b)}{H} \left[\beta(T_b)(1-X_e) - n_H
\alpha^{(2)}(T_b)X_e^2\right],$$
where $T_b$ is the baryon temperature. In this course we simply use the approximation that this is always equal to the photon temperature $T_b \approx T_{\rm CMB 0} / a$ (see appendix of Milestone 2 for more info regarding this). After restoring the constants $c,k_b,\hbar$ this becomes
$$
\begin{align}
C_r(T_b) &amp;= \frac{\Lambda_{2s\rightarrow1s} +
\Lambda_{\alpha}}{\Lambda_{2s\rightarrow1s} + \Lambda_{\alpha} +
\beta^{(2)}(T_b)}, \,\,{\rm (dimensionless)}\\
\Lambda_{2s\rightarrow1s} &amp;= 8.227 \textrm{s}^{-1},\\
\Lambda_{\alpha} &amp;= H\frac{(3\epsilon_0)^3}{(8\pi)^2 c^3\hbar^3 n_{1s}}, \,\,{\rm (dimension~1/s)}\\
n_{1s} &amp;= (1-X_e)n_H, \,\,{\rm (dimension~1/m^3)}\\
n_H &amp;= (1-Y_p)n_b, \,\,{\rm (dimension~1/m^3)}\\
n_b &amp;= \frac{3H_0^2 \Omega_{b0}}{8\pi G m_H a^3}, \,\,{\rm (dimension~1/m^3)}\\
\beta^{(2)}(T_b) &amp;= \beta(T_b) e^{\frac{3\epsilon_0}{4k_bT_b}}, \,\,{\rm (dimension~1/s)}\\
\beta(T_b) &amp;= \alpha^{(2)}(T_b) \left(\frac{m_e k_b
T_b}{2\pi \hbar^2}\right)^{3/2} e^{-\frac{\epsilon_0}{k_bT_b}}, \,\,{\rm (dimension~1/s)}\\
\alpha^{(2)}(T_b) &amp;= \frac{8}{\sqrt{3\pi}}
c\sigma_T\sqrt{\frac{\epsilon_0}{k_bT_b}}\phi_2(T_b), \,\,{\rm (dimension~m^3/s)}\\
\phi_2(T_b) &amp;= 0.448\ln\left(\frac{\epsilon_0}{k_bT_b}\right), \,\,{\rm (dimensionless)}
\end{align}
$$
where we have also taken into account that not all baryons are in fact hydrogen by introducing a new parameter $Y_p$: the primordial helium (mass) fraction $Y_p = \frac{4n_{\rm He}}{n_b}$ which observations tell us is roughly $0.24$ and is a key prediction of BBN (a calculation we won't go through in this course - it's a straightforward application of the theory we have already covered - but can be found in <a href="pdfs/baumann.pdf?page=72" style="display: inline">Baumann Chapter 3.3.4</a>).

This might look complicated, but the various constants are simply physical constants describing simple
atomic physics. For even higher-accuracy many more
states should be included, and also other atoms, most notably the
helium atom. But here we will be satisfied with the Peebles'
equation which is accurate at the $\sim {\rm a few}\%$ level which is more than good enough for us. 
The Peebles' equation is a non-linear (because of the $X_e^2$ term)
first-order differential equation which is easy to solve numerically.
</p>
<p>
In the numerical code we first solve the Saha equation until it is no longer a good approximation ($X_e \sim 0.99$) and then switch to the Peebles equation. We do not start with the Peebles equation at early times because it is an extremely <a href="https://en.wikipedia.org/wiki/Stiff_equation" style="display: inline">stiff ODE</a>: the fast recombination timescale and the slow Hubble timescale differ by many orders of magnitude at high temperature, causing standard integrators to take unphysically small time steps or to become numerically unstable. The Saha approximation sidesteps this by giving the equilibrium value directly without having to integrate through the stiff regime. From this we obtain the free electron fraction and can use this to solve for $\tau$ and finally the visibility function.
</p>
<p>
Now that we have derived the relevant equations let's try to understand the solution physically. Let's start with Saha:
$$\frac{X_e^2}{(1 - X_e)} = \frac{1}{n_b}\left(\frac{k_bT m_e}{2\pi \hbar^2}\right)^{3/2} e^{-\frac{\epsilon_0}{k_bT}}$$
When the temperature is very large the exponential is $\approx 1$, however the prefactor $\propto T^{3/2}$ is large so the right hand side is very large. Thus we must have $1-X_e \approx 0$ for the left hand side to be equally large (the free electron fraction $X_e$ is at most $1$ - slightly larger if we include helium as its the number free electrons to protons). Thus $X_e \approx 1$ when the temperature is very large (very early in the Universe).

This also makes sense: if the temperature is large and the density high then we have a lot of energetic photons around so whenever we form a hydrogen atom it will immediately get ionized.

In the opposite limit when the temperature is very small then $\frac{\epsilon_0}{T}$ is very large and consequently the exponential $e^{-\frac{\epsilon_0}{k_bT}} \ll 1$ giving us $X_e \ll 1$. 

If the temperature is very low it means there are very few photons around with an energy large enough to ionize a hydrogen atom so the interaction will only go in the direction $e^- + p^+ \to H +  \gamma$ and there will be less and less free electrons (and more and more neutral hydrogen).

So what do we mean by high and low temperature? The critical temperature is the one that corresponds to the binding energy of hydrogen $T \sim \epsilon_0 \approx 13.6$ eV which again corresponds to a redshift $z \sim 60000$. However there is one thing we have ignored for this and that is the large size of the prefactor. The right hand side of the Saha equation can be written (see problem set)
$$\frac{2\cdot 10^6}{\eta_b} \left(\frac{\epsilon_0}{T}\right)^{3/2} e^{-\frac{\epsilon_0}{T}}$$
where $\eta_b = \frac{n_b}{n_\gamma} \approx 6\times 10^{-10}$ is the baryon-to-photon ratio (not to be confused with conformal time $\eta$), so $\frac{1}{\eta_b} \sim 10^9$ (there are a billion photons per baryon). For $T \sim 13.6$ eV the prefactor above is $\sim 10^{15}$ so recombination is delayed until the temperature is around $0.3$ eV corresponding to a redshift of about $z \sim 1200$. What is going on physically is that even though the mean energy of the photons are lower than the ionization energy of hydrogen when $T \lt 13.6$ eV there is still (remember that photons have a black-body distribution of energies) plenty of photons with energy larger than $13.6$ eV to ionize hydrogen atoms.

Another feature of the Saha result that is worth noticing is that as the temperature gets lower and lower then the number of free electrons is exponentially suppressed so it predicts that all the electrons ends up in hydrogen atoms. However as we mention at some point the Saha approximation breaks down. When the abundance of free electrons and protons gets really low then the interaction is no longer efficient (its hard for a free electron to find a free proton to bond with). The interaction gets out of equilibrium and electrons eventually decouple from the primordial plasma and freezes out, i.e. $X_e$ does not go to $0$ but stabilizes at something like $X_e \sim 10^{-3}\text{--}10^{-4}$. You can see a sketch of the evolution of $X_e$ below. To accurately capture this evolution we need to solve the Peebles equation numerically which is the task for Milestone 2.

</p>

<p align="center">
<img src="images/recomb.png"><br>
Figure taken from <a href="pdfs/baumann.pdf" style="display: inline">Baumann</a>. The evolution of the free electron from the early Universe till today.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="reconsummary">Summary</h2>
</header>
<hr/>

<p>
See the slides below (<a href="pdfs/AST5220_recombination_2015.pdf" style="display: inline">PDF</a>) for a brief summary of what we have gone through above.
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

<script id="pdf1">
  var url = 'pdfs/AST5220_recombination_2015.pdf';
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

<script id="pdf2">
  var url2 = 'https://raw.githubusercontent.com/HAWinther/LectureNotes/master/Theoretical_Cosmology_Lecture_2.pdf';
  var pdfjsLib2 = window['pdfjs-dist/build/pdf'];
  pdfjsLib2.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';
  var pdfDoc2 = null,
      pageNum2 = 14,
      pageRendering2 = false,
      pageNumPending2 = null,
      canvas2 = document.getElementById('the-canvas2'),
      ctx2 = canvas2.getContext('2d');
  var global_scale2 = 0.9;
  
  function renderPage2(num) {
    pageRendering2 = true;
    pdfDoc2.getPage(num).then(function(page) {

      var container2 = document.getElementById('the-container2');
      var viewport2 = page.getViewport({scale: 1.0});
      var scale2 = global_scale2 * container2.clientWidth / viewport2.width;

      viewport2 = page.getViewport({scale: scale2});
      canvas2.height = viewport2.height;
      canvas2.width = viewport2.width;
  
      var renderContext2 = {
        canvasContext: ctx2,
        viewport: viewport2
      };
      var renderTask2 = page.render(renderContext2);
  
      renderTask2.promise.then(function() {
        pageRendering2 = false;
        if (pageNumPending2 !== null) {
          renderPage2(pageNumPending2);
          pageNumPending2 = null;
        }
      });
    });
    document.getElementById('page_num2').textContent = num;
  }
  
  function queueRenderPage2(num) {
    if (pageRendering2) {
      pageNumPending2 = num;
    } else {
      renderPage2(num);
    }
  }
  
  function onZoomInPage2() {
    global_scale2 *= 1.5;
    queueRenderPage2(pageNum2);
  }
  document.getElementById('zoomin2').addEventListener('click', onZoomInPage2);
  
  function onZoomOutPage2() {
    global_scale2 /= 1.5;
    queueRenderPage2(pageNum2);
  }
  document.getElementById('zoomout2').addEventListener('click', onZoomOutPage2);
  
  function onStartPage2() {
    pageNum2 = 1;
    queueRenderPage2(pageNum2);
  }
  document.getElementById('start2').addEventListener('click', onStartPage2);
 
  function onPrevPage2() {
    if (pageNum2 <= 1) {
      return;
    }
    pageNum2--;
    queueRenderPage2(pageNum2);
  }
  document.getElementById('prev2').addEventListener('click', onPrevPage2);
  
  function onNextPage2() {
    if (pageNum2 >= pdfDoc2.numPages) {
      return;
    }
    pageNum2++;
    queueRenderPage2(pageNum2);
  }
  document.getElementById('next2').addEventListener('click', onNextPage2);
  
  function onLastPage2() {
    pageNum2 = pdfDoc2.numPages;
    queueRenderPage2(pageNum2);
  }
  document.getElementById('last2').addEventListener('click', onLastPage2);
  
  pdfjsLib2.getDocument(url2).promise.then(function(pdfDoc_) {
    pdfDoc2 = pdfDoc_;
    document.getElementById('page_count2').textContent = pdfDoc2.numPages;
    renderPage2(pageNum2);
  });
</script>

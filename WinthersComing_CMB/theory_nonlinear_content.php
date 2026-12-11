<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#nonlinear">1. Non-linear structure-formation</a><br>
<a href="#vlasov" class="toc-sub">1.1 The Vlasov-Poisson equations</a><br>
<a href="#lpt" class="toc-sub">1.2 Lagrangian perturbation theory</a><br>
<a href="#density" class="toc-sub">1.3 Algorithms for density assignment</a><br>
<a href="#poisson" class="toc-sub">1.4 Algorithms for solving the Poisson equation</a><br>
<a href="#timestep" class="toc-sub">1.5 Algorithms for time-integration</a><br>
<a href="#powerest" class="toc-sub">1.6 Algorithms for power-spectrum estimation</a><br>
<a href="#halo" class="toc-sub">1.7 Algorithms for halo-finding</a><br>
<a href="#hmf" class="toc-sub">1.8 The halo mass function: Press-Schechter and Sheth-Tormen</a><br>
<a href="#other">2. Other things</a><br>
<a href="#rel-gauge" class="toc-sub">2.1 Gauge issues at large scales</a><br>
<a href="#rel-nmg" class="toc-sub">2.2 The Newtonian motion gauge</a><br>
<a href="#rel-gevolution" class="toc-sub">2.3 gevolution</a><br>
<a href="#rel-neutrinos" class="toc-sub">2.4 Massive neutrinos</a><br>
<a href="#rel-radiation" class="toc-sub">2.5 Radiation perturbations</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="nonlinear">Non-linear structure-formation</h1>
</header>
<hr/>

<p align="center">
<img src="images/pofknonlinear.png" width="50%"><br>
Figure: The linear power-spectrum today compared to a non-linear fit to simulations (HMcode, computed with CAMB for the fiducial cosmology). We see that scales $k\gtrsim 0.1 h/$Mpc have gone non-linear.
</p>

<p>
Linear perturbation theory is all we need to study the CMB (with some small exceptions, e.g. gravitational lensing of the CMB requires us knowing the non-linear power-spectrum), however for structure formation the density contrast goes non-linear in the late Universe and linear perturbation theory breaks down. To be able to predict clustering on smaller scales the main approach is to do numerical simulations. Our Universe is complicated and there are many levels for which we can perform such simulations: with dark matter and baryonic gas, including effects of supernova explosion and super massive black holes at the center of galaxies, including radiation transfer of photons and so on and so on. We will here focus on the simplest case of pure dark matter simulations where all mass is treated as collisionless. This is a very good approximation for many things, however it has its shortcomings in that we (obviously) cannot form galaxies, but we can form the dark matter halos for which galaxies form inside and we can compute statistical observables like the matter power-spectrum quite accurately. Here we will go through the basic theory and algorithms for performing such simulations from generating initial conditions, performing the numerical simulations and analyzing the output. We will also briefly talk about how one can make it more realistic by adding in more physics and some other approaches to non-linear structure formation than <i>N</i>-body simulations.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="vlasov">The Vlasov-Poisson equations</h2>
</header>
<hr/>

<p>
We already know the equation that we really want to solve to determine the non-linear evolution for a collisionless fluid: the full fucking Boltzmann equation. We have already derived this one in linear perturbation theory, but let's do it again and not discarding any second order terms like we did in our previous derivation. We start with the distribution function $f = f(t,\vec{x},\vec{p})$ and write the Boltzmann equation as
$$\frac{df}{dt} = \frac{\partial f}{\partial t} + \nabla_x f \cdot \frac{d\vec{x}}{dt} + \nabla_p f \cdot \frac{d\vec{p}}{dt} = 0$$
where the momentum is defined (slightly differently as we did before) as 
$$\vec{p} = m a^2 \frac{d\vec{x}}{dt}$$
and the geodesic equation for this quantity gives us
$$\frac{d\vec{p}}{dt} = -m\nabla_x \Phi$$
and as usual the Poisson equation gives us
$$\nabla_x^2 \Phi = 4\pi G a^2 (\rho - \overline{\rho})$$
where
$$\rho = m\int \frac{d^3p}{(2\pi)^3} f$$
The full Boltzmann equation can then be written 
$$\frac{\partial f}{\partial t} + \nabla_x f \cdot \frac{\vec{p}}{ma^2} - m\nabla_p f \cdot \nabla_x \Phi = 0$$
$$\nabla_x^2 \Phi = 4\pi G a^2 (m\int \frac{d^3p}{(2\pi)^3} f - \overline{\rho})$$
This closed system is the so-called <a href="https://en.wikipedia.org/wiki/Vlasov_equation#The_Vlasov%E2%80%93Poisson_equation" style="display: inline">Vlasov-Poisson system</a> and governs the evolution of a self-gravitating  collisionless  fluid  of  particles  of  mass $m$. The only problem with it is that it's $7$ dimensional so terriby expensive to solve numerically. We are not going to attempt this, though <a href="https://arxiv.org/abs/1509.07720" style="display: inline">some people</a> have solved this equation numerically. Instead we are going to use the <a href="https://en.wikipedia.org/wiki/N-body_simulation" style="display: inline"><i>N</i>-body</a> technique to approximate the distribution function by using a set of tracer particles to sample it instead. This is the main way of simulating non-linear structure formation of cold dark matter in cosmology today. We take
$$f = \sum_{i=1}^N \delta(\vec{x} - \vec{x}_i(t)) \delta(\vec{p} - \vec{p}_i(t))$$
and by substituting this into the Vlasov-Poisson system we get
$$\frac{d^2\vec{x}}{d\tau^2} = -\nabla \Phi$$
which is just the usual Newtonian laws of motion (in an expanding Universe, but this is "hidden" by the <a href="https://arxiv.org/abs/astro-ph/9710119" style="display: inline">choice of coordinates</a> $d\tau = \frac{dt}{a^2}$) for how the particles move. The density needed in the Poisson equation can then formally (this is not how it's done in practice, but we'll get back to this) be computed as
$$\rho = \sum_{i=1}^N m\delta(\vec{x} - \vec{x}_i(t))$$
As long as we have enough particles we will be able to accurately sample the distrbution function. Thus the rough outline of a simulation is as follows
<ul>
<li>Generate a set of particles $\{\vec{x}_i,\vec{v}_i\}_{i=1}^N$ in a periodic box with comoving size $B$.</li>
<li>Then start time-stepping. For each time-step we compute the force $\nabla\Phi$, for example by binning the paricles to a grid to get $\rho$ and solving the Poisson equation (for example by Fourier transforms).</li>
<li>Then we update the positions and velocities of the particles using some integration scheme for example (Leapfrog)
$$\vec{x}_{i+1} = \vec{x}_i + \Delta \tau \vec{v}_{i+1/2}$$
$$\vec{v}_{i+1/2} = \vec{v}_{i-1/2} - \Delta \tau (\nabla\Phi)_i$$
</li>
<li>Do this until we reach the present time.</li>
</ul>
</p>
<p>
From the particles we can compute anything we want: power-spectra, locate halos, computing lensing of light around structures etc. etc. etc. In the next section we will go through in more detail how to do these steps (and the various algorithms that have been invented for this purpose): the initial conditions, the time-stepping, how to compute forces and how to analyze the data.
</p>

<h3>Phase-space sheet methods:</h3>
<p>
Although full 6D Vlasov solvers exist, there is a smarter approach that exploits the special
nature of cold dark matter initial conditions.
Because CDM starts cold &mdash; with an almost vanishing velocity dispersion &mdash; the initial
distribution function is concentrated on a <em>3-dimensional sheet</em> in the 6D phase space
$(\vec{x},\vec{p})$.
Vlasov evolution is incompressible (Liouville's theorem): the sheet can fold and wrinkle
when particle streams cross, but it can never tear.
This means the full phase-space information is encoded in the <em>geometry</em> of the sheet,
and one can track the sheet directly rather than discretising all of 6D space.
</p>

<p>
In practice, the Lagrangian coordinates $\vec{q}$ label points on the sheet at $t=0$.
The map $\vec{q}\mapsto\vec{x}(\vec{q},t)$ deforms the sheet, and the local density follows from
mass conservation:
$$\rho(\vec{x},t) = \bar\rho\left|\frac{\partial\vec{q}}{\partial\vec{x}}\right|
 = \bar\rho \left|\det J^{-1}\right|, \qquad J_{ij} = \frac{\partial x_i}{\partial q_j}.$$
Before orbit crossing $\det J > 0$ everywhere; shell-crossing occurs when $\det J = 0$, after
which multiple streams of the sheet project onto the same $\vec{x}$ and the density diverges
in the single-stream approximation.
</p>

<p>
<b>Tessellation approach.</b>
The sheet is sampled by the N-body particles at positions $\{\vec{x}_i\}$ with known Lagrangian
labels $\{\vec{q}_i\}$.
One tessellates the Lagrangian space with tetrahedra (the Delaunay tessellation of the $\vec{q}_i$)
and maps each tetrahedron to Eulerian space via the particle displacements.
The density at any point $\vec{x}$ is obtained by summing the contributions from all tetrahedra
that contain $\vec{x}$, weighted by their Jacobian.
This recovers the full multi-stream density field (including the correct number of streams in each
voxel) at the resolution of the particle grid, without any smoothing kernel.
The method was developed by Abel, Hahn &amp; Kaehler (2012) and simultaneously by Shandarin et al.;
a modern implementation is the <em>ORIGAMI</em> / <em>DTFE</em> family of codes.
</p>

<p>
The tessellation approach is particularly powerful for identifying the cosmic web: voids (zero streams),
walls (one crossing), filaments (two crossings), and halos (three or more crossings) correspond
directly to the fold structure of the sheet.
Its main limitation is that deep inside halos the tetrahedra become extremely distorted,
requiring adaptive refinement to maintain accuracy; this is an active area of research.
</p>
<img src="images/nbody_phasespace_sheet.png" width="70%" style="display:block;margin:1em auto;"><br>
<p style="text-align:center;font-style:italic;font-size:0.92em;">Phase-space sheet evolution in 1D. Particles are coloured by their Lagrangian position $q$. Left: initial sheet. Centre: quasi-linear compression. Right: post shell-crossing — the sheet has folded and three streams overlap in some regions.</p>

<h3>Schr&ouml;dinger&ndash;Poisson methods:</h3>
<p>
A second approach to solving the Vlasov&ndash;Poisson system without sampling a 6D phase space
is to replace the distribution function with a complex wavefunction $\psi(\vec{x},t)$.
The <b>Schr&ouml;dinger&ndash;Poisson</b> (SP) system reads
$$i\hbar_\mathrm{eff}\frac{\partial\psi}{\partial t}
  = -\frac{\hbar_\mathrm{eff}^2}{2m}\nabla^2\psi + m\Phi\,\psi,
  \qquad \nabla^2\Phi = 4\pi G\,m|\psi|^2,$$
with density $\rho = m|\psi|^2$.
For CDM $\hbar_\mathrm{eff}$ is a <em>free numerical parameter</em> (not Planck's constant)
whose role is discussed below.
</p>

<p>
<b>Connection to fluid dynamics: the Madelung transformation.</b>
Writing $\psi = \sqrt{\rho/m}\,e^{iS/\hbar_\mathrm{eff}}$ and identifying the velocity field
$\vec{v} = \nabla S/m$, the SP system is exactly equivalent to
$$\frac{\partial\rho}{\partial t} + \nabla\cdot(\rho\vec{v}) = 0,
  \qquad
  \frac{\partial\vec{v}}{\partial t} + (\vec{v}\cdot\nabla)\vec{v}
  = -\nabla\Phi - \frac{1}{m}\nabla Q,$$
where
$$Q = -\frac{\hbar_\mathrm{eff}^2}{2m}\frac{\nabla^2\!\sqrt{\rho}}{\sqrt{\rho}}$$
is the <em>quantum pressure</em> (or quantum potential).
In the limit $\hbar_\mathrm{eff}\to 0$ the quantum pressure vanishes and we recover the pressureless
Euler equation of CDM.
For finite $\hbar_\mathrm{eff}$ it acts as a small-scale repulsive pressure that prevents density
singularities: instead of forming caustics at shell-crossing, the wavefunction develops
<em>interference fringes</em> whose spacing is set by the de Broglie wavelength
$\lambda_\mathrm{dB} = \hbar_\mathrm{eff}/(mv)$.
The fringes carry the multi-stream information encoded as phase oscillations rather than
as explicit particle streams.
</p>

<p>
<b>Numerical method: split-operator pseudo-spectral.</b>
The SP equation is solved efficiently by operator splitting.
Each time-step $\Delta t$ is factored as
$$e^{-i\hat{H}\Delta t/\hbar_\mathrm{eff}}
  \approx
  e^{-im\Phi\Delta t/(2\hbar_\mathrm{eff})}
  \;e^{i\hbar_\mathrm{eff}k^2\Delta t/(2m)}
  \;e^{-im\Phi\Delta t/(2\hbar_\mathrm{eff})} + \mathcal{O}(\Delta t^3),$$
implemented as:
<ol>
<li><b>Half potential kick</b>: $\psi \;\to\; e^{-im\Phi\Delta t/(2\hbar_\mathrm{eff})}\,\psi$ (pointwise multiply in real space).</li>
<li><b>Free-streaming kick</b>: $\hat\psi(\vec{k}) \;\to\; e^{i\hbar_\mathrm{eff}k^2\Delta t/(2m)}\,\hat\psi(\vec{k})$ (multiply in Fourier space after an FFT).</li>
<li><b>Half potential kick</b>: back to real space with an inverse FFT, then multiply by $e^{-im\Phi\Delta t/(2\hbar_\mathrm{eff})}$ again.</li>
<li><b>Update $\Phi$</b> from the new $\rho = m|\psi|^2$ via the Poisson solver.</li>
</ol>
This splitting is <em>symplectic</em> and unitary (norm-preserving), so no artificial dissipation
is introduced. The cost is $\mathcal{O}(N^3\log N)$ per step &mdash; comparable to a PM
N-body step &mdash; with only two complex arrays to store rather than $6N$ particle
coordinates.
</p>

<p>
<b>Physical application: fuzzy dark matter.</b>
When $\hbar_\mathrm{eff}$ is the true quantum value for an ultralight boson of mass
$m\sim 10^{-22}$&ndash;$10^{-21}$eV (so-called <em>fuzzy</em> or <em>ultralight axion</em>
dark matter, FDM), the quantum pressure is physical.
FDM predicts a suppression of the matter power spectrum below the Jeans scale
$$k_J \sim \left(\frac{16\pi G\bar\rho m^2}{\hbar^2}\right)^{1/4},$$
solitonic cores in the centre of halos, and characteristic density granules of size
$\sim\lambda_\mathrm{dB}$.
These features offer a potential resolution to the small-scale problems of $\Lambda$CDM
and are actively constrained by Ly-$\alpha$ forest, substructure lensing, and
high-redshift galaxy counts.
Simulation codes include <em>AxioNyx</em>, <em>SCALAR</em>, and the <em>$\psi$DM</em> family.
</p>

<p>
<b>Limitation.</b>
The grid must resolve $\lambda_\mathrm{dB}$, which for CDM shrinks to zero as
$\hbar_\mathrm{eff}\to 0$; this limits the achievable dynamic range.
For FDM the mass $m$ sets a fixed physical $\lambda_\mathrm{dB}$, so the box size and
resolution are directly constrained by the particle mass, making large-volume FDM
simulations very expensive.
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="lpt">Lagrangian Perturbation Theory</h2>
</header>
<hr/>

<p>
The kind of perturbation theory we go through in this course is Eulerian perturbation theory: we look at perturbations to fluid quantities. Another common way of doing perturbation theory is to consider particles making up the fluid and follow their trajectories. This is called Lagrangian perturbation theory and (among many other things) it's used to generate initial conditions (particle positions and velocities) for doing non-linear simulations of structure formation. On small scales the density contrast $\delta$ will grow to the order of unity for which linear perturbation theory breaks down and to be able to study structure formation in this regime we need simulations. In this short note we will go through the basics of how one can do this.
</p>

<p>
We will in this note use a time-coordinate $\tau$ which is defined via ${\rm d}\tau = \frac{{\rm d}t}{a^2}$ and dots below are time-derivatives wrt $\tau$. This is easier since the geodesic equation 
$$\frac{d^2{\bf x}}{dt^2} + 2H\frac{d{\bf x}}{dt} = - \frac{1}{a^2}\nabla\Phi$$
becomes 
$$\frac{d^2 {\bf x}}{d\tau^2} = -\nabla\phi$$
where $\phi = a^2\Phi$ so the equation looks just as in Newtonian gravity where $\phi$ is described by the Poisson equation 
$$\nabla^2 \phi = \beta \delta$$
where $\beta = 4\pi G a^4 \overline{\rho} = \frac{3}{2}\Omega_M a$.
</p>

<p align="center">
<img src="images/lptqx.png" width="50%"><br>
Figure: The Lagrangian coordinates ${\bf q}$ and ${\bf x} = {\bf q} + {\bf \Psi}({\bf q},\tau)$
</p>

<p>
In Lagrangian perturbation theory we describe the position ${\bf x}$ of a particle as a function of its initial position ${\bf q}$ as:
$${\bf x} = {\bf q} + {\bf \Psi}({\bf q},\tau)$$
where $\Psi$ is the so-called displacement field (not to be confused with the meric perturbation $\Psi$ - this is an unrelated quantity). If we imagine the points in the figure above representing point masses then we have the same number of points at any time. This mass conservation can be written 
$$\rho({\bf x,\tau}){\rm d}^3{\bf x} = \rho({\bf q}){\rm d}^3{\bf q}$$
where $\rho({\bf x,\tau})$ is the density of points. We also define the density contrast by 
$$\delta = \frac{\rho({\bf x},\tau)}{\rho({\bf q})}-1$$ 
and mass conservation then gives us
$$\delta = \frac{1}{J}-1$$ 
where $J = \left|\frac{d^3{\bf x}}{d^3{\bf q}}\right|$ is the determinant of the Jacobian of the transformation between ${\bf q}$ and ${\bf x}$.
</p>

<p>
We are now ready to start deriving equations for the displacement field. Starting with the Poisson equation and the geodesic equation
$$\nabla^2_{\bf x} \phi = \beta \delta$$
$$\ddot{{\bf x}} = -\nabla_{\bf x} \phi$$
we take the gradient $\nabla_{\bf x}$ of the last equation to arrive at (we use a subscript ${\bf x}$ to not confuse it with a gradient wrt ${\bf q}$ which is easy to do in these kinds of calculations)
$$\nabla_{\bf x} \cdot \ddot{{\bf x}} = -\nabla_{\bf x}^2 \phi = \beta\delta \implies J\nabla_{\bf x} \cdot \ddot{{\bf x}} = \beta (J-1)$$
We now expand in a perturbative series
$${\bf \Psi} = \epsilon {\bf \Psi}^{(1)} +  \epsilon^2 {\bf \Psi}^{(2)} + \ldots$$
where $\epsilon = 1$ is a parameter there just to keep track of the order or each term. A term like ${\bf \Psi}^{(1)}$ is first order, terms like ${\bf \Psi}^{(2)}$ and ${\bf \Psi}^{(1)}\cdot {\bf \Psi}^{(1)}$ are both second order (the order is the sum of the superscripts $(\cdot)$ of each term) and so on.

When we now will derive equations in perturbation theory we will do this order by order. For example if we have an equation
$$A + B\epsilon + C\epsilon^2 + \ldots = a + b\epsilon + c\epsilon^2 + \ldots$$
Then the equation to zeroth order simply says $A=a$. Going to first order we get $B=b$ and so on.
</p>

<p>
Let's compute the Jacobian to first order. The matrix $\frac{\partial {\bf x}_i}{\partial {\bf q}_j}$ has components $\delta_{ij} + {\bf \Psi}_{i,j}$ where a comma denotes a derivative wrt the coordinate that follows. Note that these are ${\bf q}$ derivatives and not ${\bf x}$. We have
$$
\begin{align}
J =  \left|\begin{array}{ccc}
  1 + {\bf \Psi}_{1,1} & {\bf \Psi}_{1,2} & {\bf \Psi}_{1,3} \\
  {\bf \Psi}_{2,1} & 1 + {\bf \Psi}_{2,2} & {\bf \Psi}_{2,3} \\
  {\bf \Psi}_{3,1} & {\bf \Psi}_{3,2} & 1 + {\bf \Psi}_{3,3} \\
\end{array}\right| = 1 + ({\bf \Psi}_{1,1} + {\bf \Psi}_{2,2} + {\bf \Psi}_{3,3}) + \nonumber\\
({\bf \Psi}_{1,1}{\bf \Psi}_{2,2}+{\bf \Psi}_{2,2}{\bf \Psi}_{3,3}+{\bf \Psi}_{3,3}{\bf \Psi}_{1,1} - {\bf \Psi}_{1,2}{\bf \Psi}_{2,1} - {\bf \Psi}_{2,3}{\bf \Psi}_{3,2} - {\bf \Psi}_{3,1}{\bf \Psi}_{1,3}) + \ldots
\end{align}
$$
where the omitted terms have three factors of ${\bf \Psi}$ (so will be at least third order when we do a perturbative expansion). Thus to first order we simply have $J = 1 + \epsilon \nabla_{\bf q}\cdot {\bf \Psi}^{(1)} + \mathcal{O}(\epsilon^2)$. The next term we need is
$$\nabla_{\bf x} \cdot \ddot{{\bf x}} = \nabla_{\bf x} \cdot \ddot{{\bf \Psi}}$$
To compute this we can write
$$\nabla_{{\bf x}}\cdot  \ddot{{\bf \Psi}}  = \frac{d{\bf q}_k}{d{\bf x}_i}\frac{d}{d{\bf q}_k}\ddot{{\bf \Psi}}_i$$
We now need the inverse, $\frac{d{\bf q}_k}{d{\bf x}_i}$, of the matrix $\frac{d{\bf x}_i}{d{\bf q}_j} = \delta_{ij} + {\bf \Psi}_{i,j}$. This matrix satisifes 
$$\frac{d{\bf q}_k}{d{\bf x}_i}\frac{d{\bf x}_i}{d{\bf q}_j} = \delta_{kj}$$
(a matrix times multiplied by its inverse is the identity matrix). To zeroth order we see that $\frac{d{\bf q}_k}{d{\bf x}_i} = \delta_{ki} + \mathcal{O}(\epsilon)$. Taking $\frac{d{\bf q}_k}{d{\bf x}_i} = \delta_{ki} + Q_{ki}$ where $Q_{ki} = \mathcal{O}(\epsilon)$ we find that to first order $\frac{d{\bf q}_k}{d{\bf x}_i} = \delta_{ki} - {\bf \Psi}^{(1)}_{k,i}\epsilon + \mathcal{O}(\epsilon^2)$. And can continue this way to recursively compute it to any order. One can also make a more systematic derivation by writing the inverse in terms of the jacobian and minors of the original matrix, but for us this simple method is good enough.

Using this, to first order we simply get $\nabla_{\bf x} \cdot \ddot{{\bf x}} = \epsilon\nabla_{\bf q}\cdot \ddot{{\bf \Psi}}^{(1)} + \mathcal{O}(\epsilon^2)$ and this gives us the first order equation
$$\nabla_{\bf q}\cdot \ddot{{\bf \Psi}}^{(1)} = \beta \nabla_{\bf q}\cdot {\bf \Psi}^{(1)}$$
The initial conditions we have to specify is the initial density. Recall that
$$\delta = \frac{1}{J}-1$$
and to first order we get
$$\delta^{(1)} = \frac{1}{1 + \nabla_{\bf q}\cdot {\bf \Psi}^{(1)}\epsilon + \mathcal{O}(\epsilon^2)} - 1 = -\nabla_{\bf q}\cdot {\bf \Psi}^{(1)}\epsilon + \mathcal{O}(\epsilon^2)$$
where we used a Taylor expansion $(1+x)^{n} = 1 + nx + \mathcal{O}(x^2)$. Therefore, given an initial overdensity $\delta_{\rm ini}$ (which has to be small!) we can compute the initial displacment field as
$$\nabla_{\bf q}\cdot {\bf \Psi}_{\rm ini}^{(1)} = -\delta_{\rm ini}$$
where ${\bf \Psi}_{\rm ini}^{(1)} = {\bf \Psi}^{(1)}({\bf q},\tau_{\rm ini})$.
</p>

<p>
To compute the time-evolution of ${\bf \Psi}$ notice that the equation is separable. We can write ${\bf \Psi}^{(1)}({\bf q},\tau) = D_1(\tau) {\bf \Psi}^{(1)}({\bf q},\tau_{\rm ini})$ to get
$$\ddot{D_1} \cdot \nabla_{{\bf q}} {\bf \Psi}^{(1)}({\bf q},\tau_{\rm ini}) = \beta D_1\cdot {\bf \Psi}^{(1)}({\bf q},\tau_{\rm ini})$$
which gives us two equation: one PDE for the ${\bf q}$ dependence
$$\nabla_{{\bf q}} {\bf \Psi}^{(1)}({\bf q},\tau_{\rm ini}) = {\bf \Psi}^{(1)}({\bf q},\tau_{\rm ini})$$
and one ODE for the $\tau$ dependence
$$\ddot{D_1} = \beta D_1$$
We can simplify the PDE a bit more and reduce it from a vector potential down to a simpler scalar potential. For any vector field ${\bf \Psi}$ in 3D we can perform a Helmholz-decomposition ${\bf \Psi} = \nabla\phi + \nabla\times {\bf A}$
and if ${\bf \Psi}$ is irrotational then ${\bf A} = 0$. For our applications of this to structure formation we have that vorticity is decaying (and has no known source in the early Universe) so the velocity field should be irrotational to a good approximation (one can show that vorticity is generated at third order in perturbation theory). This allows us to write the displacment field as the gradient of a scalar-field ${\bf \Psi}^{(1)} = \nabla \phi^{(1)}$ for which the PDE simplifies to a simple Poisson equation
$$\nabla^2 \phi^{(1)} = -\delta_{\rm ini}$$
This is easily solved using Fourier transforms
$$\phi^{(1)}_{\rm ini} = \mathcal{F}^{-1}[\frac{1}{k^2} \mathcal{F}[\delta_{\rm ini}]]$$
The ODE we got is the same equation as we have for the Eulerian matter density contrast $\delta_m$ on sub-horizon scales, the so-called growth-factor:
$$\ddot{D_1} = \beta D_1$$
where (by definition) $D_1(\tau_{\rm ini}) = 1$ and the other initial condition follows from knowing the growing mode solution in the matter dominated era $D_1\propto a$ so $\frac{d\log D_1}{d\log a} = 1$.

This allows us to create particles from a given density-field as follows
<ul>  
  <li> Generate a density-field at some redshift (say a gaussian random field generated from a linear power-spectrum)</li>
  <li> Compute the growth-factors and the displacement field by solving the PDE above using Fourier transforms</li>
  <li> Make a uniform distribution of particles (these are the initial ${\bf q}$ positions)</li>
  <li> Displace the particles according to ${\bf x} = {\bf q} + {\bf \Psi}$</li>
  <li> Give the particles a velocity according to $\dot{{\bf x}} = \dot{{\bf \Psi}}$ (notice that to first order this is just $\frac{\dot{D_1}}{D_1} {\bf \Psi}$ where the derivative of the growth-factor is evaluated at the initial redshift)</li>
</ul>
</p>

<p>
One can go to further and compute equations for any order you want. The next order is left as an exercise and gives the result ($\Psi^{(2)}({\bf q},\tau) = D_2(\tau)\nabla_{\bf q} \phi^{(2)}_{\rm ini}({\bf q})$)
$$\nabla^2_{\bf q} \phi^{(2)}_{\rm ini} = \left(\frac{D_2}{D_1^2}\right)_{\rm ini}[(\phi^{(1)}_{\rm ini,11})^2 + (\phi^{(1)}_{\rm ini,22})^2 + (\phi^{(1)}_{\rm ini,33})^2 - (\phi^{(1)}_{\rm ini,12})^2 - (\phi^{(1)}_{\rm ini,23})^2 - (\phi^{(1)}_{\rm ini,31})^2]$$
$$\ddot{D_2} = \beta(D_2 - D_1^2)$$
where $\phi^{(1)}_{\rm ini,ij} = \frac{\partial^2 \phi^{(1)}_{\rm ini}}{\partial {\bf q}_i \partial {\bf q}_j}$ and similar for the other terms. The growing mode in a matter dominated Universe has $D_2 = -\frac{3}{7}D_1^2$ so the prefactor $\left(\frac{D_2}{D_1^2}\right)_{\rm ini} = - \frac{3}{7}$ and the initial conditions for $D_2$ are $D_2(\tau_{\rm ini}) = -\frac{3}{7}$ (and $\frac{dD_2}{d\log a} = -\frac{6}{7}D_1^2 = -\frac{6}{7}$). The PDE above is easily solved using Fourier transforms, e.g.:
$$\phi^{(1)}_{\rm ini,12} = \mathcal{F}^{-1}[-k_1k_2 \mathcal{F}[\phi^{(1)}_{\rm ini}]]$$
so from $\phi^{(1)}_{\rm ini}$ in Fourier-space we only need to multiply the grid by $k$'s and transform back to real-space to compute the right hand side in the PDE above (we need to do $6$ Fourier transforms to get all the $11,22,33,12,23,31$ terms needed). Given the right hand-side in real-space we can solve for $\phi^{(2)}_{\rm ini}$ in Fourier-space by again using Fourier transforms:
$$F[\phi^{(2)}_{\rm ini}] = -\frac{1}{k^2} \mathcal{F}[S_{\rm right-hand-side-term}]$$
From the displacement potential we get the displacement field from more Fourier transforms
$${\bf \Psi}^{(i)}_{\rm ini} = \mathcal{F}^{-1}[i\vec{k} \mathcal{F}[\phi_{\rm ini}^{(i)}]]$$
Given $\delta_{\rm ini}$ in real-space then we need a total of $1+3=4$ FFT's to compute $\Psi^{(1)}$. We already then have $F[\phi^{(1)}_{\rm ini}]$ so the next order requires $6+1+3=10$ FFT's to compute $\Psi^{(2)}$. 
</p>

<p>
See the bottom of page 20 - page 23 of <a href="https://arxiv.org/pdf/astro-ph/9603013.pdf" style="display: inline">these notes</a> for more details about Lagrangian perturbation theory.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="poisson">Algorithms for solving the Poisson equation</h2>
</header>
<hr/>

<p>
The most important part of an ${\it N}$-body simulation is how one computes forces. This can be done in a vareity of ways. 
</p>

<h3>Direct summation:</h3>
<p>
The conceptually simplest method is direct-summation:
$$\vec{F}_i = \sum_{j\not= i}\frac{Gm_im_j}{|{\bf r}_i - {\bf r}_j|^2}\frac{({\bf r}_j-{\bf r}_i)}{|{\bf r}_i - {\bf r}_j|}$$
One issue here happens if we have close encounters ${\bf r}_i \approx {\bf r}_j$. Then the force blows up and things go bad! One way of solving this is to use a force-softening:
$$|{\bf r}_i - {\bf r}_j|^2\to |{\bf r}_i - {\bf r}_j|^2 + \epsilon^2$$
where $\epsilon$ is the so-called force-softening length. This is effectively assigning some extent to our point-particles (though they are still allowed to pass through each others). 

The time-complexity for this method is $\mathcal{O}(N_p^2)$ as we have to loop over every particle to compute a single force (by symmetry, well Newtons 3rd law, we can cut the cost down by a factor of $2$ so we only need to compute $N_p(N_p-1)/2$ forces). This quickly becomes very expensive as the number of particles $N_p$ grows.

Another issue to be aware of is that if we have a periodic box then we should sum the forces from all (infinite) periodic images. This is often done using <a href="https://en.wikipedia.org/wiki/Ewald_summation" style="display: inline;">Ewald summation</a>. This applies to all methods (except those realying on solving the Poisson equation directly for which this is baked into the boundary conditions).
</p>

<h3>Particle Mesh (Fourier transforms):</h3>
<p>
The simplest method to implement numerically is the so-called Particle Mesh method. We put an uniform grid over the simulation box, assign particles to the grid to compute the density field and then solve the Poisson equation using Fourier transforms. Taking Fourier transforms of
$$\nabla^2\Phi = \beta\delta$$
$${\bf F} = \nabla\Phi$$
i.e.
$$-k^2\hat{\Phi} = \beta\hat{\delta}$$
$${\bf \hat{F}} = i\vec{k}\hat{\Phi}$$
and solving for the force we find
$${\bf F} = \mathcal{F}^{-1}[-i\vec{k}\frac{\beta\mathcal{F}[\delta]}{k^2}]$$
where $\mathcal{F}$ denotes a Fourier transform. Thus we can compute the force-field in the whole box with just $4$ Fourier transforms. A Fourier transform has time-complexity $\mathcal{O}(N_g\log(N_g))$ where $N_g$ is the (total) number of grid-cells. There are efficient implementations of Fourier transforms out there so one can use such existing libraries to do the work for us. Given the force-field we simply interpolate it to the particle positions to get the force. This is the great advantage of this method: simplicity and speed.

The downside with this method is that the force resolution is the size of the grid-cells (e.g. if we have $256^3$ cells in a box of length $B$ then the force resolution is $B/256$). This means we need a very large grid to be able to resolve small-scale forces which again is costly both in terms of runtime and in terms of the memory needed to store the grid(s).

This method is great for simulating the large scale structure of the Universe, but not so good at resolving small scale structures (halos). If the force resolution is larger than typical halos then the resulting halos will be much more "puffier" than they should be.
</p>

<h3>Adaptive Particle Mesh (Multigrid relaxation):</h3>
<p>
One way of getting past the problems of having a high force resolution is to have adaptively refined grids, but then one usually cannot use Fourier transforms (easily) as most implementations require a complete and regular grid. If the grid is not complete and regular then one have to use other methods for solving the Poisson equation. One such method is relaxion. If we are in one spatial dimension then we can discretize it it (here using a three-point stencil)
$$\frac{\Phi_{i+1}+\Phi_{i-1}-2\Phi_{i}}{h^2} = \beta\delta_i$$
which we can write as
$$\mathcal{L}_i = \frac{\Phi_{i+1}+\Phi_{i-1}-2\Phi_{i}}{h^2} - \beta\delta_i$$
Writing it in this way we now want to find the "root" of $\mathcal{L}$. We can make a guess for $\Phi_i$ across the grid and the correct this value using Newton's method
$$\Phi_i \leftarrow \Phi_i - \frac{\mathcal{L}_i}{\frac{d\mathcal{L}_i}{d\Phi_i}} = \frac{\Phi_{i+1}+\Phi_{i-1} - h^2\beta\delta_i}{2}$$
This is usually done in a "checker-board" way: i.e. we loop over every "even" cell in the grid and change the value and then we do the same with the "odd" cells (the reason is that $\Phi_i$ is changed on the basis of $\Phi_{i\pm 1}$). One can then loop until we have convergence.

This usually converges quickly and is straight forward to implement. The problem is that convergence is typically very slow! We update $\Phi_i$ on the basis of only the nearest neighbors so the "speed" a change in on position $\Phi_i$ "propagates" to another site $\Phi_j$ is just one grid cell per sweep. What this means is, if we consider the Fourier components of the solution, then small-scale modes converges quickly, but large-scale modes converges slowly.

The solution to this is to have a stack of grids (thereby the name Multigrid) with larger and larger grid-cells (down to the case where we have $2^3$ cells covering the whole box). We do a bit of solving on the original grid, interpolate it down to a coarser grid - solve - interpolate further down - solve etc until we reach the coarsest level. Then we interpolate up - solve - etc. until we reach the original grid. One such roundtrip is called a cycle and we typcially converge after a few cycles. The convergence criterion is usually based on the RMS value of $\mathcal{L}_i$ across the grid. 

The generalization to higher dimensions is stright forward (i.e. we get $\mathcal{L}_{ijk} = \frac{\Phi_{i+1,j,k} + \Phi_{i-1,j,k} - 2\Phi_{i,j,k}}{h^2} + \ldots$ in 3D). A big advantage of this method is that it allows us to also solve non-linear equations, whereas Fourier transforms are only good for linear PDEs.
</p>

<h3>Tree algorithm:</h3>
<p>
In this approach we consider groups of particles at a large distance to be a single entity and compute the force due to the group rather than sum over individual particles.

The most popular algorithm in this class is the <a href="https://en.wikipedia.org/wiki/Barnes%E2%80%93Hut_simulation" style="display: inline;">The Barnes–Hut algorithm</a>. It recursively divides the particles into groups by storing them in an octree (in 3D). Each node in this tree represents a region of the three-dimensional space. The topmost node represents the whole space, and its eight children represent the eight octants of the space. The space is recursively subdivided into octants until each subdivision contains 0 or 1 bodies (some regions do not have bodies in all of their octants). 

To calculate the net force on a particular particle, the nodes of the tree are traversed, starting from the root. If the center of mass of an internal node is sufficiently far from the body, the bodies contained in that part of the tree are treated as a single particle whose position and mass is respectively the center of mass and total mass of the internal node. If the internal node is sufficiently close to the body, the process is repeated for each of its children. Whether a node is or isn't sufficiently far away from a body, depends on the quotient $s / d$, where s is the width of the region represented by the internal node, and d is the distance between the body and the node's center of mass.

This means we don't have to loop over every pair of particles and significantly speed up the force calculation and brings it down from $\mathcal{O}(N_p^2)$ for direct summation down to $\mathcal{O}(N_p\log(N_p))$.
</p>

<h3>Hybrid method (Tree-PM):</h3>
<p>
Tree-PM is one great algorithm that combines the best of two worlds. The force can be split into a "short-range" and a "long-range" component. A tree is used to compute the short-range component and Fourier transforms is used to compute the long-range component.

To see how this can be done we start with the Poisson equation in Fourier space
$$\Phi = -\frac{\beta\delta}{k^2}$$
and write this as
$$\Phi = -\frac{\beta\delta}{k^2} e^{-(kr_s)^2} -\frac{\beta\delta}{k^2}(1-e^{-(kr_s)^2}) \equiv \Phi_{\rm short-range} + \Phi_{\rm long-range}$$
where $r_s$ is some length-scale (defining what we mean by short and long). The long range component is computed in the same was as we usually solve it except we include the extra factor $(1-e^{-(kr_s)^2})$ multiplying the density contrast:
$${\bf F} = \mathcal{F}^{-1}\left[-i\vec{k}\frac{\mathcal{F}[\delta]}{k^2}\cdot (1-e^{-(kr_s)^2}\right]$$

The short-range force in real-space (computed by taking the inverse Fourier transform of the expression above and differentiating it to get the force) corresponds to
$${\bf F} = -\frac{Gm{\bf r}}{r^2}\left[\text{erfc}(r/2r_s) + \frac{r}{r_s\sqrt{\pi}}e^{-(r/2r_s)^2})\right]$$
where erfc is the so-called error-function.

We can now apply the tree algorithm to compute the short-range force using the expression above and combine it with the longe-range force, computed using Fourier transforms, to get the total force.

<p align="center">
<img src="images/treepm.png" width="50%"><br>
Figure: The short, long and total force using the Tree-PM method. Taken from <a href="https://arxiv.org/pdf/astro-ph/9911025.pdf" style="display: inline;">this paper</a>.
</p>

</p>

<h3>Fast approximate methods (COLA):</h3>

            <p>
            Full N-body simulations are accurate but expensive: achieving percent-level power-spectrum
            accuracy typically requires $\mathcal{O}(10^3)$ time-steps and a Tree-PM or FMM force
            solver. For applications that require many simulation realisations &mdash; parameter inference,
            covariance matrix estimation, emulator training, or survey mock catalogues &mdash; faster
            approximate methods are essential. <b>COLA</b> (COmoving Lagrangian Acceleration,
            Tassev, Zaldarriaga &amp; Eisenstein 2013) is the most widely used such method.
            </p>

            <p>
            <b>The COLA idea.</b>
            Split the particle displacement into a LPT piece and a residual:
            $$\vec{x}(t) = \vec{x}_\mathrm{LPT}(\vec{q},t) + \vec{x}_\mathrm{res}(\vec{q},t),$$
            where $\vec{x}_\mathrm{LPT} = \vec{q} + D_1\boldsymbol{\psi}^{(1)} + D_2\boldsymbol{\psi}^{(2)}$
            is the 2LPT prediction and $\vec{x}_\mathrm{res}$ is the deviation from it due to
            non-linear collapse.
            Defining the residual momentum $\vec{P}_\mathrm{res} = a^2\dot{\vec{x}}_\mathrm{res}$,
            the equations of motion for the residual are
            $$\frac{d\vec{x}_\mathrm{res}}{dt} = \frac{\vec{P}_\mathrm{res}}{a^2}, \qquad
            \frac{d\vec{P}_\mathrm{res}}{dt} = -\vec{\nabla}\Phi - \frac{d}{dt}\!\left(a^2\dot{\vec{x}}_\mathrm{LPT}\right),$$
            where the last term is the LPT acceleration that must be subtracted.
            The residual evolves from zero: $\vec{x}_\mathrm{res}=0$ and $\vec{P}_\mathrm{res}=0$
            at the initial time (by construction).
            </p>

            <p>
            <b>Why this helps.</b>
            In the quasi-linear regime the residual is small, so the residual equations can be
            integrated accurately with very few large time-steps &mdash; typically $\mathcal{O}(10)$
            steps suffice to reach $\lesssim 1\%$ accuracy on the power spectrum up to
            $k \sim 1\,h\,\mathrm{Mpc}^{-1}$, compared to $\mathcal{O}(10^3)$ for standard leapfrog.
            The gravitational force is computed with a cheap PM solver (no tree), so the total
            cost per mock is $\sim 100$ times lower than a full N-body run at comparable box size and resolution.
            </p>

            <p>
            <b>Time-stepping.</b>
            The standard COLA time-step uses ordinary leapfrog (DKD) on the residual:
            <ol>
            <li><b>Drift</b>: advance $\vec{x}_\mathrm{res}$ by half a step using $\vec{P}_\mathrm{res}$,
                then add the LPT drift to get the full particle positions
                $\vec{x} = \vec{x}_\mathrm{LPT}(\vec{q},t_{n+1/2}) + \vec{x}_\mathrm{res}$.</li>
            <li><b>Kick</b>: compute the PM force $-\vec{\nabla}\Phi$ at these positions,
                subtract the 2LPT acceleration
                $\vec{a}_\mathrm{LPT}=\ddot{\vec{x}}_\mathrm{LPT}+2H\dot{\vec{x}}_\mathrm{LPT}$,
                and update $\vec{P}_\mathrm{res}$ by a full step.</li>
            <li><b>Drift</b>: advance $\vec{x}_\mathrm{res}$ by another half step.</li>
            </ol>
            Because the 2LPT trajectory is known analytically for all $t$, the LPT drift and kick
            contributions are computed on the fly at negligible cost.
            </p>

            <p>
            <b>Accuracy and limitations.</b>
            COLA reproduces the matter power spectrum to $\sim 1\%$ up to
            $k \sim 0.5$&ndash;$1\,h\,\mathrm{Mpc}^{-1}$ and halo abundances to $\sim 5\%$,
            depending on the number of steps and mass resolution.
            The method is less accurate for halo profiles and small-scale clustering, because
            the PM force resolution is limited and the residual integrator cannot capture
            fast orbit dynamics deep inside halos.
            Extensions include:
            <ul>
            <li><b>L-PICOLA</b> (Howlett et al. 2015): a parallel MPI implementation with
                on-the-fly light-cone output.</li>
            <li><b>FML/COLA</b>: a modern C++ framework (Winther et al. 2017, 2023) that supports
                modified gravity theories, massive neutrinos (via linear response), and
                higher-order LPT (3LPT).</li>
            <li><b>FastPM</b>: uses the $\Pi$-integrator instead of explicit LPT subtraction,
                achieving similar accuracy with a cleaner symplectic structure
                (see the section on PT-informed integrators above).</li>
            </ul>
            The choice between COLA, FastPM, and related methods depends on the application:
            COLA is preferred when an explicit LPT decomposition is useful (e.g.\ for
            modified gravity), FastPM when a clean symplectic integrator is desired.
            Both are widely used to generate the $\mathcal{O}(10^3)$&ndash;$10^4$ mock
            catalogues needed for covariance matrix estimation in stage-IV surveys.
            </p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="density">Algorithms for density assignment</h2>
</header>
<hr/>

<p>
When using the Particle-Mesh (PM) algorithm we need to go from a set of $N_{\rm part}$ discrete point-particles to a smooth density field on a regular rectangular grid of $N^3$ cells. This step is called <b>density assignment</b> (or mass assignment). Formally we are computing a convolution of the particle distribution with a kernel $W$:
$$\rho(\vec{x}) = \sum_{i=1}^{N_{\rm part}} m_i\, W(\vec{x} - \vec{x}_i)$$
Dividing by the mean density $\bar\rho$ and the cell volume $\Delta x^3$ (where $\Delta x = B/N$ is the grid spacing) turns this into the overdensity $\delta$ at each grid point. Since the kernel integrates to unity, $\int W(\vec{x})\,d^3x = 1$, mass is automatically conserved.
</p>

<p>
The standard family of kernels are the <b>B-splines</b> of successive order, built by convolving a tophat $H$ of width $\Delta x$ with itself:
$$W_1 = H \quad (\text{NGP}), \qquad W_2 = H*H \quad (\text{CIC}), \qquad W_3 = H*H*H \quad (\text{TSC}), \quad \ldots$$
Higher order means a smoother density field but more cells touched per particle and therefore more work. In practice CIC is the most common choice as a good compromise. The key quantity when assigning a particle is its <b>fractional offset</b> from a grid node. Writing the particle position in grid units as $\xi = x\,N/B$, the fractional offset from the lower cell boundary with index $i = \lfloor\xi\rfloor$ is $u = \xi - i \in [0,1)$.
</p>

<h3>Nearest Grid Point (NGP):</h3>
<p>
The simplest method assigns each particle entirely to the one cell it resides in. The 1D kernel is a tophat of width $\Delta x$:
$$W_{\rm NGP}(u) = \begin{cases} 1 & |u| < \tfrac{1}{2} \\ 0 & \text{otherwise}\end{cases}$$
For a box of size $B$ and a grid with $N$ cells per dimension the cell index of a particle at position $(x,y,z)$ is
$$i_x = \left\lfloor\frac{x}{B}N\right\rfloor, \quad i_y = \left\lfloor\frac{y}{B}N\right\rfloor, \quad i_z = \left\lfloor\frac{z}{B}N\right\rfloor$$
and we add the particle mass to the single cell $(i_x, i_y, i_z)$. For equal-mass particles we can work directly with counts: after looping over all particles, $\delta_{i_x i_y i_z} = N_{\rm cell}/\bar{N}_{\rm cell} - 1$ where $\bar{N}_{\rm cell} = N_{\rm part}/N^3$. NGP is fast (one cell touched per particle per dimension) but produces a noisy, discontinuous density field.
</p>

<h3>Cloud-In-Cell (CIC):</h3>
<p>
CIC treats each particle as a uniform cube (a "cloud") of side $\Delta x$. The overlap of the cloud with each neighbouring cell gives the weight. The 1D kernel is a triangle function:
$$W_{\rm CIC}(u) = \begin{cases} 1 - u & 0 \le u < 1 \\ 0 & \text{otherwise}\end{cases}$$
In 3D the kernel factorises, $W_{\rm CIC}(\vec{u}) = W_{\rm CIC}(u_x)\,W_{\rm CIC}(u_y)\,W_{\rm CIC}(u_z)$, so a particle touches at most $2^3 = 8$ cells. Given fractional offsets $(u_x, u_y, u_z) \in [0,1)$ measured from the lower-left corner of the containing cell, the weights for the two neighbours in each dimension are $t_\alpha = u_\alpha$ and $1 - t_\alpha$. The weight for each of the 8 cells $(i_x + \delta_x,\, i_y + \delta_y,\, i_z + \delta_z)$ with $\delta_\alpha \in \{0,1\}$ is therefore
$$w = \prod_{\alpha\in\{x,y,z\}} \left[t_\alpha\,\delta_\alpha + (1-t_\alpha)(1-\delta_\alpha)\right]$$
The particle mass is multiplied by $w$ and added to each of the 8 cells. Periodic boundary conditions are handled with a modulo wrap: cell index $\to (i + N) \bmod N$. The 8 weights always sum to 1, so mass is conserved exactly.
</p>

<h3>Triangular Shaped Cloud (TSC):</h3>
<p>
TSC uses a quadratic B-spline, spreading each particle over $3^3 = 27$ cells. Writing $u \in (-\tfrac{3}{2}, \tfrac{3}{2})$ for the signed offset from the nearest grid node in grid units, the 1D kernel is
$$W_{\rm TSC}(u) = \begin{cases} \tfrac{3}{4} - u^2 & |u| < \tfrac{1}{2} \\ \tfrac{1}{2}\!\left(\tfrac{3}{2} - |u|\right)^2 & \tfrac{1}{2} \le |u| < \tfrac{3}{2} \\ 0 & \text{otherwise}\end{cases}$$
The three 1D weights (left, centre, right of the nearest node) are $w_{-1} = \tfrac{1}{2}(\tfrac{1}{2}-u)^2$, $w_0 = \tfrac{3}{4}-u^2$ and $w_1 = \tfrac{1}{2}(\tfrac{1}{2}+u)^2$ where $u = \xi - \lfloor\xi + \tfrac{1}{2}\rfloor$ is the offset from the nearest node. They sum to 1 for all $u$.
</p>

<h3>Summary:</h3>
<p>
The table below collects the key properties of the three schemes:
</p>
<div style="overflow-x:auto;">
<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse; max-width:100%;">
  <tr style="background:#f0f0f0;"><th>Scheme</th><th>B-spline order</th><th>Cells per dim</th><th>1D weights ($u$ = fractional offset from lower corner)</th><th>Continuity</th></tr>
  <tr><td>NGP</td><td>1</td><td>1</td><td>$w_0 = 1$</td><td>discontinuous</td></tr>
  <tr><td>CIC</td><td>2</td><td>2</td><td>$w_0 = 1-u,\quad w_1 = u$</td><td>$C^0$</td></tr>
  <tr><td>TSC</td><td>3</td><td>3</td><td>$w_{-1} = \tfrac{1}{2}(\tfrac{1}{2}-u)^2,\quad w_0 = \tfrac{3}{4}-u^2,\quad w_1 = \tfrac{1}{2}(\tfrac{1}{2}+u)^2$</td><td>$C^1$</td></tr>
</table>
</div>
<img src="images/nbody_bspline_kernels.png" width="70%" style="display:block;margin:1em auto;"><br>
<p style="text-align:center;font-style:italic;font-size:0.92em;">The three standard B-spline density-assignment kernels in real space.</p>
<p>
Higher-order kernels give smoother density fields at the cost of more work per particle: in 3D the cost scales as (cells per dim)$^3$, so NGP touches 1 cell, CIC 8, and TSC 27. Because the assignment kernel smooths the density field, the power spectrum of the computed density field is suppressed by the square of the window function $W(\vec{k})$; this smoothing must be undone by <b>deconvolution</b> before estimating the power spectrum (described in the power-spectrum estimation section below). The grid also introduces <b>aliasing</b> from modes beyond the Nyquist frequency, which can be mitigated by <b>interlacing</b> (also described below).
</p>

<!--
<p>
When using the Particle-Mesh (PM) algorithm we have a grid for which the particle masses are assigned to. Typically this is a regular rectangular grid (as this is easy to work with and makes it easy to use numerical Fourier transforms) and is the case we will cover here, but in principle any grid will do (for example tesselations based grids).

The most commonly used methods for creating the density field are so-called B-spline interpolation (of different orders depending on the required smoothness of the density field that you want). 

The simplest algorihm is to assign the particles to the cell they reside in. This is the so-called Nearest Grid-Point (NGP) assignment method. If we have a periodic box then all the positions are in $[0,B)$ with $B$ being the box-size and a rectangular grid with $N$ points per dimension so that the grid-centers reside at integer muliplies of $\frac{B}{N}$ in the box. We can then compute the index $(i_x,i_y,i_z))$ of the cell the particle resides in ($i_x,i_y,i_z\in[0,N)$) as:
$$i_x =  \left\lfloor\frac{x}{B} N\right\rfloor$$
$$i_y =  \left\lfloor\frac{y}{B} N\right\rfloor$$
$$i_z =  \left\lfloor\frac{z}{B} N\right\rfloor$$
and add the mass of each particle to the cell it resides in (of course remembering to reset the whole grid to $0$ beforehand). After going through all the particles we have a grid of masses and just dividing by the volume of each cell gives us the density grid. In practice you can combine these steps to avoid having to go through the grid many times. For the simplest dark matter simulations where all the particles have the same mass we can compute
$$\frac{\rho}{\overline{\rho}} = \frac{\text{number of particles in each cell}}{\text{mean particles in each cell}}$$
where the denominator is simply $\frac{N_{\rm particles}}{N^3}$ so if we add the particles to each cell with "mass" (weight) $\frac{N^3}{N_{\rm particles}}$ when we are done adding the particles we will have a normalized density field.

A more general way of phrasing what we do above is to say that we perform a convolution of the analytical density field $W * \delta(x) = W * \sum_i m_i \delta_D(x-x_i)$ with some kernel $W$:
$$W = \left\{ \matrix{1 & \text{if } $|xh| < \frac{1}{2}|$\\ 0 & \text{otherwise}}$$
The only difference with other methods of this type is that the kernel changes.
</p>
-->

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="timestep">Algorithms for time-integration</h2>
</header>
<hr/>

<p>
The geodesic equation we need to evolve in an ${\it N}$-body simulation
$$\frac{d^2{\bf x}}{d\tau^2} = -\nabla\Phi$$
can be written as a system of two first order equation
$$\frac{d{\bf x}}{d\tau} = {\bf v}$$
$$\frac{d{\bf v}}{d\tau} = -\nabla\Phi$$
These equations need to be discretized and there are many ways of doing it (Eulers method, Runge Kutta, ...), but it's important to choose a method suitable for the problem at hand. First of all the step of evolving the velocity is expensive at it requires us to compute the force for all particles thus we want to be able to do as few force evaluations per unit step in time. We also want a method that is good at dealing with orbits. In a simulations most of the mass will end up in halos and a typical particle in halos will end up doing many orbits from entering to the simulation is over. It turns out that the usual simple methods like Euler and Runge Kutta are not great at orbits: the particle will tend to either gain or lose energy over time. A better method is a method that explicitly conserves energy: a so-called symplectic algorithm. Such algorithms always exists for systems derivable from a Hamiltonian and the simplest one is the so-called Leapfrog algorithm
$${\bf x}_{n+1} = {\bf x}_n + {\bf v}_{n+1/2}\Delta\tau$$
$${\bf v}_{n+1/2} = {\bf v}_{n-1/2} + (-\nabla\Phi)_n\Delta\tau$$
The velocities and positions are displaced by one half time-step (achieved by for example taking a half-step in velocity at the start of the simulation).
</p>

<p align="center">
<img src="images/leapfrog.png" width="70%"><br>
<img src="images/leapfrog_energy.png" width="75%"><br>
Figure: Image by V. Springel (<a href="http://inspirehep.net/record/1334776?ln=en" style="display: inline;">article</a>). Simulations of a Keplerian orbit using different discretization schemes. The analytical solution is in blue. We see that after enough orbits the numerical solution start deviating from this. For the second order Runge Kutta the orbits gets larger and larger and consequently the energy grows with time. For the fourth order Runge Kutta the orbits (and therefore the energy) decays in time. Of these three algorithms, only leapfrog is able to conserve energy and keep the shape of the orbit (though it does precess over time). 
</p>

<p>
Leapfrog is $\mathcal{O}(\Delta\tau^2)$ accurate in time which is good enough for most purposes as long as the time-step is not too large. If this is not enough then there are higher order symplectic algorithms which go by the name Yoshida methods that can be used.
</p>

<h3>Perturbation-theory informed integrators:</h3>
<p>
Standard leapfrog with a fixed global time-step is inefficient for cosmological simulations. The deeper problem is that at early times, before orbits cross, the particle trajectories are very smooth and well described by the <b>Zel'dovich approximation</b> (1LPT): $\vec{x}(t) = \vec{q} + D_+(t)\boldsymbol{\psi}(\vec{q})$, where $\vec{q}$ is the Lagrangian (initial) position and $\boldsymbol{\psi}$ is the displacement field. Ordinary leapfrog cannot reproduce this motion exactly even with many steps because its drift and kick operators have no knowledge of the linear growth. Perturbation-theory (PT) informed integrators build LPT directly into the time-stepping, reproducing Zel'dovich motion exactly by construction and achieving much better accuracy on large scales with $\mathcal{O}(10)$ steps rather than $\mathcal{O}(1000)$.
</p>

<p>
One approach is <b>COLA</b> (COmoving Lagrangian Acceleration): compute the LPT displacement explicitly and run an $N$-body simulation only for the <em>residual</em> on top of it. This is elegant but requires storing the LPT solution for all particles and introduces a tuning parameter. The <b>$\Pi$-integrator</b> family takes a different route: it modifies the leapfrog operators themselves so that they reduce to Zel'dovich evolution in the linear regime, with no extra storage and no tuning.
</p>

<p>
The starting point is to use the linear growth factor $D = D_+(a)$ as the time variable instead of conformal time, and to replace the canonical momentum $\vec{P} = a^2\dot{\vec{x}}$ by the <b>rescaled momentum</b>
$$\boldsymbol{\Pi} = \frac{d\vec{x}}{dD} = \frac{\vec{P}}{F}, \qquad F(a) \equiv a^3 H \frac{dD_+}{da}$$
In an Einstein-de Sitter universe $D_+ = a$ so $F = a^{3/2}H_0\Omega_m^{1/2}$ and $\boldsymbol{\Pi} \approx \vec{P}/a^{3/2}$. The equations of motion become
$$\frac{d\vec{x}}{dD} = \boldsymbol{\Pi}, \qquad \frac{d\boldsymbol{\Pi}}{dD} = -\frac{3\Omega_m}{2D}\boldsymbol{\Pi} + g(D)\vec{A}(\vec{x})$$
where $\vec{A} = -\nabla\Phi$ is the gravitational acceleration and $g(D) = a/F^2$. In the Zel'dovich regime (linear, before shell-crossing) $\boldsymbol{\Pi}$ is constant in time ($\boldsymbol{\Pi} = \boldsymbol{\psi}$) because the displacement grows exactly as $D$.
</p>

<p>
The $\Pi$-integrator is a <b>Drift-Kick-Drift</b> (DKD) splitting of these equations. Compared to standard leapfrog the only change is in the kick step, which picks up a coefficient $p$ on the old momentum and a weight $q$ on the acceleration:
$$\text{Drift:} \quad \vec{x}^{n+1/2} = \vec{x}^n + \frac{\Delta D}{2}\,\boldsymbol{\Pi}^n$$
$$\text{Kick:} \quad \boldsymbol{\Pi}^{n+1} = p\,\boldsymbol{\Pi}^n + q\,\vec{A}(\vec{x}^{n+1/2})$$
$$\text{Drift:} \quad \vec{x}^{n+1} = \vec{x}^{n+1/2} + \frac{\Delta D}{2}\,\boldsymbol{\Pi}^{n+1}$$
Standard leapfrog in $D$-time corresponds to $p=1$ and $q = \Delta D\,g(D_{n+1/2})$. The key constraint is <b>Zel'dovich consistency</b>: requiring the scheme to reproduce exact 1LPT motion fixes the ratio
$$\frac{1-p}{q} = \frac{3\Omega_m}{2}D_{n+1/2}$$
Any $(p,q)$ satisfying this condition will track the large-scale structure correctly even with very few steps. Different choices give different members of the family:
</p>
<ul>
<li><b>FastPM</b>: the symplectic choice $p = F(D_n)/F(D_{n+1}) \approx (a_n/a_{n+1})^{3/2}$. Symplectic and Zel'dovich consistent; the most widely used fast approximate simulation code.</li>
<li><b>LPTFrog</b>: motivated by a locally quadratic (2LPT-like) trajectory, giving $p = [1-(\Delta D/2)f_{n+1/2}]/[1+(\Delta D/2)f_{n+1/2}]$ where $f = d_D\ln F$. Not symplectic but accurate at second order and inexpensive.</li>
<li><b>PowerFrog</b>: designed to match 2LPT as $D\to 0$. The most accurate of the family for a given number of steps.</li>
</ul>
<p>
All of these integrators require the same number of force evaluations per step as standard leapfrog (one per DKD cycle), so the cost per step is identical. The gain is that far fewer steps are needed to reach the same accuracy in the power spectrum and bispectrum. For a detailed derivation and comparison see <a href="https://arxiv.org/abs/2301.09655" style="display: inline;">List &amp; Hahn (2023)</a>.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="powerest">Algorithms for power-spectrum estimation</h2>
</header>
<hr/>

<p>
The power-spectrum is just the square of the Fourier components. Starting with an overdensity field $\delta(\vec{x})$ we can compute this by first taking the (discrete) Fourier transform to get $\hat{\delta}(\vec{k})$, define some bins $k_1,k_2,\ldots,k_i = k_1 + i\Delta k$ and estimate the power-spectrum by computing
$$P(k) = \left\lt |\delta(\vec{k})|^2\right\gt = \frac{\sum_{k-\Delta k/2 \lt |\vec{k}| \lt k + \Delta k/2}|\delta(\vec{k})|^2}{\sum_{k-\Delta k/2 \lt |\vec{k}| \lt k + \Delta k/2} 1}$$
where the mean is taken over all Fourier modes with $k-\Delta k/2 \lt |\vec{k}| \lt k + \Delta k/2$ where $\Delta k$ defines the size of the binning we use. There are some effects that are important to be aware off that one should correct to get accurate results.
</p>

<p>
By discretizing the density field on a grid we only sample it at discrete points $(\frac{i}{N},\frac{j}{N},\frac{k}{N})B$ with $i,j,k\in \{0,1,\ldots,N-1\}$ and the resulting Fourier transforms will then only gives us the Fourier modes $(\frac{i}{N},\frac{j}{N},\frac{k}{N})\frac{2\pi}{B}$ with $i,j,k\in\{-N/2,\ldots,-1,0,1,\ldots,N/2\}$. The largest frequency we can sample is to so-called Nyquist frequency $k_{\rm ny} = \frac{N}{2}\frac{2\pi}{B}$ corresponding to a wavelength equal to twice the grid-size $\Delta x = B/N$. The smallest frequency we have access to is the so-called fundamental mode $k_{\rm fund} = \frac{2\pi}{B}$ corresponding to a wavelength the size of the box. These two scales sets the resolution of a numerical power-spectrum. 
</p>

<h3>Sample variance:</h3>
<p>
Remember cosmic variance? We have the same effect in simulations. If the density field we started off with is a gaussian random field then for a given wavenumber $k$ we only have $N_k \simeq \frac{4\pi k^2\Delta k}{k_{\rm fund}^3}$ modes availiable to estimate the power-spectrum from so there is a sample variance
$$\Delta P(k) = \frac{P(k)}{\sqrt{N_k}}$$
associated with this and the power-spectrum will have a big uncertainty on the largest scales. One can beat down this variance by running many simulations with different initial conditions (which effectively gives us more modes) or use a bigger boxsize such that the modes of interest are well sampled. One "trick" of getting around this almost completely, that turns out to work very well and not give biased results for a wide range of observables even though it's not a perfect gaussian random field random field anymore, is to use so-called amplitude fixed initial conditions (see initial conditions section). This can also be combined with paired simulations: we run two simulations where the second one has all the phases inverted (to an overdensity becomes an underdensity) and compute the mean power-spectra of these two simulations.
</p>

<h3>Discrete Fourier transform:</h3>
<p>
The cosmological density field is continuous, while in a simulation we often discretize it on a grid to obtain the density field at $N^3$ points $(i_xB/N_,i_yB/N,i_zB/N)$ with $i_x = 0,1,2,\ldots, N-1$ and similary for $y$ and $z$. We can then perform a discrete Fourier transform by computing the sum
$$f(\vec{k}) = \sum_{\vec{x}} f(\vec{x}) e^{-i\vec{k}\cdot\vec{x}}$$
to get the Fourier modes on a grid $\vec{k} = (2\pi i_x/BN, 2\pi i_y/BN, 2\pi i_z/BN)$ with $i_x = -N/2, \ldots, -1,0,1,\ldots, N/2-1$ and similary for $y$ and $z$. The inverse transform is given by
$$f(\vec{x}) = \frac{(2\pi)^3}{B^3}\sum_{\vec{k}} f(\vec{k}) e^{i\vec{k}\cdot\vec{x}}$$
where the prefactor is the discrete equivalent of the $\frac{1}{(2\pi)^3}$ factor we need in continuous Fourier transform / inverse transform. There exists fast algorithms for computing such Fourier transforms that can do these sums with a $N\log(N)$ complexity (for example in C/C++ one can download and use the FFTW library).
</p>

<h3>Deconvolution:</h3>
<p>
When we compute the density field by assigning particles to a grid we compute $W*\delta$ where $W$ is our density assignment kernel. By the <a href="https://en.wikipedia.org/wiki/Convolution_theorem" style="display: inline">convolution theorem</a> $\mathcal{F}[A*B] = \mathcal{F}[A]\mathcal{F}[B]$ so the fourier transform so the Fourier transform we compute is really
$$\delta_{\rm Computed}(\vec{k}) = W(\vec{k})\delta(\vec{k})$$
The B-spline density assignement kernels are defined as $W  = H$ for NGP ($H$ being the tophat), $W = H*H$ for CIC and in general $W = H*\ldots *H$ for a $N$th order B-spline kernel. The Fourier transform of a 1D tophat of size $\Delta x$ (in this case the grid-spacing) is simply $\frac{\sin(k\Delta x/2)}{k\Delta x/2}$ so in 3 dimensions the $N$th B-spline kernel is
$$W(\vec{k}) = \left(\frac{\sin(k_x\Delta x/2)}{k_x\Delta x/2} \frac{\sin(k_y\Delta x)}{k_y\Delta x/2}\frac{\sin(k_z\Delta x/2)}{k_z\Delta x/2}\right)^N$$
Thus even though the density assignment for high order looks very complicated it has a simple Fourier space window function. The density field we want, $\delta(\vec{k})$, can be found from the one we compute, $\delta_{\rm Computed}(\vec{k})$, by simply dividing by the window function. This is called <a href="https://en.wikipedia.org/wiki/Deconvolution" style="display: inline">deconvolution</a> (we undo the convolution that we did when doing the density field assignement).
</p>
<img src="images/nbody_window_functions.png" width="70%" style="display:block;margin:1em auto;"><br>
<p style="text-align:center;font-style:italic;font-size:0.92em;">Squared window functions $|\tilde{W}(k)|^2$ for NGP, CIC, and TSC vs $k/k_\mathrm{Ny}$. Higher-order kernels suppress power more strongly near the Nyquist frequency, requiring a larger deconvolution correction.</p>


<h3>Aliasing:</h3>
<p>
<a href="https://en.wikipedia.org/wiki/Aliasing" style="display: inline">Aliasing</a> is the contamination of a Fourier mode $\vec{k}$ by power from modes at $\vec{k} + n\vec{k}_{\rm ny}$ ($n\in\mathbb{Z}^3$, $n\neq 0$) that are indistinguishable on a discrete grid. To see where it comes from, recall from the deconvolution section that the density field we compute is
$$\delta_{\rm grid}(\vec{k}) = W(\vec{k})\,\delta(\vec{k})$$
That relation is exact in the continuum, but when we discretise the density on a grid of $N^3$ cells, the <a href="https://en.wikipedia.org/wiki/Poisson_summation_formula" style="display: inline">Poisson summation formula</a> tells us that sampling at the grid nodes introduces periodic images of the spectrum, one for each lattice vector $\vec{k}_{\rm lat} = (2\pi/\Delta x)\hat{e}_\alpha$ of the reciprocal grid. The actual Fourier coefficient we compute is therefore
$$\tilde\delta_{\rm grid}(\vec{k}) = \sum_{\vec{n}\in\mathbb{Z}^3} W(\vec{k} + 2k_{\rm ny}\vec{n})\,\delta(\vec{k} + 2k_{\rm ny}\vec{n})$$
where $k_{\rm ny} = \pi/\Delta x$ is the Nyquist wavenumber and $\vec{n}=(n_x,n_y,n_z)$ runs over all integer triples. The $\vec{n}=\vec{0}$ term is the true signal; all $\vec{n}\neq\vec{0}$ terms are aliases. For a smooth spectrum and a good assignment kernel (which suppresses $W$ at high $k$), the aliases are small, but they are never zero.
</p>

<h3>Interlacing:</h3>
<p>
Interlacing cancels the leading alias by combining two density grids that are offset by half a cell. Consider shifting all particle positions by $\vec{s} = (\Delta x/2, \Delta x/2, \Delta x/2)$ before assigning to a second grid. A shift by $\vec{s}$ in real space multiplies each Fourier mode by a phase $e^{i\vec{k}\cdot\vec{s}}$, so the second grid gives
$$\tilde\delta_{\rm grid}^{(2)}(\vec{k}) = \sum_{\vec{n}\in\mathbb{Z}^3} e^{i(\vec{k}+2k_{\rm ny}\vec{n})\cdot\vec{s}}\,W(\vec{k}+2k_{\rm ny}\vec{n})\,\delta(\vec{k}+2k_{\rm ny}\vec{n})$$
With $\vec{s} = (\Delta x/2)\hat{\bf 1}$ we have $(\vec{k} + 2k_{\rm ny}\vec{n})\cdot\vec{s} = (\vec{k}\cdot\vec{s}) + \pi(n_x+n_y+n_z)$, so the phase of alias term $\vec{n}$ is
$$e^{i(\vec{k}+2k_{\rm ny}\vec{n})\cdot\vec{s}} = e^{i\vec{k}\cdot\vec{s}}\cdot(-1)^{n_x+n_y+n_z}$$
Averaging the two grids after removing the global shift phase $e^{i\vec{k}\cdot\vec{s}}$:
$$\frac{\tilde\delta_{\rm grid}^{(1)}(\vec{k}) + e^{-i\vec{k}\cdot\vec{s}}\tilde\delta_{\rm grid}^{(2)}(\vec{k})}{2} = \sum_{\vec{n}} \frac{1+(-1)^{n_x+n_y+n_z}}{2}\,W(\vec{k}+2k_{\rm ny}\vec{n})\,\delta(\vec{k}+2k_{\rm ny}\vec{n})$$
The prefactor $\tfrac{1}{2}[1+(-1)^{n_x+n_y+n_z}]$ equals $1$ when $n_x+n_y+n_z$ is even and $0$ when it is odd. This kills all aliases with an odd sum of indices — which includes the six nearest alias images $\vec{n}=\pm\hat{e}_\alpha$ — at the cost of only one extra density assignment and FFT. The surviving aliases (even, non-zero $\vec{n}$, starting with $\vec{n}=(1,1,0)$ and permutations) are suppressed by $W(\vec{k}+2k_{\rm ny}\vec{n})$, which is very small for any decent assignment kernel at those large wavenumbers. In practice, interlacing with CIC or TSC gives power spectra that are accurate to better than $0.1\%$ all the way to the Nyquist frequency.
</p>

<h3>Shot-noise correction:</h3>
<p>
The power-spectrum is the Fourier transform of the two-point correlation function which counts how many pairs of particles we have at a given separation. Whenever we work with point-particles then the particle and itself will be at zero separation. Thus the self-correlation of particles leads to $\xi(r=0) \propto N_{\rm particles}$ which is equivalent to a broadband correction $\frac{1}{n}$ to $P(k)$ where $n = N_{\rm particles} / B^3$ is the number density of the particles in our box. The power-spectrum we compute must be corrected for this by subtracting this so-called shot-noise contribution. This is straight forward, we simply subtract off a constant to the power-spectrum we have computed
$$P(k) \to P(k) - \frac{1}{n}$$
This is mainly an issue when we work with galaxies (or halos) where the number-density is not very high. In the figure below we show the effect of shot-noise.
</p>

<h3>Direct summation:</h3>
<p>
The overdensity field in our simulation box can be exactly represented as
$$\frac{\rho}{\overline{\rho}} = 1 + \delta(\vec{x}) = V\frac{1}{N_{\rm particles}}\sum_{i=1}^{N_{\rm particles}} \frac{m_i}{\overline{m}} \delta_D(\vec{x} - \vec{x}_i)$$
where $m_i,\vec{x}_i$ is the mass/position of particle $i$, $\overline{m} = \sum m_i/N_{\rm particles}$ is the mean particle mass, $V=B^3$ is the volume of the box, and $\delta_D$ the Dirac delta function. We can use the disrete Fourier transform of the delta function
$$\delta_D(\vec{x}) = \frac{1}{V}\sum_{\vec{k}} e^{i\vec{k}\cdot \vec{x}}$$
to get
$$\delta(\vec{k}) = -\frac{V\delta_{\vec{k},0}}{(2\pi)^3} + \frac{V}{(2\pi)^3}\frac{1}{N_{\rm particles}}\sum_{i=1}^{N_{\rm particles}} \frac{m_i}{\overline{m}} e^{-i\vec{k}\cdot \vec{x}_i}$$
This allows us to compute exactly the Fourier components of the density field from which we can estimate the power-spectrum. Doing it this way we have no issue with aliasing and we don't need to do any deconvolution (but shot-noise still needs to be subtracted), however it's very expensive as computing this sum for all the same grid-points as we would compute it for by performing the Fourier transform requires $N^3\cdot N_{\rm particles}$ operations! This method is therefore mainly used as a test of other faster methods.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="halo">Algorithms for halo-finding</h2>
</header>
<hr/>

<p>
After running an $N$-body simulation the raw output is simply a list of particle positions and velocities. To connect this to observations we need to identify the gravitationally bound, virialized clumps of dark matter that galaxies form inside: <b>dark matter halos</b>. A halo-finder takes the particle catalogue and returns a list of halos, each with a centre, a mass, a radius, and a membership list. All finders share two conceptual steps: <b>linking</b> (decide which particles belong to the same object) and <b>characterising</b> (compute the centre, mass, radius, and remove unbound particles).
</p>

<h3>Friends-of-Friends (FoF):</h3>
<p>
The most widely used linker is the <b>Friends-of-Friends</b> (FoF) algorithm. Two particles are "friends" if their separation is less than a fixed <b>linking length</b> $\ell = b\,\bar{d}$, where
$$\bar{d} = \left(\frac{N_{\rm part}}{V}\right)^{-1/3}$$
is the mean inter-particle spacing and $b$ is a dimensionless parameter. All particles connected by a chain of friendships form one group. The standard choice $b = 0.2$ can be motivated by spherical-collapse theory: a uniform sphere linked at $b=0.2$ has a mean interior overdensity
$$\bar\delta \approx \frac{3}{4\pi b^3} - 1 \approx 180$$
which is close to the virial overdensity $\Delta_{\rm vir} \approx 178\,\Omega_m^{0.45}$ predicted for a collapsed, virialized halo in a $\Lambda$CDM universe. So $b=0.2$ naturally selects virialized objects without any assumed geometry.
</p>
<p>
In practice the linking is done by building a $k$-d tree or a grid of cells of size $\ell$: for each particle we only need to check neighbours in the surrounding $3^3$ cells, giving an overall complexity of $\mathcal{O}(N_{\rm part}\log N_{\rm part})$. The group membership is tracked with a Union-Find data structure that merges groups efficiently as new links are found.
</p>
<p>
The main weakness of FoF is the <b>bridging problem</b>: two distinct halos that happen to be connected by a thin bridge of particles (e.g. along a filament) are incorrectly merged into one group. This is why FoF is often followed by a secondary step (unbinding or a phase-space finder) that splits these artificial mergers.
</p>

<h3>Spherical Overdensity (SO):</h3>
<p>
An alternative approach first identifies a <b>centre</b> (typically the particle with the highest local density, or the centre of mass of an FoF group) and then grows a sphere outward until the mean enclosed density equals $\Delta$ times the critical density $\rho_c$:
$$\frac{M(\lt R_\Delta)}{\frac{4}{3}\pi R_\Delta^3} = \Delta\,\rho_c(z)$$
This defines the <b>SO mass</b> $M_\Delta$ and the <b>SO radius</b> $R_\Delta$ simultaneously. Common choices are $\Delta = 200$ (a proxy for the virial radius), $\Delta = 500$ (relevant for X-ray cluster observations, which probe only the inner regions), and the redshift-dependent virial value $\Delta_{\rm vir}(z)$. Halos found this way are often labelled $M_{200c}$, $M_{500c}$ etc. where the subscript $c$ indicates the density is measured relative to $\rho_c$ (some authors use $m$ for the mean density $\bar\rho_m$ instead).
</p>
<p>
SO masses are more directly comparable to observational mass estimates (from weak lensing, X-ray, or the Sunyaev-Zel'dovich effect) than FoF masses, but they require a centre to be found first and can be sensitive to that choice for merging halos.
</p>

<h3>Unbinding:</h3>
<p>
Both FoF and SO groups can contain <b>unbound particles</b>: particles that are passing through the halo but have enough kinetic energy to escape. To obtain a clean virial mass these must be removed. The unbinding procedure is iterative:
</p>
<ol>
  <li>Compute the gravitational potential $\Phi(\vec{x})$ of all particles in the group (using a tree or direct summation).</li>
  <li>Compute the total energy of each particle: $E_i = \tfrac{1}{2}|\vec{v}_i - \vec{v}_{\rm cm}|^2 + \Phi(\vec{x}_i)$ where $\vec{v}_{\rm cm}$ is the centre-of-mass velocity of the group.</li>
  <li>Remove all particles with $E_i > 0$ (unbound).</li>
  <li>Recompute the potential and repeat until no more particles are removed.</li>
</ol>
<p>
The fraction of unbound particles is typically small ($\lesssim 5\%$) for well-resolved halos in equilibrium, but can be significant for recently merged or tidally disturbed systems.
</p>

<h3>Phase-space Friends-of-Friends (6D FoF):</h3>
<p>
The bridging problem of 3D FoF can be largely cured by linking in the full 6-dimensional phase space of positions <em>and</em> velocities. Two particles are linked if they are close in both position and velocity simultaneously:
$$\sqrt{\frac{|\vec{x}_i - \vec{x}_j|^2}{\ell_x^2} + \frac{|\vec{v}_i - \vec{v}_j|^2}{\ell_v^2}} \lt 1$$
where $\ell_x$ and $\ell_v$ are the position and velocity linking lengths. Filament particles, which have coherent bulk velocities very different from the halo's internal velocity dispersion, are no longer linked to the halo. The most widely used implementation of this idea is <b>ROCKSTAR</b> (Robust Overdensity Calculation using K-Space Topologically Adaptive Refinement), which also naturally identifies <b>subhalos</b> (halos within halos) and tracks them robustly through merger events. ROCKSTAR first groups particles in 3D, then refines each group by recursively applying 6D FoF at decreasing linking lengths to resolve the substructure.
</p>



<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="hmf">The halo mass function: Press-Schechter and Sheth-Tormen</h2>
</header>
<hr/>

<p>
Once halos are identified, the most basic statistic is the <b>halo mass function</b>: the comoving number density of halos per unit (logarithmic) mass, $dn/d\ln M$. It is one of the most powerful cosmological probes we have, because the abundance of the most massive objects, galaxy clusters, is exponentially sensitive to the amplitude of the density fluctuations. Remarkably, it can be predicted to 10&ndash;20% accuracy from the <em>linear</em> power spectrum alone, combined with a simple model for how an overdense region collapses. This section goes through that model: spherical collapse, the Press-Schechter argument, its excursion-set justification, and the Sheth-Tormen improvement based on ellipsoidal collapse. These are the formulas you implement in <a href="milestone5.php" style="display: inline">Milestone V</a>.
</p>

<h3>Spherical collapse:</h3>
<p>
Consider a spherical region with a small initial overdensity in an Einstein-de Sitter universe. By Birkhoff's theorem the shell enclosing mass $M$ evolves like a closed Friedmann universe, independently of what is outside it, and its radius follows the parametric cycloid solution
$$R(\theta) = A\,(1-\cos\theta), \qquad t(\theta) = B\,(\theta - \sin\theta), \qquad A^3 = GMB^2.$$
The shell expands, reaches a maximum radius at $\theta = \pi$ (<b>turnaround</b>) and collapses to a point at $\theta = 2\pi$. The true (non-linear) density contrast inside the shell is
$$1 + \delta = \frac{9}{2}\frac{(\theta - \sin\theta)^2}{(1-\cos\theta)^3},$$
which is $\delta = 9\pi^2/16 - 1 \approx 4.55$ at turnaround and infinite at collapse. Expanding the same solution to lowest order in $\theta$ gives the density contrast that <em>linear</em> theory would have predicted,
$$\delta_{\rm lin} = \frac{3}{20}\left(6(\theta - \sin\theta)\right)^{2/3},$$
which is $1.062$ at turnaround and
$$\delta_c = \frac{3}{20}(12\pi)^{2/3} \approx 1.686$$
at collapse. This is the key number: <b>a region collapses at the time when its linearly extrapolated overdensity reaches $\delta_c \approx 1.686$</b>. In reality the collapse does not end at a point: the particles' random motions make the halo virialize at half the turnaround radius, and the mean density of the virialized halo is then $\Delta_{\rm vir} = 18\pi^2 \approx 178$ times the background density. For $\Lambda$CDM, $\delta_c$ depends only very weakly on $\Omega_M$ (it changes by less than 1%) and we use 1.686 throughout, while $\Delta_{\rm vir}$ changes more ($\approx 100$ relative to the critical density today).
</p>

<h3>The smoothed density field and $\sigma(M)$:</h3>
<p>
To ask whether the region around a point will form a halo of mass $M$, we smooth the linear density field with a spherical top-hat of the radius that encloses this mass in the mean, $M = \frac{4\pi}{3}\bar\rho_M R^3$. The variance of the smoothed field is
$$\sigma^2(R) = \int_0^\infty \frac{k^2\,dk}{2\pi^2}\,P(k)\,W^2(kR), \qquad W(x) = \frac{3(\sin x - x\cos x)}{x^3},$$
exactly the integral that defines $\sigma_8 = \sigma(8\,{\rm Mpc}/h)$ in <a href="theory_observables.php" style="display: inline">the observables section</a>. We write $\sigma(M)$ for $\sigma(R(M))$. It decreases with mass (small regions fluctuate more), and since linear perturbations grow uniformly, $\sigma(M, z) = D(z)\,\sigma(M, 0)$ with $D$ the growth factor normalised to 1 today. Collapse is then most naturally described by the <b>peak height</b>
$$\nu(M, z) = \frac{\delta_c}{\sigma(M, z)},$$
which says how many standard deviations a fluctuation must have to collapse. Halos with $\nu \lesssim 1$ are common; halos with $\nu \gg 1$ are rare, and their abundance is exponentially suppressed. Today $\nu = 1$ corresponds to $M_* \approx 5\times 10^{12}\,M_\odot/h$ (group-size halos), while a $10^{15}\,M_\odot/h$ cluster has $\nu \approx 3$.
</p>

<h3>The Press-Schechter argument:</h3>
<p>
Press and Schechter (1974) assumed that the linear density field is Gaussian and that every region whose smoothed linear overdensity exceeds $\delta_c$ has collapsed into a halo of mass $M$ or larger. The fraction of mass in such regions is then
$$F(\gt M) = \int_{\delta_c}^\infty \frac{d\delta}{\sqrt{2\pi}\sigma}\,e^{-\delta^2/2\sigma^2} = \frac{1}{2}\,{\rm erfc}\left(\frac{\nu}{\sqrt 2}\right).$$
This has a problem: as $M \to 0$, $\sigma\to\infty$ and $F \to 1/2$, so only half of the mass ends up in halos. The underdense regions can also be part of larger collapsed regions (this is called the <b>cloud-in-cloud problem</b>), and Press and Schechter simply multiplied by a factor of 2. Differentiating $2F$ with respect to mass, the mass in halos between $M$ and $M + dM$ is $\bar\rho_M\,|dF|$, so the number density is
$$\frac{dn}{d\ln M} = \frac{\bar\rho_M}{M}\,f(\nu)\left|\frac{d\ln\sigma}{d\ln M}\right|, \qquad f_{\rm PS}(\nu) = \sqrt{\frac{2}{\pi}}\,\nu\,e^{-\nu^2/2}.$$
The structure of this formula holds for all the mass functions we will discuss: $\bar\rho_M/M$ converts mass into a number of halos, $|d\ln\sigma/d\ln M|$ converts an interval in $\nu$ into an interval in $M$, and all the physics is in the <b>multiplicity function</b> $f(\nu)$, which gives the fraction of mass in halos per unit $\ln\nu$, normalised so that $\int_0^\infty f(\nu)\,d\ln\nu = 1$ (all mass is in halos of some mass).
</p>
<p>
Two properties follow directly. First, at high mass $dn/d\ln M \propto e^{-\nu^2/2}$, so the number of clusters is exponentially sensitive to $\sigma_8$ and to the growth factor: changing $\sigma_8$ by 10% changes the number of $10^{15}\,M_\odot/h$ clusters by a factor of $\sim 2$. Second, in the past ($D \lt 1$) every $\nu$ corresponds to a smaller mass, so the cut-off moves to lower masses and the most massive halos form last. This is <b>hierarchical structure formation</b>.
</p>

<img src="images/nbody_mass_function.png" width="70%" style="display:block;margin:1em auto;"><br>
<p style="text-align:center;font-style:italic;font-size:0.92em;">Press&ndash;Schechter halo mass function $dn/d\ln M$ at four redshifts. The exponential high-mass cutoff shifts to lower masses as structure grows.</p>

<h3>The excursion set derivation:</h3>
<p>
The factor of 2 was put on a firm footing by Bond, Cole, Efstathiou and Kaiser (1991). Fix a point in space and look at the smoothed overdensity $\delta(S)$ as a function of the variance $S = \sigma^2(M)$, starting from $S = 0$ (infinitely large smoothing scale) and moving to smaller scales. If the filter is a sharp cut-off in $k$-space, each step in $S$ adds new independent Fourier modes, so $\delta(S)$ performs a <b>random walk</b>. The mass element at that point belongs to a halo of mass $M$ if the walk first crosses the barrier $\delta = \delta_c$ at $S = \sigma^2(M)$: the first crossing, and not any crossing, which is exactly what solves the cloud-in-cloud problem. For a constant barrier the first-crossing distribution follows from the method of images, and gives exactly the Press-Schechter $f(\nu)$, including the factor of 2. The excursion set picture also predicts merger rates, halo formation times and the <b>halo bias</b> (how strongly halos cluster compared to the matter), $b(\nu) = 1 + (\nu^2 - 1)/\delta_c$, which shows that massive halos are much more strongly clustered than the matter.
</p>

<h3>Ellipsoidal collapse and Sheth-Tormen:</h3>
<p>
When compared to simulations, Press-Schechter predicts too many halos around and below $M_*$ (where $\nu = 1$) and far too few massive ones: for $\Lambda$CDM it underestimates the number of $10^{15}\,M_\odot/h$ clusters today by a factor of about 2 (more with today's simulations), and by a much larger factor at high redshift. The main reason is that real collapse is not spherical. Gravitational tides make perturbations collapse as ellipsoids, first along their shortest axis, and the tidal shear slows down the collapse of small, less peaked perturbations more than that of large ones. Sheth, Mo and Tormen (2001) showed that this can be included in the excursion set as a <b>moving barrier</b>
$$\delta_{\rm ec}(\sigma) = \sqrt{a}\,\delta_c\left[1 + \beta\left(a\nu^2\right)^{-\alpha}\right], \qquad \beta \approx 0.47,\quad \alpha \approx 0.615,$$
which is higher for small masses (large $\sigma$) and approaches $\sqrt a\,\delta_c$ for massive halos. The first-crossing distribution for this barrier is well approximated by the <b>Sheth-Tormen</b> (1999) multiplicity function,
$$f_{\rm ST}(\nu) = A\sqrt{\frac{2a}{\pi}}\left[1 + \left(a\nu^2\right)^{-p}\right]\nu\,e^{-a\nu^2/2}, \qquad A = 0.3222,\quad a = 0.707,\quad p = 0.3,$$
where $a$ and $p$ were fitted to simulations and $A$ follows from the normalisation $\int f\,d\ln\nu = 1$. It reduces to Press-Schechter for $A = 1/2$, $a = 1$ and $p = 0$. The two parameters have a clear meaning:
</p>
<ul>
  <li>$a \lt 1$ lowers the effective collapse threshold of massive halos to $\sqrt a\,\delta_c \approx 1.42$. Since the tail goes as $e^{-a\nu^2/2}$, this gives many more rare, massive halos.</li>
  <li>$p \gt 0$ adds halos at small $\nu$, and because all mass has to be in some halo, the normalisation $A$ then takes halos away around $\nu \sim 1$.</li>
</ul>
<p>
Sheth-Tormen also gives an improved bias, $b(\nu) = 1 + (a\nu^2 - 1)/\delta_c + 2p/\left(\delta_c\left[1 + (a\nu^2)^p\right]\right)$.
</p>
<p align="center">
<img src="images/massfunction_ps_st.png" width="100%"><br>
Figure: Left: the multiplicity functions $f(\nu)$ of Press-Schechter and Sheth-Tormen. Middle: the resulting mass functions for the fiducial $\Lambda$CDM cosmology at $z = 0$, 0.5 and 1. Right: the ratio of the two. Sheth-Tormen predicts about 30% fewer halos at low masses, about 1.8 times as many $10^{15}\,M_\odot/h$ clusters today, and about 20 times as many at $z = 1$.
</p>

<h3>Mass definitions and universality:</h3>
<p>
A mass function is only meaningful together with a definition of halo mass (see the <a href="#halo" style="display: inline">halo-finding section</a> above). Sheth-Tormen was calibrated on halos found with friends-of-friends with $b = 0.2$, whose masses are close to $M_{200m}$, the mass within the radius where the mean density is 200 times the mean matter density. Observations of clusters use other definitions, for example $M_{500c}$ for X-ray clusters, so the theory has to be converted, normally by assuming an NFW density profile with a concentration-mass relation. This conversion is not a small correction: for a typical cluster $M_{500c}$ is about half of $M_{200m}$, and since the mass function is steep, this changes the predicted number of clusters above a fixed mass by a factor of several.
</p>
<p>
In the excursion-set picture $f(\nu)$ is <b>universal</b>: the same function for every cosmology and redshift, with all dependence on cosmology entering through $\sigma(M, z)$ and $\bar\rho_M$. This is true to about 10&ndash;20% for FoF halos. Modern fits for spherical-overdensity masses, such as Tinker et al. (2008), give 5% accuracy but need parameters that depend on redshift and on $\Delta$. For precision cosmology with clusters, the mass function is now calibrated directly with large suites of simulations (emulators), and the dominant uncertainty is the relation between the observed quantity (X-ray luminosity or temperature, the SZ signal, the number of member galaxies, the lensing signal) and the halo mass.
</p>

<h3>Computing the mass function in practice:</h3>
<ol>
  <li>Take the linear $P(k)$ today from your Boltzmann code, in $h$-units, and tabulate $\sigma(R)$ on a grid of $\ln R$. The integrand oscillates, so integrate in $\ln k$ with many points (or use Simpson's rule) up to $kR \sim 100$. This needs $P(k)$ to $k \sim 10$&ndash;$100\,h/{\rm Mpc}$ for small halos.</li>
  <li>Convert to mass with $M = \frac{4\pi}{3}\bar\rho_M R^3$, where $\bar\rho_M = \Omega_M\rho_{c,0} = 2.775\times 10^{11}\,\Omega_M\,h^2 M_\odot/{\rm Mpc}^3$, which is $2.775\times 10^{11}\,\Omega_M\,M_\odot h^{-1}/({\rm Mpc}/h)^3$ in $h$-units. A $10^{14}\,M_\odot/h$ halo today corresponds to $R \approx 6.6\,{\rm Mpc}/h$ for $\Omega_M \approx 0.31$.</li>
  <li>Spline $\ln\sigma$ as a function of $\ln M$ and take $d\ln\sigma/d\ln M$ from the spline.</li>
  <li>At redshift $z$, use $\nu = \delta_c/(D(z)\sigma(M))$ and evaluate $dn/d\ln M = (\bar\rho_M/M)\,f(\nu)\,|d\ln\sigma/d\ln M|$. Note that $\bar\rho_M$ is the comoving density, the same at all redshifts.</li>
  <li>Check that $\int f(\nu)\,d\ln\nu = 1$ numerically for both multiplicity functions, and that $\sigma(8\,{\rm Mpc}/h)$ reproduces your $\sigma_8$. For reference, $f_{\rm PS}(1) = 0.4839$ and $f_{\rm ST}(1) = 0.3202$.</li>
</ol>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="other">Other things</h2>
</header>
<hr/>

<p>
TODO: relativistic effects, ...

            <h3>Massive neutrinos:</h3>

            <p>Massive neutrinos are a sub-dominant but cosmologically important component of the universe.
            Their total energy density is parametrised by $\Omega_\nu h^2 = \sum m_\nu / (93.14\,\text{eV})$,
            where the sum runs over all species.
            Because neutrinos are ultra-relativistic at early times, they free-stream out of density
            perturbations on scales below the <em>free-streaming scale</em>
            $$k_\mathrm{fs}(a) = \sqrt{\frac{3\Omega_m H^2}{2\langle v^2\rangle}},$$
            where $\langle v^2\rangle^{1/2}\sim 3T_\nu/m_\nu$ is the thermal rms velocity and $T_\nu\propto a^{-1}$
            redshifts with expansion.
            At late times $k_\mathrm{fs}$ grows, so small-scale modes are successively freed from
            neutrino damping.
            The net effect on the matter power spectrum is a suppression
            $$\frac{\Delta P(k)}{P(k)} \approx -8\frac{\Omega_\nu}{\Omega_m}, \qquad k \gg k_\mathrm{fs},$$
            which is $\sim 1$&ndash;$4\%$ for $\sum m_\nu = 0.06$&ndash;$0.3\,\text{eV}$.
            This makes neutrino masses one of the primary targets of upcoming large-scale structure surveys
            such as DESI, Euclid, and LSST.
            </p>

            <p>Including massive neutrinos in N-body simulations is non-trivial because they are
            simultaneously non-linear (at late times, near halos) and require a relativistic phase-space
            description. Three main strategies are in use:</p>

            <p><strong>1. Linear response / fluid approximation.</strong>
            The neutrino density field is evolved on a grid using linear Boltzmann theory
            (or a truncated moment hierarchy), while CDM and baryons are followed with N-body particles.
            The neutrino contribution to the gravitational potential,
            $\Phi_\nu \propto \delta\rho_\nu$, is added to the PM force felt by CDM particles.
            Because neutrinos are close to linear on all relevant scales this is an excellent
            approximation, and it adds almost no computational cost.
            Popular implementations include the grid-based neutrino solver in <em>CONCEPT</em>
            and the relativistic fluid in <em>gevolution</em>.
            The main limitation is that it misses the small non-linear neutrino clustering
            inside massive halos, which is at the sub-percent level.</p>

            <p><strong>2. Particle neutrinos.</strong>
            Neutrinos are represented as N-body particles drawn from the relativistic
            Fermi&ndash;Dirac distribution
            $$f_0(p) = \frac{g_s}{h^3}\frac{1}{e^{pc/k_BT_\nu}+1},$$
            with thermal velocities assigned at initialisation and evolved with the same gravitational
            solver as CDM.
            This is conceptually simple and captures all non-linear effects, but suffers from
            <em>severe shot noise</em>: because neutrinos are fast and only weakly clustered,
            an enormous number of particles is needed to beat down the Poisson noise on the
            neutrino density field. Typically one requires $\sim 10$&ndash;$100$ times as many
            neutrino particles as CDM particles to achieve percent-level accuracy, making this
            approach computationally expensive for realistic $\sum m_\nu$.</p>

            <p><strong>3. The $\delta f$ method.</strong>
            To circumvent the shot-noise problem one can note that the background distribution
            $f_0$ is already known analytically. Only the <em>perturbation</em>
            $\delta f = f - f_0$ carries cosmological information and needs to be sampled.
            Each simulation particle carries a weight $w_i \propto \delta f / f_0$ which can be
            positive or negative; the physical neutrino density is recovered as a weighted sum
            $\delta\rho_\nu \propto \sum_i w_i$.
            Because $|\delta f| \ll f_0$ in linear theory, far fewer weighted particles are needed
            to achieve the same accuracy as the brute-force particle approach, with variance
            reduced by a factor $\sim (\delta_\nu)^2 \ll 1$.
            The method was introduced by Elbers et al. (2021) and is implemented in
            <em>PKDGRAV3</em>.
            The main limitation is that the weights can become large for particles that fall
            deep into collapsed halos, requiring a careful treatment of the non-linear regime.
            </p>

            <p>A practical rule of thumb: for forecasts and large-volume simulations where
            sub-percent accuracy is sufficient, the linear response method is the method of choice.
            For precision halo-profile studies or direct constraints on neutrino clustering,
            the $\delta f$ approach offers the best efficiency.
            The particle method remains useful as a validation baseline.
            </p>
</p>
<img src="images/nbody_neutrino_suppression.png" width="70%" style="display:block;margin:1em auto;"><br>
<p style="text-align:center;font-style:italic;font-size:0.92em;">Suppression of the matter power spectrum $P(k)$ by massive neutrinos relative to the massless case, for three values of $\Sigma m_\nu$. The suppression saturates at $\Delta P/P \approx -8\Omega_\nu/\Omega_m$ for $k \gg k_\mathrm{fs}$.</p>


<h3>Finite-box effects:</h3>
<p>
Every $N$-body simulation is run in a periodic box of finite side length $B$. This introduces two related but distinct errors.
</p>

<p>
The first is <b>missing large-scale power</b>. Modes with wavelength $\lambda \gt B$ are simply absent from the simulation: the initial conditions contain no power below $k_{\rm fund} = 2\pi/B$. For the power spectrum this is only a problem at $k \sim k_{\rm fund}$, but for quantities sensitive to the large-scale tidal field — such as halo spins, shapes, and assembly bias — the missing long-wavelength modes can bias results even on scales well inside the box. The variance of the missing modes is
$$\sigma^2_{\rm missing}(B) = \int_0^{k_{\rm fund}} \frac{d^3k}{(2\pi)^3}\,P(k)$$
and this can be estimated from linear theory to quantify the expected bias.
</p>

<p>
The second is <b>the finite-volume effect on the mean density</b>. A simulation box is not a fair sample of the universe: it has a fixed mean density $\bar\rho$ set at initialisation, which can differ from the true cosmic mean if the box happens to be over- or underdense. Because the overdensity is defined as $\delta = \rho/\bar\rho - 1$, the mean overdensity in the box is always zero by construction, even if the real patch of universe the box represents has a net overdensity. This is sometimes called the "integral constraint" and suppresses the power at $k \to k_{\rm fund}$.
</p>

<h3>Mode-coupling:</h3>
<p>
In linear theory different Fourier modes evolve independently. Non-linear gravitational collapse couples modes together, so power at wavenumber $k$ receives contributions from pairs of modes $(\vec{k}_1, \vec{k}_2)$ with $\vec{k}_1 + \vec{k}_2 = \vec{k}$. This <b>mode-coupling</b> has two important consequences for simulations.
</p>

<p>
First, large-scale modes (small $k$, inside the box) couple to the missing super-box modes. The leading effect is that the long-wavelength tidal field modulates the growth of small-scale structure — this is sometimes called the <b>super-sample covariance</b> (SSC). A mode at $k \ll k_{\rm fund}$ acts like a uniform background that shifts the local mean density; at second order in perturbation theory this shifts the power spectrum by
$$\frac{\delta P(k)}{P(k)} \approx \frac{68}{21}\sigma^2_{\rm missing}(B)$$
where the numerical factor $68/21$ comes from the response of the non-linear power spectrum to a long-wavelength perturbation (the "squeezed" bispectrum kernel in the Einstein-de Sitter limit). This bias is small for large boxes ($B \gtrsim 1\,{\rm Gpc}/h$) but can be percent-level for $B \sim 100\,{\rm Mpc}/h$.
</p>

<p>
Second, mode-coupling transfers power from large to small scales as the simulation evolves, so the small-scale power spectrum at late times is sensitive to whether the large-scale modes were correctly initialised. This is one reason why starting simulations at higher redshift (larger $a_{\rm ini}$, smaller perturbations) reduces errors: the modes are still in the linear regime where no coupling has occurred yet, and first- or second-order LPT initial conditions are accurate. Starting too late means the initial conditions already contain significant non-linear contributions that LPT misses, leading to transients that take several dynamical times to damp away.
</p>

<h3>Baryons in simulations:</h3>
<p>
Baryons make up $\Omega_b/\Omega_m \approx 16\%$ of the matter budget, but their impact on
observables is disproportionately large: gas cooling, star formation, and feedback processes
reshape the matter distribution on scales $k \gtrsim 0.3\,h\,\mathrm{Mpc}^{-1}$ at the
$5$&ndash;$30\%$ level &mdash; well within the precision requirements of stage-IV lensing surveys.
Including baryons requires evolving a fluid component alongside the DM N-body particles,
governed by the Euler equations with additional source terms for cooling and heating.
</p>

<p>
<b>Hydrodynamics solvers.</b>
Three main schemes are in use:
<ul>
<li><b>Smoothed Particle Hydrodynamics (SPH)</b>: the gas is represented by particles,
    each carrying mass, internal energy, and a smoothing length $h_i$.
    Fluid quantities are estimated by a kernel-weighted sum over neighbours.
    SPH is Lagrangian (mass-conservative by construction) and adaptive in resolution,
    but the original formulation struggles with fluid instabilities (Kelvin-Helmholtz) and
    surface tension artefacts at contact discontinuities.
    Modern "pressure-SPH" and "Godunov-SPH" variants largely cure these issues.
    Used in: <em>GADGET</em>, <em>GASOLINE</em>, <em>SWIFT</em>.</li>
<li><b>Adaptive Mesh Refinement (AMR)</b>: the gas is evolved on a Cartesian grid that
    is locally refined wherever the density or refinement criterion exceeds a threshold.
    Godunov-type finite-volume Riemann solvers give excellent shock-capturing.
    AMR is Eulerian so it handles shocks and discontinuities cleanly, but the fixed-grid
    geometry means resolution does not follow mass concentrations as naturally as SPH.
    Used in: <em>ENZO</em>, <em>RAMSES</em>, <em>ATHENA++</em>.</li>
<li><b>Moving mesh</b>: construct a Voronoi tessellation of the gas particles and solve
    the Euler equations on the moving mesh with a Riemann solver.
    This combines Lagrangian adaptivity with the shock-capturing accuracy of grid codes,
    and removes the preferred-direction bias of Cartesian grids.
    Used in: <em>AREPO</em> (the engine behind IllustrisTNG and CAMELS).</li>
</ul>
</p>

<p>
<b>Sub-grid physics.</b>
Many key processes occur on scales far below the resolution of cosmological simulations
and must be modelled with <em>sub-grid</em> prescriptions:
<ul>
<li><b>Radiative cooling and heating</b>: gas loses energy by line emission and
    Compton cooling off the CMB; it is heated by a uniform UV background (reionization).
    Implemented as a cooling function $\Lambda(T, Z)$ that depends on temperature and
    metallicity.</li>
<li><b>Star formation</b>: gas denser than a threshold $\rho_\mathrm{SF}$ is converted
    to star particles stochastically at a rate following the Kennicutt-Schmidt relation
    $\dot\rho_\star \propto \rho_\mathrm{gas}^{3/2}$.</li>
<li><b>Stellar feedback</b>: supernovae and stellar winds deposit energy and metals back
    into the surrounding gas, regulating star formation and driving galactic outflows.
    The form of this feedback (thermal, kinetic, or mixed) strongly affects the resulting
    galaxy stellar mass function.</li>
<li><b>AGN feedback</b>: accretion onto supermassive black holes releases energy that
    quenches star formation in massive halos, producing the observed drop in the galaxy
    stellar mass function at $M_\star \gtrsim 10^{11}\,M_\odot$.</li>
</ul>
The sub-grid parameters are typically calibrated to reproduce observed galaxy scaling
relations (stellar mass function, sizes, black hole&ndash;bulge mass relation) at $z=0$.
Large simulation suites such as <em>IllustrisTNG</em>, <em>EAGLE</em>, and <em>SIMBA</em>
differ mainly in their sub-grid choices, and comparing their predictions is a key tool
for assessing the systematic uncertainty in baryon effects on cosmological observables.
</p>

<p>
<b>Impact on the matter power spectrum.</b>
Feedback expels gas from halos, suppressing the matter power spectrum on small scales.
The suppression reaches $\sim 10\%$ at $k \sim 1\,h\,\mathrm{Mpc}^{-1}$ and $\sim 30\%$
at $k \sim 10\,h\,\mathrm{Mpc}^{-1}$ for strong AGN feedback models.
This is the dominant theoretical uncertainty for weak-lensing power spectrum analyses
at these scales.
Fitting formulae (e.g.\ the baryonic correction model of Schneider &amp; Teyssier) or
emulators trained on hydrodynamical simulations are commonly used to marginalise over
this uncertainty in cosmological inference.
</p>
<img src="images/nbody_baryon_suppression.png" width="70%" style="display:block;margin:1em auto;"><br>
<p style="text-align:center;font-style:italic;font-size:0.92em;">Schematic baryon suppression of the matter power spectrum $P_\mathrm{hydro}(k)/P_\mathrm{DM}(k)$ for weak and strong AGN feedback models. Strong feedback can suppress power by $\sim 30\%$ at $k \sim 10\,h\,\mathrm{Mpc}^{-1}$.</p>



<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="relativistic">Relativistic effects in N-body simulations</h2>
</header>
<hr/>

<p>
Standard N-body codes solve Newton's equations of motion in an expanding background.
This is an excellent approximation on scales $k \gg \mathcal{H} = aH$ (well inside the
Hubble radius), but breaks down at large scales where general relativity must be taken
into account. Three distinct issues arise: <em>gauge ambiguity</em> of the density field,
<em>missing relativistic species</em> (photons, neutrinos), and <em>genuine GR dynamics</em>
such as frame-dragging and gravitational wave production. We discuss each in turn and
outline the main strategies for addressing them.
</p>

<h3 id="rel-gauge">Gauge issues at large scales</h3>

<p>
In GR the density contrast $\delta \equiv \delta\rho/\bar\rho$ is not an observable: it
depends on the choice of time slicing and spatial threading — the <em>gauge</em>. On
sub-Hubble scales ($k \gg \mathcal{H}$) all common gauges agree to high precision, so
Newtonian simulations are unambiguous. On super-Hubble and near-Hubble scales the gauge
choice can change $\delta$ by an amount of order $(\mathcal{H}/k)^2$, which at $k \sim \mathcal{H}$
is $\mathcal{O}(1)$.
</p>

<p>
A Newtonian simulation implicitly works in the <b>Poisson gauge</b> (also called the
longitudinal or conformal Newtonian gauge): the metric is
$$ds^2 = a^2\bigl[-(1+2\Psi)d\eta^2 + (1-2\Phi)\delta_{ij}dx^i dx^j\bigr]$$
and in the absence of anisotropic stress $\Phi = \Psi$. The Newtonian gravitational
potential $\phi_N$ corresponds to $\Phi$ in this gauge.
What the simulation computes is therefore a gauge-specific $\delta$, and connecting it to
observables (galaxy number counts, weak lensing convergence) requires applying
<em>relativistic projection effects</em> — Doppler terms, Sachs-Wolfe contributions,
lensing magnification — that enter at order $\mathcal{H}/k$.
These corrections are becoming important for the wide-angle, large-scale modes probed by
Euclid, DESI and the SKA.
</p>

<h3 id="rel-nmg">The Newtonian motion gauge</h3>

<p>
The key insight behind the <b>Newtonian motion gauge</b> (NMG) is to exploit the freedom in
general relativity to choose coordinates — a <em>gauge choice</em> — in such a way that the
relativistic equations of motion for matter particles reduce exactly to the Newtonian form.
This means that standard N-body codes, which by construction solve the Newtonian equations,
can be used without modification to integrate the fully relativistic trajectories, provided
the initial conditions and post-processing are handled correctly.
</p>

<h4>Gauge freedom and the gauge problem</h4>

<p>
In perturbation theory we write the physical metric as a background (FLRW) piece plus a
small perturbation,
$$g_{\mu\nu} = \bar{g}_{\mu\nu} + \delta g_{\mu\nu}.$$
A gauge transformation is an infinitesimal diffeomorphism $x^\mu \to x^\mu + \xi^\mu$
that changes the coordinate labels attached to spacetime events without changing the
physics. Under such a transformation the density contrast transforms at first order as
$$\tilde{\delta} = \delta - \xi^0 \bar{\rho}'/\bar{\rho},$$
so $\delta$ is <em>not</em> gauge-invariant. On super-Hubble scales ($k \ll \mathcal{H}$)
the gauge dependence is $\mathcal{O}(1)$, which is why the power spectrum of $\delta$
at very large scales depends explicitly on the choice of gauge used in the simulation.
</p>
<p>
The Newtonian N-body code implicitly works in a Newtonian frame that has no precise
relativistic definition. The question posed by Fidler et al. (2015) is: can we find a
relativistic gauge in which the code's output is self-consistent with GR?
</p>

<h4>Defining the Newtonian motion gauge</h4>

<p>
Consider the perturbed FLRW metric in the general scalar sector (ignoring vector and tensor
modes, which contribute only at second order for non-relativistic matter):
$$ds^2 = a^2\bigl[-(1+2A)d\eta^2 + 2\partial_i B\,dx^i d\eta + \bigl((1-2H_L)\delta_{ij} + 2\partial_i\partial_j H_T\bigr)dx^i dx^j\bigr].$$
The NMG is defined by the two gauge conditions
$$H_T = 0, \qquad \dot{H}_T = 0,$$
plus the requirement that the <em>threading</em> (the time-like coordinate lines) coincides
with the worldlines of cold dark matter particles. This last condition fixes the temporal
gauge generator $\xi^0$ such that CDM particles sit at fixed spatial coordinates. As a
result, the geodesic equation for a CDM particle in these coordinates reads
$$\ddot{\mathbf{x}} + \mathcal{H}\dot{\mathbf{x}} = -\nabla\Phi_N,$$
with $\Phi_N$ satisfying the ordinary Poisson equation sourced by the total matter density.
There are <em>no</em> additional GR terms — the equation is exactly what a Newtonian code solves.
</p>

<h4>Relation to the Poisson gauge</h4>

<p>
The NMG and the commonly-used Poisson gauge (where $B = 0$ and $H_T = 0$) differ by a
residual gauge transformation with generator
$$\xi^0 = \nu, \qquad \xi^i = \partial^i\int \nu\,d\eta,$$
where $\nu$ is a <em>velocity potential</em> sourced by radiation and neutrino perturbations.
Schematically, the Boltzmann hierarchy for photons and neutrinos sources a heat flux
$q_r$ which, through the momentum constraint, induces $\nu \sim q_r / k^2$. Because
radiation is subdominant at late times ($\rho_r \propto a^{-4}$) and the coupling is
suppressed on sub-Hubble scales ($\nu \propto k^{-2}$), the NMG and Poisson gauge
converge rapidly at $z \lesssim 1$ and for $k \gg \mathcal{H}$. At early times and on the
largest scales, however, the two gauge choices give density fields that differ by
$\mathcal{O}(1)$ at the baryon drag scale and above.
</p>

<h4>Practical implementation</h4>

<p>
Running a simulation in the NMG requires three modifications relative to a naive Newtonian run:
</p>
<ol>
  <li>
    <b>Initial conditions.</b> Particle positions and velocities must be set from
    the full relativistic transfer functions evaluated in the NMG. In practice this means
    using a Boltzmann code (CLASS or CAMB) to compute the NMG gauge transfer functions,
    which differ from the synchronous-gauge transfer functions used by codes such as
    N-GenIC. The dominant correction is to the velocity field: in the NMG the particle
    velocity includes a term $\partial_i\nu$ that accounts for the relative motion
    of the NMG coordinate frame with respect to synchronous gauge. Concretely, the
    velocity IC is modified as
    $$\mathbf{v}_{\rm NMG} = \mathbf{v}_{\rm syn} + \nabla\nu|_{z_{\rm ini}}.$$
    On scales well inside the Hubble radius at $z_{\rm ini}$ the correction is negligible,
    but for surveys targeting $k \sim 10^{-3}\,h\,\rm Mpc^{-1}$ it must be included.
  </li>
  <li>
    <b>Background expansion.</b> The Hubble rate entering the friction term $\mathcal{H}\dot{\mathbf{x}}$
    must be computed from the full Friedmann equation including radiation and neutrinos,
    not the matter-only approximation $\mathcal{H}^2 = \frac{8\pi G}{3}\bar{\rho}_m$.
    This is a small but systematic effect at the percent level for modes that entered
    the horizon before matter-radiation equality.
  </li>
  <li>
    <b>Output post-processing.</b> Power spectra and correlation functions measured directly
    from the NMG particle positions correspond to observables in the NMG gauge. To compare
    with observations (which are most naturally interpreted in the Poisson or observed-frame
    gauge) or with outputs from Boltzmann codes (typically in synchronous or Poisson gauge),
    the density field must be gauge-transformed:
    $$\delta_{\rm Poisson}(\mathbf{k}) = \delta_{\rm NMG}(\mathbf{k}) - 3\mathcal{H}(1+w_{\rm eff})\nu/k^2.$$
    At $z = 0$ and for $k \gg \mathcal{H}$ the correction term vanishes and no post-processing
    is needed.
  </li>
</ol>

<h4>The RELIC code</h4>

<p>
The code <b>RELIC</b> (Relativistic Corrections from <em>Fidler et al.</em>) implements
the NMG framework as a pre- and post-processing layer around any standard N-body code.
It calls CLASS to compute the NMG transfer functions, generates consistent ICs (interfacing
with e.g.\ 2LPTic or MUSIC), runs the N-body solver, and then applies the gauge
post-processing to the output. Because the N-body solver itself is unmodified, the
computational overhead over a standard Newtonian run is entirely in the IC generation step
(one CLASS run), making the approach essentially free in terms of runtime. The NMG
framework has been validated against gevolution at the sub-percent level for the matter
power spectrum down to $k \sim 0.1\,h\,\rm Mpc^{-1}$ and redshifts $z \leq 5$.
</p>

<h3 id="rel-gevolution">gevolution: a relativistic particle-mesh code</h3>

<p>
<b>gevolution</b> (Adamek, Daverio, Durrer &amp; Kunz 2016) is the most widely-used
N-body code that solves the full linearised Einstein equations alongside the particle
equations of motion. It expands the metric in a <em>weak-field post-Friedmann</em>
expansion, keeping all terms to first order in the metric potentials but making no
slow-motion or sub-Hubble approximation:
$$ds^2 = a^2\bigl[-(1+2\Phi)d\eta^2 + 2B_i dx^i d\eta + \bigl((1-2\Psi)\delta_{ij} + h_{ij}\bigr)dx^i dx^j\bigr]$$
where $B_i$ is the <em>vector</em> (frame-dragging) potential and $h_{ij}$ the <em>tensor</em>
(gravitational wave) perturbation. gevolution evolves:
</p>
<ul>
  <li><b>Scalar sector</b>: $\Phi$ and $\Psi$ sourced by the matter density and pressure via
      the full Poisson equation $-k^2\Phi = 4\pi G a^2 \bar\rho\,\delta$ including $k \sim \mathcal{H}$ modes.</li>
  <li><b>Vector sector</b>: $B_i$ generated by the momentum flux of matter; produces
      frame-dragging effects absent in Newtonian codes.</li>
  <li><b>Tensor sector</b>: $h_{ij}$ sourced by the anisotropic stress of matter; generates
      a stochastic gravitational wave background from large-scale structure formation, with
      $\Omega_{\rm GW} \sim 10^{-14}$ at frequencies relevant for pulsar timing arrays.</li>
</ul>
<p>
The scalar sector gives corrections to the power spectrum of order $(\mathcal{H}/k)^2 \sim 0.1\%$
at $k = 0.01\,h\,\mathrm{Mpc}^{-1}$ — below current observational sensitivity but relevant
for future surveys. The vector and tensor sectors are new physics unavailable in any Newtonian code.
gevolution uses a fixed-grid particle-mesh scheme and is publicly available.
</p>

<h3 id="rel-neutrinos">Massive neutrinos in simulations</h3>

<p>
Massive neutrinos are the most important relativistic species for precision large-scale
structure. They decouple when relativistic, free-stream with thermal velocities
$v_{\rm th} \sim T_\nu/m_\nu$, and suppress the matter power spectrum on scales below
the free-streaming length
$$\lambda_{\rm fs} \simeq 7.7\,\frac{{\rm eV}}{m_\nu}\left(\frac{\Omega_m}{0.3}\right)^{-1/2} h^{-1}\,{\rm Mpc}.$$
The cumulative suppression at $k \gg k_{\rm fs} = 2\pi/\lambda_{\rm fs}$ is
$$\frac{\Delta P(k)}{P(k)} \approx -8\,f_\nu, \quad f_\nu \equiv \frac{\Omega_\nu}{\Omega_m}$$
so three degenerate neutrinos with $\sum m_\nu = 0.15\,{\rm eV}$ suppress $P(k)$ by
$\sim 2\%$ — a signal already within reach of stage-III surveys.
</p>

<p>
Several strategies exist for including neutrinos in simulations:
</p>
<ul>
  <li><b>Particle neutrinos.</b> Add a third N-body species for neutrinos alongside CDM and baryons.
      Disadvantage: neutrinos have large thermal velocities, so representing even the lightest
      halos requires many particles. Shot noise dominates unless $N_\nu \gg N_{\rm CDM}$, making
      this computationally expensive for $\sum m_\nu \lesssim 0.1\,{\rm eV}$.</li>
  <li><b>Linear response (hybrid) method.</b> Treat CDM and baryons with N-body, but evolve
      neutrino perturbations with linear Boltzmann equations (from CLASS or CAMB) and add
      their gravitational effect as an additional source in the Poisson equation. This is
      accurate on all scales where neutrino perturbations are linear — which is a very good
      approximation given the large thermal velocities — and adds negligible computational cost.
      Implemented in codes such as <em>CONCEPT</em> and via wrappers around <em>GADGET</em>.</li>
  <li><b>$\delta f$ method.</b> Represent only the <em>perturbation</em> $\delta f = f - f_0$
      (where $f_0$ is the homogeneous Fermi-Dirac distribution) with particles, dramatically
      reducing shot noise at fixed particle number. This allows particle neutrinos to reach
      sufficient accuracy with far fewer particles than the naive scheme.</li>
</ul>

<h3 id="rel-radiation">Radiation perturbations and early-time accuracy</h3>

<p>
Even in simulations that start at $z_{\rm ini} \sim 50$, radiation perturbations $\delta_\gamma$
and $\delta_\nu$ are non-negligible at that epoch and source metric perturbations that affect
the growth of CDM. A Newtonian simulation with no radiation perturbations misses this effect,
leading to an underestimate of the growth factor at large scales.
</p>

<p>
The standard fix is to use the <b>radiation-corrected growth factor</b> in the initial conditions
(output from a Boltzmann code that tracks radiation perturbations), and to rescale back from
$z=0$ to $z_{\rm ini}$ using the full $D(z)$ including radiation. For precision work
($\lesssim 0.1\%$ on $P(k)$) one can additionally add the radiation perturbation as a
fixed linear field to the Poisson equation during the simulation — the same philosophy
as the hybrid neutrino method. This is implemented in, for example, the <em>CONCEPT</em> code.
</p>

<p>
In summary, the hierarchy of approximations is:
<ul>
  <li><b>Standard N-body</b>: Newtonian dynamics, no radiation perturbations, no neutrino thermal velocities. Accurate to $\lesssim 1\%$ on $P(k)$ for $0.01 \lesssim k \lesssim 1\,h\,\mathrm{Mpc}^{-1}$ at $z=0$.</li>
  <li><b>+ hybrid neutrinos + radiation source</b>: adds neutrino free-streaming suppression and early-time radiation effects. Needed for $\sum m_\nu$ constraints from stage-IV surveys.</li>
  <li><b>+ NMG or gevolution</b>: adds consistent gauge treatment and, in the case of gevolution, vector and tensor modes. Needed for horizon-scale observables and GW backgrounds from large-scale structure.</li>
</ul>
</p>

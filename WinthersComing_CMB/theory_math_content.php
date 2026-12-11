<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#3dint">1. 3D Integrals</a><br>
<a href="#int">2. Boltzmann Integrals</a><br>
<a href="#fourier">3. Fourier transforms</a><br>
<a href="#fourierintuition" class="toc-sub">3.1 Building intuition for Fourier space</a><br>
<a href="#legendre">4. Legendre Multipoles</a><br>
<a href="#gaussianfield">5. Gaussian random fields</a><br>
<a href="#power">6. Power-Spectrum</a><br>
<a href="#spharm">7. Spherical Harmonics</a><br>
<a href="#sphericalbessel">8. Spherical Bessel Functions</a><br>
<a href="#lagrangian">9. Lagrangian formulation of General Relativity (not in the curriculum)</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="3dint">3D Integrals</h2>
</header>
<hr/>

<p>
In this course we will encounter many 3D integrals, so let's review quickly how to deal with these. In most situations it's most convenient to attack these using <a href="https://en.wikipedia.org/wiki/Spherical_coordinate_system" style="display: inline">spherical coordinates</a>: $x = r \sin\theta \cos\phi$, $y = r \sin\theta \sin\phi$, $z = r \cos\theta$. In such coordinates we have
$$\int_{\mathbb{R}^3} f(\vec{x})d^3 \vec{x} = \int_0^\infty dr r^2 \int_0^{2\pi} d\phi \int_0^\pi \sin\theta d\theta f(\vec{x}) =  \int_0^\infty dr r^2 \int_0^{2\pi} d\phi \int_{-1}^1 d\cos\theta f(\vec{x})$$
where the extra terms $r^2 \sin\theta$ is simply the <a href="https://en.wikipedia.org/wiki/Jacobian_matrix_and_determinant#Example_3:_spherical-Cartesian_transformation" style="display: inline">Jacobian</a> of the coordinate transformation. If the function $f$ only depends on $r = |\vec{x}|$ then this simplifies down to a simple 1D integral
$$\int_{\mathbb{R}^3} f(\vec{x})d^3 \vec{x} = 4\pi \int_0^\infty r^2 f(r) dr$$
This is not hard to understand: we are simply integrating over all space by summing up spherical-shells (in which the function is constant) which has volume given by surface area times thickness $4\pi r^2 \cdot dr$.
</p>

<p>
Some useful observations about these kinds of integrals that will be useful in this course: 

<ul>
<li>
If the integrand is anti-symmetric then the integral vanishes by symmetry
$$\int_{\mathbb{R}^3} d^3\vec{x} f(|\vec{x}|)\vec{x} = 0$$
</li>
<li>
When dealing with Fourier transforms we often have integrals like
$$\int_{\mathbb{R}^3} d^3\vec{x} f(|\vec{x}|) e^{i \vec{x} \cdot \vec{k}}$$
To evaluate this it's convenient to rotate the coordinate system such that $\vec{k}$ points in the $z$-direction. Then $\vec{x} \cdot \vec{k} = r k \cos\theta$ where $r = |\vec{x}|$ and going to spherical coordinates we get
$$\int_0^\infty dr r^2 \int_0^{2\pi} d\phi \int_{0}^\pi d\theta \sin\theta f(r) e^{i rk\cos\theta} = 2\pi \int_0^\infty f(r)r^2dr \int_{-1}^1 d\cos\theta e^{ir k \cos\theta} = 4\pi \int_0^\infty f(r)r^2\frac{\sin(rk)}{rk}\,dr$$
which is now a normal 1D integral.
</li>
<li>
The <a href="https://en.wikipedia.org/wiki/Dirac_delta_function" style="display: inline">Dirac Delta Function</a> as an integral
$$\delta^{(3)}(\vec{x}) = \int_{\mathbb{R}^3} \frac{d^3\vec{k}}{(2\pi)^3} e^{i\vec{k}\cdot\vec{x}} $$
</li>
<li>
Solution of <a href="https://en.wikipedia.org/wiki/Poisson%27s_equation" style="display: inline">Poisson's equation</a> on integral form
$$\nabla^2 \Phi = 4\pi G \rho \iff \Phi = -4\pi G\int_{\mathbb{R}^3} \frac{\rho(\vec{y})}{4\pi|\vec{x} - \vec{y}|}d^3\vec{y}$$
</li>
<li>
<a href="https://en.wikipedia.org/wiki/Divergence_theorem" style="display: inline">Gauss divergence theorem</a>
$$\int_V \nabla\cdot \vec{F} d^3\vec{x} = \int_{\partial V} \vec{F} \cdot d\vec{S}$$
</li>
<li>
Integration by parts
$$\int_V f\nabla g d^3\vec{x} = \int_{\partial V} fg \vec{n}\cdot d\vec{S} - \int_V g\nabla f d^3\vec{x}$$
Where the first integral on the right hand side is over the boundary of the volume $V$ we integrate over and $\vec{n}$ is a unit normal vector to the boundary surface. For cases where $V = \mathbb{R}^3$ (the whole space) and $fg$ decays fast enough as $|\vec{x}| \to \infty$ (as we often just assume) then the first term vanishes and we have
$$\int_{\mathbb{R}^3} f\nabla g d^3\vec{x} = -\int_{\mathbb{R}^3} g\nabla f d^3\vec{x}$$
</li>
</ul>
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="int">Boltzmann Integrals</h2>
</header>
<hr/>

<p>
In the lectures we encountered integrals like $\int_0^\infty \frac{x^2}{e^{x} \pm 1}dx$ and $\int_0^\infty x^2 e^{-x^2}dx$. Here we give some useful relations for evaluating these integrals:
</p>
<p>
$$\int_0^\infty \frac{x^{s-1}}{e^x-1}dx = \zeta(s)\Gamma(s)$$
$$\int_0^\infty \frac{x^{s-1}}{e^x+1}dx = \eta(s)\Gamma(s)$$
where $\zeta(s)$ is the <a href="https://en.wikipedia.org/wiki/Riemann_zeta_function" style="display: inline">Riemann zeta-function</a>, $\eta(s) = (1-2^{1-s})\zeta(s)$ is the <a href="https://en.wikipedia.org/wiki/Dirichlet_eta_function" style="display: inline">Dirichlet eta-function</a> and $\Gamma(s)$ is the <a href="https://en.wikipedia.org/wiki/Gamma_function" style="display: inline">Gamma-function</a> which for integer arguments is simply the factorial $\Gamma(n) = (n-1)!$.

For even integer values of $s$ then $\zeta(s)$ <a href="https://en.wikipedia.org/wiki/Riemann_zeta_function#Specific_values" style="display: inline">can be expressed</a> as a rational multiple of $\pi^s$ for example $\zeta(2) = \frac{\pi^2}{6}$ and $\zeta(4) = \frac{\pi^4}{90}$. The odd values are not expressible in closed form, but we have the numerical values $\zeta(3) \approx 1.202056$ and $\zeta(5) \approx 1.036928$.

See the problem set for how to derive these formulas.
</p>

<p>
Another useful integral is the <a href="https://en.wikipedia.org/wiki/Gaussian_integral" style="display: inline">gaussian integral</a>
$$\int_0^\infty e^{-ax^2}dx = \frac{1}{2}\sqrt{\frac{\pi}{a}}$$
$$\int_{-\infty}^\infty e^{-ax^2}dx = \sqrt{\frac{\pi}{a}}$$
And the related integrals on the form $\int_0^\infty x^{2n} e^{-x^2}dx$ <a href="https://math.stackexchange.com/questions/2987994/definite-integrals-solvable-using-the-feynman-trick" style="display: inline">can be solved</a> by considering
$$f(a) = \int_0^\infty e^{-ax^2}dx = \frac{1}{2}\sqrt{\frac{\pi}{a}}$$
and then taking the $n$'th $a$-derivative to get
$$\frac{d^n f(a)}{da^n} = \int_0^\infty (-1)^n x^{2n}e^{-ax^2}dx$$
Thus we only need to compute the $n$'th derivative of $f$ and take $a=1$ to get the integral we are after.
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="fourier">Fourier Transforms</h2>
</header>
<hr/>

<p>
The <a href="https://en.wikipedia.org/wiki/Fourier_transform" style="display: inline">Fourier transform</a> is a mathematical transform that decomposes a function into its constituent frequencies, such as the expression of a musical chord in terms of the volumes and frequencies of its constituent notes. The Fourier transform of a function of time is a complex-valued function of frequency, whose magnitude (absolute value) represents the amount of that frequency present in the original function, and whose argument is the phase offset of the basic sinusoid in that frequency.

For a function of a single variable the transform (the convention we use in this course) and its inverse transform is defined as
$$f(x) = \int_{-\infty}^\infty \hat{f}(k) e^{ikx}dk$$
$$\hat{f}(k) = \frac{1}{2\pi}\int_{-\infty}^\infty f(x) e^{-ikx}dx$$
We will typically use a "hat" $\hat{f}$ or $\mathcal{F}(f)$ to denote the Fourier transform. Another common notation/convention people use is to simply use $f$ for both the function and its transform and let the argument (or the context) tell you which of these we are talking about.
</p>

<p>
The most important properties of the transform are
<ul>
<li>It's a <a href="https://en.wikipedia.org/wiki/Fourier_transform#Linearity" style="display: inline">linear operator</a> $\mathcal{F}(af+bg) = a\mathcal{F}(f) + b\mathcal{F}(g)$</li>
<li><a href="https://en.wikipedia.org/wiki/Fourier_transform#Differentiation" style="display: inline">The transforms of a derivative</a>: $\mathcal{F}(\frac{df}{dx}) = ik \mathcal{F}(f)$. This is by far the most important property for us. It can be derived from the definition using integration by parts.</li>
<li><a href="https://en.wikipedia.org/wiki/Convolution_theorem" style="display: inline">The transform of a product</a>: $\mathcal{F}(fg) = \mathcal{F}(f) * \mathcal{F}(g)$ where $*$ denotes the convolution $(f*g)(x) \equiv \int_{-\infty}^\infty f(y)g(x-y)dy$. An equivalent formulation of this property is: $\mathcal{F}(f*g) = \mathcal{F}(f)\mathcal{F}(g)$.</li>
</ul>
</p>

<p>
In three spatial dimensions we have
$$f(\vec{x}) = \int_{-\infty}^\infty \hat{f}(\vec{k}) e^{i\vec{k}\cdot \vec{x}}d^3k$$
$$\hat{f}(\vec{k}) = \frac{1}{(2\pi)^3}\int_{-\infty}^\infty f(\vec{x}) e^{-i\vec{k}\cdot \vec{x}}d^3x$$
and the <a href="https://en.wikipedia.org/wiki/Fourier_transform#Differentiation" style="display: inline">derivative law</a> is here $\mathcal{F}(\nabla f) = i\vec{k} \mathcal{F}(f)$.
</p>

<p>
Why is the Fourier transform so useful when working with linear PDEs (Videos: <a href="https://www.youtube.com/watch?v=7haZCrQDHpA" style="display: inline">Solving the Heat Equation with the Fourier Transform</a>, <a href="https://www.youtube.com/watch?v=hDeARtZdq-U" style="display: inline">Solving PDEs with the FFT in Python</a>)? Consider for example the wave-equation
$$\frac{\partial^2 u}{\partial t^2} - \nabla^2 u = 0$$
If we now take the Fourier transform (with respect to $x,y,z$) of this equation then we get
$$\frac{d^2\hat{u}}{dt^2} + k^2 \hat{u} = 0$$
since $\mathcal{F}[\nabla^2 f] = (i\vec{k}) \cdot (i\vec{k}) \mathcal{F}[f] = -k^2 \mathcal{F}[f]$ and $\mathcal{F}[\frac{d^2u}{dt^2}] = \frac{d^2}{dt^2}\mathcal{F}[u]$ (the time-derivative can be pulled out of the integral). We see that the Fourier transform has reduced the PDE down to simple ODEs - one for each of the frequencies - (in this case with the simple solution $\hat{u}(k,t) = A(k)e^{ikt} + B(k)e^{-ikt}$). 
</p>

<p>
This gives us a simple method for solving PDEs: 
<ul>
<li>
Take the Fourier transform of the initial condition and use this to set the initial condition for the ODEs (the $A(k),B(k)$). 
</li>
<li>
Solve the ODE for each mode to get $\hat{u}(k,t)$. 
</li>
<li>
Take the <a href="https://en.wikipedia.org/wiki/Fourier_inversion_theorem" style="display: inline">inverse Fourier transform</a> to get $u(x,t)$. 
</li>
</ul>
</p>

<p>
This method applies for a wide class of linear PDEs and not just this simple example and often in cosmology we won't even need to go back to real-space as common observables are often expressed in terms of the Fourier components so once we have solved for $\hat{u}(k,t)$ we are done (but we'll get back to this later in the course).

This also illustrates a very important property about the Fourier components: the evolution of a given mode $\hat{u}(k,t)$ only depends on itself, i.e. the ODE we end up with does not mix modes with different $k$'s. We can therefore understand the evolution of a given scale $k$ by only looking at this scale (we don't need to derive the full, complicated, solution to know what happens on a particular scale)!
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="fourierintuition">Building intuition for Fourier space</h2>
</header>
<hr/>

<p>
Almost everything in this course is done in Fourier space: we solve the Einstein-Boltzmann equations for one wavenumber $k$ at a time, and the observables ($P(k)$, $C_\ell$) are statistics of the Fourier modes. It is therefore worth training your eye so that you can look at a plot of $\delta(k,t)$ and immediately picture what the field looks like in real space, and the other way around. This section collects a few examples. The figures were made with a short Python script (numpy and matplotlib) and you are encouraged to play with it yourself: change a width, a power spectrum or a rule for how the modes evolve, and predict what you will see before you run it.
</p>

<header class="entry-header">
  <h3 class="entry-title" id="fourierbasics">The first transforms to know</h3>
</header>

<p>
If you have not worked much with Fourier transforms before, start here. With the convention used in this course, $\hat{f}(k) = \frac{1}{2\pi}\int_{-\infty}^\infty f(x)e^{-ikx}dx$, the most important pairs are
<table class="table table-bordered table-sm">
<thead class="thead-light"><tr><th>$f(x)$</th><th>$\hat{f}(k)$</th><th>In words</th></tr></thead>
<tbody>
<tr><td>$1$</td><td>$\delta(k)$</td><td>A constant only contains the $k=0$ mode (the mean)</td></tr>
<tr><td>$\delta(x)$</td><td>$\frac{1}{2\pi}$</td><td>A single point needs every wavenumber, all with the same weight</td></tr>
<tr><td>$\cos(k_0x)$</td><td>$\frac{1}{2}[\delta(k-k_0)+\delta(k+k_0)]$</td><td>One wave is one wavenumber (and its mirror image $-k_0$)</td></tr>
<tr><td>$\sin(k_0x)$</td><td>$\frac{1}{2i}[\delta(k-k_0)-\delta(k+k_0)]$</td><td>The same wavenumber as the cosine, only the phase differs</td></tr>
<tr><td>$e^{ik_0x}$</td><td>$\delta(k-k_0)$</td><td>The building block: every function is a sum of these</td></tr>
<tr><td>$e^{-x^2/2\sigma^2}$</td><td>$\frac{\sigma}{\sqrt{2\pi}}e^{-\sigma^2k^2/2}$</td><td>A Gaussian of width $\sigma$ becomes a Gaussian of width $1/\sigma$</td></tr>
<tr><td>$e^{-|x|/a}$</td><td>$\frac{a}{\pi(1+a^2k^2)}$</td><td>The kink at $x=0$ gives a slowly decaying (power-law) tail</td></tr>
</tbody>
</table>
All of them follow directly from the definition (try to derive them; for the delta functions use $\int_{-\infty}^\infty e^{-i(k-k_0)x}dx = 2\pi\delta(k-k_0)$). In cosmology the first line is more important than it looks: the background density $\bar{\rho}$ is the $k=0$ mode and the perturbation $\delta = \rho/\bar{\rho}-1$ has no $k=0$ part at all, which is why we never have to worry about $k=0$ in the perturbation equations.
</p>

<p align="center">
<img src="images/fourier_basics.png" width="80%"><br>
Figure: The basic Fourier pairs. Left: the function in real space. Right: its Fourier transform. The arrows are Dirac delta functions, i.e. infinitely narrow spikes, and the number next to an arrow is its weight. The transform of a sine is purely imaginary, so for it we plot the imaginary part.
</p>

<p>
<b>The uncertainty principle.</b> Notice the pattern in the table: the constant (infinitely wide) is a spike in $k$, the spike is a constant in $k$, and a Gaussian of width $\sigma_x$ becomes a Gaussian of width $\sigma_k = 1/\sigma_x$. In general a function that is localised within a region $\Delta x$ needs a spread of wavenumbers $\Delta k \gtrsim 1/\Delta x$: you cannot be narrow in both $x$ and $k$. If we measure the widths as the standard deviations of $|f|^2$ and $|\hat{f}|^2$ the precise statement is $\Delta x\,\Delta k \geq \frac{1}{2}$, with equality only for a Gaussian. In quantum mechanics a particle's wavefunction is a sum of waves $e^{ikx}$ with momentum $p = \hbar k$, and this inequality becomes Heisenberg's uncertainty principle $\Delta x\,\Delta p \geq \hbar/2$. It is not special to quantum mechanics: it is a property of the Fourier transform, and you will meet it again whenever you go between real space and Fourier space (for example, a small survey volume cannot measure $P(k)$ with a fine resolution in $k$).
</p>

<p align="center">
<img src="images/fourier_uncertainty.png" width="85%"><br>
Figure: Gaussians of three widths in real space (left) and their transforms (right, rescaled so all peaks are at 1). The narrowest function in $x$ is the widest in $k$.
</p>

<header class="entry-header">
  <h3 class="entry-title" id="fourierdictionary">A small dictionary between real space and Fourier space</h3>
</header>

<p>
<ul>
<li><b>Large scales are small $k$.</b> A mode $e^{ikx}$ has wavelength $\lambda = 2\pi/k$. In cosmology $k$ is usually given in units of $h/{\rm Mpc}$, so $k = 0.01\,h/{\rm Mpc}$ is a wave of length $\sim 600\,{\rm Mpc}/h$ and $k=1\,h/{\rm Mpc}$ one of $\sim 6\,{\rm Mpc}/h$.</li>
<li><b>One mode fills all of space.</b> A single Fourier mode is a plane wave with the same amplitude everywhere. A localised object (a galaxy, a cluster, a single hot spot) needs many modes whose phases line up at that position and cancel everywhere else.</li>
<li><b>Narrow in $x$ means wide in $k$, and vice versa.</b> A Gaussian of width $\sigma$ transforms into a Gaussian of width $1/\sigma$: $\Delta x\,\Delta k \gtrsim 1$. This is the same mathematics as the uncertainty principle in quantum mechanics.</li>
<li><b>Sharp features give long tails.</b> A smooth function has a transform that falls off very fast at large $k$. A function with a kink or a jump (like a top-hat) has a transform with ripples that decay only slowly, as a power law.</li>
<li><b>A shift is just a phase.</b> $f(x-a)$ has the transform $e^{-ika}\hat{f}(k)$: moving something around changes the phases of the modes but not their amplitudes $|\hat{f}(k)|$. This is why the power spectrum, which only cares about $|\hat{f}|^2$, does not care about where things are, only about their sizes and shapes.</li>
<li><b>Real fields have symmetric transforms.</b> If $f(x)$ is real then $\hat{f}(-k) = \hat{f}(k)^*$, so $|\hat{f}|$ is symmetric and we only ever need to plot $k \geq 0$ (or $|\vec{k}|$ in 3D).</li>
<li><b>Derivatives bring down factors of $k$.</b> $\mathcal{F}(df/dx) = ik\hat{f}$ so small scales are where gradients (pressure forces, diffusion, free streaming) matter. $\nabla^2 \to -k^2$ is why Poisson's equation becomes $\Phi = -4\pi G a^2\bar{\rho}\delta/k^2$: the potential is dominated by large scales even when the density is not.</li>
</ul>
</p>

<p align="center">
<img src="images/fourier_pairs.png" width="80%"><br>
Figure: Some common Fourier pairs. Left: the function in real space. Right: the magnitude of its Fourier transform, $|\hat{f}(k)|$. A single wave is two spikes at $\pm k_0$; adding waves adds spikes; a narrow Gaussian has a wide transform and vice versa; the sharp edges of the top-hat give slowly decaying ripples (a sinc function); a wave packet, which is a wave of wavenumber $k_0$ that only lives in a region of size $\sigma$, is a blob of width $\sim 1/\sigma$ centred on $\pm k_0$.
</p>

<header class="entry-header">
  <h3 class="entry-title" id="fourierfields">Random fields: the power spectrum decides which scales you see</h3>
</header>

<p>
The density field of the Universe is a random field: the phases of the Fourier modes are random and the only thing that is fixed by the theory is the variance of the amplitudes as a function of scale, the power spectrum $P(k)$ (see the sections on <a href="#gaussianfield" style="display: inline">Gaussian random fields</a> and the <a href="#power" style="display: inline">power-spectrum</a> below). In the figure below we have used exactly the same random numbers for the three maps, only the power spectrum differs. With most of the power at small $k$ the map is dominated by large blobs; white noise ($P$ constant) looks like static; a spectrum with a peak picks out a characteristic size, $\sim 2\pi/k_{\rm peak}$. The matter power spectrum of our Universe is a mix of these: it rises as $P\propto k$ on the largest scales, turns over at the scale that entered the horizon at matter-radiation equality and falls roughly as $k^{-3}$ on small scales.
</p>

<p align="center">
<img src="images/fourier_fields.png" width="85%"><br>
Figure: Three Gaussian random fields made from the same random phases but with different power spectra (top), and the power spectrum measured back from each map (bottom).
</p>

<header class="entry-header">
  <h3 class="entry-title" id="fourierfilter">Filtering: keeping some modes and throwing away others</h3>
</header>

<p>
Because the transform is linear, a field is literally the sum of its large-scale part (the modes with small $k$) and its small-scale part (the modes with large $k$). Multiplying $\hat{f}(k)$ by a window $W(k)$ in Fourier space is the same as smoothing (convolving) the field in real space, which is how we define quantities like $\sigma_8$: the root-mean-square of the density field after it has been smoothed with a sphere of radius $8\,{\rm Mpc}/h$, i.e. $\sigma_8^2 = \int \frac{k^3P(k)}{2\pi^2}W^2(kR)\,\frac{dk}{k}$ with $W$ the Fourier transform of the top-hat.
</p>

<p align="center">
<img src="images/fourier_filtering.png" width="85%"><br>
Figure: A random field split into its modes with $k$ below and above a cut. The colour scale is set separately in each panel. The low-$k$ part is the smooth large-scale pattern you see by squinting at the full field, the high-$k$ part is the fine detail.
</p>

<header class="entry-header">
  <h3 class="entry-title" id="fouriermodes">Modes that grow, decay and oscillate</h3>
</header>

<p>
The linear equations we solve in Milestone III never mix different $k$ (see above), so the solution always has the form
$$\delta(\vec{k},t) = T(k,t)\,\delta(\vec{k},t_{\rm ini})$$
where all the physics is in the "transfer function" $T(k,t)$, which only depends on the magnitude $k$. When you plot your solutions for a few values of $k$ you are plotting $T(k,t)$. The figure below shows what four different kinds of $T$ do to the same initial field. Learn to recognise them, because they are all in the course:
<ul>
<li><b>Growth that is the same for every $k$</b>, $T = D(t)$: the pattern keeps its shape and just gets more pronounced. This is cold dark matter in the matter era on scales well inside the horizon (the linear growth factor $D\propto a$), and it is why $P(k)$ simply moves up with time at late times.</li>
<li><b>Damping that is stronger at high $k$</b>, $T = e^{-k^2/k_D^2}$: the small-scale structure is wiped out while the large scales survive, so the field gets smoother. This is <i>diffusion (Silk) damping</i> of the photon-baryon fluid, which gives the damping tail of the CMB spectrum, and also what free-streaming neutrinos (and warm dark matter) do to the matter power spectrum.</li>
<li><b>Oscillation</b>, $T = \cos(c_s k t)$: every mode rings with its own frequency $\omega = c_s k$, so the pattern changes shape all the time without growing. This is the tightly coupled photon-baryon fluid before recombination, where $\Theta_0 \propto \cos(k r_s)$ with $r_s$ the sound horizon. Freezing these oscillations at recombination is what produces the acoustic peaks: the modes that happened to be at an extremum then are the peaks.</li>
<li><b>Growth on large scales, oscillation on small scales</b>: the <a href="https://en.wikipedia.org/wiki/Jeans_instability" style="display: inline">Jeans instability</a>. Gravity wins for $k \lt k_J$ and pressure wins for $k \gt k_J$. This is why baryons cannot cluster on small scales until after recombination, and it is what happens to dark matter with a sound speed (one of the Milestone III variants).</li>
</ul>
Other cases you will meet are growth that is slower than in the matter era (the <a href="https://en.wikipedia.org/wiki/Meszaros_effect" style="display: inline">Mészáros effect</a>, $\delta_{\rm CDM}\propto \ln a$ inside the horizon during radiation domination, which gives the turnover of $P(k)$) and modes that are constant (the potential $\Phi$ outside the horizon, or a decaying mode that is simply forgotten). A useful habit when you look at your Milestone III plots: first ask which of these behaviours each curve shows, and only then what that means for the field in real space.
</p>

<p align="center">
<img src="images/fourier_mode_evolution.png" width="85%"><br>
Figure: The same 1D initial field (grey) evolved with four different rules for its Fourier modes. Left: the field in real space at three times. Right: the factor $T(k,t) = \delta_k(t)/\delta_k(0)$ that each mode has been multiplied by at the same times.
</p>

<header class="entry-header">
  <h3 class="entry-title" id="fouriershell">From oscillating modes to a sound shell</h3>
</header>

<p>
What does it look like in real space if every mode oscillates as $\cos(c_skt)$? Start with a single small overdensity at the origin. It contains all wavenumbers up to $\sim 1/R$ (where $R$ is its size) with the same phase, which is what makes it localised. As time goes on, each mode oscillates with its own frequency, the phases stop lining up at the origin and instead they line up on a sphere of radius $r = c_st$: the overdensity turns into an expanding spherical sound wave. This is just the solution of the wave equation from the beginning of this section, computed with Fourier modes. In the early Universe the sound speed is $c_s\approx c/\sqrt{3(1+R)}$, the wave stops when the photons decouple and leaves a shell of baryons at the sound horizon $r_s \approx 150$ Mpc. Since the real density field is a superposition of many such initial overdensities, the result is a bump in the correlation function at $r_s$ and, in Fourier space, wiggles in $P(k)$ with period $\Delta k \approx 2\pi/r_s$: the <a href="theory_observables.php" style="display: inline">baryon acoustic oscillations</a>. Adding damping (the right panel) widens the shell, which is why the BAO bump is broad and the wiggles in $P(k)$ fade away at high $k$.
</p>

<p align="center">
<img src="images/fourier_sound_shell.png" width="85%"><br>
Figure: A Gaussian overdensity whose Fourier modes all oscillate as $\cos(c_skt)$. Top: a slice through the 3D field at four times. Bottom: the radial profile (multiplied by $r^2$ to compensate for the shell spreading its mass over a larger area) without and with damping of the high-$k$ modes.
</p>

<p>
<b>Try it yourself.</b> Before you run anything, predict the answer, and then check it with a few lines of code (an FFT of a sampled function is all you need):
<ul>
<li>What does the Fourier transform of a pair of Gaussian blobs a distance $d$ apart look like? (Hint: it is a Gaussian times something that oscillates with period $2\pi/d$.)</li>
<li>Take a 2D random field and multiply every mode by $e^{-k^2R^2/2}$ for increasing $R$. How does the map change? How does $\sigma^2 = \langle\delta^2\rangle$ change?</li>
<li>Let every mode evolve as $\cos(c_skt)\,e^{-k^2t/k_D^2}$ and plot $\delta(k, t_*)$ against $k$ at a fixed time $t_*$. Where are the extrema? Compare with your $\Theta_0+\Psi$ at recombination in Milestone III and the peaks of $C_\ell$ in Milestone IV.</li>
</ul>
</p>


<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="legendre">Legendre Multipoles</h2>
</header>
<hr/>

<p>
The <a href="https://en.wikipedia.org/wiki/Legendre_polynomials" style="display: inline">Legendre polynomials</a> $P_{\ell}(x)$ arises naturally whenever one solves <a href="https://en.wikipedia.org/wiki/Laplace%27s_equation#Laplace's_spherical_harmonics" style="display: inline">Laplace's equation</a> $\nabla^2 \phi = 0$ using separation of variables in spherical coordinates. The eigenfunctions of the angular part of the Laplacian operator are the spherical harmonics (which we will encounter later on), of which the Legendre polynomials is a subset that is invariant when we do rotations about the polar axis. Whenever we have rotational symmetry then the Legendre polynomials tend to make their appearance. They were first introduced by Adrien-Marie Legendre as the coefficients in <a href="https://en.wikipedia.org/wiki/Legendre_polynomials#Expanding_a_1/r_potential" style="display: inline">the expansion</a> of the Newtonian potential
$$\frac{1}{\left|\mathbf{x}-\mathbf{x}^{\prime}\right|}=\frac{1}{\sqrt{r^{2}+r^{\prime 2}-2 r r^{\prime} \cos \theta}}=\sum_{\ell=0}^{\infty} \frac{r^{\prime \ell}}{r^{\ell+1}} P_{\ell}(\cos \theta)$$
where $\theta$ is the angle between $\mathbf{x}$ and $\mathbf{x}^{\prime}$. This kind of expansion is quite useful when we encounter functions of vectors arguments like $f(\vec{x}, \vec{x}')$ that only depend on one or two of the norms $x,x'$ plus the angle between them $\cos\theta \equiv \frac{\vec{x} \cdot \vec{x}'}{xx'}$.
</p>

<p>
If we for example have two closely spaced opposite charges (an <a href="https://en.wikipedia.org/wiki/Electric_dipole_moment#Potential_and_field_of_an_electric_dipole" style="display: inline">electric dipole</a>) at positions ${\bf r}_{\pm}$ then the electric potential
$$\phi({\bf r}) = \frac{kq}{|{\bf r} - {\bf r_+}|} -  \frac{kq}{|{\bf r} - {\bf r_-}|}$$
can be Taylor expanded in powers of $(d/R)$ to get
$$\phi({\bf r}) = \frac{q({\bf d}\cdot {\bf r})}{r^3} + \mathcal{O}(d/R)^2 = \frac{qd}{r^2}\cos\theta + \mathcal{O}(d/R)^2$$
where ${\bf d} = {\bf r_+} - {\bf r_-}$ is the separation between the two charges and $\cos\theta \equiv \frac{({\bf d}\cdot {\bf r})}{dr}$ is the angle between the separation vector of the two charges and the position vector (if $\cos\theta = 0$ then we are looking the charges head on and they cancel each other out and if $\cos\theta = 1$ we are mid between the two charges). So at distances much larger than the separation of the two charges $r\gg d$ the total field is just a simple dipole: $\phi \approx \frac{qd}{r^2}P_1(\cos\theta)$. If we have four charges at the corners of a rectangle the electric field becomes a <a href="https://en.wikipedia.org/wiki/Quadrupole#Electric_quadrupole" style="display: inline">quadrupole</a>: $\phi \propto \frac{3\cos^2\theta-1}{2} = P_2(\cos\theta)$.
</p>

<p align="center">
<img src="images/dipole_quadrupole.png" width="60%"><br>
<!--
<img src="images/octopole.png" width="30%">
<a href="https://commons.wikimedia.org/wiki/File:VFPt_charged-wires_octopole_absE.svg" style="display: inline">1</a>
-->
<br>
Figure 1: A dipole ($\ell=1$) and quadrupole ($\ell=2$) pattern.
</p>

<p>
We will encounter these functions when studying the Boltzmann equation for photons and massless neutrinos and they also play a big role when expanding the CMB temperature field in spherical harmonics. A monopole in the photon distribution at some point represents a uniform temperature in all direction, a dipole represents having "hot" photons on one side and "cold" photons on the other side and so on (see Figure 1, imagine standing in the center. Red represents "hot" and blue "cold" photons).

Lets give some key properties of these functions. The Legendre polynomials are orthogonal in the sense that
$$\int_{-1}^1 P_\ell(x) P_{\ell'}(x)dx = \frac{2}{2\ell + 1}\delta_{\ell\ell'} $$
and they form a complete set of basis functions. We can therefore expand any function $f(\cos\theta)$ depending on an angle $\theta$ as
$$f(\cos\theta) = \sum_{\ell=0}^\infty f_\ell P_\ell(\cos\theta)$$
where 
$$f_\ell = \frac{2\ell+1}{2}\int_{-1}^1 f(x) P_\ell(x)dx$$
The expansion coefficients $f_\ell$ are called the (Legendre) <a href="https://en.wikipedia.org/wiki/Multipole_expansion" style="display: inline"><i>multipoles</i></a>.

The $\ell=0$ term is called the <i>monopole</i> and is nothing but the average of $f$ over all angles. The $\ell=1$ term is called the <i>dipole</i>, $\ell=2$ is the <i>quadrupole</i>, $\ell=3$ the <i>octupole</i>, $\ell=4$ the <i>hexadecapole</i> and so on. Often we only need the first few multipoles to accurately describe the angular dependence of a function which makes this expansion very useful. 
</p>

<p>
The first few polynomials are given by
$$P_0(x) = 1$$
$$P_1(x) = x$$
$$P_2(x) = \frac{3x^2-1}{2}$$
and some special values are $P_\ell(1) = 1$ and $P_\ell(-1) = (-1)^\ell$. We also have $P_{2\ell}(-x) = P_{2\ell}(x)$ and $P_{2\ell+1}(-x) = -P_{2\ell+1}(x)$ (i.e. $P_\ell$ is an even function for even $\ell$ and an odd function for odd $\ell$). $P_\ell(x)$ is a polynomial of degree $\ell$ with $\ell$ roots in $[-1,1]$ and satisfy the very useful recurrence relation
$$(\ell + 1)P_{\ell+1}(x) = (2\ell+1)xP_{\ell}(x) - \ell P_{\ell-1}(x)$$
In this course we will only need to know the explicit form for the first few polynomials and the recurrence relation listed above. 
</p>

<p>
For a more thorough review of Legendre polynomials see <a href="https://www.physics.uoguelph.ca/chapter-3-legendre-polynomials" style="display: inline">this</a>.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="gaussianfield">Gaussian random fields</h2>
</header>
<hr/>

<p>
A random variable $x$ is fully determined by specifying its probability distribution function (PDF) $f(x)$. For a simple 1D PDF the probability of the random variable having a value in $[x,x+dx]$ is simply $f(x)dx$ and the total probability is unity so $\int_{-\infty}^\infty f(x)dx = 1$. A <a href="https://en.wikipedia.org/wiki/Normal_distribution" style="display: inline">gaussian (or normal) distribution</a> has a PDF given by $f(x) = \frac{1}{\sqrt{2\pi\sigma^2}} e^{-\frac{(x-\mu)^2}{2\sigma^2}}$ where $\mu$ is the mean and $\sigma^2$ is the variance, but below we will just consider $\mu=0$. Various statistical properties (expectation values) can be computed as integrals (called <a href="https://en.wikipedia.org/wiki/Moment_(mathematics)" style="display: inline">moments</a> of the distribution)
$$\left\lt x \right\gt = \int_{-\infty}^\infty xf(x)dx = 0$$
$$\left\lt x^2 \right\gt = \int_{-\infty}^\infty x^2f(x)dx = \sigma^2$$
$$\left\lt x^3 \right\gt = \int_{-\infty}^\infty x^3f(x)dx = 0$$
$$\left\lt x^4 \right\gt = \int_{-\infty}^\infty x^4f(x)dx = 3\sigma^4$$
$$\left\lt x^{2n+1} \right\gt = \int_{-\infty}^\infty x^{2n+1}f(x)dx = 0$$
$$\left\lt x^{2n} \right\gt = \int_{-\infty}^\infty x^{2n}f(x)dx = (1\cdot 3\cdot 5 \cdots \cdot (2n-1))\sigma^{2n}$$
If you know all the moments then you know all there is to know about the distribution. You also do that if you know the PDF, however in practice we cannot measure the PDF directly so in physics the expectation values (moments) are the key quantities. By symmetry (since $f$ is an even function) all the odd ordered moments $\left\lt x^{2n+1} \right\gt$ vanish. All the even moments are given in terms of the second order moment, e.g. $\left\lt x^4 \right\gt = 3(\left\lt x^2 \right\gt )^2$. Thus the second order moment $\left\lt x^2 \right\gt$ contains all the information about the distribution. This is perhaps not so surprising in this simple case as the PDF only has one free parameter and the second order moments is this free parameter so obviously this is the case, but as we shall see this also holds in the more complicated situation of a multivariate gaussian distribution where it's not so obvious. Having done a simple 1D gaussian let's talk about a gaussian random field. We consider having many gaussian random variables $x_1,x_2,\ldots,x_n$ at different ("all") points in space with a PDF
$$f(x_1,\ldots,x_n) = \frac{1}{\sqrt{2\pi}^n |\det \xi_{ij}|^{1/2}}e^{- \frac{1}{2}\sum x_i (\xi^{-1}_{ij} x_j)}$$ 
where $\xi_{ij} \equiv \left\lt x_ix_j\right\gt$ is the two-point correlation function of $x_i$ and $x_j$ and tells us about the correlation between the value of the gaussian random field at $x_i$ and $x_j$. This is a so-called multivariate gaussian distribution. If all $x_i$'s are independent then $\xi_{ij} = \sigma_i^2\delta_{ij}$ is diagonal and $f(x_1,\ldots,x_n) = \prod_i f(x_i,\sigma_i)$ is simply a product of one dimensional gaussians. The PDF is normalized in the sense that
$$\prod_{i=1}^n(\int_{-\infty}^\infty dx_i)f(x_1,\ldots,x_n) = 1$$
as can be checked by performing the integral explicitly (which would explain why we have exactly that prefactor to the PDF). The moments of the distribution is
$$\left\lt x_i\right\gt = \prod_{i=1}^n(\int_{-\infty}^\infty dx_i)f(x_1,\ldots,x_n) x_i = 0$$
$$\left\lt x_ix_j\right\gt = \prod_{i=1}^n(\int_{-\infty}^\infty dx_i)f(x_1,\ldots,x_n) x_ix_j \equiv \xi_{ij}$$
$$\left\lt x_ix_jx_k\right\gt = \prod_{i=1}^n(\int_{-\infty}^\infty dx_i)f(x_1,\ldots,x_n) x_ix_jx_k = 0$$
$$\left\lt x_ix_jx_kx_l\right\gt = \prod_{i=1}^n(\int_{-\infty}^\infty dx_i)f(x_1,\ldots,x_n) x_ix_jx_kx_l = \xi_{ij}\xi_{kl} + \xi_{ik}\xi_{jl} + \xi_{il}\xi_{jk}$$
There is a simple way of writing down the $k$th moment: start with $x_{i_1}x_{i_2}\cdots x_{i_k}$ and write down all different ways you can group (contract) two and two terms untill all the $x_i$'s are tied up in groups. For odd $k$ this is not possible (we will always have one left over) so the result is $0$ and for even $k$ each contraction gives a factor of the two-point function. For example for $k=4$ the possible ways to contract two and two terms are: $(ij)(kl)$, $(ik)(jl)$, $(il)(jk)$ which is the result above (and this also explains the $3$ in $3\sigma^4$ for the fourth moment of the 1D gaussian). The nice way about this is that the problem of evaluating complicated multidimensional integrals is reduced to simple combinatorics. To see if you understand this try to compute $\left\lt x^6\right\gt$ for a 1D gaussian using this rule and check the result by evaluating the integral. This result is known as <a href="https://physics.stackexchange.com/questions/101089/wicks-theorem-and-gaussian-integrals" style="display: inline">Wick's theorem</a> (a result you will get much more familiar with if you study quantum field theory where it plays a central role). 
</p>

<p>
In the discussion above we had $n$ gaussians at $n$ points. The natural generalization is to now consider that we have one of these gaussians at every point in space. We introduce a spatial coordinate $\vec{q}$ and let $x(\vec{q})$ denote the value of the random variable at the point $\vec{q}$. The two point correlation function we introduced above is 
$$\xi_{ij} = \left\lt x(\vec{q}_i) x(\vec{q}_j)\right\gt$$
Let $\vec{r}_{ij}$ be a vector connecting the points $\vec{q}_i$ and $\vec{q}_j$, i.e. $\vec{r}_{ij} = \vec{q}_j - \vec{q}_i.$. Then
$$\xi_{ij} = \left\lt x(\vec{q}_i) x(\vec{q}_i + \vec{r}_{ij})\right\gt$$
so the two point function can be thought of depending on the point $\vec{q}_i$ and the separation $ \vec{r}_{ij}$ (why this is useful will become clear below). In cosmology we think the cosmological principle applies: the Universe is statistically homogeneous and isotropic. Let's see what this assumption implies for the two-point function of cosmological observables. Homogeneity implies translational invariance so $\xi_{ij}$ cannot depend on $\vec{q}_i$ (otherwise there would be special places in the Universe) and $\xi_{ij}$ must be a function of $\vec{r}_{ij}$ only. Isotropy implies rotational invariance so $\xi_{ij}$ cannot depend on the direction of $\vec{r}_{ij}$ (otherwise there would be special directions in our Universe). Thus $\xi_{ij}$ can only be a function of the norm of $\vec{r}_{ij}$, i.e. 
$$\xi_{ij} = \xi_{ij}(r_{ij})$$
where $r_{ij} = |\vec{r}_{ij}|$. We see that the assumption of statistical homogeneity and isotropy implies that the two point function only depends on the distance between points.

In this course we won't deal much with the two-point function in real space, but we will mainly work in Fourier space. Why? Lets consider the Fourier transform of our random field $x(\vec{q})$ by writing $\hat{x}(\vec{k}) = \int d^3q e^{-i\vec{k}\cdot \vec{q}}x(\vec{q})$. Consider the two-point function in Fourier space which we define as (the complex conjugate is just for convenience)
$$C_{ij} = \left\lt \hat{x}(\vec{k}_i) \hat{x}^*(\vec{k}_j)\right\gt = \int d^3 q_a d^3q_b e^{-ik_iq_a + ik_jq_b} \left\lt x(\vec{q}_a)x(\vec{q}_b) \right\gt = (2\pi)^3\delta(\vec{k}_i - \vec{k}_j)P(k_i)$$
where $P(\vec{k}_i) = \int d^3r e^{i\vec{k}_i\cdot \vec{r}} \xi(\vec{r})$ is the power-spectrum. Translation and rotation invariance implies that this only depends on the norm of $\vec{k}_i$. Notice the great simpification that has happened when we went to Fourier space. In real space we have a correlation between any two points $\xi_{ij}$ while in Fourier space the equivalent correlation matrix is diagonal so every mode is independent of all the other ones. The PDF is
$$f(\hat{x}(\vec{k}_1), \hat{x}(\vec{k}_2), \ldots, \hat{x}(\vec{k}_n)) = \frac{1}{\sqrt{2\pi\prod_i P(k_i)}^n} e^{- \frac{1}{2} \sum_i \frac{|\hat{x}(\vec{k}_i)|^2}{P(k_i)}} = \prod_i \frac{1}{\sqrt{2\pi P(k_i)}} e^{- \frac{1}{2} \frac{|\hat{x}(\vec{k}_i)|^2}{P(k_i)}}$$
which is simply a product of $n$ individual gaussians. This gives an additional justification for why working in Fourier space is so neat: when dealing with gaussian random fields (which we expect the initial conditions of our Universe was) and when the cosmological principle applies then each of the modes are uncorrelated and can be treated independently. Later we will see another reason, the fact that in linear perturbation theory the different modes evolve completely independently (and in Fourier space PDEs become simple ODEs). This should be enough to convince you that Fourier space is awesome and the right tool for the job when it comes to studying the CMB.
</p>

<p>
See <a href="pdfs/komatsu.pdf" style="display: inline">Lectures on non-gaussianity</a> by Eiichiro Komatsu (for which these notes are based on) and <a href="pdfs/gaussianlecture.pdf" style="display: inline">Lectures on gaussian random fields</a> by M. Dijkstra for some more detailed discussion on the theory of gaussian random fields and also about non-gaussianity which is an active research field in cosmology.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="power">Power-Spectrum</h2>
</header>
<hr/>

<p>
Lets start with giving the definitions and then coming back to what it means. Given a 3D random field $f(\vec{x})$ we can expand it in fourier modes
$$f(\vec{x}) = \int \frac{d^3k}{(2\pi)^3} e^{i\vec{k}\cdot\vec{x}}\hat{f}(\vec{k})$$
The power-spectrum $P(k)$ is defined as
$$\left\lt \hat{f}(\vec{k})\hat{f}(\vec{k}')\right\gt = (2\pi)^3\delta^{(3)}(\vec{k} + \vec{k}')P(k)$$
where the left hand side is the <i>ensemble mean</i>, i.e. the mean over many different realisations of the random field. If the field $f$ is real then $\hat{f}^*(\vec{k}') = \hat{f}^*(-\vec{k}')$ so we also have the equivalent definition
$$\left\lt \hat{f}(\vec{k})\hat{f}^*(\vec{k}')\right\gt = (2\pi)^3\delta^{(3)}(\vec{k} - \vec{k}')P(k)$$
where the left hand side for $\vec{k} = \vec{k}'$ is $|\hat{f}(\vec{k})|^2$ so the power-spectrum is nothing but the norm of the fourier coefficients. Roughly speaking this tells us how large fluctuations there are in the field $f$ on different scales. For example a Gaussian random field with a flat power-spectrum $P = $ constant don't have any features with a particular size (white noise).

Likewise given a field on the surface of a 3D sphere $f(\hat{n})$ (where $\hat{n}$ denotes the direction or equivalently the spherical angles) then we can expand it in spherical harmonics
$$f(\hat{n}) = \sum_{\ell=0}^\infty\sum_{m=-\ell}^\ell a_{\ell m} Y_{\ell m}(\hat{n})$$
The power-spectrum $C_\ell$ is here defined to be
$$\left\lt a_{\ell m} a^*_{\ell' m'}\right\gt = \delta_{\ell\ell'} \delta_{m m'}C_\ell$$
where again the left hand side is an <i>ensemble mean</i>.
</p>

<p>
Why is this relevant? When dealing with random fields we cannot predict the value in any certain place as it's, well, random. The key observables are instead correlation functions: how are the values of the field at different separations correlated. All the statistical information contained in the field (that tells us about the PDF "that was used" to generate it, i.e. the physical stochastic processes) is contained in the full set of $N$-point correlation functions. The simplest one is the <a href="https://en.wikipedia.org/wiki/Correlation_function_(astronomy)" style="display: inline">two-point correlation function</a> and its fourier transform the <i>power-spectrum</i>. These are related via
$$\xi(r) = \int_0^\infty \frac{\sin(kr)}{kr} \frac{k^3P(k)}{2\pi^2} \frac{dk}{k}$$
$\xi(r)$ has a more direct interpretation. For example if $f$ is the galaxy density field and you have a galaxy at some position then $\xi(r)d^3r$ is the excess probability, compared to the case where galaxies where uniformly distributed in space, of finding another galaxy at a distance $[r,r+dr]$ from the first one.

We will mainly focus on (<a href="https://en.wikipedia.org/wiki/Matter_power_spectrum" style="display: inline">the matter</a>) $P(k)$ in this course. The power-spectrum of a field describes the amount of fluctuations in that field as a function of scale. If we are given a field $f(\vec{x})$ whose fourier transform is $\hat{f}(\vec{k})$ then the definition above tells us we can estimate the power-spectrum as 
$$P(k) = \frac{1}{N}\sum_{k - \Delta k/2 \lt |\vec{k}| \lt k + \Delta k/2} |\hat{f}(\vec{k})|^2$$
where $N$ is the number of elements in the sum so this is nothing but the mean of all fourier modes corresponding to a given wave-number $k$.

The initial conditions of our Universe are believed to be very close to that of a gaussian random field. A perfectly gaussian random field has the convenient property that all the statistical information we can learn about the field is contained in just the power-spectrum (higher order moments are functions of the power-spectrum). This is therefore a very important observable!

We will deal with two kinds of power-spectra in this course: the (3D) power-spectrum of the dark matter density field (which we can probe with galaxy and weak lensing surveys) and which is defined as above with $f = \delta(k)$ being the density contrast. The second one is the (2D) angular power-spectrum of the temperature fluctuations $\delta T$ of the microwave background radiation. For the former we consider the square of the density contrast in fourier space while for the latter we consider the square of the spherical harmonics coefficients (which is basically the equivalent of the fourier coefficients, but on the surface of a sphere). 

Note that the theoretical definition involves the ensemble mean: the mean over many realisation of our Universe. However as you might have noticed, we only have one Universe to do our measurements in! This is where the <a href="https://physics.stackexchange.com/questions/457873/ergodic-hypothesis-in-cosmology" style="display: inline">ergodic hypothesis</a> enters: ensemble average is equal to a spatial average taken over one realisation of the field. For a gaussian random field this is a theorem so it's not a big issue as long as we have enough modes (number of $\vec{k}$'s) for a given scale $k = |\vec{k}|$ to estimate the power-spectrum from; then the mean of the square of these modes will be close to the theoretical spectrum it was drawn from. For modes the size of the horizon today $k \sim H_0$ we can only observe a few modes (and for larger scales - smaller $k$ - we simply cannot measure any modes). This leads to what we call <a href="https://en.wikipedia.org/wiki/Cosmic_variance" style="display: inline">cosmic variance</a>: there is a fundamental uncertainty associated with what we can say about the largest modes in the density field or in the CMB temperature fluctuations no matter how good the observations are - we are simply limited by statistics (or if you will: by the lack of having more Universes to measure things in). We will come back to this more thoroughly in later lectures.

</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="spharm">Spherical harmonics</h2>
</header>
<hr/>

<p>
<a href="https://en.wikipedia.org/wiki/Spherical_harmonics" style="display: inline">Spherical harmonics</a> $Y_{\ell m}$ (the indices here are just indices — it's not a tensor and it does not matter if they are up or down) are orthogonal basis functions for functions defined on a sphere (Video: <a href="https://www.youtube.com/watch?v=dh64fLl4tTE" style="display: inline">Spherical harmonics animation</a>). They are eigenfunctions of the square of the angular momentum operator $\hat{L} = {\bf x}\times \nabla$ (i.e. $\hat{L}^2 Y_{\ell m} = \ell(\ell+1)Y_{\ell m}$) and pop up when trying to solve Laplace equation in spherical coordinates using separation of variables. These properties makes them the natural choice when we are going to expand the CMB temperature field. Let's review some properties (this depends on the particular convention one uses - there are <a href="https://en.wikipedia.org/wiki/Spherical_harmonics#Condon%E2%80%93Shortley_phase" style="display: inline">different ways</a> to normalize the $Y$'s so you might see different formulas in different places):
</p>

<p>
Given a function $f(\hat{n})$ where $\hat{n} = (\theta,\phi)$ denotes a point on the surface of a sphere then we can expand
$$f(\hat{n}) = \sum_{\ell=0}^\infty\sum_{m=-\ell}^\ell a_{\ell m} Y_{\ell m}(\hat{n})$$
where the numbers $a_{\ell m}$ (these are the equivalent of fourier modes in 3D) are given by
$$a_{\ell m} = \int d\Omega_{\hat{n}} f(\hat{n})Y_{\ell m}^*(\hat{n})$$
and $d\Omega_{\hat{n}} = \sin\theta d\theta d\phi$ is the usual <a href="https://math.stackexchange.com/questions/131735/surface-element-in-spherical-coordinates" style="display: inline">spherical surface element</a>.

This formula is a direct consequence of the <a href="https://en.wikipedia.org/wiki/Orthogonal_functions" style="display: inline">orthogonality property</a>
$$\int d\Omega_{\hat{n}} Y_{\ell m}(\hat{n}) Y^*_{\ell' m'}(\hat{n}) = \delta_{\ell\ell'}\delta_{mm'}$$
which can be thought of as the equivalent of the property $\frac{1}{2\pi}\int_0^{2\pi} e^{in x} e^{i m x} dx = \delta_{n,-m}$ for Fourier series (or $\int e^{ikx} e^{ik'x}dx = 2\pi \delta^{(3)}(k+k')$ for the fourier transform).

</p>

<p>
An explicit expression for $Y_{\ell m}$ (which we will not need very much):
$$Y_{\ell m}(\theta,\phi) = (-1)^m\sqrt{\frac{(2\ell+1)(\ell-m)!}{4\pi(\ell+m)!}}P_{\ell m}(\cos(\theta))e^{im\varphi}$$
The expansion of <a href="https://en.wikipedia.org/wiki/Legendre_polynomials" style="display: inline">Legendre polynomials</a> in spherical harmonics:
$$\mathcal{P}_\ell(\hat{a}\cdot \hat{b}) = \frac{4\pi}{2\ell+1}\sum_{m=-\ell}^\ell Y_{\ell m}(\hat{a}) Y^*_{\ell m}(\hat{b})$$
where $P_{\ell m}$ are <a href="https://en.wikipedia.org/wiki/Associated_Legendre_polynomials" style="display: inline">associated Legendre polynomials</a> and $\hat{a},\hat{b}$ two unit vectors. When $m=0$ we have $P_{\ell m} = \mathcal{P}_{\ell}$ the usual Legendre polynomials (the ones we used when expanding the temperature perturbations in the Boltzmann equation in multipoles).
</p>

<p>
Another useful relation that we will need (which follows from the above):
$$\int d\Omega_{\hat{n}} \mathcal{P}_\ell(\hat{k}\cdot\hat{n}) Y_{\ell'm}^*(\hat{n}) = \delta_{\ell\ell'} \frac{4\pi}{2\ell+1} Y_{\ell m}^*(\hat{k}) $$
where $\hat{k},\hat{n}$ are two unit vectors. A word on notation: we will sometimes write $Y_{\ell m}(\theta,\phi)$ and sometimes $Y_{\ell m}(\hat{n})$ where $\hat{n}$ is some direction (unit vector). These are equivalent and with the latter we simply mean the first where the angles $(\theta,\phi)$ are those associated with $\hat{n}$ (i.e. the angles we get when $\hat{n}$ is written in spherical coordinates).
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="sphericalbessel">Spherical Bessel Functions</h2>
</header>
<hr/>

<p>
When doing the line of sight integration (for a flat geometry) we encountered the integral
$$j_\ell(x) = \frac{i^\ell}{2}\int_{-1}^1 P_\ell(\mu) e^{-i\mu x} d\mu$$
This is called the <a href="https://en.wikipedia.org/wiki/Bessel_function#Spherical_Bessel_functions" style="display: inline">spherical Bessel function</a>. From the definition above its seen to just be the expansion coefficients when we expand the function $e^{-i\mu x}$ in Legendre polynomials:
$$e^{-i\mu x} = \sum_{\ell = 0}^\infty \frac{2\ell + 1}{i^\ell}j_\ell(x)P_\ell(\mu)$$
The simplest ones are
$$j_0(x) = \frac{\sin(x)}{x}$$
$$j_1(x) = \frac{\sin(x)}{x^2} - \frac{\cos(x)}{x}$$
The general behavior of this function is to grow from zero towards a maximum around $x\sim \ell$ and then starts to oscillate (with period $\sim 2\pi$) with decaying amplitude ($\propto 1/x$) for large $x$. There are some more info about this function in the <a href="theory_numerical.php#sphbess" style="display: inline">numerical notes</a>.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="lagrangian">Lagrangian description of General Relativity</h2>
</header>
<hr/>

<p>
One way of getting the field equations of General Relativity is to put up an <a href="https://en.wikipedia.org/wiki/Action_(physics)#Action_in_classical_physics" style="display: inline">action functional</a> and have the field equation following from the <a href="https://en.wikipedia.org/wiki/Principle_of_least_action" style="display: inline">principle of least action</a> just as is common to define theories in field theory. The <a href="https://en.wikipedia.org/wiki/Lagrangian_(field_theory)" style="display: inline">Lagrangian</a> we need for this is the so-called <a href="https://en.wikipedia.org/wiki/Einstein%E2%80%93Hilbert_action" style="display: inline">Einstein-Hilbert lagrangian</a> $L = \frac{R}{16\pi G} \sqrt{-g}$ and the corresponding action
$$S = \int [\frac{R}{16\pi G} + \mathcal{L}_{\rm matter}(g_{\mu\nu})]\sqrt{-g}d^4x$$
where $\mathcal{L}_{\rm matter}(g_{\mu\nu})$ is the lagrangian of all energy components of the Universe (which depends on the metric, for example a massless scalar-field has $\mathcal{L} = \frac{1}{2}g^{\mu\nu}\frac{\partial \phi}{\partial x^\mu}\frac{\partial \phi}{\partial x^\nu}$). Performing a variation $\delta g^{\mu\nu}$ of the metric the action changes as (there are many important details missing here, see a proper textbook like Carroll's or the link above for a full derviation)
$$\delta S = \int [\frac{R_{\mu\nu}}{16\pi G} - \frac{Rg_{\mu\nu}}{32\pi G} + \frac{1}{\sqrt{-g}}\frac{\partial(\sqrt{-g}\mathcal{L}_{\rm matter}(g_{\mu\nu}))}{\partial g^{\mu\nu}}]\delta g^{\mu\nu}\sqrt{-g}d^4x$$
Requiring a stationary action $\delta S = 0$ and defining the energy-momentum tensor as $T_{\mu\nu} \equiv \frac{2}{\sqrt{-g}}\frac{\partial(\sqrt{-g}\mathcal{L}_{\rm matter}(g_{\mu\nu}))}{\partial g^{\mu\nu}}$ then we get
$$R_{\mu\nu} -\frac{1}{2}Rg_{\mu\nu} = 8\pi G T_{\mu\nu}$$
Now why would we do it this way? First of all this is how the other theories (the standard model) is formulated so it puts General Relativity into the same formulation as the rest of the fundamental physical theories we have (which is also a formulation that is very useful if one wants to try to quantize gravity just as we do for the other forces). This formulation also allows us to much more easily propose other theories of gravity instead of "guessing" field equations. For example we could replace $R$ by a general function $f(R)$ and voila we have a modified gravity theory (<a href="https://arxiv.org/abs/1002.4928" style="display: inline">$f(R)$ gravity</a>, see also <a href="https://arxiv.org/abs/1106.2476" style="display: inline">Modified gravity and Cosmology</a>) that we can derive field equations for. The free function can then be designed to only be relevant in certain regimes (e.g. high or low Ricci curvature $R$) like for example $f(R) = R + \alpha R^2$ is a simple model proposed for getting inflation (the <a href="https://www.sciencedirect.com/science/article/abs/pii/037026938090670X?via%3Dihub" style="display: inline">Starobinsky model</a>). Working at the level of the action also allows us to much more easily ensure that certain symmetries (like the symmetries that underlies the standard model) are respected by the model. Even if you don't want to work with model building and is perfectly happy to only do "practical GR" it's still good to know about this formulation as you might encounter it in talks and research papers. 
</p>


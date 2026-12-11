<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#numerical">1. Numerical methods</a><br>
<a href="#odes" class="toc-sub">1.1 Solving coupled ODEs</a><br>
<a href="#splines" class="toc-sub">1.2 Spline interpolation</a><br>
<a href="#sphbess" class="toc-sub">1.3 Spherical Bessel Function</a><br>
<a href="#inference" class="toc-sub">1.4 Fitting models to data</a><br>
<a href="#recfast" class="toc-sub">1.5 External codes: Recombination solvers</a><br>
<a href="#cambclass" class="toc-sub">1.6 External codes: Einstein-Boltzmann solvers</a><br>
<a href="#fftw" class="toc-sub">1.7 Fast Fourier transforms (FFTW, only needed for Milestone V)</a><br>
<a href="#gaussrng" class="toc-sub">1.8 Generating a gaussian random field (not in the curriculum)</a><br>
<a href="#cmbmap" class="toc-sub">1.9 Generating a CMB map (not in the curriculum)</a><br>
<a href="#cosmocodes" class="toc-sub">1.10 List of various cosmology codes</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="numerical">Numerical methods</h1>
</header>
<hr/>

<p>
We need surprisingly few numerical methods to be able to compute the CMB power-spectrum. A good ODE solver and a way of interpolating functions of one and two variables is basically all we need and we will briefly talk about the theory behind these below. To compare the results with data we also need some basic statistical tools (likelihoods, Markov chain Monte Carlo and the Fisher matrix), which are summarised below and explained in detail on the milestone pages. The only special (non-standard) function we need is the spherical Bessel function. This is provided in the standard library of some programming languages like modern C++ and Python, but if it's not provided in the language you use we have some notes on how you can compute it yourself if you cannot find a good library for this.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="odes">Solving coupled ODEs</h2>
</header>
<hr/>

<p>
Systems of ordinary differential equations are something that comes up a lot in physics, and it will be crucial to be able to solve such equations in this course. The equations of most interest to us are initial value problems on the form 
$$\dot{\vec{y}} = \vec{f}(t,\vec{y})$$
with some initial value $\vec{y}(t_{\rm ini}) = \vec{y}_{\rm ini}$ where $\vec{y} = (y_1,y_2,\ldots,y_n)$. A simpler example for $n=2$ is the system $z' = w$ and $w' = -z$ which can be written on this form by taking $y_1 = z$ and $y_2 = w$ such that $\vec{y} = (z,w)$ and for which $\vec{f} = (w,-z) = (y_2,-y_1)$.
</p>

<p>
Note that any $k$th order differential equations in one variable, i.e. $a_ny^{(k)} + \ldots + a_1 y' + a_0 y = b$, can be reduced to this form. For example if we want to solve the second order ODE $y''(x) + \omega^2 y(x) = 0$ then we can define $y_1 = y$ and $y_2 = y_1'$ the system reduces to the two coupled equations $y_1' = y_2$ and $y_2' = -\omega^2 y_1$. On vector form with $\vec{y} = \pmatrix{y_1\\y_2}$ this can be written $\vec{y}'(x) = \vec{f}(x,\vec{y})$ with $\vec{f}(x,\vec{y}) = \pmatrix{y_2\\-\omega^2y_1}$. Most of the equations we will encounter are first order to begin with, but it's very useful to know of this way of rewriting such equations as a system of first order equation to allow you to use standard ODE methods, like the ones mentioned below, to solve them.
</p>

<p>
There are many methods for solving such equations (<a href="https://en.wikipedia.org/wiki/Euler_method" style="display: inline">Euler's method</a>, <a href="https://en.wikipedia.org/wiki/Backward_Euler_method" style="display: inline">implicit Euler</a>, <a href="https://en.wikipedia.org/wiki/Runge%E2%80%93Kutta_methods" style="display: inline">Runge-Kutta methods</a>, ...). Most of the systems we solve in this course are fine with an <a href="https://en.wikipedia.org/wiki/Explicit_and_implicit_methods" style="display: inline">explicit method</a>; the exception is the perturbations after tight coupling, which are stiff (see below). The simplest explicit method is Euler's method
$$\vec{y}(t_{n+1}) = \vec{y}(t_{n}) + \vec{f}(t_n,\vec{y}_n) \Delta t$$
where $\Delta t = t_{n+1} - t_n$ is the time-step. The next simplest is Runge-Kutta 2 (RK2) which consists of making the steps
$$\vec{k}_1 = \vec{f}(t_n,\vec{y}_n)$$
$$\vec{k}_2 = \vec{f}(t_n + \frac{\Delta t}{2},\vec{y}_n + \frac{\vec{k}_1\Delta t}{2})$$
$$\vec{y}(t_{n+1}) = \vec{y}(t_{n}) + \vec{k}_2 \Delta t$$
and then we have perhaps the most commonly used solver in the world Runge-Kutta 4 (RK4)
$$\vec{k}_1 = \vec{f}(t_n,\vec{y}_n)$$
$$\vec{k}_2 = \vec{f}(t_n + \frac{\Delta t}{2},\vec{y}_n + \frac{\vec{k}_1\Delta t}{2})$$
$$\vec{k}_3 = \vec{f}(t_n + \frac{\Delta t}{2},\vec{y}_n + \frac{\vec{k}_2\Delta t}{2})$$
$$\vec{k}_4 = \vec{f}(t_n + \Delta t,\vec{y}_n + \vec{k}_3\Delta t)$$
$$\vec{y}(t_{n+1}) = \vec{y}(t_{n}) + \frac{\Delta t}{6}(\vec{k}_1+2\vec{k}_2+2\vec{k}_3+\vec{k}_4)$$
and there are many many more. The higher the order of the method we use the more accurate the solution (typically) is. However as you see the futher up in order we go the more evaluations of $\vec{f}$ (the right hand side of the ODE system) we have to make which can make it more expensive to compute so one has to make some compromises between speed and accuracy and RK4 is usually a good such compromise. When we get to integrate the cosmological perturbations then we get systems of $\sim 20$ equations and we need to compute a lot of exponentials, logarithms, spline lookups etc. so it can get quite expensive and for this RK2 works quite well and is quite a bit faster. Anyway you can experiment a bit with this if you want.
</p>

<p>
Having chosen the method we need to select the time-step. This is often best done adaptively, i.e. we pick the time-step after each step such that the error in the solution will be below some user-defined tolerance allowing us to pick larger time-steps when little is happening and small time-steps when the solution changes fast. For example for the GSL ODE solver we use you can specify a tolerance for the absolute and relative error. The smaller the values the better, but it's also slower. The best values are typically best found by experimenting. For more info take a look at the <a href="https://www.gnu.org/software/gsl/doc/html/ode-initval.html" style="display: inline">GSL documentation</a>.
</p>

<p>
The methods above are just the simplest ones. For cases where the equation system is <a href="https://en.wikipedia.org/wiki/Stiff_equation" style="display: inline">stiff</a> (some term drives the solution towards an equilibrium on a time-scale much shorter than the one on which the solution itself changes) an explicit method has to take tiny time-steps to stay stable, however smooth the solution is, and it becomes very slow. This is exactly what happens for the cosmological perturbations after tight coupling: the equation for $\Phi'$ contains a term $-\frac{1}{3}(ck/\mathcal{H})^2\Phi$, so for an explicit method the cost of a mode grows like $k^2$. Implicit methods such as implicit Euler or the <a href="https://en.wikipedia.org/wiki/Backward_differentiation_formula" style="display: inline">backward differentiation formulas</a> (BDF) do not have this limit. They need the Jacobian $J_{ij} = \frac{\partial f_i}{\partial y_j}$, but this can simply be computed by finite differences. The template's ODESolver has a method solve_stiff that does this (BDF from GSL with a numerical Jacobian), and in our tests it made the calculation of $C_\ell$ about 7 times faster (25 times at $k = 1/$Mpc). The <a href="https://arxiv.org/abs/1104.2933" style="display: inline">state of the art CMB codes</a> go further and use specialized integrators plus different approximation schemes for the equations themselves to speed things up.</p>

<p>
Note that many of the integrals we encounter in this course like can be rewritten as ODEs (e.g. $f(x) = \int_0^x g(x')dx'$ becomes $f'(x) = g(x)$ with $f(0) = 0$) and solved with our ODE solver. In fact we can also solve improper integrals this way, e.g. for $I = \int_0^\infty g(x)dx$ we can define $f(x) = \int_0^x g(x)dx$ and integrate $f'(x) = g(x)$ with $f(0) = 0$ from $x=0$ till some large value of $x$ (ensuring that it has converged) and take this as the value of the improper integral. Note that there are better (faster / more accurate) methods for evaluating integrals than this, but this is a quick and dirty way of doing it that often gives good results. (Though for some of the oscillatory integrals we will encounter in the end of this course it's better to just do the integration directly).
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="splines">Spline interpolation</h2>
</header>
<hr/>

<p>
For functions where you only have the result on a discrete set of points (like the result of an ODE solver) then we need a method to interpolate the function to any other value. The way we are going to deal with this is to make a so-called <a href="https://en.wikipedia.org/wiki/Spline_(mathematics)#Algorithm_for_computing_natural_cubic_splines" style="display: inline">cubic spline</a>. This is the spline equivalent of what RK4 is for ODEs - a good compromise between accuracy and speed. It has the property that it gives exact results for any polynomial of degree $3$ or lower and since most of the functions we will spline are nice smooth functions this will give us good results.
</p>

<p>
Given data $(x_i, y_i)_{i=1}^n$ we want to approximate this with a cubic polynomial on each interval $[x_i,x_{i+1})$, i.e. we want to find a set of coefficients $(a_i,b_i,c_i,d_i)_{i=1}^{n-1}$ such that 
$$S_i(x) = a_i + b_i(x-x_i) + c_i(x-x_i)^2 + d_i(x-x_i)^3$$
has the property that $S_i(x_i) = y_i$ and the neighboring polynomials $S_i$ and $S_{i+1}$ have a matching function value and first two derivatives at $x=x_{i+1}$. This ensures that the function we get is two times differentiable. This is always possible to do (see link above for a concrete algorithm). We have a free choice of boundary conditions (values for $y'$ at the endpoints) that must be specified in addition to this. The "standard" choice for doing this is to select the so-called <i>natural spline</i> where the boundary conditions are chosen such that we have $y'' = 0$ at the end-points. The advantage of this is that we don't have to supply the boundary conditions (which we might not know) and the disadvantage is that it will be inaccurate close to the boundaries if the function we spline do not satisfy $y'' = 0$. This is often not a big issue in practice, but useful to be aware of this. If you have issues close to the boundaries then one can just extend the range you spline over or use more points when making the spline (only a real issue for $x$ values close to the first or last bin). Another advantage of making a cubic spline is that once we have made it, we can use it to look up not just the function value but its first two derivatives at any point. This will be very useful for us as we often will have to compute derivatives of the functions we will spline.
</p>
<p>
Having made a spline, how does it work to do a lookup? After making it what we effectively have is arrays with the coefficients $a_i,b_i,c_i,d_i$ above and we can then compute the function value by evaluating $S_i(x)$ as given above. This only costs a few arithmetic operations so it's very fast. But to do so we need to first find the interval $[x_i,x_{i+1})$ that contains the $x$ we want to compute and this is usually what takes time. This is often done using <a href="https://en.wikipedia.org/wiki/Binary_search_algorithm" style="display: inline">binary search</a> on the $x_i$-array. Also to make lookups faster what one typically does is to cache (save) the last interval one did a lookup on and if the next $x$-value happens to be in the same interval one can avoid the binary search. It is therefore often faster to evaluate a spline in a ordered fashion rather than doing random lookups.
</p>

<p>
For 2D splines, i.e. splines of functions $f(x,y)$ of two variables, we can use the natural generalization of the algorithm above called the <a href="https://en.wikipedia.org/wiki/Bicubic_interpolation" style="display: inline">bicubic spline</a> (basically a cubic spline in each variable). Once we have this then this also allows us to evaluate cross derivatives $\frac{\partial ^2 f}{\partial x\partial y}$ in addition to the usual derivatives $\frac{\partial ^2 f}{\partial x^2}$, $\frac{\partial ^2 f}{\partial y^2}$, $\frac{\partial f}{\partial x}$, $\frac{\partial f}{\partial y}$.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="sphbess">Spherical Bessel Functions</h2>
</header>
<hr/>

<p align="center">
<img src="images/sphbess5.png" width="50%"><br>
<img src="images/sphbess50.png" width="50%"><br>
Figure: The spherical Bessel functions $j_\ell(x)$ for $\ell = 5$ (above) and $\ell = 50$ (below).
</p>
<p>
The regular (at $x=0$) solution to the ODE
$$x^{2}{\frac {d^{2}y}{dx^{2}}}+2x{\frac {dy}{dx}}+\left(x^{2}-\ell(\ell+1)\right)y=0$$
is called the spherical Bessel function $j_\ell(x)$. Close to $x=0$ it satisfies the asymptotic form
$$j_\ell \sim \frac{2^\ell \ell!}{(2 \ell + 1)!}x^\ell$$
See the figure above for how it behaves. For large $\ell$ we have $j_\ell(x) \approx 0$ for $x \lesssim 0.8\ell$, then it rises to a peak at around $x \sim \ell$ followed by damped oscillations with period $\sim 2\pi$.
</p>
<p>
The number $0.8$ above was just a rough estimate. In practice, for $\ell \geq 10$, one can show numerically that $j_\ell$ is roughly $10^{-6}$ of its maximum value around $x \sim (1.0 - 2.6/\sqrt{\ell}) \ell$.
</p>
<p>
The ODE above can be used to solve for it, however as $x=0$ is a singular point we must start the integration at some finite $x$ and use the asymptotical formula to set the initial condition. This finite value must be large enough to avoid numerical issues (the initial value cannot be too small compared to machine precision). 
</p>

<p>
Another way of solving it numerically is to use recursion formulas. We have
$$j_{\ell+1}(x) + j_{\ell-1}(x) = \frac{2\ell+1}{x}j_{\ell}(x)$$
Introducing $y_\ell(x) = \frac{j_{\ell+1}(x)}{j_{\ell}(x)}$ then we can write
$$y_{\ell-1} = \frac{x}{(2\ell+1) - xy_{\ell}}$$
which gives us a recursion relation that is very useful. We cannot use forward recursion as this is not numerically stable, but backward recursion works very well. The  asymptotic formula we have above tells us that for large enough $\ell$ we have
$$y_\ell \sim \frac{2(\ell+1) x}{(2\ell+2)(2\ell+3)} \sim \frac{x}{2\ell} \ll 1$$
So for a fixed $x$ and large enough ${\ell_{\rm max}}$ we have $y_{\ell_{\rm max}} \approx 0$ and we can use backward recursion with this as the initial seed to compute $y_{\ell_{\rm max}-1},y_{\ell_{\rm max}-2},\ldots,y_2,y_1,y_0$. Having found these we can compute $j_\ell(x)$ by multiplying together the terms we have computed
$$j_\ell = j_0 \cdot (y_0 \cdot y_1 \cdots y_{\ell-1})$$
where $j_0 = \frac{\sin(x)}{x}$. This algorithm is numerically stable which is a big plus! The other advantage is that it computes all of $j_0(x),j_1(x),\ldots,j_{\ell_{\rm max}}(x)$ at the same time. The disadvantage is that you might need a large $\ell_{\rm max}$ to ensure $y_{\ell_{\rm max}} \approx 0$ (we need at least $\ell \gt x$) so it can get expensive, especially if you only want to use this to compute <i>one</i> particular value $j_\ell(x)$.

However the good thing about this function is that we only really need to compute it once. For example you can compute it for all $x$ and $\ell$ of interest and then store the data in a binary file. Then every time you want to work with them you can read this data from file and make splines. If you do this then it doesn't matter how long time it takes to compute it that one time. That said if you have a good library to use it's not that expensive to compute it from scratch every time.
</p>

<p>
Some languages have this function built-in. For example in C++ (17 or larger) you can compute this by calling <a href="https://en.cppreference.com/w/cpp/numeric/special_functions/sph_bessel" style="display: inline">std::sph_bessel(ell, x)</a>. This implementation breaks down for $x \gtrsim 14000$. The GSL library can also be used for this by calling <a href="https://www.gnu.org/software/gsl/doc/html/specfunc.html#regular-spherical-bessel-functions" style="display: inline">gsl_sf_bessel_jl(ell, x)</a>. For $x \gtrsim 9000$ this implementation also breaks down. It might also have some issues for small arguments and large $\ell$ (for which the function is extremely close to zero - but this is easy to fix as we just need to put the value to $0$ here). In Python there is an implementation of this in <a href="https://docs.scipy.org/doc/scipy/reference/generated/scipy.special.spherical_jn.html#scipy.special.spherical_jn" style="display: inline">scipy.special.spherical_jn</a>. In C you can probably "steal" the implementation in CLASS and in Fortran you can probably "steal" the implementation in CAMB (though we also have an implementation of this in the Fortan template of the numerical project). For all of these implementations note that $j_0(x) = \sin(x)/x$ has a removable singularity at $x=0$ in floating-point code; handle it explicitly by returning $1$ if $\ell=0$ and $x=0$, and $0$ for $\ell \geq 1$ and $x=0$
</p>

<h3 class="entry-title" id="ultrasphbess">Ultra Spherical Bessel Functions</h3>
<p>
If we want to study cosmological models with non-zero curvature then things are a bit more complicated. Instead of getting spherical Bessel function in the line of sight integrals we get a more general class of functions called Ultra/Hyper Spherical Bessel Functions. The CMB literature has several papers on how to compute these efficiently (<a href="https://arxiv.org/pdf/astro-ph/9704265.pdf#page=16" style="display: inline">[1]</a>, <a href="https://arxiv.org/abs/1311.0839" style="display: inline">[2]</a>, <a href="https://arxiv.org/abs/astro-ph/9805173" style="display: inline">[3]</a>), but I won't go into detail about it here as this is beyond the scope of this course.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="inference">Fitting models to data</h2>
</header>
<hr/>

<p>
To learn something from data we compare the prediction of a model with parameters $\vec{p}$ with measurements $d_i$ that have errors described by a covariance matrix $C$. For Gaussian errors the likelihood is $\mathcal{L}\propto e^{-\chi^2/2}$ with
$$\chi^2(\vec{p}) = \sum_{ij}(d_i - m_i(\vec{p}))(C^{-1})_{ij}(d_j - m_j(\vec{p})),$$
and Bayes' theorem turns this into the posterior distribution of the parameters, $P(\vec{p}|d)\propto\mathcal{L}(\vec{p})\pi(\vec{p})$, where $\pi$ is the prior. We use two methods to explore it:
<ul>
  <li><b>Markov chain Monte Carlo</b> (the <a href="https://en.wikipedia.org/wiki/Metropolis%E2%80%93Hastings_algorithm" style="display: inline">Metropolis algorithm</a>) when the model is cheap, as for distances and recombination. It produces samples from the posterior; histograms of the samples give the marginalised constraints. See <a href="milestone1.php#Fitting" style="display: inline">Fitting a model to data</a> on the Milestone I page for a step-by-step introduction, including convergence tests and model comparison.</li>
  <li><b>The Fisher matrix</b> $F_{ij} = \sum_{ab}\frac{\partial m_a}{\partial p_i}(C^{-1})_{ab}\frac{\partial m_b}{\partial p_j}$, which describes the curvature of $\chi^2$ around its minimum. $F^{-1}$ is the (forecast) parameter covariance, and the same matrix gives the <a href="https://en.wikipedia.org/wiki/Gauss%E2%80%93Newton_algorithm" style="display: inline">Gauss-Newton</a> step $\Delta\vec{p} = F^{-1}\vec{g}$ towards the best fit. This needs only a few dozen runs of the model, which is what we use for the full Boltzmann code in <a href="milestone4.php#Fisher" style="display: inline">Milestone IV</a>.</li>
</ul>
Good introductions are <a href="https://arxiv.org/abs/1008.4686" style="display: inline">Hogg, Bovy &amp; Lang (2010)</a>, <a href="https://arxiv.org/abs/1710.06068" style="display: inline">Hogg &amp; Foreman-Mackey (2018)</a> and, for Fisher matrices in cosmology, <a href="https://arxiv.org/abs/0906.4123" style="display: inline">Coe (2009)</a>. The tools for this in the code template are described <a href="about.php#Fitting" style="display: inline">here</a>.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="recfast">External codes: Recombination solvers</h2>
</header>
<hr/>

<p>
There are several codes available online that computes the recombination history and does this in much greater detail than we do. First we have <a href="http://www.jb.man.ac.uk/~jchluba/Science/CosmoRec/Recfast++.html" style="display: inline">Recfast++</a>. This is the same code that is (most commonly) used within Einstein-Boltzmann solvers like CAMB and CLASS. Then there is also <a href="http://www.jb.man.ac.uk/~jchluba/Science/CosmoRec/CosmoRec.html" style="display: inline">CosmoRec</a> and <a href="https://pages.jh.edu/~yalihai1/hyrec/hyrec.html" style="display: inline">HyRec</a>. If you want a more accurate recombination analysis (that takes many excited states into account which again has a $\%$-level effect on $X_e,T_b$) then you can use these codes and feed that as input to your code (or better: call these routines from within your code. This is very easy to do with Recfast++. I'm not that familiar with the others to know how easy that would be). These codes also provides a good way of checking how accurate our simplified treatment really is. 
</p>

<p>
If we want to compare the result of $C_\ell$ with another Einstein-Boltzmann solver (and you want to check accuracy at the $\%$-level) then it's a good idea to make sure that the recombination history is exactly the same in both codes to more clearly see what the differences (coming from how you solve the equations, accuracy settings, approximations you use etc.) are.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="cambclass">External codes: Einstein-Boltzmann solvers</h2>
</header>
<hr/>

<p>
There are several high-quality codes to compute the CMB and matter power-spectra, just as we are doing in this course, available online. These are the codes that you want to use for actual science. For us these codes are a good way of checking that the results you get are correct. The two main ones are <a href="https://github.com/cmbant/CAMB" style="display: inline">CAMB</a> (Fortran) and <a href="https://github.com/lesgourg/class_public" style="display: inline">CLASS</a> (C).
</p>
<p>
NASA has also made a very useful online tool that you can use to compute the CMB and matter power-spectra using CAMB directy in your browser (just set the parameters on a website and press play), see <a href="https://lambda.gsfc.nasa.gov/toolbox/tb_camb_form.cfm" style="display: inline">CAMB Web Interface</a>.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="fftw">Fast Fourier transforms (FFTW)</h2>
</header>
<hr/>

<p>
Milestones I&ndash;IV need no Fourier transforms on a grid, but the optional <a href="milestone5.php" style="display: inline">Milestone V</a> does: the particle-mesh N-body code solves the Poisson equation in Fourier space, the initial conditions are a gaussian random field generated in Fourier space (see <a href="#gaussrng" style="display: inline">below</a>), and the power spectrum of the simulation is measured from the Fourier transform of the density field. A direct discrete Fourier transform of $N^3$ points costs $\mathcal{O}(N^6)$ operations, while the fast Fourier transform (FFT) does it in $\mathcal{O}(N^3\log N)$. For a $512^3$ grid that is the difference between years and about a second.
</p>

<p>
The standard library for this is <a href="https://www.fftw.org/" style="display: inline">FFTW</a> ("the Fastest Fourier Transform in the West"), a free C library that works directly from C++. It is <b>only needed for Milestone V</b>: the template for Milestones I&ndash;IV builds without it, and only <code>make milestone5</code> links to it. If you just want to experiment, <code>numpy.fft</code> in Python uses the same conventions and is fine for small grids.
</p>

<h3>Installing FFTW</h3>
<p>
We use the single-precision (<code>float</code>) version with threads, which halves the memory use compared to <code>double</code> and is accurate enough for an N-body code.
<ul>
  <li><b>macOS (Homebrew):</b> <code>brew install fftw</code>. This installs the double, float and threaded versions. On Apple Silicon the library ends up in <code>/opt/homebrew/lib</code>, so add <code>-I/opt/homebrew/include -L/opt/homebrew/lib</code> to the compile line.</li>
  <li><b>Ubuntu / Debian / WSL on Windows:</b> <code>sudo apt install libfftw3-dev</code>.</li>
  <li><b>From source</b> (e.g. on a cluster without root access): download the tarball from fftw.org, then run <code>./configure --enable-float --enable-threads --enable-openmp --prefix=$HOME/local</code>, then <code>make</code> and <code>make install</code>, and add <code>-I$HOME/local/include -L$HOME/local/lib</code> when compiling.</li>
</ul>
Link with <code>-lfftw3f_threads -lfftw3f -lm</code> (in that order) and compile with <code>-fopenmp</code>. To test the installation, compile and run the small example below.
</p>

<h3>Conventions</h3>
<p>
FFTW computes the unnormalized transforms
$$\delta_{\bf k} = \sum_{\bf j}\delta_{\bf j}\,e^{-2\pi i\,{\bf k}\cdot{\bf j}/N}, \qquad \delta_{\bf j} = \frac{1}{N^3}\sum_{\bf k}\delta_{\bf k}\,e^{+2\pi i\,{\bf k}\cdot{\bf j}/N},$$
but the backward transform does <b>not</b> include the factor $1/N^3$: you have to divide by $N^3$ yourself after a forward-then-backward round trip. In a box of size $L$ the integer index $k_i$ along each axis corresponds to the wavenumber $2\pi k_i/L$, with $k_i = 0, 1, \ldots, N/2$ followed by the negative frequencies $-N/2+1, \ldots, -1$. The fundamental mode is $k_f = 2\pi/L$ and the Nyquist frequency is $k_{\rm Ny} = \pi N/L$. Relating the discrete transform to the continuous one, $\delta({\bf k}) \approx (L/N)^3\,\delta_{\bf k}$, and the power spectrum estimate is
$$\hat{P}(k) = \frac{L^3}{N^6}\left<|\delta_{\bf k}|^2\right>_{|{\bf k}| \approx k}.$$
</p>

<p>
Since the density field is real, $\delta_{-{\bf k}} = \delta_{\bf k}^*$, and only half of the modes need to be stored. The real-to-complex transform (<code>r2c</code>) returns an array of $N\times N\times(N/2+1)$ complex numbers, with the last index running over $k_z = 0,\ldots,N/2$ only. For an <i>in-place</i> transform the real array must be padded to $N\times N\times 2(N/2+1)$ floats, so element $(i,j,k)$ of the real grid is at index $(iN + j)\cdot 2(N/2+1) + k$. When summing $|\delta_{\bf k}|^2$ over modes, count the planes $k_z = 1,\ldots,N/2-1$ twice, since their mirror images $-k_z$ are not stored.
</p>

<h3>Basic usage</h3>
<p>
An FFTW transform is set up once as a <i>plan</i> and can then be executed many times, for example once per time step:
<div class="text-center">
  <div style="width:600px;display: inline-block;text-align: left">
    <pre class="prettyprint">
#include &lt;fftw3.h&gt;
int N = 512;
fftwf_init_threads();
fftwf_plan_with_nthreads(4);               // use 4 threads
// Padded real grid, also used for the complex output (in-place)
float *grid = fftwf_alloc_real(size_t(N)*N*2*(N/2+1));
fftwf_complex *cgrid = (fftwf_complex*) grid;
fftwf_plan fwd = fftwf_plan_dft_r2c_3d(N, N, N, grid, cgrid, FFTW_ESTIMATE);
fftwf_plan bwd = fftwf_plan_dft_c2r_3d(N, N, N, cgrid, grid, FFTW_ESTIMATE);

// ... fill grid[(i*N + j)*2*(N/2+1) + k] with the density contrast ...
fftwf_execute(fwd);   // now cgrid[(i*N + j)*(N/2+1) + k] holds delta_k
// ... multiply by e.g. -1/k^2 (Poisson) or -i k_x/k^2 (force) ...
fftwf_execute(bwd);   // back to real space; divide every element by N^3

fftwf_destroy_plan(fwd); fftwf_destroy_plan(bwd); fftwf_free(grid);</pre>
  </div>
</div>
Make the plans <i>before</i> filling the grid. <code>FFTW_ESTIMATE</code> leaves the data alone, while <code>FFTW_MEASURE</code> finds a faster algorithm but overwrites the array while it tests. Prefix <code>fftwf_</code> is the float version and <code>fftw_</code> the double version.
</p>

<h3>How it is used in Milestone V</h3>
<p>
<ul>
  <li><b>Initial conditions.</b> Fill a grid with gaussian white noise, transform it, multiply each mode by $\sqrt{N^3P(k)/L^3}$, and obtain the displacement field $\Psi_{\bf k} = i{\bf k}\,\delta_{\bf k}/k^2$ with three backward transforms (one per component).</li>
  <li><b>Gravity.</b> Each time step assigns the particles to the grid (CIC), does one forward transform, multiplies by $-\tfrac{3}{2}\Omega_m/(a k^2)$ to get the potential, and does three backward transforms of $-ik_i\phi_{\bf k}$ for the force components. See <a href="theory_nonlinear.php#poisson" style="display: inline">Algorithms for solving the Poisson equation</a>.</li>
  <li><b>Power spectrum.</b> Transform the CIC density field, divide by the squared CIC window function, average $|\delta_{\bf k}|^2$ in shells of $|{\bf k}|$ and subtract the shot noise $L^3/N_{\rm part}$. See <a href="theory_nonlinear.php#powerest" style="display: inline">Algorithms for power-spectrum estimation</a>.</li>
</ul>
Memory is usually the limiting factor: one padded $512^3$ float grid takes about 0.5 GB, and the Milestone V code needs two of them plus the particles, about 1.5&ndash;2 GB in total.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="gaussrng">Generating a gaussian random field</h2>
</header>
<hr/>

<p>
A gaussian random field has the nice property that it's (statistically) fully described by the two-point correlation function (all higher moments are functions of the second moment). It's convenient to study this in Fourier space since there each mode will be independent of each other and here the field is fully specified by the power-spectrum (the fourier transform of the two-point correlation function). In Fourier space we have
$$\left<\delta({\bf k}_1) \delta^*({\bf k}_2)\right> = (2\pi)^3P(k)\delta({\bf k}_1 - {\bf k}_2)$$
where brackets denote an ensemble mean (the mean over many "realisations" of our universe. By the ergodic theorem this is equal to the volume average in the limit where we have a large number of modes.). In a simulation where we discretize the density field on a grid (which leads to a discrete set of wavevectors) we simply have $\left<|\delta({\bf k})|^2\right> = P(k)$ where the mean is over all wavevectors we have that have satisfy $|{\bf k}|  = k$. We can write $\delta({\bf k}) = \delta_{\rm Re} + i \delta_{\rm Im} = |\delta({\bf k})| e^{2\pi i \theta}$. The real and imaginary part will be gaussian random numbers with mean $0$ and variance $P(k)$. Alternatively the norm can be shown to be Raylight distributed and the phase will be a uniform random number in $[0,1]$. One way to generate the norm is to generate a uniform number (here we are using the result that if $X$ is a random variable with CDF $F(X)$ then $X = F^{-1}(U)$ where $U$ is a uniform random number in $[0,1]$. For a Raylight distribution we have $f(x) \propto xe^{-x^2}$ so $F(x) = 1 - e^{-x^2}$ and $F^{-1}(x) = \sqrt{-\log(1-x)}$ and if $x$ is uniform in $[0,1]$ then so is $1-x$.) $A$ in $(0,1)$ and then put $|\delta({\bf k})| = \sqrt{-P(k)\log(A)}$. Thus we can generate the field numerically by the following recipe
<ul>
  <li>Set up a uniform grid with $N$ points in each dimension.</li>
  <li>In Fourier space this will represent $\delta({\bf k}_j)$ for wavenumbers (for each component) from $-2\pi j /N$ to $2\pi j /N$ where $j=0,1,2,\ldots,N/2$.</li>
  <li>Loop through the grid and for each point generate two uniform (in $[0,1)$) random numbers $A_j$ and $\theta_j$ and set $\delta({\bf k}_j) = \sqrt{-P(k)A_j}e^{2\pi i \theta_j}$. But be careful with symmetries: since $\delta(x)$ is real so from the definition of a Fourier transform we have $\delta({\bf k}) = \delta^*(-{\bf k})$ so we must ensure that this property is satisfied.</li>
</ul>
</p>

<p>
You can find this implemented in my <a href="https://fml.wintherscoming.no/randomfield.php" style="display: inline">Cosmology C++ library</a> (<a href="https://github.com/HAWinther/FML/" style="display: inline">GitHub</a>).
</p>

<p>
See <a href="pdfs/komatsu.pdf" style="display: inline">Lectures on non-gaussianity</a> by Eiichiro Komatsu and <a href="pdfs/gaussianlecture.pdf" style="display: inline">Lectures on gaussian random fields</a> by M. Dijkstra for some more detailed discussion on the theory of gaussian random fields.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="cmbmap">Generating a CMB map</h2>
</header>
<hr/>

<p>
From the theoretical $C_\ell$ power-spectrum we can generate a CMB map. Generating a map is a fairly straight forward thing to do, but the hard part of this is to pixelate the sphere and project that down to a 2D map that we can plot. Luckily there is a great library for this namely the <a href="https://healpix.sourceforge.io/downloads.php" style="display: inline">HEALPIX library</a> (for this you also need the <a href="https://heasarc.gsfc.nasa.gov/fitsio/" style="display: inline">CFITSIO library</a>). There is also a Python wrapper for this library called <a href="https://healpy.readthedocs.io/en/latest/" style="display: inline">Healpy</a>. You can supply that library with the $C_\ell$'s or a realization of the $a_{\ell m}$'s (which you can generate from the $C_\ell$'s) and have it provide you the map. 
</p>

<p>
Healpix has routines for generating maps directly from a power-spectrum or from $a_{\ell m}$'s. If you want to generate your own realization of $T(\hat{n})$ then note that the $a_{\ell m} = x + iy$ with $x,y$ being random numbers drawn from a gaussian distribution with variance $C_\ell/\sqrt{2}$. A simple way to generate a realization is to draw (for each value of $\ell,m$) two random numbers $A,\theta$ from a uniform distribution on $[0,1)$ and set
$$a_{\ell m} = \sqrt{-\log(A)C_\ell}e^{2\pi i \theta}$$
Note that $T = T^*$ is real so
$$a_{\ell, -m} = (-1)^m a_{\ell m}^*$$
and we only need to generate them for $m\ge 0$. The other way around: if you want to estimate the angular power-spectrum from a set of $a_{\ell m}$'s by computing
$$\hat{C}_\ell = \frac{1}{2\ell + 1}\sum_{m=-\ell}^\ell |a_{\ell m}|^2$$
This should give you back the input power-spectrum for large $\ell$ (and will suffer from cosmic variance for small $\ell$).
</p>

<p>
If you want to plot the CMB map (high resolution) as measured by Planck then you can download a FITS file with the <a href="https://irsa.ipac.caltech.edu/data/Planck/release_1/all-sky-maps/maps/COM_CompMap_CMB-smica_2048_R1.20.fits" style="display: inline">data (2 GB)</a>, the Planck color palette <a href="https://github.com/zonca/paperplots/raw/master/data/Planck_Parchment_RGB.txt" style="display: inline">here</a> and then run the Python script that can be found <a href="https://gist.github.com/zonca/6515744" style="display: inline">here</a>. This will give you a 170MB image.
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="cosmocodes">List of various cosmology codes</h2>
</header>
<hr/>
<p>
A list of some useful cosmology codes for doing various things:
</p>

<p>
N-body and hydro initial conditions:
<ul>
<li><a href="https://www-n.oca.eu/ohahn/MUSIC/" style="display: inline">MUSIC</a> by Oliver Hahn. Initial condition up to third order in Lagrangian perturbation theory. Multiscale initial conditions. With baryons etc etc etc. Written in C++.</li>
<li><a href="https://cosmo.nyu.edu/roman/2LPT/" style="display: inline">2LPTic</a> by Roman Scoccimarro. Second order in LPT.</li>
</ul>
</p>
<p>
High resolution N-body simulations:
<ul>
<li><a href="https://www.ics.uzh.ch/~teyssier/ramses/RAMSES.html" style="display: inline">RAMSES</a> by Romain Teyssier. Highly parallel adaptive mesh refinement N-body / hydro code with radiation transfer and many other features. Written in Fortran 90.</li>
<li><a href="https://wwwmpa.mpa-garching.mpg.de/gadget/" style="display: inline">GADGET</a> by Volker Springel. Highly parallel tree / particle mesh N-body code with smoothed particle hydrodynamics and many other features. Written in C.</li>
</ul>
</p>

<p>
Fixed resolution N-body simulations:
<ul>
<li><a href="https://cullanhowlett.github.io/l-picola/" style="display: inline">PICOLA</a> by Cullan Howlett. Fast approximative N-body in LCDM. Written in C.</li>
<li><a href="https://github.com/HAWinther/MG-PICOLA-PUBLIC" style="display: inline">MG-PICOLA</a>. Fast approximative N-body extended to modified gravity etc. theories and adds some useful functionality like power-spectra (real and multipoles) and halos on the fly to the L-PICOLA code. Written in C.</li>
<li><a href="https://github.com/gevolution-code" style="display: inline">GEVOLUTION</a> by Julian Adamek. Includes all metric perturbations up to second order + neutrinos. Written in C++.</li>
<li><a href="https://github.com/jmd-dk/concept/" style="display: inline">CONCEPT</a> by Jeppe Dakin and Thomas Tram. N-body with massive neutrinos. Written in (C)Python.</li>
</ul>
</p>

<p>
Halo finders:
<ul>
<li><a href="https://bitbucket.org/gfcstanford/rockstar/src/main/" style="display: inline">Rockstar</a> by Peter Behroozi. Phase space halofinder. Has become the one everybody uses in cosmology. Written in C.</li>
<li><a href="http://popia.ft.uam.es/AHF/Download.html" style="display: inline">AHF</a> by Alexander Knebe. Grid based halo finder. Good documentation and has a user group for questions. Written in C.</li>
<li><a href="https://github.com/damonge/MatchMaker" style="display: inline">MatchMaker</a> by David Alonso. Friends of Friends halo finder. Written in C.</li>
</ul>
</p>

<p>
Void finders:
<ul>
<li><a href="http://skysrv.pha.jhu.edu/~neyrinck/voboz/" style="display: inline">ZOBOV</a> by Mark Neyrinck. Tessellation based void finder (using qhull). Written in C.</li>
<li><a href="https://github.com/seshnadathur/Revolver" style="display: inline">REVOLVER</a> by Sesh Nadathur. Tessellation based void finder. Includes RSD reconstruction. Based on ZOBOV. Written in Python.</li>
<li><a href="https://bitbucket.org/cosmicvoids/vide_public/src/master/" style="display: inline">VIDE</a> by Guilhem Lavaux and P.M. Sutter. Tessellation based void finder. Based on ZOBOV. Written in Python.</li>
</ul>
</p>

<p>
Einstein-Boltzmann solvers:
<ul>
<li><a href="https://github.com/cmbant/CAMB" style="display: inline">CAMB</a> by Anthony Lewis and Anthony Challinor. Good and fast. Many extensions available. Connects to CosmoMC by the same author for doing parameter inference. Written in Fortran 90, but includes Python interface.</li>
<li><a href="https://github.com/lesgourg/class_public" style="display: inline">CLASS</a> by Julien Lesgourgues. Written in C. The fastest solver to date. Tons of functionality and extensions. Well thoughtout design and structure of the code.</li>
<li><a href="http://miguelzuma.github.io/hi_class_public/" style="display: inline">Hi-CLASS</a> by Miguel Zumalacarregui and Emilio Bellini. Extension of the CLASS code to a huge class of cosmological models (dark energy and modified gravity). Built on CLASS. Written in C.</li>
<li><a href="http://eftcamb.org/" style="display: inline">EFTCAMB</a> by B. Hu, M. Raveri, N. Frusciante and A. Silvestri. Extension of the public Einstein-Boltzmann solver CAMB, which implements the Effective Field Theory approach to cosmic acceleration. Similar to Hi-CLASS, but for CAMB. Written in Fortran.</li>
</ul>
</p>

<p>
Recombination:
</p>
<ul>
<li><a href="https://www.cfa.harvard.edu/~sasselov/rec/" style="display: inline">RECFAST</a> by Seager, Scott, Sasselov. Written in C, but Fortran and <a href="http://www.jb.man.ac.uk/~jchluba/Science/CosmoRec/Recfast++.html" style="display: inline">C++</a> versions available.</li>
<li><a href="https://pages.jh.edu/~yalihai1/hyrec/hyrec.html" style="display: inline">HYREC</a> by Yacine Ali-Haïmoud and Chris Hirat. A code for primordial hydrogen and helium recombination including radiative transfer. Written in C. </li>
<li><a href="http://www.jb.man.ac.uk/~jchluba/Science/CosmoRec/CosmoRec.html" style="display: inline">COSMOREC</a> by Jens Chluba.</li>
</ul>
</p>

<p>
MCMC and likelihood inference:
</p>

<p>
<ul>
<li><a href="https://github.com/cmbant/CosmoMC" style="display: inline">CosmoMC</a> by Anthony Lewis. Parallelized MCMC sampler (general and cosmology). For cosmology it includes likelihoods for CMB, galaxy surveys, supernovae etc. etc. Very easy to get started with (but a bit harder to modify). Written in Fortran 2008.</li>
<li><a href="http://baudren.github.io/montepython.html" style="display: inline">Monte Python</a> by Benjamin Audren. The CosmoMC of CLASS. Written in Python.</li>
<li><a href="https://github.com/seshnadathur/victor" style="display: inline">Victor</a> by Seshadri Nadathur. Modelling and likelihood analysis of void-galaxy cross-correlation data. Written in Python.</li>
<li><a href="https://github.com/dfm/emcee" style="display: inline">emcee</a> by Dan Foreman-Mackey. Ensemble sampling toolkit for affine-invariant MCMC. Written in Python.</li>
<li><a href="https://cobaya.readthedocs.io" style="display: inline">Cobaya</a> by Jesus Torrado and Antony Lewis. The modern successor of CosmoMC: MCMC and nested sampling with interfaces to CAMB, CLASS and most current cosmological likelihoods (Planck, ACT, DESI, Pantheon+, ...). Written in Python.</li>
<li><a href="https://getdist.readthedocs.io" style="display: inline">GetDist</a> by Antony Lewis. Analysis and plotting of MCMC chains (marginalised constraints, contours, triangle plots). Written in Python.</li>
</ul>
</p>

<p>
Other things:
<ul>
<li><a href="https://github.com/damonge/CUTE" style="display: inline">CUTE</a> by David Alonso. Compute correlation functions from galaxy catalogs and simulation boxes. Written in C.</li>
<li><a href="https://github.com/slosar/FFTLog" style="display: inline">FFTLog</a> by A. Slosar. C and C++ implementations of the FFTLog algorithm.</li>
<li><a style="display: inline" href="https://fml.wintherscoming.no/" style="display: inline">FML</a> by me. A C++ library for working with particles and grids and solving PDEs in parallel with up to thousands of tasks. The library uses MPI, OpenMP (or both) for the parallelization, though everything also works without a MPI compiler. We take care of most of the communication between tasks under the cover so the user doesn't have to deal too much with that. It is made mainly for analyzing the large scale structure of the Universe, but it is written in general so it can be useful outside of cosmology. It is not meant to be a replacement for common cosmology codes that does similar things (like initial condition generation, simple N-body simuations, halo and void finders, reconstruction etc.) although these things are very easy to do with the library. The goal of the library is rather provide users with the basic tools needed to working in parallel so that one don't have to start by making the tools before doing the science. The philosophy of the library is to implement general algorithms without making (too many) assumptions about how they are to be used and let the user take all these decitions thus making it easier to do new things without having to modify the whole code. The classes we provide are therefore templated on dimension (well knowing that nobody is going to use it for anything else that $N=2$ or $N=3$) and the types and the algorithms are templated on classes that determine how to process and compile up the data it computes. To be able to do Fourier transforms we settle for a simple slab-based domain decomposition for the parallelization. The library contains algorithms for assigning particles to grids, linking particles together in groups, general watershed, tesselations, fourier transforms, computing correlation function in real and fourier space (powerspectrum, bispectrum, trispectrum, ...), creating particle distributions, Lagrangian perturbation theory, a general multigrid solver for solving non-linear PDEs and many more things. We also provide wrappers of methods in libraries like GSL, CGAL and LUA to more easily being able to perform various tasks.</li>
</ul>
</p>

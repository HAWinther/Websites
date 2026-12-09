<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#cmbpow">1. CMB angular power-spectrum</a><br>
<a href="#spharm" class="toc-sub">1.1 Spherical harmonics</a><br>
<a href="#cells" class="toc-sub">1.2 From perturbations to the angular power-spectrum</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="cmbpow">CMB angular power-spectrum</h1>
</header>
<hr/>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="spharm">Spherical harmonics</h2>
</header>
<hr/>

<p>
<a href="https://en.wikipedia.org/wiki/Spherical_harmonics" style="display: inline">Spherical harmonics</a> $Y_{\ell m}$ (the indices here are just indices - it's not a tensor and it does not matter if they are up or down) are orthogonal basis functions for functions defined on a sphere. They are eigenfunctions of the square of the angular momentum operator $\hat{L} = {\bf x}\times \nabla$ (i.e. $\hat{L}^2 Y_{\ell m} = \ell(\ell+1)Y_{\ell m}$) and pop up when trying to solve Laplace equation in spherical coordinates using separation of variables. These properties makes them the natural choice when we are going to expand the CMB temperature field. Let's review some properties (this depends on the particular convention one uses - there are different ways to define $Y$'s that lead to slightly different formulas):
</p>

<p>
An explicit expression for $Y_{\ell m}$ (which we will not need very much):
$$Y_{\ell m}(\theta,\phi) = (-1)^m\sqrt{\frac{(2\ell+1)(\ell-m)!}{4\pi(\ell+m)!}}P_{\ell m}(\cos(\theta))e^{im\varphi}$$
The orthogonality conditions:
$$\int d\Omega_{\hat{p}} Y_{\ell m} Y^*_{\ell' m'} = \delta_{\ell\ell'}\delta_{mm'}$$
The expansion of Legendre polynomials in spherical harmonics:
$$\mathcal{P}_\ell(\hat{a}\cdot \hat{b}) = \frac{4\pi}{2\ell+1}\sum_{m=-\ell}^\ell Y_{\ell m}(\hat{a}) Y^*_{\ell m}(\hat{b})$$
where $P_{\ell m}$ are <a href="https://en.wikipedia.org/wiki/Associated_Legendre_polynomials" style="display: inline">associated Legendre polynomials</a>. When $m=0$ we have $P_{\ell m} = \mathcal{P}_{\ell}$ the usual Legendre polynomials (the ones we used when expanding the temperature perturbations in the Boltzmann equation in multipoles).
</p>

<p>
Another useful relation that we will need (which follows from the above is)
$$\int d\Omega_{\hat{p}} \mathcal{P}_\ell(\hat{k}\cdot\hat{p}) Y_{\ell'm}^*(\hat{p}) = \delta_{\ell\ell'} \frac{4\pi}{2\ell+1} Y_{\ell m}^*(\hat{k}) $$
A word on notation: we will sometimes write $Y_{\ell m}(\theta,\phi)$ and sometimes $Y_{\ell m}(\hat{n})$ where $\hat{n}$ is some direction (unit vector). These are equivalent and with the latter we simply mean the first where the angles $(\theta,\phi)$ are those associated with $\hat{n}$ (i.e. the angles we get when $\hat{n}$ is written in spherical coordinates).
</p>

<hr/>
<header class="entry-header text-center">
  <h2 class="entry-title" id="cells">From perturbations to the angular power-spectrum</h2>
</header>
<hr/>

<p>
For the CMB we measure the temperature perturbations $\Theta = \frac{\delta T}{T}$ as function of direction on the sky (which is the same as saying we have it as a function on the unit sphere). We can expand this in spherical harmonics as
$$\Theta(\vec{x},\hat{p},t) = \sum_{\ell=1}^\infty\sum_{m=-\ell}^{\ell} a_{\ell m}(\vec{x},t) Y_{\ell m}(\hat{p})$$
which means that
$$a_{\ell m}(\vec{x},t) = \int d\Omega_{\hat{p}} Y_{\ell m}^*(\hat{p})\Theta(\vec{x},\hat{p},t)$$
Expressing $\Theta$ in terms of its Fourier components this becomes
$$a_{\ell m}(\vec{x},t) = \int\frac{d^3k}{(2\pi)^3}e^{i\vec{k}\cdot\vec{x}}\int d\Omega_{\hat{p}} Y_{\ell m}^*(\hat{p})\Theta(\vec{k},\hat{p},t)$$
Inflation predicts that the $a_{\ell m}$'s is a (near) gaussian random field with mean $0$ and variance $C_\ell$, i.e.
$$\left&lt;a_{\ell m}a^*_{\ell' m'}\right&gt;= \delta_{\ell\ell'}\delta_{mm'}C_\ell$$
where the brackets denotes an ensemble average (average over many different realizations of our Universes). And since it's gaussian all the statistical information about $\Theta$ is contained in $C_\ell$ (in practice there will be some deviations from pure gaussianity depending on the model of inflation so higher order moments does potentially contain interesting information). For a fixed $\ell$, each $a_{\ell m}$ have the same variance and for each value of $\ell$ there are $2\ell+1$ possible values of $m$. This means that for the large $\ell$'s we have enough statistical power to accurately estimate $C_\ell$, while for very low $\ell$ we will run into cosmic variance: we have very few $m$'s to estimate $C_\ell$ from so there is a variance - that is due to us only having one single Universe to measure this in - that is given by $\frac{\text{Var}(C_\ell)}{C_\ell^2} = \frac{2}{2\ell+1}$ (we have $C_\ell = \frac{1}{2\ell +1}\sum_m |a_{\ell m}|^2$ which follows a <a href="https://en.wikipedia.org/wiki/Chi-squared_distribution" style="display: inline">$\chi^2$ distribution</a>). 
</p>

<p>
To derive an expression for $C_\ell$ we expand $\Theta$ in multipoles
$$a_{\ell m}(\vec{x},t) = \sum_\ell (2\ell + 1)(-i)^\ell\int\frac{d^3k}{(2\pi)^3}e^{i\vec{k}\cdot\vec{x}}\int d\Omega_{\hat{p}} Y_{\ell m}^*(\hat{p})\mathcal{P}_\ell(\mu)\Theta_\ell(\vec{k},t)$$
where $\mu = \hat{p} \cdot \hat{k}$ which gives us
$$a_{\ell m}a_{\ell' m'}^* = \sum_{\ell_1,\ell_2} (2\ell_1 + 1)(2\ell_2+1)(-i)^{\ell_1-\ell_2}\int\frac{d^3kd^3k'}{(2\pi)^6}e^{i(\vec{k} - \vec{k}')\cdot\vec{x}}\int d\Omega_{\hat{p}} d\Omega_{\hat{p}'} Y_{\ell m}^*(\hat{p}) Y_{\ell'm'}(\hat{p}')\mathcal{P}_{\ell_1}(\mu)\mathcal{P}_{\ell_2}(\mu')\Theta_{\ell_1}(\vec{k},t) \Theta_{\ell_2}^*(\vec{k}',t)$$

</p>

<p>
Now remember that when we solve this numerically we put $\Theta_\ell(\vec{k},t) = \Theta^{\rm our}_\ell(k,t) \mathcal{R}_{\rm ini}(\vec{k})$ where the initial value of the curvature perturbation $\mathcal{R}_{\rm ini}\propto \Psi$ was set to unity, i.e. we factored out the common initial condition from inflation before solving (which is perfectly fine since the equation system is linear). We must now put it back in. When we take the ensemble average of the above this will lead to a term $\left&lt;\mathcal{R}_{\rm ini}(\vec{k})\mathcal{R}^*_{\rm ini}(\vec{k}')\right&gt; = (2\pi)^3\delta(\vec{k} - \vec{k}')P(k)$ with $P(k) = \frac{2\pi^2}{k^3}\mathcal{P}_\mathcal{R}(k)$ being the primordial power-spectrum (with $\mathcal{P}_\mathcal{R}(k) = A_s(k/k_{\rm pivot})^{n_s-1}$) and the delta-function will enforce $\vec{k} = \vec{k}'$ taking care of one of the integrals.
$$\left&lt;a_{\ell m}a_{\ell' m'}^*\right&gt; = \sum_{\ell_1,\ell_2} (2\ell_1 + 1)(2\ell_2+1)(-i)^{\ell_1-\ell_2}\int\frac{d^3k}{(2\pi)^3}\int d\Omega_{\hat{p}} d\Omega_{\hat{p}'} Y_{\ell m}^*(\hat{p}) Y_{\ell'm'}(\hat{p}')\mathcal{P}_{\ell_1}(\mu)\mathcal{P}_{\ell_2}(\mu')\Theta^{\rm our}_{\ell_1}(k,t)\Theta^{\rm our}_{\ell_2}(k,t) \frac{2\pi^2\mathcal{P}_\mathcal{R}(k)}{k^3}$$
</p>

<p>
For the next step we need $\int d\Omega_{\hat{p}} \mathcal{P}_\ell(\mu) Y_{\ell'm}^*(\hat{p}) = \delta_{\ell\ell'} \frac{4\pi}{2\ell+1} Y^*_{\ell m}(\hat{k})$ which takes care of two of the integrals (and the two Kroneker delta kills both of the sums) leaving us with
$$\left&lt;a_{\ell m}a_{\ell' m'}^*\right&gt; = \delta_{\ell\ell'}(4\pi)^2\int\frac{d^3k}{(2\pi)^3}Y_{\ell m}(\hat{k})Y_{\ell m'}^*(\hat{k})|\Theta^{\rm our}_\ell(k,t)|^2 \frac{2\pi^2\mathcal{P}_\mathcal{R}(k)}{k^3}$$
</p>

<p>
Finally splitting the $k$-integral into an integral over angles ($\Omega_{\hat{k}}$ now means over the angles of $k$) using that $\int d\Omega_{\hat{k}} Y_{\ell m}(\hat{k})Y_{\ell m'}^*(\hat{k}) = \delta_{mm'}$ we get
$$\left&lt;a_{\ell m}a_{\ell' m'}^*\right&gt; = \delta_{\ell\ell'}\delta_{mm'}4\pi\int\frac{dk}{k}\mathcal{P}_\mathcal{R}(k)|\Theta^{\rm our}_\ell(k,t)|^2$$
so
$$C_\ell = 4\pi \int \mathcal{P}_\mathcal{R}(k)|\Theta^{\rm our}_\ell(k)|^2\frac{dk}{k}$$
where the time is taken to be today (when is when we observe the CMB, so $\Theta^{\rm our}_\ell(k) = \Theta^{\rm our}_\ell(k,t=t_{\rm today})$). The difference wrt what is in Dodelson is that he expresses this in terms of $P(k)$ which gives us the equivalent formulation
$$C_\ell = \frac{2}{\pi}\int k^2 P(k)|\Theta^{\rm our}_\ell(k)|^2 dk$$
</p>


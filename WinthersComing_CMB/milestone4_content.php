<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#Overview">1. Overview: Milestone IV</a><br>
<a href="#Theory">2. Theoretical background</a><br>
<a href="#Implementation">3. What you have to do</a><br>
<a href="#Lensing" class="toc-sub">3.1 Comparing with Planck: lensing</a><br>
<a href="#Fisher" class="toc-sub">3.2 How C<sub>l</sub> depends on the parameters: derivatives and the Fisher matrix</a><br>
<a href="#Fit" class="toc-sub">3.3 Fitting your code to Planck</a><br>
<a href="#Sigma8" class="toc-sub">3.4 P(k) and sigma<sub>8</sub></a><br>
<a href="#Variants" class="toc-sub">3.5 Your variant</a><br>
<a href="#Questions" class="toc-sub">3.6 Interpretation questions</a><br>
<a href="#Testing">4. Testing your code</a><br>
<a href="#Appendix">5. Appendix</a><br>
<a href="#More" class="toc-sub">5.1 More things one can compute...</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Overview">Overview: Milestone IV</h1>
</header>
<hr/>

<p>
Finally. After spending a lot of time on understanding the evolution
of the background properties of the universe, its ionization history,
and the growth of structure in the universe, we are now ready to
pull it all together, and compute the key statistical observables in cosmology: the CMB and matter power spectrum!
</p>

<p align="center">
<img src="images/comparison_planck.png" width="50%"><br>
<img src="images/powerspectrumplot_cell_EE.png" width="33%">
<img src="images/powerspectrumplot_cell_TE.png" width="33%"><br>
<ul></ul>
Figure 1: Comparison of the theory results for the CMB power-spectrum ($\ell(\ell+1)C_\ell / 2\pi$) that you are going to compute with actual observations from Planck 2018. This shows how good a match it's <i>possible</i> to get for our fiducial cosmology (if everything is correct and the numerical accuracy is under full control). For PhD students it's possible to get an almost perfect match, while for the master students there will be some discrepancies due to not including helium, neutrinos, polarization and reionization. Do not try to hide these differences: understanding where each of them comes from is part of the milestone. Note also that the Planck data are <i>lensed</i>, while our code computes the unlensed spectrum (see <a href="#Lensing" style="display: inline">below</a> for how to correct for this). Below we show the corresponding results for polarization that PhD students are going to compute.
</p>
<p align="center">
<img src="images/powerspectrumplot_pofk_z0.0.png" width="50%"><br>
<ul></ul>
Figure 2: Comparison of the theory result for the linear matter power-spectrum with <a href="data/reid_DR7.txt" style="display: inline">data</a> (see <a href="https://github.com/marius311/mpk_compilation" style="display: inline">this</a>) from galaxy surveys (SDSS DR7 LRG) and the power-spectrum <a href="https://arxiv.org/pdf/1105.4887.pdf" style="display: inline">inferred from</a> WMAP / ACT <a href="data/wmap_act.txt" style="display: inline">data</a>. For details on how the CMB data is mapped into $k$-space see <a href="https://arxiv.org/abs/astro-ph/0207047" style="display: inline">Tegmark and Zaldarriaga 2002</a>.
</p>

<p style="border: 5px solid #FF0000;">
The deliverables are the following. There are 55 points available for the actual deliverables and 45 points for how this is presented/discussed in the report. In this last milestone your code becomes a scientific instrument: besides computing the spectra, you will use it to find out how they depend on the parameters, measure the cosmological parameters from Planck data, and give your variant its final verdict.
<ul style="border: 5px solid #FF0000;">
  <li>The source code used for the evaluation. This should be possible for us to easily compile and run. A common way students have chosen to do this in previous years is to make a GitHub account, upload your code there and just provide the link. This is no requirement, you can just as easily include this together with your report in Devilry.</li>
  <li>A copy of your paper. This should have a section about this milestone which should contain: introduction (what we do and why this is relevant for the project), a short theory section with all relevant equations, tests showing the code gives expected results, the actual plots/results asked for and any other things you deem relevant and finally a proper description and discussion of the results tying it together with the physics.</li>
  <li>Implement all the required functions in the template to solve for the multipoles and the power-spectra, for $2\leq\ell\leq 2000$. Store the transfer functions $\Theta_\ell(k)$ so that you can recompute $C_\ell$ for a new $A_s$ and $n_s$ without solving anything again.</li>
  <li><b>Transfer functions (10p).</b> Plot the transfer function $\Theta_\ell(k)$ for a few different values of $\ell$ (hint: use an "appropriate" $x$-axis, e.g. $k\eta_0$) and the integrand of the $C_\ell$ integral, $|\Theta_\ell(k)|^2/k$, for the same $\ell$.</li>
  <li><b>Spectra (15p).</b> The CMB power-spectrum with the contribution from each term of the source function (Sachs-Wolfe, ISW, Doppler and the polarization term: set the other terms to zero and run as usual), compared with the Planck data (<a href="data/planck_cell_low.txt" style="display: inline">low $\ell$ TT data</a>, <a href="data/COM_PowerSpect_CMB-TT-binned_R3.01.txt" style="display: inline">high $\ell$ TT data</a>; see the header line for the file format; $D_\ell = \ell(\ell+1)C_\ell/(2\pi)$ in $\mu K^2$) after the lensing correction. The matter power-spectrum today with $k_{\rm eq}$ marked and the galaxy data overplotted, and $\sigma_8$. PhD students also plot EE and TE (<a href="data/COM_PowerSpect_CMB-EE-binned_R3.02.txt" style="display: inline">EE data</a>, <a href="data/COM_PowerSpect_CMB-TE-binned_R3.02.txt" style="display: inline">TE data</a>).</li>
  <li><b>Parameter study and Fisher forecast (12p).</b> The response of $C_\ell$ (and $P(k)$) to each parameter, the Fisher forecast for a Planck-like experiment, and the degeneracies (see <a href="#Fisher" style="display: inline">below</a>).</li>
  <li><b>Fit to Planck (10p).</b> Fit five parameters to the Planck TT data with the Gauss-Newton method, compare with the Planck results, and compare your $\sigma_8$ with the value you fitted from growth data in Milestone III (see <a href="#Fit" style="display: inline">Fitting your code to Planck</a>).</li>
  <li><b>Your variant (8p).</b> Show what your variant from Milestones I-III does to $C_\ell$ and $P(k)$, compute the change in $\chi^2$ against the Planck TT data, and say whether the data allow it.</li>
  <li>In the discussion, answer two of the <a href="#Questions" style="display: inline">interpretation questions</a>.</li>
</ul>
</p>
<p> 
A short introduction to the milestone can be found in <a href="pdfs/ast5220_milestone_4_2027.pdf" style="display: inline">this PDF</a> shown below.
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
We now are in the position to actually compute the CMB power
spectrum: we know how the ionization history of the universe, and we
know how structure have grown from the very earliest epochs. Now we
just have to pull it all together, in order to derive our preferred
observable, namely the CMB power spectrum.
</p>

<p>
In order to understand how to get to the CMB power spectrum from our
computed quantities, let us first recall the definition of the
spherical harmonics transform of the CMB temperature field,
$$T(\hat{n}) = \sum_{\ell m} a_{\ell m} Y_{\ell m}(\hat{n}),$$
where $\hat{n}$ is the direction on the sky, $a_{\ell m}$ are the
spherical harmonics coefficients, and $Y_{\ell m}$ are the spherical
harmonics themselves. 
</p>

<p align="center">
<img src="images/multipoles.png"><br>
<ul></ul>
Figure 3: The observed temperature map can be decomposed into multipoles.
</p>

<p>
The CMB power spectrum, on the other hand, is
simply defined as the expectation value of the square of the spherical
harmonics coefficients,
$$C_\ell \equiv \left\lt |a_{\ell m}|^2 \right\gt = \left\lt a_{\ell m}a_{\ell m}^* \right\gt.$$
Note that, in principle, this function should have two subscripts,
$C_{\ell m}$, but because we assume that the universe is isotropic, it
must have the same power spectrum towards both the $x$, $y$ and $z$
directions, and this implies full rotational invariance. As a result,
there is no $m$ dependence in the power spectrum, and we simply
average over $m$, and only call the spectrum $C_\ell$.
</p>

<p>
So, in order to get to the power spectrum, we need to know the
temperature field we observe around us today, $T(\hat{n}, x=0)$. But
fortunately, we already have this information (more or less), as we
have already computed the evolution of the temperature field in the
form of $\Theta_\ell(k,x)$. So all we have to do, is to read off the
values of these functions at $x=0$, Fourier transform the resulting
coefficients (to get $T(\vec{n})$ instead of $T(\vec{k})$), and read
off the correct values. 
</p>

<p>
But, you object, we only computed these functions up to $\ell = 6$,
and we are surely interested in smaller scales than that!. And you
are completely right: we want to know the power spectrum to at least
$\ell = 1200$. So what you have to do then, is to rerun the code, but this
time with $\ell_{\rm max}=1200$ instead of $6$, and proceed. The only problem with
that is that it will take a <i>very</i> long time to complete.
</p>

<p>
This is where the method of Zaldarriaga and Seljak comes to our
rescue, through what they call the <i>line-of-sight integration</i>
approach. What we really need to know, is $\Theta(k,\mu,x=0)$. But
instead of first expanding the full temperature field in multipoles
and then solve the coupled equations, one can start by formally 
integrating the original equation for $\dot{\Theta}$, and then expand
in multipoles at the end. For the details of this process, read
Section IVA in <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">Callin (2006)</a>, 
or Chapter 8 in Dodelson. The final expression is simply 
$$\Theta_\ell(k, x=0) = \int_{-\infty}^{0} \tilde{S}(k,x) j_\ell[k(\eta_0-\eta)] dx,$$
where the <i>source function</i> is defined as 
$$\tilde{S}(k,x) = \tilde{g}\left[ \Theta_0 + \Psi + \frac{1}{4}\Pi\right] + e^{-\tau} \left[\Psi^\prime-\Phi^\prime\right] -
\frac{1}{ck}\frac{d}{dx}(\mathcal{H}\tilde{g}v_b) + \frac{3}{4c^2k^2} \frac{d}{dx}
\left[\mathcal{H}\frac{d}{dx} (\mathcal{H}\tilde{g}\Pi)\right].$$
where you have computed all quantities in earlier milestones, and $\Pi
= \Theta_2 + \Theta_0^P + \Theta_2^P$. (If you skipped polarization in
the previous case, just set the two latter terms to zero.) For full
expressions for the last second derivative, see section IVA in <a href="https://arxiv.org/pdf/astro-ph/0606683.pdf" style="display: inline">Callin (2006)</a>.

The polarization source-function is given by
$$S_E(k,x) = \frac{3\tilde{g}\Pi}{4k^2(\eta_0-\eta)^2}$$
There should also be a prefactor $\sqrt{\frac{(\ell+2)!}{(\ell-2)!}}$ in the expression above, but since we keep $S_E$ as a function of just $k$ and $x$ the simplest way of including it is to multiply the $C^{EE}_\ell$ you get by the square of this factor (since that $C_\ell \sim \Theta_\ell^2$) in the very end.
</p>

<p>
So, the intuition behind this approach is that the CMB radiation we
observe in a given direction on the sky, is basically the integral of
the local CMB monopole (weighted by the visibility function) along the
line of sight from us to infinity. That's the first $\Theta_0$ term in
the source function. However, there are a number of corrections to
this effect. First, the $\Psi$ term encodes the fact that the photons
have to climb out of a gravitational potential, and therefore lose
energy on its way to us. $\Pi$ is a small quadrupolar (+ polarization) correction to the
original monopole contribution.
</p>

<p>
The next main term is essentially the so-called Integrated Sachs-Wolfe
contribution, which describes the fact that gravitational potentials
actually change while the photons are moving. The third term is
a Doppler term and the fourth term is a consequence of the angular dependence 
of Thomson scattering (photons are more likely to be scattered in certain directions than others).
</p>

<p>
So, this is a much more beautiful approach: Instead of evaluating what
every single photon moment is at our position today, we can compute
the monopole at all positions and times, and then do the integral
through space. Much faster, and also quite intuitive.
</p>

<p>
The $j_\ell(x)$'s in the above expression are the so-called
spherical Bessel functions, and take into account the projection of
the 3D field (characterized by $k$) onto a 2D sphere (characterized by
$\ell$).
</p>

<p>
  But we're not quite done yet, even if we now know how to compute
  $\Theta_\ell(k)$ - we still need to go to actual $C_\ell$'s. This
  corresponds to 1) take the square of $\Theta_\ell(k)$ (since $C_\ell$ is the
  square of the Fourier coefficients), 2) multiply with the
  primordial power spectrum $P_{\rm primordial}(k)$ coming from inflation (recall that we
  originally set $\Phi \sim 1$ for all modes; this is now corrected by
  rescaling everything by $P(k)$ instead, which is perfectly valid,
  since all our equations are linear), and 3) integrate over all three
  spatial directions, instead of just the $z$ direction (but since we
  assume isotropy, we can use the same derived functions for all three
  directions). The CMB power spectrum then reads
  $$C_\ell = \frac{2}{\pi}\int k^2P_{\rm primordial}(k) \Theta_\ell^2(k)dk.$$
  However, this can be massaged a bit further, by noting that most
  inflation models predict a nearly scale-invariant spectrum ($n_s = 1$ is the so-called Harrison-Zel'dovich spectrum), for
  which 
  $$\frac{k^3}{2\pi^2} P_{\rm primordial}(k) = A_s \left(\frac{k}{k_{\rm pivot}}\right)^{n_s-1},$$
  where $n_s$ is the spectral index of scalar perturbations ($n_s \sim 0.96$), and expected
  to be close to unity, $k_{\rm pivot}$ is some scale for which the amplitude is $A_s$ (for $k_{\rm pivot} = 0.05/$Mpc we have $A_s \sim 2\cdot 10^{-9}$ for our Universe). The final expression for the spectrum is therefore
  $$C_\ell = 4\pi \int_0^{\infty} A_s \left(\frac{k}{k_{\rm pivot}}\right)^{n_s-1} \Theta_\ell^2(k) \frac{dk}{k}.$$
  See <a href="theory_observables.php#cmbpow" style="display: inline">this note</a> for a full derivation.
</p>

<p>
Two final comments: First, the power spectrum is most often plotted in
units of $\ell(\ell+1)/2\pi$ in $\mu \textrm{K}^2$, because its overall
trend is to drop as $\ell^{-2}$. It is therefore easier to see features
when plotted in these units (i.e. you multiply $C_\ell$ by $\frac{\ell(\ell+1)}{2\pi}\left(10^6T_{\rm CMB 0}\right)^2$).
</p>

<p>
  You should also compute the matter power-spectrum. This is really easy, you just need to multiply some numbers together:
  $$P(k,x) = |\Delta_M(k,x)|^2P_{\rm primordial}(k)$$
  where $\Delta_M(k,x) \equiv \frac{2}{3}\left(\frac{ck}{H_0}\right)^2 \frac{\Phi(k,x)}{\Omega_{M0}a^{-1}}$. You only need to compute it for $x=0$, i.e. today. This is often plotted as $k$ in units of $h/\text{Mpc}$ versus $P(k)$ in units of $(\text{Mpc}/h)^3$. To explain this plot its useful to mark in the equality scale $k_{\rm eq} = \frac{a_{\rm eq} H(a_{\rm eq})}{c}$ in the plot where $a_{\rm eq}$ is the scale-factor for matter-radiation equality.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Implementation">What you have to do</h1>
</header>
<hr/>

<p>
  Implement a class/module (<a href="https://github.com/HAWinther/AST5220-Cosmology/blob/master/src/PowerSpectrum.h" style="display: inline">PowerSpectrum.h</a> if you use the C++ template) that takes in a BackgroundCosmology, RecombinationHistory and a Perturbations object - the ones you created in the previous three milestones - and use this to compute $\Theta_\ell(k,x=0)$ for $2 \leq \ell \leq 2000$ using line-of-sight integration and integrate this again to obtain the power-spectrum.
</p>

<p>
You will have to go back to what you did in milestone III and add a few more lines of code to make sure you compute and store the source-function defined above. This is what we need to do the line-of-sight integration. You will also need Bessel-functions (the function j_ell(ell, x) defined in Utils.h). For this you can use GSL, but it can be a bit buggy for large $\ell$. An alternative is to use the ComplexBessel library if you have problems with this (see the GitHub page for how to do this). 

</p>

<p>
  There are several ways you can do the line of sight integration: 1) you can just evaluate the integral directly (see Callin for tips on this) or 2) you can evaluate the integral by treating it as an ODE and using the ODE solver (here you will have to be careful with the accuracy settings of the ODE solver), i.e.
  $$\frac{d\Theta_\ell(k, x)}{dx} = \tilde{S}(k,x) j_\ell[k(\eta_0-\eta)],\,\,\, \Theta_\ell(k, -\infty) = 0$$
  Same goes for the integration of the $C_\ell$'s. I recommend doing it using the trapezoidal rule - it's simplest to code up and easiest to make sure it's accurate enough.
</p>

<p>
<b>Store the transfer functions.</b> The expensive part of the calculation is solving the perturbations and doing the line-of-sight integrals; the final $C_\ell$ integral is cheap. The primordial parameters $A_s$ and $n_s$ only enter in that last integral. If you store $\Theta_\ell(k)$ (as splines or on the $k$-grid) you can compute $C_\ell$ for any $A_s$ and $n_s$ in a fraction of a second. You will need this for the fits below.
</p>

<p>
<b>$k$-range for $P(k)$.</b> $k_{\rm max} = 0.3/$Mpc is enough for $C_\ell$ up to $\ell = 2000$, but not for the matter power-spectrum and $\sigma_8$, whose integrand extends to $k\sim 1\,h/$Mpc. For $P(k)$ run the perturbations to $k_{\rm max}$ of a few $/$Mpc (you only need $\Phi$ and $\delta_{\rm CDM}$ for this, so this does not have to go through the line-of-sight integration).
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Lensing">Comparing with Planck: lensing</h3>
</header>
<hr/>

<p>
On its way to us, the CMB light is deflected by the gravitational potential of all the structure in the Universe. This <i>gravitational lensing</i> moves the hot and cold spots around by a few arcminutes and smooths the peaks and troughs of $C_\ell$ by a few percent above $\ell\sim 1000$. The Planck data are lensed, our code is not. Computing lensing yourself is beyond this course, so we provide the ratio of the lensed to the unlensed spectrum computed with CAMB for a Planck-like cosmology, in the file lensing_ratio_planck2018.txt that comes with the template (columns: $\ell$, $C_\ell^{TT,\rm lensed}/C_\ell^{TT,\rm unlensed}$, the same for EE, and $D_\ell^{TE,\rm lensed}-D_\ell^{TE,\rm unlensed}$ in $\mu K^2$). <b>Multiply your model $C_\ell^{TT}$ by this ratio before comparing it with the data</b> (and add the difference for TE). Always correct the model, not the data: the error bars belong to the data as measured. The ratio depends only weakly on the cosmology, so using the same ratio for all parameter values in a fit is a good approximation. Compare your $\chi^2$ against the data with and without the lensing correction.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Fisher">How $C_\ell$ depends on the parameters: derivatives and the Fisher matrix</h3>
</header>
<hr/>

<p>
In the lectures we discussed what each parameter does to the CMB spectrum. Now you can show it with your own code and turn it into numbers.
</p>

<p>
<b>1. Derivatives.</b> For the parameters $p = \omega_b$, $\omega_c$, $h$, $A_s$, $n_s$ (and one of $N_{\rm eff}$, $Y_p$ or $\Omega_{k0}$ if your code allows it), compute the derivative of the spectrum by a two-sided finite difference:
$$\frac{\partial C_\ell}{\partial p} \approx \frac{C_\ell(p+\Delta p) - C_\ell(p - \Delta p)}{2\Delta p}$$
with all other parameters fixed and $\Delta p$ about $1$-$2\%$ of $p$. The step has to be large enough that numerical noise in $C_\ell$ does not dominate, and small enough that $C_\ell$ is close to linear in $p$ over the step: check that the derivatives do not change when you halve $\Delta p$. Plot $\partial\ln D_\ell/\partial\ln p$ against $\ell$ for each parameter (and the same for $P(k)$), and explain each feature: which parameters change the peak heights, which move the peaks, which change the damping tail, and which tilt the spectrum about a pivot. Note that $A_s$ and $n_s$ cost nothing extra since you stored $\Theta_\ell(k)$; the other parameters need 2 runs each.
</p>

<p>
<b>2. The Fisher matrix.</b> How well can an experiment measure these parameters? Each $C_\ell$ is estimated from the $2\ell+1$ numbers $a_{\ell m}$ on the sky, so even a perfect experiment has a relative error $\sqrt{2/(2\ell+1)}$ on each $C_\ell$ (this is <i>cosmic variance</i>). If the experiment also has noise $N_\ell$ and observes a fraction $f_{\rm sky}$ of the sky, the error on $C_\ell$ is
$$\sigma(C_\ell) = \sqrt{\frac{2}{(2\ell+1)f_{\rm sky}}}\left(C_\ell + N_\ell\right).$$
For small parameter changes, the $\chi^2$ around the true parameters is then approximately quadratic, $\Delta\chi^2 \approx \sum_{ij}\Delta p_i F_{ij}\Delta p_j$, with the <i>Fisher matrix</i>
$$F_{ij} = \sum_\ell \frac{\partial C_\ell}{\partial p_i}\frac{1}{\sigma(C_\ell)^2}\frac{\partial C_\ell}{\partial p_j} = \sum_\ell\frac{(2\ell+1)f_{\rm sky}}{2}\frac{\partial_i C_\ell\,\partial_j C_\ell}{(C_\ell+N_\ell)^2}.$$
The inverse of the Fisher matrix is the forecast covariance matrix of the parameters. So $\sigma(p_i) = \sqrt{(F^{-1})_{ii}}$ is the expected error on $p_i$ when all the other parameters are also free (the <i>marginalised</i> error), while $1/\sqrt{F_{ii}}$ is the error if all the others were known (the <i>conditional</i> error). The difference between the two tells you how degenerate the parameters are. The correlation coefficients $r_{ij} = (F^{-1})_{ij}/\sqrt{(F^{-1})_{ii}(F^{-1})_{jj}}$ show which ones.
</p>

<p>
For the noise use a white-noise model with a Gaussian beam: $N_\ell = (\sigma_T\theta_b)^2\exp\left(\ell(\ell+1)\theta_b^2/(8\ln 2)\right)$, where $\theta_b$ is the beam width (FWHM) in radians and $\sigma_T\theta_b$ is the noise level in $\mu$K-radians. Planck-like numbers are about $40\,\mu$K-arcmin, $\theta_b \approx 5$-$7$ arcmin and $f_{\rm sky}\approx 0.6$ (remember to convert arcmin to radians and $C_\ell$ to $\mu K^2$). Do the forecast for this experiment and for a cosmic-variance-limited one ($N_\ell = 0$, up to $\ell = 2000$).
</p>

<p>
<b>3. Read off the forecast.</b> Give the marginalised errors and the correlation matrix, and plot the $68\%$ ellipses for a few pairs of parameters (for two parameters with covariance $C$ (the $2\times 2$ block of $F^{-1}$) the ellipse is the set of $\Delta p$ with $\Delta p^T C^{-1}\Delta p = 2.30$). Compare the errors with the published Planck TT errors, and identify the main degeneracies (for example between $\omega_c$ and $h$, and why $A_s$ and $\tau$ can only be measured in the combination $A_se^{-2\tau}$ from temperature at $\ell\gtrsim 20$).
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Fit">Fitting your code to Planck</h3>
</header>
<hr/>

<p>
In Milestone I you used MCMC. With a full Boltzmann code one run takes tens of seconds, and an MCMC would need $10^4$-$10^5$ runs: too slow. Instead we use a method that needs only a few dozen runs and reuses the derivatives you already computed: the <b>Gauss-Newton</b> method. This is also how one would start any fit of an expensive model in practice.
</p>

<p>
<b>The data and the likelihood.</b> Use the binned Planck TT spectrum for $30\leq\ell\leq 2000$ (65 bins). Treat the bins as independent with the given errors $\sigma_b$, and evaluate your lensed model $D_\ell$ at the effective $\ell$ of each bin. Then
$$\chi^2(\vec{p}) = \sum_b\frac{\left(D_b^{\rm data} - D_b(\vec{p})\right)^2}{\sigma_b^2}.$$
The free parameters are $h$, $\omega_b$, $\omega_c$, $n_s$ and the amplitude $\ln(10^{10}A_se^{-2\tau})$. Why this amplitude? For $\ell\gtrsim 20$ the rescattering of CMB photons after reionization multiplies all $C_\ell$ by $e^{-2\tau}$, so temperature data alone only measure $A_se^{-2\tau}$ (measuring $\tau$ itself needs the large-scale polarization). Keep $\tau$ fixed at the value from your reionization history (or $\tau = 0$ if you don't include reionization) and fit the combination. Using its logarithm makes the derivative trivial: $\partial C_\ell/\partial\ln A = C_\ell$.
</p>

<p>
<b>The Gauss-Newton method, step by step.</b> Close to some point $\vec{p}_0$ the model is approximately linear in the parameters:
$$D_b(\vec{p}_0+\Delta\vec{p}) \approx D_b(\vec{p}_0) + \sum_i\frac{\partial D_b}{\partial p_i}\Delta p_i.$$
Inserting this in $\chi^2$ gives a quadratic function of $\Delta\vec{p}$, whose minimum we can find exactly by setting the derivative to zero. The result is
$$\Delta\vec{p} = F^{-1}\vec{g},\qquad F_{ij} = \sum_b\frac{1}{\sigma_b^2}\frac{\partial D_b}{\partial p_i}\frac{\partial D_b}{\partial p_j},\qquad g_i = \sum_b\frac{1}{\sigma_b^2}\frac{\partial D_b}{\partial p_i}\left(D_b^{\rm data}-D_b(\vec{p}_0)\right).$$
Note that $F$ is exactly the Fisher matrix from before, with the data errors instead of the forecast errors. The algorithm is:
<ol>
  <li>Start at the fiducial parameters $\vec{p}_0$.</li>
  <li>Compute $D_b(\vec{p}_0)$ and the derivatives (two-sided differences: 2 runs for each of $h$, $\omega_b$, $\omega_c$; $n_s$ and the amplitude are free from the stored $\Theta_\ell(k)$).</li>
  <li>Compute $F$ and $\vec{g}$, solve for $\Delta\vec{p}$ and set $\vec{p}_0\to\vec{p}_0+\Delta\vec{p}$.</li>
  <li>Repeat until $\Delta\vec{p}$ is much smaller than the errors (typically 3-5 iterations) and $\chi^2$ stops decreasing. If a step makes $\chi^2$ larger, take half the step instead.</li>
  <li>At the best fit, the parameter covariance is $F^{-1}$: the errors are $\sqrt{(F^{-1})_{ii}}$.</li>
</ol>
Report $\chi^2_{\rm min}$ for $65 - 5$ degrees of freedom, the best fit and errors, and compare with the Planck 2018 TT+lowE results (<a href="https://arxiv.org/abs/1807.06209" style="display: inline">Planck 2018 VI</a>, Table 2): $\omega_b = 0.02212\pm 0.00022$, $\omega_c = 0.1206\pm 0.0021$, $H_0 = 66.88\pm 0.92$ km/s/Mpc, $n_s = 0.9626\pm 0.0057$, $10^9A_se^{-2\tau} = 1.884\pm 0.014$. Also compare with your $\theta_*$ from Milestone II and $\sigma_8$ from Milestone III. Plot the data with your best fit and the residuals in units of $\sigma_b$.
</p>

<p>
<b>What you should roughly find.</b> Our implementation (hydrogen-only recombination, no polarization in the source, massless neutrinos) needs 3 iterations (21 runs, about 9 minutes on a laptop) and gives $\chi^2 = 70$ for 65 bins, $h = 0.666\pm 0.010$, $\omega_b = 0.0219\pm 0.0002$, $\omega_c = 0.122\pm 0.002$, $\ln(10^{10}A_se^{-2\tau}) = 2.939\pm 0.005$ and $n_s = 0.942\pm 0.005$. Most parameters agree with Planck within about $1\sigma$, but $n_s$ is about $3\sigma$ low. This is not a measurement error: it is a <i>bias</i> from the physics we left out. Our spectrum is 2-3% too high above $\ell\approx 900$ compared with a full code (the physics we leave out, such as helium and the polarization term in the source, changes the damping tail), and the fit compensates by tilting the spectrum. Running CAMB through exactly the same likelihood gives $n_s = 0.954$ and $\omega_b = 0.0221$; the remaining difference to Planck comes from our simplified likelihood (only $\ell\geq 30$, independent bins). Explain in your report which of your parameters you trust and why: this is a central lesson in using a model to interpret data.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Sigma8">$P(k)$ and $\sigma_8$</h3>
</header>
<hr/>

<p>
Compute $\sigma_8$, the root-mean-square fluctuation of the matter density in spheres of radius $R = 8\,{\rm Mpc}/h$:
$$\sigma_R^2 = \int_0^\infty\frac{k^3P(k)}{2\pi^2}W^2(kR)\frac{dk}{k},\qquad W(y) = \frac{3}{y^3}(\sin y - y\cos y).$$
For the fiducial cosmology our code gives $\sigma_8 = 0.821$ (CAMB: $0.823$). Compare your value with the one you fitted from growth data in Milestone III, and the $S_8$ from your best-fit parameters with the weak-lensing values. Optional: fit a constant bias $b$ (with $P_{\rm gal} = b^2P$) to the galaxy data for $k \lt 0.1\,h/$Mpc and see whether the shape of $P(k)$ prefers your Planck best fit or the fiducial model.
</p>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Variants">Your variant</h3>
</header>
<hr/>

<p>
Here your variant from the earlier milestones gets its final verdict. Show what it does to $C_\ell$ and $P(k)$ (as the ratio to the fiducial model), compute $\Delta\chi^2$ against the Planck TT data at the fiducial parameters, and, if time allows, include its parameter in the Gauss-Newton fit. A variant that changes nothing visible in $C_\ell$ is a good result too: then explain which data could see it instead.
</p>

<table style="margin-left:auto;margin-right:auto;" border="1" cellpadding="5">
<tr><th>Variant (from milestone)</th><th>Signature in $C_\ell$</th><th>Signature in $P(k)$</th></tr>
<tr><td>wCDM, $w_0w_a$ (I)</td><td>Shift of all peaks through $D_M(z_*)$; late ISW at $\ell \lt 30$</td><td>Late growth and $\sigma_8$</td></tr>
<tr><td>Curvature (I)</td><td>Peak positions (geometric degeneracy with $h$)</td><td>Little</td></tr>
<tr><td>DGP, Chaplygin, quintessence (I)</td><td>Late ISW and $D_M(z_*)$</td><td>Growth, $\sigma_8$ and the turnover</td></tr>
<tr><td>$N_{\rm eff}$ (II/III)</td><td>Damping tail relative to the peak spacing; phase shift of the peaks</td><td>Turnover moves with $k_{\rm eq}$</td></tr>
<tr><td>Varying $m_e$ or $\alpha$ (II)</td><td>Peak positions and damping tail through $z_*$ and $r_s$</td><td>BAO scale</td></tr>
<tr><td>Clumping, DM annihilation (II)</td><td>Damping tail; extra polarization at low $\ell$ for annihilation</td><td>Little</td></tr>
<tr><td>Varying $G$ (I-III)</td><td>Peaks barely move ($r_s$ and $D_M(z_*)$ both scale as $1/\lambda$), so the CMB-inferred $H_0$ scales with $\lambda$. What remains is the damping tail (the diffusion length scales as $\lambda^{-1/2}$; about $5\%$ at $\ell = 2000$ for $\lambda = 1.05$) and $\tau_{\rm reion}\propto 1/\lambda$ in low-$\ell$ EE. Fit $\lambda$ together with $h$: how well does Planck measure $G$ at recombination? (This is the scaling symmetry of <a href="https://arxiv.org/abs/2107.13000" style="display: inline">Cyr-Racine, Ge &amp; Knox 2022</a>.)</td><td>Almost none in $h$/Mpc units</td></tr>
<tr><td>Baryon loading (III)</td><td>Odd/even peak heights</td><td>BAO amplitude and small-scale suppression</td></tr>
<tr><td>Isocurvature (III)</td><td>Peaks shifted by about half a period; excess on large scales</td><td>Small</td></tr>
<tr><td>DM sound speed (III)</td><td>Little</td><td>Cut-off below the Jeans scale</td></tr>
</table>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="Questions">Interpretation questions</h3>
</header>
<hr/>

<p>Answer two of these in your discussion.</p>
<ol>
  <li><b>Cosmic variance.</b> Generate 100 skies from your $C_\ell$ (see the map appendix), estimate $\hat{C}_\ell$ from each, and compare the scatter with $\sqrt{2/(2\ell+1)}$. Is the low quadrupole measured by Planck surprising?</li>
  <li><b>Where is the first peak?</b> The naive estimate $\ell \approx \pi D_M(z_*)/r_s$ gives about 300, but the peak is at about 220. Use the integrand plots and the source decomposition to explain the difference.</li>
  <li><b>Projection.</b> Show that $|\Theta_\ell(k)|^2/k$ peaks near $k\approx\ell/(\eta_0-\eta_*)$ and explain the long tail to high $k$.</li>
  <li><b>What dominates where.</b> Give the fraction of $D_\ell$ from the SW, Doppler and ISW terms at $\ell = 10$, $220$ and $500$, and explain the numbers.</li>
  <li><b>Remaining differences with Planck.</b> Switch helium, neutrinos, polarization and reionization on and off (whatever your code has) and quantify how much of the difference with the data each one explains. What is left?</li>
  <li><b>One ruler, two places.</b> Compare the BAO wiggles in $P(k)$ with the peak spacing in $C_\ell$. Why do they measure $r_d$ and $r_s$, and why are those not the same?</li>
</ol>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Testing">Testing your code</h1>
</header>
<hr/>

<p align="center">
<img src="images/fid_m4_cell_TT.png" width="45%"><img src="images/fid_m4_pofk.png" width="45%"><br>
<img src="images/fid_m4_cell_EE.png" width="45%"><img src="images/fid_m4_cell_TE.png" width="45%"><br>
<ul></ul>
Figure 4: Plots to compare your results to, all for the fiducial cosmology: $h = 0.674$, $\Omega_{b0} = 0.05$, $\Omega_{\rm CDM 0} = 0.267$, $\Omega_{k0} = 0$, $T_{\rm CMB 0} = 2.7255$ K, $N_{\rm eff} = 3.046$, $Y_p = 0.245$, reionization at $z = 8$ ($\Delta z = 0.5$) with helium reionization at $z = 3.5$, $A_s = 2.1\cdot 10^{-9}$, $n_s = 0.965$ ($k_{\rm pivot} = 0.05$/Mpc). We show the CMB temperature power spectrum and the matter power spectrum today, compared with Planck 2018 and SDSS galaxies, and (for AST9420) the EE and TE polarization spectra. The model is not lensed and the Planck data are, so expect a few percent difference around the higher peaks. This run includes helium, neutrinos and polarization. If you leave some of them out (as is fine for AST5220) your curves will differ slightly, typically by a few percent, and $h = 0.67$ instead of $0.674$ only shifts things by a fraction of a percent.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Appendix">Appendix</h1>
</header>
<hr/>

<hr/>
<header class="entry-header text-center">
  <h3 class="entry-title" id="More">Appendix: More things to compute...</h3>
</header>
<hr/>

<p>
These things are optional, but here are some extra things one can compute.
</p>

<p>
<b>Generate a CMB map: </b> From the theoretical $C_\ell$ spectrum we can generate a CMB map (as shown at the beginning of this document). Generating a map is a fairly straight forward thing to do, but the hard part of this is to pixelate the sphere and project that down to a 2D map that we can plot. Luckily there is a great library for this namely the <a href="https://healpix.sourceforge.io/downloads.php" style="display: inline">HEALPIX library</a> (for this you also need the <a href="https://heasarc.gsfc.nasa.gov/fitsio/" style="display: inline">CFITSIO library</a>). There is also a Python wrapper for this library called <a href="https://healpy.readthedocs.io/en/latest/" style="display: inline">Healpy</a>. You can supply that library with the $C_\ell$'s or a realization of the $a_{\ell m}$'s (which you can generate from the $C_\ell$'s) and have it provide you the map. 
</p>

<p>
Healpix has routines for generating maps directly from a power-spectrum or from $a_{\ell m}$'s. If you want to generate your own realization of $T(\hat{n})$ then note that the $a_{\ell m} = x + iy$ with $x,y$ being random numbers drawn from a gaussian distribution with variance $C_\ell/2$ (for $m=0$ the coefficient is real with variance $C_\ell$). A simple way to generate a realization is to draw (for each value of $\ell,m$) two random numbers $A,\theta$ from a uniform distribution on $[0,1)$ and set
$$a_{\ell m} = \sqrt{-\log(A)C_\ell}e^{2\pi i \theta}$$
Note that $T = T^*$ is real so
$$a_{\ell, -m} = (-1)^m a_{\ell m}^*$$
and we only need to generate them for $m\ge 0$. The other way around: if you want to estimate the angular power-spectrum from a set of $a_{\ell m}$'s by computing
$$\hat{C}_\ell = \frac{1}{2\ell + 1}\sum_{m=-\ell}^\ell |a_{\ell m}|^2$$
This should give you back the input power-spectrum for large $\ell$ (and will suffer from cosmic variance for small $\ell$).
</p>

<p>
<b>Neutrino power-spectrum: </b> We can't observe this, but you can still compute it. The computation is the same as for photons and polarization just with a different source function that is (ignoring any quadrupole moments) given by
$$\tilde{S}_\nu = (\mathcal{N}_0 + \Psi)\delta(\eta) + \frac{d\Psi}{dx} - \frac{d\Phi}{dx}$$
so it's just a simple SW + ISW term without the suppression of the optical depth since neutrinos have been free streaming since decoupling.
</p>

<p>
<b>Lensing potential: </b> The source function for the CMB lensing potential is given by
$$\tilde{S}_\Psi = -\frac{2c\Psi}{\mathcal{H}(\eta_0 - \eta)} W(\chi,\chi_*)$$
$$W(\chi,\chi_*) = \frac{S_k(\chi_* - \chi)}{S_k(\chi_*)}\,\,\,\text{for}\,\, x \geq x_*\,\,\text{and zero otherwise}$$
where $x_*$ is the last scattering time ($\tau(x_*) = 1$), $\chi = \eta_0 - \eta$ and $S_k(\chi) = \chi$ for a flat Universe (see milestone 1 for a general expression when the curvature is non-zero). The usual normalization when plotting it is $\frac{\ell^2(\ell+1)^2}{2\pi}C_\Psi$.
</p>

<p>
<b>Angular correlation function: </b> The angular correlation function $C(\theta)$ (correlations between two directions $\hat{n}_1,\hat{n}_2$ on the sky separated by an angle $\cos\theta = \hat{n}_1\cdot \hat{n}_2$):
$$C(\theta) = \frac{1}{4\pi}\sum_{\ell} (2\ell+1)C_\ell \mathcal{P}_\ell(\cos\theta)$$
where $\mathcal{P}_\ell$ is the Legendre polynomials.
</p>

<p>
<b>Correlation function: </b> The Fourier transform of the matter power-spectrum
$$\xi(r) = \int_0^\infty \frac{\sin(kr)}{kr} \frac{k^3P(k)}{2\pi^2} \frac{dk}{k}$$
An alternative to computing the integral above is to write the integral as 
$$r\xi(r) = \int_{-\infty}^\infty f(k)e^{ikr}dk$$
where $f(k) = \frac{kP(k)}{4i\pi^2}$ for $k\gt 0$ and $f(k) = f^*(-k) = -f(-k)$ for $k\lt 0$ which allows us to compute it by performing a 1D numerical Fourier transform (for this see <a href="https://www.wintherscoming.no/fml/corrfunc.php#FFTLog" style="display: inline">FFTLog</a>).
</p>

<p>
<b>Lensed CMB spectrum: </b> Compute the effects of gravitational lensing on the CMB power spectrum (see <a href="https://arxiv.org/abs/astro-ph/0601594" style="display: inline">Lewis &amp; Challinor</a> (Eq. 9.12 + 9.16-18) or <a href="https://arxiv.org/pdf/astro-ph/9505109.pdf" style="display: inline">Seljak</a>).
</p>

<p>
The lensed correlation function is
$$C^{\rm lensed}(\theta) \approx \frac{1}{4\pi}\sum_{\ell} (2\ell+1)C_\ell e^{-\ell(\ell+1)\sigma^2(\theta)/2} (\mathcal{P}_\ell(\cos\theta) + \frac{\ell(\ell+1)}{2}C_{\rm gl,2}(\theta) d^\ell_{1,-1}(\theta))$$
where 
$$\sigma^2(\theta) = C_{\rm gl}(0) - C_{\rm gl}(\theta)$$
$$C_{\rm gl}(\theta) = \sum_\ell \frac{2\ell + 1}{4\pi}\ell(\ell+1)C_\ell^\Psi d_{1,1}^\ell(\theta)$$
$$C_{\rm gl,2}(\theta) = \sum_\ell \frac{2\ell + 1}{4\pi}\ell(\ell+1)C_\ell^\Psi d_{-1,1}^\ell(\theta)$$
and $d^\ell_{mn}$ is reduced Wigner functions
$$d^\ell_{mn}(\theta) = \sum_{i} (-1)^i\frac{[(\ell+m)!(\ell-m)!(\ell+n)!(\ell-n)!]^{1/2}}{(\ell+m-i)!(\ell-n-i)!i!(i+n-m)!}\cos^{2\ell+m-n-2i}(\theta/2)\sin^{2i+n-m}(\theta/2)$$
and the sum is over all terms where the factorials are non-negative and $\cos^2(\theta/2) = \frac{1+\cos(\theta)}{2}$ and $\sin^2(\theta/2) = \frac{1-\cos(\theta)}{2}$. From this the lensed $C_\ell$'s are given by
$$C_\ell^{\Theta\,\rm lensed} = 2\pi \int_{-1}^1 C^{\rm lensed}(\theta) P_\ell(\cos\theta) d\cos\theta$$
Similar expressions apply for polarization, see Lewis &amp; Challinor.
</p>

<script id="script">
  var url = 'pdfs/ast5220_milestone_4_2027.pdf';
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

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Explore the CMB power-spectrum</h1>
</header>
<hr/>

<p>
Drag the sliders and watch how the temperature (and polarization) power spectrum responds to the cosmological parameters. The curves come from the same Einstein&ndash;Boltzmann solver as the <a href="calc.php" style="display: inline">online calculator</a> (and the one you write in <a href="milestone4.php" style="display: inline">Milestone IV</a>), but they were precomputed for a set of cosmologies and are interpolated so that they update instantly. The black points are the Planck 2018 measurements; the $\chi^2$ is a rough guide only (binned data, diagonal errors).
</p>

<div class="cl-slider" data-src="cl_slider/cl_emulator.json"></div>
<script src="cl_slider/cl_slider.js"></script>

<p>
Some things to try: increase $\Omega_b$ and see the odd peaks grow relative to the even ones; lower $\Omega_{\rm cdm}$ and watch radiation driving boost all the peaks; change $h$ or $\lambda$ and see the peaks slide sideways as the angular size of the sound horizon $\theta_* = r_s/D_A$ changes. Can you find a combination that fits the Planck data better than the fiducial model?
</p>

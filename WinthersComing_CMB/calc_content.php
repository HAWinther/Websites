<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#calc">1. Online CMB Calculator</a><br>
<a href="#fiducial">2. Results for fiducial cosmology</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="calc">Online CMB Calculator (Disabled)</h1>
</header>
<hr/>

<p>
We provide a complete Einstein-Boltzmann solver that you can run in the browser to generate results and produce plots you can use to compare the results of the code that you are making to. Click the milestone you want to run below, set the cosmological parameters that you want and press "Run Code". All the data produced by the scripts below contains all the results for the previous milestones (e.g. if you run the Recombination script then the Background data also gets computed and is availiable in the raw data output), however the plots we automatically generate are just those for the selected milestone. Important assumptions: 1) for evolution of perturbations and power-spectra the equations implemented assumes $\Omega_k = 0$, 2) neutrinos are always assumed to be massless, 3) for recombination we use the Saha approximation for Helium and the Peebles equation for hydrogen. You can also <a href="https://lambda.gsfc.nasa.gov/toolbox/tb_camb_form.cfm" style="display: inline">run CAMB online</a>.
</p>

<p>  
  <a href="calc_background.php#run">1. Compute Background Evolution (Milestone I)</a><br>
  <a href="calc_recombination.php#run">2. Compute Recombination History (Milestone II)</a><br>
  <a href="calc_perturbations.php#run">3. Compute Perturbations (Milestone III)</a><br>
  <a href="calc_powerspectrum.php#run">4. Compute Powerspectrum (Milestone IV)</a><br>
</p>

<p>
  <?php      
    $timesrun = count(file("/home/5/w/wintherscoming/www/cmb_backup/runs/comments.txt")) - 1;
    echo "The calculator has been run <b>$timesrun</b> times." ?>
</p>
  
<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="fiducial">Results for fiducial cosmology</h1>
</header>
<hr/>

<p>
You can find the outputs for our fiducial (Planck 2018) cosmology here: <a href="runs/BackgroundFiducial" style="display: inline">Background</a>, <a href="runs/RecombinationFiducial" style="display: inline">Recombination</a>, <a href="runs/PerturbationsFiducial" style="display: inline">Perturbations</a>, <a href="runs/PowerspectrumFiducial" style="display: inline">Powerspectrum</a>. Below we show the plots that the code generate when run with the fiducial cosmology.
</p>
  
  <p align="center">
  Logfile:<br>
  <?php
  echo "<embed width=\"450\" height=\"450\" src=\"runs/PowerspectrumFiducial/log_compute_powerspectrum.txt\">"
  ?>
  </p>

  <p align="center">
  Plots Background:<br>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_supernova.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_Omega_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_Hs_vs_a.png\">" ?>
  <br>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_H_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_conformal_time_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_dist_vs_z.png\">" ?>
  <br>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_growth_factor_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/BackgroundFiducial/backgroundplot_growth_rate_vs_a.png\">" ?>
  </p>

  <p align="center">
  Plots Recombination:<br>
  <?php echo "<img width=\"30%\" src=\"runs/RecombinationFiducial/recombinationplot_Xe_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/RecombinationFiducial/recombinationplot_tau_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/RecombinationFiducial/recombinationplot_g_vs_a.png\">" ?>
  <br>
  </p>
  
  <p align="center">
  Plots Perturbations:<br>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_delta_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_Delta_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_deltabgamma_vs_a.png\">" ?>
  <br>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_thetaeff_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_phi_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_phipsi_vs_a.png\">" ?>
  <br>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_velocity_vs_a.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PerturbationsFiducial/perturbationsplot_transfer_vs_k.png\">" ?>
  <br>
  </p>
  
  <p align="center">
  Plots Powerspectrum:<br>
  <?php echo "<img width=\"30%\" src=\"runs/PowerspectrumFiducial/powerspectrumplot_cell.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PowerspectrumFiducial/powerspectrumplot_cell_EE.png\">" ?>
  <?php echo "<img width=\"30%\" src=\"runs/PowerspectrumFiducial/powerspectrumplot_cell_TE.png\">" ?>
  <br>
  <?php echo "<img width=\"30%\" src=\"runs/PowerspectrumFiducial/powerspectrumplot_pofk_z0.0.png\">" ?>
  <br>
  </p>


<!DOCTYPE html>
<html lang="en-US">

  <head>

  <!-- Include head from file --> 
  <?php include('head.php'); ?>

  <!-- Set title and description -->
  <title>Online Calculator for Powerspectra in $\Lambda$CDM</title>
  <meta name="description" content="Test">

  <?php

  function generateRandomString($length = 10) {
    return substr(str_shuffle(str_repeat($x='0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ', ceil($length/strlen($x)) )),1,$length);
  }

  // Generate a unique fileprefix
  // The parameters are passed on to a shell command below: only accept plain numbers
  // (anything else could be used to run arbitrary commands on the server)
  $calc_bad_input = "";
  function calc_numeric_param($v) {
    global $calc_bad_input;
    $v = trim((string) $v);
    if (preg_match('/^[+-]?([0-9]+[.]?[0-9]*|[.][0-9]+)([eE][+-]?[0-9]+)?$/', $v)) return $v;
    $calc_bad_input = " (a parameter is not a number)";
    return "0";
  }

  $fileprefix = generateRandomString();
  
	// Set logfile
  $outputfile = "/home/5/w/wintherscoming/cmb/runs/log_" . $fileprefix . ".txt";
  
	// Read parameters
	$param_missing = false;
  $missing = "";
  $comments = "";
  if(!empty($_GET['comments'])){
    $comments = $_GET['comments'];
  }
  if(!empty($_GET['omegab'])){
    $omegab = calc_numeric_param($_GET['omegab']);
	} else {
    $param_missing = true;
    $missing .= " omegab";
  }
	if(!empty($_GET['omegacdm'])){
    $omegacdm = calc_numeric_param($_GET['omegacdm']);
	} else {
		$param_missing = true;
    $missing .= " omegacdm";
	}
	if(!empty($_GET['omegak'])){
    $omegak = calc_numeric_param($_GET['omegak']);
	} else {
		$param_missing = true;
    $missing .= " omegak";
	}
	if(!empty($_GET['h'])){
    $h = calc_numeric_param($_GET['h']);
	} else {
		$param_missing = true;
    $missing .= " h";
	}
	if(!empty($_GET['tcmb'])){
    $tcmb = calc_numeric_param($_GET['tcmb']);
	} else {
		$param_missing = true;
    $missing .= " tcmb";
	}
	if(!empty($_GET['neff'])){
    $neff = calc_numeric_param($_GET['neff']);
	} else {
		$param_missing = true;
    $missing .= " neff";
  }
  $w_0 = -1.0;
	if(!empty($_GET['w_0'])){
    $w_0 = calc_numeric_param($_GET['w_0']);
  }
  $w_a = 0.0;
	if(!empty($_GET['w_a'])){
    $w_a = calc_numeric_param($_GET['w_a']);
  }
	if(!empty($_GET['yp'])){
    $yp = calc_numeric_param($_GET['yp']);
	} else {
		$param_missing = true;
    $missing .= " yp";
  }
	if(!empty($_GET['zreion'])){
    $zreion = calc_numeric_param($_GET['zreion']);
	} else {
		$param_missing = true;
    $missing .= " zreion";
  }
	if(!empty($_GET['delta_zreion'])){
    $delta_zreion = calc_numeric_param($_GET['delta_zreion']);
	} else {
		$param_missing = true;
    $missing .= " delta_zreion";
  }
	if(!empty($_GET['zreion_he'])){
    $zreion_he = calc_numeric_param($_GET['zreion_he']);
	} else {
		$param_missing = true;
    $missing .= " zreion_he";
  }
	if(!empty($_GET['delta_zreion_he'])){
    $delta_zreion_he = calc_numeric_param($_GET['delta_zreion_he']);
	} else {
		$param_missing = true;
    $missing .= " delta_zreion_he";
  }
	if(!empty($_GET['reionization'])){
    $reionization = "on"; // checkbox ticked
	} else {
    $reionization = 0;
  }
	if(!empty($_GET['helium_reionization'])){
    $helium_reionization = "on"; // checkbox ticked
  } else {
    $helium_reionization = 0;
  }

	if(!empty($_GET['polarization'])){
    $polarization = "on"; // checkbox ticked
  } else {
    $polarization = 0;
  }
	if(!empty($_GET['neutrinos'])){
    $neutrinos = "on"; // checkbox ticked
  } else {
    $neutrinos = 0;
  }
	if(!empty($_GET['n_ell_theta'])){
    $n_ell_theta = calc_numeric_param($_GET['n_ell_theta']);
  } else {
		$param_missing = true;
    $missing .= " n_ell_theta";
  }
	if(!empty($_GET['n_ell_nu'])){
    $n_ell_nu = calc_numeric_param($_GET['n_ell_nu']);
  } else {
		$param_missing = true;
    $missing .= " n_ell_nu";
  }
	if(!empty($_GET['keta_min'])){
    $keta_min = calc_numeric_param($_GET['keta_min']);
  } else {
		$param_missing = true;
    $missing .= " keta_min";
  }
	if(!empty($_GET['keta_max'])){
    $keta_max = calc_numeric_param($_GET['keta_max']);
  } else {
		$param_missing = true;
    $missing .= " keta_max";
  }
	if(!empty($_GET['n_per_logint'])){
    $n_per_logint = calc_numeric_param($_GET['n_per_logint']);
  } else {
		$param_missing = true;
    $missing .= " n_per_logint";
  }
	if(!empty($_GET['deltax'])){
    $deltax = calc_numeric_param($_GET['deltax']);
  } else {
		$param_missing = true;
    $missing .= " deltax";
  }

	if(!empty($_GET['compute_temperature_cells'])){
    $compute_temperature_cells = "on"; // checkbox ticked
  } else {
    $compute_temperature_cells = 0;
  }
	if(!empty($_GET['compute_polarization_cells'])){
    $compute_polarization_cells = "on"; // checkbox ticked
  } else {
    $compute_polarization_cells = 0;
  }
  if($polarization == false){
    $compute_polarization_cells = 0;
  }
	if(!empty($_GET['compute_corr_function'])){
    $compute_corr_function = "on"; // checkbox ticked
  } else {
    $compute_corr_function = 0;
  }
  if(!empty($_GET['cell_nsamples_per_osc'])){
    $cell_nsamples_per_osc = calc_numeric_param($_GET['cell_nsamples_per_osc']);
  } else {
		$param_missing = true;
    $missing .= " cell_nsamples_per_osc";
  }
  if(!empty($_GET['los_integration_nsamples_per_osc'])){
    $los_integration_nsamples_per_osc = calc_numeric_param($_GET['los_integration_nsamples_per_osc']);
  } else {
		$param_missing = true;
    $missing .= " los_integration_nsamples_per_osc";
  }
  if(!empty($_GET['los_integration_loga_nsamples'])){
    $los_integration_loga_nsamples = calc_numeric_param($_GET['los_integration_loga_nsamples']);
  } else {
		$param_missing = true;
    $missing .= " los_integration_loga_nsamples";
  }
  if(!empty($_GET['bessel_nsamples_per_osc'])){
    $bessel_nsamples_per_osc = calc_numeric_param($_GET['bessel_nsamples_per_osc']);
  } else {
		$param_missing = true;
    $missing .= " bessel_nsamples_per_osc";
  }
  if(!empty($_GET['ellmax'])){
    $ellmax = calc_numeric_param($_GET['ellmax']);
  } else {
		$param_missing = true;
    $missing .= " ellmax";
  }
  if(!empty($_GET['kpivot'])){
    $kpivot = calc_numeric_param($_GET['kpivot']);
  } else {
		$param_missing = true;
    $missing .= " kpivot";
  }
  if(!empty($_GET['ns'])){
    $ns = calc_numeric_param($_GET['ns']);
  } else {
		$param_missing = true;
    $missing .= " ns";
  }
  if(!empty($_GET['as'])){
    $as = calc_numeric_param($_GET['as']);
  } else {
		$param_missing = true;
    $missing .= " as";
  }

  if ($calc_bad_input != "") {
    $param_missing = true;
    $missing .= $calc_bad_input;
  }

  // Obtain lock
  $lockfile = "/home/5/w/wintherscoming/cmb/runs/lock.txt";
  $errormsg = "";
  $success = true;
	$fp_lock = fopen($lockfile, "r+");
	if (!flock($fp_lock, LOCK_EX | LOCK_NB, $blocked)) {
    if ($blocked) {
        // Another process holds the lock
        $errormsg = $errormsg . " [Error couldn't get the lock! Someone else is likely running, try to refresh page in ~10sec ] ";
        $success = false;
        fclose($fp_lock);
        goto Error;
    }
    else {
        // Couldn't lock for another reason, e.g. no such file
        $errormsg = $errormsg . " [Error something unexpected went wrong] ";
        $success = false;
        fclose($fp_lock);
        goto Error;
    }
  } else {
    
    // Lock obtained

    // Check if parameters are missing
    if($param_missing){
      $errormsg = $errormsg . " [Error parameters missing " . $missing . " ] ";
      flock($fp_lock, LOCK_UN);
      fclose($fp_lock);
      $success = false;
      goto Error;
    }

    // Truncate file
    ftruncate($fp_lock, 0);

    // Make a folder to contain the output
    $outfolder="/home/5/w/wintherscoming/cmb/runs/$fileprefix";
    mkdir("$outfolder");
    
    // Write comments to file 
    $commentfile = '/home/5/w/wintherscoming/cmb/runs/comments.txt';
    $current = file_get_contents($commentfile);
    $current .= "[New comment powerspectrum]: " . $comments . "\n";
    file_put_contents($commentfile, $current);

    // Check that $pidfile does not have too many entries
    $pidfile = "/home/5/w/wintherscoming/cmb/runs/pid.txt";
    $max_runs = 1000;
    $lines_in_pidfile = count(file($pidfile)) - 1;
    if($lines_in_pidfile > $max_runs){
      $errormsg = $errormsg . " [Error the maximum number of runs on the server is used up ] ";
      flock($fp_lock, LOCK_UN);
      fclose($fp_lock);
      $success = false;
      goto Error;
    }
    
    // Do a regular cleanup (so the check above does not kick in)
    // This, if successfull, will also reset the pid-file
    $cleanup_interval = 50;
    if($lines_in_pidfile > $cleanup_interval){
      $cmd = "/home/5/w/wintherscoming/cmb/runs/CLEAN.sh";
      exec($cmd);
    }

    // Perform run in the background
    $cmd = "/home/5/w/wintherscoming/cmb/scripts/run_powerspectrum.sh $outfolder $fileprefix $omegab $omegacdm $omegak $h $tcmb $neff $yp $zreion $delta_zreion $zreion_he $delta_zreion_he $reionization $helium_reionization $polarization $neutrinos $n_ell_theta $n_ell_nu $keta_min $keta_max $n_per_logint $deltax $as $ns $kpivot $ellmax $compute_temperature_cells $compute_polarization_cells $compute_corr_function $bessel_nsamples_per_osc $los_integration_loga_nsamples $los_integration_nsamples_per_osc $cell_nsamples_per_osc $w_0 $w_a";
    #echo "Submitting job!<br>";
    #echo "$pidfile <br>";
    #echo "$outputfile <br>";
    #echo "$cmd <br>";

    exec(sprintf("%s > %s 2>&1 & echo $! >> %s", $cmd, $outputfile, $pidfile));

    // Release lock
    fflush($fp_lock);            
    flock($fp_lock, LOCK_UN);
	}
	fclose($fp_lock);

  Error:

  ?>
  
  </head>
  
  <body>
  
  <!-- Include page header from file --> 
  <?php include('header.php'); ?>
  
  <div class="page-wrap">
    <main id="main" class="site-main" role="main">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12 body-text-markup">

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Results</h1>
</header>
<hr/>

<p>
<a href="calc_powerspectrum.php">Back to the calculator</a>
<a href="index.php">Back to the main page</a>
</p>

<p>
<?php 

  if(!$success){
    echo "There were errors: $errormsg";
  } else {
    echo "The run was successful. You can find the raw data (I can delete it at any point so download the files now) <a href=\"https://cmb.wintherscoming.no/runs/$fileprefix\" style=\"display: inline\" target=\"_blank\">here</a>. We used the following parameters:";
  }

  //echo "<script>setTimeout(function () { window.location.href= 'http://www.google.com'; },1000);</script>";
?>
</p>
  <p align="center">
  <table>
  
  <tr>
  <td>
  Fileprefix:
  </td>
  <td>
  <?php echo $fileprefix; ?>
  </td>
  </tr>

  <tr><td colspan="2">Effective number of neutrinos:</td></tr>
  <tr>
  <td>
  $N_{\rm eff}$: 
  </td>
  <td>
  <?php echo $neff ?>
  </td>
  </tr>

  <tr><td colspan="2">Hubble parameter:</td></tr>
  <tr>
  <td>
  $h$: 
  </td>
  <td>  
  <?php echo $h ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Baryon density:</td></tr>
  <tr>
  <td>
  $\Omega_b$: 
  </td>
  <td>
  <?php echo $omegab ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Curvature density:</td></tr>
  <tr>
  <td>
  $\Omega_k$: 
  </td>
  <td>
  <?php echo $omegak ?>
  </td>
  </tr>

  <tr><td colspan="2">CDM density:</td></tr>
  <tr>
  <td>
	$\Omega_{\rm CDM}$: 
  </td>
  <td>
  <?php echo $omegacdm ?>
  </td>
  </tr>

  <tr><td colspan="2">Temperature of the CMB:</td></tr>
  <tr>
  <td>
  $T_{\rm CMB}$ (K): 
  </td>
  <td>
  <?php echo $tcmb ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Dark energy equation of state (CPL parameterization $w = w_0 + w_a(1-a)$):</td></tr>
  <tr>
  <td>
  $w_0$: 
  </td>
  <td>
  <?php echo $w_0 ?>
  </td>
  </tr>
  <tr>
  <td>
  $w_a$: 
  </td>
  <td>
  <?php echo $w_a ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Primordial helium abundance:</td></tr>
  <tr>
  <td>
  $Y_p$: 
  </td>
  <td>
  <?php echo $yp ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Reionization redshift:</td></tr>
  <tr>
  <td>
  $z_{\rm reion}$: 
  </td>
  <td>
  <?php echo ($reionization == 1 ? $zreion : "-") ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Reionization redshift width:</td></tr>
  <tr>
  <td>
  $\Delta z_{\rm reion}$: 
  </td>
  <td>
  <?php echo ($reionization == 1 ? $delta_zreion : "-") ?>
  </td>
  </tr>
  
  <tr><td colspan="2">He+ reionization redshift:</td></tr>
  <tr>
  <td>
  $z_{\rm HeReion}$: 
  </td>
  <td>
  <?php echo (($reionization == 1 && $helium_reionization == 1) ? $zreion_he : "-") ?>
  </td>
  </tr>
  
  <tr><td colspan="2">He+ reionization redshift width:</td></tr>
  <tr>
  <td>
  $\Delta z_{\rm HeReion}$: 
  </td>
  <td>
  <?php echo (($reionization == 1 && $helium_reionization == 1) ? $delta_zreion_he : "-") ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Minimum wavenumber:</td></tr>
  <tr>
  <td>
  $k_{\rm min}\eta_0$: 
  </td>
  <td>
  <?php echo $keta_min ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Maximum wavenumber:</td></tr>
  <tr>
  <td>
  $k_{\rm max}\eta_0$: 
  </td>
  <td>
  <?php echo $keta_max ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Number of photons multipoles:</td></tr>
  <tr>
  <td>
  $n_{\rm ell}$: 
  </td>
  <td>
  <?php echo $n_ell_theta ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Number of polarization multipoles:</td></tr>
  <tr>
  <td>
  $n_{\rm ell}$:
  </td>
  <td>
  <?php echo ($polarization ? $n_ell_theta : "-" )  ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Number of neutrino multipoles:</td></tr>
  <tr>
  <td>
  $n_{\rm ell}$: 
  </td>
  <td>
  <?php echo ($neutrinos ? $n_ell_nu : "-" ) ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Number of $k$-bins per log-int:</td></tr>
  <tr>
  <td>
  $n$: 
  </td>
  <td>
  <?php echo $n_per_logint ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Spacing between points we store:</td></tr>
  <tr>
  <td>
  $\Delta x$: 
  </td>
  <td>
  <?php echo $deltax ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Primoridial amplitude:</td></tr>
  <tr>
  <td>
  $10^{10}A_s$: 
  </td>
  <td>
  <?php echo $as ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Spetral index:</td></tr>
  <tr>
  <td>
  $n_s$: 
  </td>
  <td>
  <?php echo $ns ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Pivot scale:</td></tr>
  <tr>
  <td>
  $k_{\rm pivot}$ (1/Mpc): 
  </td>
  <td>
  <?php echo $kpivot ?>
  </td>
  </tr>
  
  <tr><td colspan="2">Maximum multipole:</td></tr>
  <tr>
  <td>
  $\ell_{\rm max}$: 
  </td>
  <td>
  <?php echo $ellmax ?>
  </td>
  </tr>

  </table>

  </p>

  <p align="center">
  Logfile:<br>
  <?php
  echo "<embed width=\"450\" height=\"450\" src=\"runs/$fileprefix/log_compute_powerspectrum.txt\">"
  ?>
  </p>

  <p align="center">
  Plots:<br>
  <?php echo "<img src=\"https://cmb.wintherscoming.no/runs/$fileprefix/powerspectrumplot_pofk_z0.0.png\">" ?>
  <br>
  <?php if($compute_temperature_cells) { echo "<img src=\"https://cmb.wintherscoming.no/runs/$fileprefix/powerspectrumplot_cell.png\">"; } ?>
  <br>
  <?php if($compute_polarization_cells) { echo "<img src=\"https://cmb.wintherscoming.no/runs/$fileprefix/powerspectrumplot_cell_EE.png\">"; } ?>
  <br>
  <?php if($compute_polarization_cells and $compute_temperature_cells) { echo "<img src=\"https://cmb.wintherscoming.no/runs/$fileprefix/powerspectrumplot_cell_TE.png\">"; } ?>
  <br>
  <?php if($compute_corr_function) { echo "<img src=\"https://cmb.wintherscoming.no/runs/$fileprefix/powerspectrumplot_corr_z0.0.png\">"; } ?>
  <br>
  </p>

          <hr/>
        </div>
      </div>
    </div>
    </main>
  </div>

  </p>

          <hr/>
        </div>
      </div>
    </div>
    </main>
  </div>

  <!-- Include page footer from file --> 
  <?php include('footer.php'); ?>
  
  </body>
</html>

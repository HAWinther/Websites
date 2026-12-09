<!DOCTYPE html>
<html lang="en-US">

  <head>

  <!-- Include head from file --> 
  <?php include('head.php'); ?>

  <!-- Set title and description -->
  <title>Online Calculator for Recombination History in $\Lambda$CDM</title>
  <meta name="description" content="Test">

  <script type="text/javascript">

    // This function gathers parameters from text-boxes and calls the compute script
    function run(){
      
      var comments = document.getElementById('comments').value;

      // Fetch parameters from HTML inputs
      var omegak              = document.getElementById('omegak').value;
      var omegab              = document.getElementById('omegab').value;
      var omegacdm            = document.getElementById('omegacdm').value;
      var h                   = document.getElementById('h').value;
      var tcmb                = document.getElementById('tcmb').value;
      var neff                = document.getElementById('neff').value;
      var omegalambda         = 1.0 - omegab - omegacdm - omegak;
      var w_0                 = parseFloat(document.getElementById('w_0').value);
      var w_a                 = parseFloat(document.getElementById('w_a').value);
      
      var yp                  = document.getElementById('yp').value;
      var zreion              = document.getElementById('zreion').value;
      var delta_zreion        = document.getElementById('delta_zreion').value;
      var zreion_he           = document.getElementById('zreion_he').value;
      var delta_zreion_he     = document.getElementById('delta_zreion_he').value;
      var reionization        = (document.getElementById("reionization").checked == true) ? 1 : 0;
      var helium_reionization = (document.getElementById("helium_reionization").checked == true) ? 1 : 0;
      var isbot               = document.getElementById('bot').value;

      // Add recon, heliumrecon

      // Take care of special case of 0
      if(omegak == 0){ omegak = "0.0"; }
      if(omegab == 0){ omegab = "0.0"; }
      if(omegacdm == 0){ omegacdm = "0.0"; }
      if(h == 0){ h = "0.0"; }
      if(tcmb == 0){ tcmb = "0.0"; }
      if(neff == 0){ neff = "0.0"; }
      if(yp == 0){ yp = "0.0"; }
      if(zreion == 0){ zreion = "0.0"; }
      if(delta_zreion == 0){ delta_zreion = "0.0"; }
      if(zreion_he == 0){ zreion_he = "0.0"; }
      if(delta_zreion_he == 0){ delta_zreion_he = "0.0"; }

      // Compile up command / error messages
      var command = "";
      var error = "Errors in input: ";
      var valid = true;
      
      valid = false;
      error = error + " [The service is currently down due to problems with the provider] ";
      
      if(!(isbot == "no")){
        valid = false;
        error = error + " [You have to say \"no\" to being a bot] ";
      }
    
      if(omegab < 0.0 || omegab > 1.0){
        valid = false;
        error = error + " [Invalid OmegaB = " + omegab + "] ";
      }
      command = command + "omegab=" + omegab + "&";
      
      if(omegacdm < 0.0 || omegacdm > 1.0){
        valid = false;
        error = error + " [Invalid OmegaCDM = " + omegacdm + "] ";
      }
      command = command + "omegacdm=" + omegacdm + "&";
      
      if(omegalambda < 0.0 || omegalambda > 1.0){
        valid = false;
        error = error + " [Invalid OmegaLambda = " + omegalambda + "] ";
      }
      
      if(omegak < -1.0 || omegak > 1.0){
        valid = false;
        error = error + " [Invalid OmegaK = " + omegak + "] ";
      }
      command = command + "omegak=" + omegak + "&";
      
      if(tcmb < 0.0 || tcmb > 25.0){
        valid = false;
        error = error + " [Invalid TCMB = " + tcmb + " K] ";
      }
      command = command + "tcmb=" + tcmb + "&";
      
      if(h < 0.05 || h > 10.0){
        valid = false;
        error = error + " [Invalid h = " + h + "] ";
      }
      command = command + "h=" + h + "&";
      
      if(neff < 0.0 || neff > 30.0){
        valid = false;
        error = error + " [Invalid neff = " + neff + "] ";
      }
      command = command + "neff=" + neff + "&";
      
      if(w_0 < -2.0 || w_0 > 0.0){
        valid = false;
        error = error + " [Invalid w_0 = " + w_0 + "] ";
      }
      command = command + "w_0=" + w_0 + "&";
      
      if(w_a < -2.0 || w_a > 2.0){
        valid = false;
        error = error + " [Invalid w_a = " + w_a + "] ";
      }
      command = command + "w_a=" + w_a + "&";
      
      if(yp < 0.0 || yp >= 1.0){
        valid = false;
        error = error + " [Invalid yp = " + yp + "] ";
      }
      command = command + "yp=" + yp + "&";
      
      if(zreion < 0.0 || zreion >= 500.0){
        valid = false;
        error = error + " [Invalid zreion = " + zreion + "] ";
      }
      command = command + "zreion=" + zreion + "&";
      
      if(delta_zreion < 0.0 || delta_zreion >= 100.0){
        valid = false;
        error = error + " [Invalid delta_zreion = " + delta_zreion + "] ";
      }
      command = command + "delta_zreion=" + delta_zreion + "&";
      
      if(zreion_he < 0.0 || zreion_he > zreion){
        valid = false;
        error = error + " [Invalid zreion_he = " + zreion_he + "] ";
      }
      command = command + "zreion_he=" + zreion_he + "&";
      
      if(delta_zreion_he < 0.0 || delta_zreion_he >= 100.0){
        valid = false;
        error = error + " [Invalid delta_zreion_he = " + delta_zreion_he + "] ";
      }
      command = command + "delta_zreion_he=" + delta_zreion_he + "&";
      command = command + "helium_reionization=" + helium_reionization + "&";
      command = command + "reionization=" + reionization + "&";
      command = command + "comments=" + comments + "&";

      // Check if all is OK
      if(!valid){
        document.getElementById("errormsg").innerHTML = error;
      } else {
        // Call the site to do the run
        window.location.href = "calc_recombination_run.php?" + command;
      }
    }
  </script>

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
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="calc_background.php#run">1. Compute Background Evolution</a><br>
<a href="calc_recombination.php#run">2. Compute Recombination History</a><br>
<a href="calc_perturbations.php#run">3. Compute Perturbations</a><br>
<a href="calc_powerspectrum.php#run">4. Compute Powerspectrum</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="run">Compute Recombination History</h1>
</header>
<hr/>

<p>
Here you can select the cosmologically parameters and numerically compute the recombination history in $\Lambda$CDM and make some plots. NB: For Helium we use the Saha approximation and for Hydrogen we use the Peebles equation. For reionization we use the $\tanh$ model that is standard in CAMB and CLASS. The results using the fiducial parameters below can also be found <a href="runs/RecombinationFiducial" style="display: inline">here</a>.
</p>

  <p align="center">
  <table>

  <tr>
  <td colspan="2"><h3>Background parameters</h3></td>
  </tr>
  
  <tr><td colspan="2">Hubble parameter ($H_0\equiv 100\,h$ km/s/Mpc):</td></tr>
  <tr>
  <td>
  $h$: 
  </td>
  <td>  
	<input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="h" id="h" value="0.674" maxlength="10">
  </td>
  </tr>
  
  <tr><td colspan="2">Baryon density:</td></tr>
  <tr>
  <td>
  $\Omega_b$: 
  </td>
  <td>
	<input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="omegab" id="omegab" value="0.05" maxlength="10">
  </td>
  </tr>

  <tr><td colspan="2">CDM density:</td></tr>
  <tr>
  <td>
	$\Omega_{\rm CDM}$: 
  </td>
  <td>
	<input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="omegacdm" id="omegacdm" value="0.267" maxlength="10">
  </td>
  </tr>
  
  <tr><td colspan="2">Curvature density ($\Omega_k \equiv -k/H_0^2$):</td></tr>
  <tr>
  <td>
	$\Omega_k$: 
  </td>
  <td>
	<input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 ||  ((event.charCode >= 48 && event.charCode <= 57) || event.charCode == 45)))" name="omegak" id="omegak" value="0.0" maxlength="10">
  </td>
  </tr>
  
  <tr><td colspan="2">Temperature of the CMB today ($\Omega_\gamma \propto T_{\rm CMB}^4 / h^2$):</td></tr>
  <tr>
  <td>
  $T_{\rm CMB}$ (K): 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="tcmb" id="tcmb" value="2.7255" maxlength="10">
  </td>
  </tr>
  
  <tr><td colspan="2">Effective number of neutrinos ($\Omega_\nu \equiv N_{\rm eff}\frac{7}{8}\left(\frac{4}{11}\right)^{4/3}\Omega_\gamma$):</td></tr>
  <tr>
  <td>
  $N_{\rm eff}$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="neff" id="neff" value="3.046" maxlength="10">
  </td>
  </tr>

  <tr><td colspan="2">Dark energy equation of state (<a href="theory_background.php#cpl" style="display: inline">CPL</a> parametrisation) $w = w_0 + w_a(1-a)$:</td></tr>
  <tr>
  <td>
  $w_0$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || ((event.charCode >= 48 && event.charCode <= 57) || event.charCode == 45)))" name="w_0" id="w_0" value="-1.0" maxlength="10">
  </td>
  </tr>
  <tr>
  <td>
  $w_a$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || ((event.charCode >= 48 && event.charCode <= 57) || event.charCode == 45)))" name="w_a" id="w_a" value="0.0" maxlength="10">
  </td>
  </tr>

  <tr>
  <td colspan="2"><h3>Recombination parameters</h3></td>
  </tr>

  <tr><td colspan="2">Primordial helium (mass) abundance:</td></tr>
  <tr>
  <td>
  $Y_p$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="yp" id="yp" value="0.245" maxlength="10">
  </td>
  </tr>

  <script>

  function ReionCheck(){
    if(document.getElementById("reionization").checked == false){
      document.getElementById("helium_reionization").checked = false;
      document.getElementById("zreion").disabled = true;
      document.getElementById("delta_zreion").disabled = true;
      document.getElementById("zreion_he").disabled = true;
      document.getElementById("delta_zreion_he").disabled = true;
    } else {
      document.getElementById("zreion").disabled = false;
      document.getElementById("delta_zreion").disabled = false;
      if(document.getElementById("helium_reionization").checked){
        document.getElementById("zreion_he").disabled = true;
        document.getElementById("delta_zreion_he").disabled = true;
      }
    }
  }
  function HeReionCheck(){
    if(document.getElementById("helium_reionization").checked){
      document.getElementById("reionization").checked = true;
      document.getElementById("zreion").disabled = false;
      document.getElementById("delta_zreion").disabled = false;
      document.getElementById("zreion_he").disabled = false;
      document.getElementById("delta_zreion_he").disabled = false;
    } else {
      document.getElementById("zreion_he").disabled = true;
      document.getElementById("delta_zreion_he").disabled = true;
    }
  }

  </script>


  <tr>
  <td>
  Include Reionization: 
  </td>
  <td>
  <input type="checkbox" id="reionization" onclick="ReionCheck();" name="reionization" checked>
  </td>
  </tr>

  <tr><td colspan="2">Reionization (H and He) redshift:</td></tr> 
  <tr>
  <td>
  $z_{\rm reion}$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="zreion" id="zreion" value="8.0" maxlength="10">
  </td>
  </tr>
  
  <tr><td colspan="2">Reionization (H and He) redshift width:</td></tr>
  <tr>
  <td>
  $\Delta z_{\rm reion}$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="delta_zreion" id="delta_zreion" value="0.5" maxlength="10">
  </td>
  </tr>

  <tr>
  <td>
  Include He+ Reionization: 
  </td>
  <td>
  <input type="checkbox" id="helium_reionization" onclick="HeReionCheck();" name="helium_reionization" checked>
  </td>
  </tr>
  
  <tr><td colspan="2">He+ reionization redshift:</td></tr>
  <tr>
  <td>
  $z_{\rm HeReion}$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="zreion_he" id="zreion_he" value="3.5" maxlength="10">
  </td>
  </tr>
  
  <tr><td colspan="2">He+ reionization redshift width:</td></tr>
  <tr>
  <td>
  $\Delta z_{\rm HeReion}$: 
  </td>
  <td>
  <input type="text" onkeypress="return (event.charCode !=8 && event.charCode ==0 || ( event.charCode == 46 || (event.charCode >= 48 && event.charCode <= 57)))" name="delta_zreion_he" id="delta_zreion_he" value="0.5" maxlength="10">
  </td>
  </tr>
  
  <tr>
  <td colspan="2">
  Comments (if something is not working / suggestions) max 200 characters:
  </td>
  </tr>
  <tr>
  <td colspan="2">
  <textarea id="comments" name="comments" maxlength="200" rows="5" cols="40" onkeypress="return event.charCode != 38;" style="resize: none"></textarea>
  </td>
  </tr>
  <tr>
  <td>
  Are you a bot? (answer "no"): 
  </td>
  <td>
  <input type="text" onkeypress="return event.charCode != 38;" name="bot" id="bot" value="" maxlength="3">
  </td>
  </tr>
  
  </table>

  </p>

  <p>
  <button onclick="run()" id="run">Run code!</button> (can take a few seconds to load, just be patient!)
  </p>
  <p id="errormsg">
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

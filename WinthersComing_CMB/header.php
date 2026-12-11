<!-- Sticky navigation bar -->
<nav class="navbar navbar-fixed-top" role="navigation">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php">Cosmology II</a>
    </div>
    <div class="collapse navbar-collapse" id="main-nav">
      <ul class="nav navbar-nav">

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Schedule <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li class="dropdown-header">Lectures and exercises by year</li>
            <li><a href="schedule_2021.php">Spring 2021 &middot; with lecture videos</a></li>
            <li><a href="schedule_2022.php">Spring 2022</a></li>
            <li><a href="schedule_2023.php">Spring 2023</a></li>
            <li><a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v24/index.html">Spring 2024 &#8599;</a></li>
            <li><a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v25/index.html">Spring 2025 &#8599;</a></li>
            <li><a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v26/index.html">Spring 2026 &#8599;</a></li>
            <li><a href="https://www.uio.no/studier/emner/matnat/astro/AST5220/v27/index.html">Spring 2027 &#8599;</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Theory <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="theory_overview.php">Overview</a></li>
            <li><a href="theory_math.php">Mathematical tools</a></li>
            <li><a href="theory_units.php">Units &amp; conventions</a></li>
            <li><a href="theory_numerical.php">Numerical methods</a></li>
            <li class="divider"></li>
            <li><a href="theory_GR.php">General relativity</a></li>
            <li><a href="theory_background.php">M1: Background cosmology</a></li>
            <li><a href="theory_thermodynamics.php">M2: Recombination history</a></li>
            <li><a href="theory_perturbations.php">M3: Perturbations</a></li>
            <li><a href="theory_observables.php">M4: Observables</a></li>
            <li><a href="theory_nonlinear.php">M5: Non-linear structure</a></li>
            <li class="divider"></li>
            <li><a href="pdfs/ast5220_lecture_notes.pdf">Full lecture notes as a PDF book</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Milestones <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="about.php">About the project and the tools provided</a></li>
            <li><a href="https://github.com/HAWinther/AST5220-Cosmology/">Code template on GitHub &#8599;</a></li>
            <li class="divider"></li>
            <li><a href="milestone1.php">I &mdash; Background cosmology</a></li>
            <li><a href="milestone2.php">II &mdash; Recombination history</a></li>
            <li><a href="milestone3.php">III &mdash; Evolution of structure</a></li>
            <li><a href="milestone4.php">IV &mdash; CMB &amp; matter power spectra</a></li>
            <li><a href="milestone5.php">V &mdash; Non-linear structure (optional)</a></li>
            <li class="divider"></li>
            <li><a href="report.php">Writing the report and grading</a></li>
            <li><a href="calc.php">Check your results: online CMB calculator</a></li>
          </ul>
        </li>

        <li><a href="problems.php">Problems</a></li>
        <li><a href="literature.php">Literature</a></li>
        <li><a href="calc.php">Calculator</a></li>
        <li><a href="cl_explorer.php">Explore the CMB</a></li>

      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li><a class="nav-slack" href="https://join.slack.com/t/ast5220/shared_invite/zt-2be4risbb-9NECQtYNam3ysUV_ucbEHw" title="Ask questions about anything on this site or get help with the project">Ask on Slack</a></li>
      </ul>
    </div>
  </div>
</nav>

<?php if (!empty($front_page_hero)) { ?>
<!-- Front page: big CMB hero instead of the small banner -->
<?php include('hero_block.php'); ?>
<?php } else { ?>
<!-- Page banner -->
<div class="my-header-block">
  <div>
    <h1>Cosmology II</h1>
    <h3>Formation of the cosmic microwave background and structures in the Universe</h3>
    <h4>Learn the theory, build the physics intuition, and write your own CMB code</h4>
  </div>
</div>
<?php } ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title">Table of contents</h1>
</header>
<hr/>
<p class="page-toc">
<a href="index.php">Back to the main page</a><br>
<a href="#overview">1. Overview of the course</a><br>
<a href="#m1" class="toc-sub">1.1 Overview of Part I: Background Cosmology</a><br>
<a href="#m2" class="toc-sub">1.2 Overview of Part II: Recombination History</a><br>
<a href="#m3" class="toc-sub">1.3 Overview of Part III: Evolution of structure in the Universe</a><br>
<a href="#m4" class="toc-sub">1.4 Overview of Part IV: The CMB and matter power-spectra</a><br>
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="overview">Overview of the course</h1>
</header>
<hr/>

<p>
The aim of this course is to understand how the large scale structures - of both normal matter, dark matter, neutrinos and radiation - form and evolve in our Universe key and to numerically compute some key statistical observables in cosmology like the cosmic microwave background (CMB) angular power-spectrum and the matter power-spectrum. We focus on both learning how to do the theoretical calculations, implementing and solving the resulting equations numericaly and then understanding the results based on the physics that is going on. You will write up the results from your numerical project in a <a href="report.php" style="display: inline">report written as a proper research article</a> so you get experience with that. The course is split up in four milestones, each of which has a numerical project that you will hand in and which counts for 30% of the  grade in the course. The exam will this year be an oral exam (since we cannot have normal written exams) where you will get examinated on the theory and physical understanding of the things that we go through in the lectures.
</p>

<p>
Below you can find the slides (<a href="pdfs/lecture1_2026.pdf" style="display: inline">PDF</a>; <a href="pdfs/lecture1_2026.key" style="display: inline">Keynote</a>) for the first lecture in Spring 2026 if you want a more detailed overview:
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
  <h1 class="entry-title" id="m1">Milestone I: Background Cosmology</h1>
</header>
<hr/>

<p align="center">
<img src="images/background.jpg" width="30%">
<img src="images/backgroundplot_supernova.png" width="30%"><br>
</p>

<h2 class="entry-title">Theory:</h2>
<p>
<ul>
<li><a href="theory_GR.php" style="display: inline">Crash course in General Relativity</a></li>
<li><a href="https://github.com/HAWinther/LectureNotes/blob/master/Theoretical_Cosmology_Lecture_1.pdf" style="display: inline">Introduction to theoretical cosmology</a></li>
<li><a href="theory_background.php" style="display: inline">Background cosmology and the Friedmann equations</a></li>
</ul>
</p>

<p>
In this first part we will give you the basic operational knowledge of working with General Relativity in cosmology. We will go through the basics of background cosmology: redshifts, distances, times, density parameters and derive the Friedmann equations from scratch.
</p>
<h2 class="entry-title">Numerical project:</h2>
<p>
In the <a href="milestone1.php" style="display: inline">numerical project</a> we will implement the Friedmann equations and compute the conformal time and the age of the Universe. This is a minor task and is just to get you familiar with the code and how to solve differential equation.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="m2">Milestone II: Recombination History</h1>
</header>
<hr/>

<p align="center">
<img src="images/recomb_plot.jpg" width="30%"><br>
</p>

<h2 class="entry-title">Theory:</h2>
<p>
<ul>
<li><a href="theory_thermodynamics.php#thermo" style="display: inline">Thermodynamics and statistical mechanics</a></li>
<li><a href="theory_thermodynamics.php#history" style="display: inline">Thermal history of the Universe</a></li>
<li><a href="theory_thermodynamics.php#recon" style="display: inline">Recombination</a></li>
</ul>

<p>
In this part we will look at the early Universe where matter and radiation forms a hot plasma. We will go through the thermal history of the Universe leading up to the key event for us which is when electrons and protons formed atoms and the cosmic microwave background was released. We will review some basic equilibrium thermodynamics and introduce the Boltzmann formalism (distribution functions and the Boltzmann equation) allowing us to go beyond equilibrium and deal with all the different matter species and the interactions between them as dictated by quantum field theory.
</p>

<h2 class="entry-title">Numerical project:</h2>
<p>
In the <a href="milestone2.php" style="display: inline">numerical project</a> we will solve the Boltzmann equation for electrons which will give us the number density of free electrons and atoms as function of time. This will tell us when the CMB was released and the quantities we compute (optical depth for Thomson scattering) will play an important role in the next milestones. 
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="m3">Milestone III: Evolution of structure in the Universe</h1>
</header>
<hr/>

<p align="center">
<img src="images/cover_blake_BAO_pic.jpg" width="30%"><br>
</p>

<h2 class="entry-title">Theory:</h2>
<p>
<ul>
<li><a href="theory_perturbations.php" style="display: inline">Cosmological perturbation theory</a></li>
<li><a href="theory_initial.php" style="display: inline">Initial conditions and inflation</a></li>
</ul>
</p>

<p>
In this part we finally go beyond the smooth Friedmann Universe and introduce perturbations to both the metric and the matter species. We will compute the evolution equations - the Einstein-Boltzmann equations - for all species (baryons, dark matter, photons, massless neutrinos) and the metric (gravitational potentials). We will also give a brief introduction to inflation and its key predictions which is what will give us the initial conditions for our equations.
</p>

<h2 class="entry-title">Numerical project:</h2>
<p>
In the <a href="milestone3.php" style="display: inline">numerical project</a> we will solve this system of $\sim 20$ coupled differential equations describing perturbation of baryon and dark matter density and velocity, photon temperature perturbations and metric perturbations from the early Universe till today.
</p>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="m4">Milestone IV: The CMB and matter power-spectra</h1>
</header>
<hr/>

<p align="center">
<!--
<img src="images/cmbspectrum.png" width="30%">
<img src="images/matterpower.jpg" width="30%"><br>
-->
<img src="images/powerspectrumplot_cell.png" width="30%">
<img src="images/powerspectrumplot_pofk_z0.0.png" width="30%"><br>
</p>

<h2 class="entry-title">Theory:</h2>
<p>
<ul>
<li><a href="theory_observables.php#obs" style="display: inline">From perturbations to statistical observables</a></li>
<li><a href="theory_observables.php#understand" style="display: inline">Physical understanding of the observables</a></li>
</ul>
</p>

<p>
In this part we will go through how to connect the perturbations we have computed to the key statistical observables: the CMB power-spectrum and the matter power-spectrum. We will go through a key technique, line of sight integration, for computing and also understanding the CMB spectrum and we will try to understand the features in the spectra and how they change with varying cosmological parameters.  
</p>

<h2 class="entry-title">Numerical project:</h2>
<p>
In the <a href="milestone4.php" style="display: inline">numerical project</a> we will go put all the pieces together from the previous milestones and compute the theoretical predictions for the CMB angular power-spectrum and the matter power-spectrum and compare these with real observations.
</p>

<script id="pdf1">
  var url = 'pdfs/lecture1_2026.pdf';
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


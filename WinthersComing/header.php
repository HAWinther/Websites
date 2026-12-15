<!-- Sticky navigation bar: everything that used to be in the table of contents and the Links menu -->
<nav class="navbar navbar-fixed-top" role="navigation">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav" aria-label="Menu">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php">Hans A. Winther</a>
    </div>
    <div class="collapse navbar-collapse" id="main-nav">
      <ul class="nav navbar-nav">

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Research <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="index.php#about">About me</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">Papers</li>
            <li><a href="https://arxiv.org/search/?searchtype=author&amp;query=Winther%2C+H+A">arXiv &#8599;</a></li>
            <li><a href="https://inspirehep.net/authors/1288239?ui-citation-summary=true">INSPIRE-HEP &#8599;</a></li>
            <li><a href="https://scholar.google.com/citations?user=oDCHqpAAAAAJ&amp;hl=no">Google Scholar &#8599;</a></li>
            <li><a href="files/master_thesis_winther.pdf">Master thesis (2010)</a></li>
            <li><a href="files/phd_thesis_winther.pdf">PhD thesis (2013)</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">Notes</li>
            <li><a href="gravitationalredshift.php">Gravitational redshift in Einstein and Jordan frames</a></li>
            <li><a href="https://math.stackexchange.com/users/147873/winther?tab=answers&amp;sort=votes">Answers on Math StackExchange &#8599;</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Teaching <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="https://cmb.wintherscoming.no/">Cosmology II (AST5220): course site &#8599;</a></li>
            <li><a href="https://cmb.wintherscoming.no/calc.php">Online CMB calculator &#8599;</a></li>
            <li><a href="https://cmb.wintherscoming.no/cl_explorer.php">Explore the CMB &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/AST5220-Cosmology">AST5220 code template on GitHub &#8599;</a></li>
            <li class="divider"></li>
            <li><a href="https://ast1010.wintherscoming.no/">AST1010 Introduction to astronomy &#8599;</a></li>
            <li class="divider"></li>
            <li><a href="projects.php#teaching">All my teaching</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Codes <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="https://fml.wintherscoming.no/">FML: C++ library for large-scale structure &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/MG-PICOLA-PUBLIC">MG-PICOLA &#8599;</a></li>
            <li><a href="projects.php#isis">ISIS</a></li>
            <li><a href="projects.php#scalar">SCALAR</a></li>
            <li class="divider"></li>
            <li><a href="projects.php#codes">All my codes</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Poker tools <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="https://poker.wintherscoming.no/">Poker tools website &#8599;</a></li>
            <li><a href="https://poker.wintherscoming.no/equity.php">Equity calculators &#8599;</a></li>
            <li><a href="https://poker.wintherscoming.no/calculator.php?tool=icm">ICM calculator &#8599;</a></li>
            <li><a href="https://poker.wintherscoming.no/ranges.php">Ranges &#8599;</a></li>
            <li><a href="https://poker.wintherscoming.no/solvers.php">Razz and Taiwanese solvers &#8599;</a></li>
            <li><a href="https://poker.wintherscoming.no/taiwanese.php">Taiwanese trainer: natural cards and jokers &#8599;</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">Source code</li>
            <li><a href="https://github.com/HAWinther/PokerLibrary">PokerLibrary &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/PokerCFR">PokerCFR &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver &#8599;</a></li>
            <li class="divider"></li>
            <li><a href="projects.php#poker">About my poker projects</a></li>
          </ul>
        </li>

      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="feedback.php?page=<?php echo rawurlencode(substr($_SERVER['REQUEST_URI'] ?? '', 0, 500)); ?>" title="Ask a question or share feedback">Feedback</a></li>
        <li><a class="nav-github" href="https://github.com/HAWinther"><img src="images/github.png" alt="" width="16" height="16">GitHub</a></li>
      </ul>
    </div>
  </div>
</nav>
<style>
.nav-github img{width:16px;height:16px;filter:invert(1);opacity:.75;margin:-2px 7px 0 0;vertical-align:middle;}
.nav-github:hover img{opacity:1;}
.navbar .dropdown-header{font-size:11px;letter-spacing:.12em;text-transform:uppercase;color:#0d9488;font-weight:600;padding:8px 20px 4px;}
</style>

<?php if (!empty($front_page_hero)) { ?>
<!-- Front page: big hero instead of the small banner -->
<?php include('hero_block.php'); ?>
<?php } else { ?>
<!-- Page banner -->
<div class="my-header-block">
  <div>
    <img class="header-portrait" src="images/winther2.png" alt="Hans A. Winther" width="84" height="84" style="width:84px;height:84px">
    <h1>Hans A. Winther</h1>
    <h3>Theoretical cosmologist working on large-scale structure formation</h3>
    <h4>Institute of Theoretical Astrophysics, University of Oslo</h4>
  </div>
</div>
<?php } ?>

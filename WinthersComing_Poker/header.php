<!-- Sticky navigation bar -->
<nav class="navbar navbar-fixed-top" role="navigation">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav" aria-label="Menu">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php">Poker Tools</a>
    </div>
    <div class="collapse navbar-collapse" id="main-nav">
      <ul class="nav navbar-nav">

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Tools <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="equity.php">Equity engines: JavaScript &amp; C++</a></li>
            <li><a href="calculator.php?tool=icm">ICM calculator</a></li>
            <li><a href="calculator.php?tool=final-table">Final-table spot</a></li>
            <li><a href="ranges.php">Ranges</a></li>
            <li><a href="solvers.php">GTO solvers</a></li>
            <li><a href="taiwanese.php">Taiwanese poker trainer</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">In the browser (razz)</li>
            <li><a href="https://hawinther.github.io/PokerCFR/trainer.html">Razz trainer &#8599;</a></li>
            <li><a href="https://hawinther.github.io/PokerCFR/explorer.html">Razz hand explorer &#8599;</a></li>
            <li><a href="https://hawinther.github.io/PokerCFR/third_street.html">Third-street charts &#8599;</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Games <span class="caret"></span></a>
          <ul class="dropdown-menu" id="games-menu">
            <li><a href="games.php">All games and rules</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">Flop games</li>
            <li><a href="games.php#game-holdem">Texas Hold&#x27;em</a></li>
            <li><a href="games.php#game-omaha">4-card Omaha High</a></li>
            <li><a href="games.php#game-omaha5">5-card Omaha High</a></li>
            <li><a href="games.php#game-omaha6">6-card Omaha High</a></li>
            <li><a href="games.php#game-omaha_hilo">4-card Omaha Hi-Lo 8-or-better</a></li>
            <li><a href="games.php#game-omaha5_hilo">5-card Omaha Hi-Lo 8-or-better</a></li>
            <li><a href="games.php#game-omaha6_hilo">6-card Omaha Hi-Lo 8-or-better</a></li>
            <li><a href="games.php#game-omaha4_doubleboard">4-card Omaha · Double-board bomb pot</a></li>
            <li><a href="games.php#game-omaha5_doubleboard">5-card Omaha · Double-board bomb pot</a></li>
            <li><a href="games.php#game-omaha6_doubleboard">6-card Omaha · Double-board bomb pot</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">Stud games</li>
            <li><a href="games.php#game-stud">Seven-card Stud</a></li>
            <li><a href="games.php#game-stud_hilo">Seven-card Stud Hi-Lo 8-or-better</a></li>
            <li><a href="games.php#game-stud_hilo_regular">Stud Hi-Lo · No qualifier</a></li>
            <li><a href="games.php#game-razz">Razz</a></li>
            <li><a href="games.php#game-razz27">2–7 Razz</a></li>
            <li><a href="games.php#game-ostfold_razz">Østfold Razz</a></li>
            <li><a href="games.php#game-razzdugi">Razzdugi</a></li>
            <li class="divider"></li>
            <li class="dropdown-header">Draw games and Badugi</li>
            <li><a href="games.php#game-five_card_draw">Five-card Draw</a></li>
            <li><a href="games.php#game-single_draw27">2–7 Single Draw</a></li>
            <li><a href="games.php#game-triple_draw27">2–7 Triple Draw</a></li>
            <li><a href="games.php#game-badugi">Badugi</a></li>
          </ul>
        </li>

        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Code <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="https://github.com/HAWinther/PokerLibrary">PokerLibrary · C++ &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/PokerLibrary/tree/main/javascript">PokerLibrary · JavaScript &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/PokerCFR">PokerCFR &#8599;</a></li>
            <li><a href="https://github.com/HAWinther/RazzSpotSolver">Razz Spot Solver &#8599;</a></li>
          </ul>
        </li>

        <li><a href="about.php">About</a></li>

      </ul>
      <ul class="nav navbar-nav navbar-right">
        <li><a href="feedback.php?page=<?php echo rawurlencode(substr($_SERVER['REQUEST_URI'] ?? '', 0, 500)); ?>" title="Ask a question or share feedback">Feedback</a></li>
        <li><a class="nav-github" href="https://github.com/HAWinther"><img src="images/github.png" alt="" width="16" height="16">GitHub</a></li>
      </ul>
    </div>
  </div>
</nav>
<style>
#games-menu{max-height:calc(100vh - 80px);overflow-y:auto;overscroll-behavior:contain;}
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
    <h1>Poker Tools</h1>
    <h3>Equity, ranges and game-theory solvers for mixed games</h3>
    <h4>Hans A. Winther</h4>
  </div>
</div>
<?php } ?>

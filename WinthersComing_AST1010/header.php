<!-- Sticky navigation bar -->
<nav class="navbar navbar-fixed-top" role="navigation">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#main-nav" aria-label="Meny">
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
        <span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.php">AST1010</a>
    </div>
    <div class="collapse navbar-collapse" id="main-nav">
      <ul class="nav navbar-nav">
        <li><a href="index.php#quiz">Eksamenstrening</a></li>
        <li><a href="index.php#formler">Formelsamling</a></li>
        <li><a href="index.php#topplista">Topplista</a></li>
        <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">Kurset <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="index.php#om">Om kurset</a></li>
            <li><a href="https://www.uio.no/studier/emner/matnat/astro/AST1010/">Den offisielle kurssiden &#8599;</a></li>
            <li><a href="https://www.universitetsforlaget.no/astronomi-en-kosmisk-reise-1">Boka: <i>Astronomi &ndash; en kosmisk reise</i> &#8599;</a></li>
            <li><a href="https://bibsys-k.alma.exlibrisgroup.com/leganto/readinglist/lists/13732204170002204?institute=47BIBSYS_UBO&amp;auth=SAML">Pensum i Leganto &#8599;</a></li>
            <li class="divider"></li>
            <li><a href="index.php#tilbakemelding">Spørsmål / tilbakemelding</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php if (!empty($front_page_hero)) { ?>
<!-- Front page: big hero instead of the small banner (hidden by the quiz script on the other "pages") -->
<?php include('hero_block.php'); ?>
<?php } else { ?>
<!-- Page banner -->
<div class="my-header-block">
  <div>
    <h1>AST1010 Astronomi</h1>
    <h3>En kosmisk reise</h3>
    <h4>Eksamenstrening, formelsamling og topplister</h4>
  </div>
</div>
<?php } ?>

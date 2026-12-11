<!DOCTYPE html>
<html lang="no">

  <head>

  <!-- Include head from file --> 
  <?php include('head.php'); ?>

  <!-- Set title and description -->
  <title>Quiz for studenter som tar AST1010</title>
  <meta name="description" content="Quiz, AST1010, astronomi">

  </head>

  <body>

  <!-- Include page header from file --> 
  <?php $front_page_hero = true; include('header.php'); ?>

  <!-- Wrap main content to get footer to stick to bottom -->
  <div class="page-wrap">
    <main id="main" class="site-main" role="main">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12 body-text-markup">

          <!-- Include page content -->
          <?php include('index_content.php'); ?>

        </div>
      </div>
    </div>
    </main>
  </div>

  <!-- Include page footer from file --> 
  <?php include('footer.php'); ?>
  
  </body>
</html>

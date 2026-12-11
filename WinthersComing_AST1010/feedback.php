<?php
// Store a question / feedback from the quiz page in comments.txt.
// Called in the background by the quiz with ajax=1 (answers "OK" or "ERROR: ..."), or opened directly (shows a page).

$ajax = !empty($_REQUEST['ajax']);
$comments = isset($_POST['comments']) ? $_POST['comments'] : (isset($_GET['comments']) ? $_GET['comments'] : "");
$comments = trim((string) $comments);
$errormsg = "";
$notok = false;

if ($comments === "") {
  $notok = true;
  $errormsg = "tom tilbakemelding";
} else if (strlen($comments) > 10000) {
  $notok = true;
  $errormsg = "for lang tilbakemelding (maks 10000 tegn)";
} else {
  // Obtain lock
  $lockfile = "/home/5/w/wintherscoming/ast1010/lock.txt";
  $fp_lock = @fopen($lockfile, "r+");
  if (!$fp_lock || !flock($fp_lock, LOCK_EX)) {
    $notok = true;
    $errormsg = "fikk ikke lagret, prøv igjen";
    if ($fp_lock) fclose($fp_lock);
  } else {
    $commentfile = '/home/5/w/wintherscoming/ast1010/comments.txt';
    file_put_contents($commentfile, $comments . "\n====================\n", FILE_APPEND);
    flock($fp_lock, LOCK_UN);
    fclose($fp_lock);
  }
}

if ($ajax) {
  header('Content-Type: text/plain; charset=utf-8');
  echo $notok ? "ERROR: " . $errormsg : "OK";
  exit;
}
?>
<!DOCTYPE html>
<html lang="no">

  <head>

  <!-- Include head from file -->
  <?php include('head.php'); ?>

  <!-- Set title and description -->
  <title>Gi oss tilbakemelding</title>
  <meta name="description" content="Tilbakemelding på AST1010-quizen">

  </head>

  <body>

  <!-- Include page header from file -->
  <?php include('header.php'); ?>

  <div class="page-wrap">
    <main id="main" class="site-main" role="main">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12 body-text-markup">
          <div id="question">
          <?php if ($notok) { ?>
            <p class="quiz-status error"><b>Feil:</b> <?php echo htmlspecialchars($errormsg, ENT_QUOTES, 'UTF-8'); ?>.</p>
          <?php } else { ?>
            <p class="quiz-status ok"><b>Tilbakemelding lagret:</b></p>
            <p><?php echo nl2br(htmlspecialchars($comments, ENT_QUOTES, 'UTF-8')); ?></p>
          <?php } ?>
            <p><a href="index.php">Tilbake til hovedsiden</a></p>
          </div>
        </div>
      </div>
    </div>
    </main>
  </div>

  <!-- Include page footer from file -->
  <?php include('footer.php'); ?>

  </body>
</html>

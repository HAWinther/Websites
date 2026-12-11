<?php
// Store a quiz result (nick points numquestions) in results.txt for the leaderboard.
// Called in the background by the quiz with ajax=1 (answers "OK" or "ERROR: ..."), or opened directly (shows a page).

$ajax = !empty($_REQUEST['ajax']);
$errormsg = "";
$notok = false;

// Read and check the parameters. The nick ends up in results.txt and on the leaderboard,
// so only letters, digits, - and _ are allowed (no spaces: the file is space separated)
$points       = isset($_GET['points']) ? $_GET['points'] : "0";
$nick         = isset($_GET['nick']) ? trim($_GET['nick']) : "";
$time         = isset($_GET['time']) ? $_GET['time'] : "";
$numquestions = isset($_GET['numquestions']) ? $_GET['numquestions'] : "";
$control      = isset($_GET['control']) ? $_GET['control'] : "";

if ($nick === "" || $time === "" || $numquestions === "" || $control === "") {
  $notok = true;
  $errormsg = "mangler data";
} else if (!preg_match('/^[\p{L}0-9_\-]{1,16}$/u', $nick)) {
  $notok = true;
  $errormsg = "ugyldig nick (bruk bare bokstaver, tall, - og _)";
} else if (!ctype_digit((string) $points) || !ctype_digit((string) $numquestions) || !ctype_digit((string) $time)) {
  $notok = true;
  $errormsg = "ugyldige tall";
} else if ((int) $numquestions < 1 || (int) $numquestions > 10000 || (int) $points > 100 * (int) $numquestions) {
  $notok = true;
  $errormsg = "ugyldig poengsum";
} else {
  // Same check value as the quiz computes (md5 of nick, points, number of questions and time)
  $controlhash = md5($nick . ($points == 0 ? "0" : $points) . ($numquestions == 0 ? "0" : $numquestions) . ($time == 0 ? "0" : $time));
  if (!hash_equals($controlhash, (string) $control)) {
    $notok = true;
    $errormsg = "dataene er ugyldige";
  }
}

if (!$notok) {
  // Obtain lock
  $lockfile = "/home/5/w/wintherscoming/ast1010/lock.txt";
  $fp_lock = @fopen($lockfile, "r+");
  if (!$fp_lock || !flock($fp_lock, LOCK_EX)) {
    $notok = true;
    $errormsg = "fikk ikke lagret, prøv igjen";
    if ($fp_lock) fclose($fp_lock);
  } else {
    $resultfile = '/home/5/w/wintherscoming/ast1010/results.txt';
    file_put_contents($resultfile, $nick . " " . (int) $points . " " . (int) $numquestions . "\n", FILE_APPEND);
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
  <title>Lagre resultat</title>
  <meta name="description" content="Lagre resultat fra AST1010-quizen">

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
            <p class="quiz-status error"><b>Feil:</b> <?php echo htmlspecialchars($errormsg, ENT_QUOTES, 'UTF-8'); ?>. Ingenting ble lagret.</p>
          <?php } else { ?>
            <p class="quiz-status ok">Lagret! <b>Nick:</b> <?php echo htmlspecialchars($nick, ENT_QUOTES, 'UTF-8'); ?> <b>Poeng:</b> <?php echo (int) $points; ?></p>
          <?php } ?>
            <p><a href="index.php#topplista">Se topplista</a> &middot; <a href="index.php">Tilbake til hovedsiden</a></p>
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

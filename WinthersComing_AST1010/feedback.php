<?php
// Store a question / feedback from the quiz page in comments.txt (see storage.php for where) and e-mail it to us.
// Called in the background by the quiz with ajax=1 (answers "OK" or "ERROR: ..."), or opened directly (shows a page).
require __DIR__ . '/storage.php';

$ajax = !empty($_REQUEST['ajax']);
$comments = isset($_POST['comments']) ? $_POST['comments'] : (isset($_GET['comments']) ? $_GET['comments'] : "");
$comments = trim((string) $comments);
// Spam bots fill in every field; people never see the hidden "website" field. Say OK, but drop it.
$is_bot = !empty($_POST['website']);
$errormsg = "";
$notok = false;

if ($comments === "") {
  $notok = true;
  $errormsg = "tom tilbakemelding";
} else if (strlen($comments) > 10000) {
  $notok = true;
  $errormsg = "for lang tilbakemelding (maks 10000 tegn)";
} else if (!$is_bot) {
  $entry = "[" . date('Y-m-d H:i') . "]\n" . $comments . "\n====================\n";
  if (!ast_append('comments.txt', $entry)) {
    $notok = true;
    $errormsg = "fikk ikke lagret, prøv igjen";
  } else if (AST_FEEDBACK_EMAIL !== '') {
    // Best effort: the feedback is stored even if the mail can't be sent
    @mail(AST_FEEDBACK_EMAIL, '=?UTF-8?B?' . base64_encode('AST1010: ny tilbakemelding') . '?=', $comments,
          "From: AST1010-quiz <noreply@wintherscoming.no>\r\nContent-Type: text/plain; charset=UTF-8");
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

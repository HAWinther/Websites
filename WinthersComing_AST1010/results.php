<?php
// The leaderboard data for the quiz (one line per saved result: "nick points numquestions [unix time]").
// The quiz reads this instead of results.txt, which is no longer inside the site folder (see storage.php).
require __DIR__ . '/storage.php';
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');
echo ast_read('results.txt');

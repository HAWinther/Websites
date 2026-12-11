<?php
// Where the quiz keeps the leaderboard (results.txt) and the feedback (comments.txt).
//
// The files live in a folder NEXT TO the site folder, not inside it, so they can't be downloaded from the web:
//   on the server:  /home/5/w/wintherscoming/ast1010       (the site)
//                   /home/5/w/wintherscoming/ast1010_data  (this folder, made automatically on first use)
// The first time it runs it copies results.txt / comments.txt from the old place (inside the site folder) if they
// are there, so nothing is lost. After that the old copies can be deleted from the server.

define('AST_DATA_DIR', dirname(__DIR__) . '/ast1010_data');

// Feedback from the quiz is also sent here by e-mail (leave empty to only store it)
define('AST_FEEDBACK_EMAIL', 'h.a.winther@astro.uio.no');

// Full path of a data file; makes the folder and moves over the old file the first time
function ast_data_file($name) {
  if (!is_dir(AST_DATA_DIR)) @mkdir(AST_DATA_DIR, 0700, true);
  $path = AST_DATA_DIR . '/' . $name;
  $old  = __DIR__ . '/' . $name;
  if (!file_exists($path) && is_file($old) && filesize($old) > 0) @copy($old, $path);
  return $path;
}

// Append one entry under an exclusive lock on the file itself. Returns false if it could not be written.
function ast_append($name, $text) {
  $fp = @fopen(ast_data_file($name), 'a');
  if (!$fp) return false;
  $ok = flock($fp, LOCK_EX) && fwrite($fp, $text) === strlen($text);
  fflush($fp);
  flock($fp, LOCK_UN);
  fclose($fp);
  return $ok;
}

// The whole file (empty string if it does not exist yet)
function ast_read($name) {
  $path = ast_data_file($name);
  if (!is_file($path)) return '';
  $fp = @fopen($path, 'r');
  if (!$fp) return '';
  flock($fp, LOCK_SH);
  $text = stream_get_contents($fp);
  flock($fp, LOCK_UN);
  fclose($fp);
  return $text;
}

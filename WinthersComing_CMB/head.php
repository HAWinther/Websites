
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="http://gmpg.org/xfn/11">

<!-- Activating Header -->
<link rel='stylesheet' id='bootstrap-css' href='style/bootstrap.min.css?ver=3.3.6' type='text/css' media='all' />
<link rel='stylesheet' id='gcsn-style-css' href='style/theme.css?v=2026-12-11a' type='text/css' media='all' />

<link rel="icon" href="images/icon.png">
<link rel="canonical" href="#" />
<link rel='shortlink' href='#' />

<!-- Load MathJax -->
<script type="text/x-mathjax-config">
  MathJax.Hub.Config({
    tex2jax: {inlineMath: [['$','$'], ['\\(','\\)']]},
    // Break equations that are wider than the screen (phones) over several lines instead of overflowing
    CommonHTML: {linebreaks: {automatic: true}},
    "HTML-CSS": {linebreaks: {automatic: true}},
    SVG: {linebreaks: {automatic: true}}
  });
</script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.1/MathJax.js?config=TeX-MML-AM_CHTML"></script>

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-64567090-4"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
gtag('config', 'UA-64567090-4');
</script>

<?php
// Exclude my own IP's
$myip1 = "84.209.184.106";
$myip2 = "37.191.179.126";
$myip3 = "89.162.118.135";
$myip_head_work = "193.157";
$counter_file = '/home/5/w/wintherscoming/cmb/counter.txt';
$visitor_file = '/home/5/w/wintherscoming/cmb/visitor.txt';

// Remove everything that is not printable from user provided strings before we write them to the log
// (they used to be passed to the shell with exec(), which let anyone run commands on the server via the Referer header)
if (!function_exists('cmb_clean_log_field')) {
  function cmb_clean_log_field($str, $maxlen = 512) {
    $str = preg_replace('/[^\x20-\x7E]/', '', (string) $str);
    return substr(str_replace(' ', '%20', $str), 0, $maxlen);
  }
}

// Start a new session (and set it to true below to prevent logging if we just refresh)
if (session_status() === PHP_SESSION_NONE and !headers_sent()) session_start();
if (empty($_SESSION['visited'])) {
  // Fetch ip (or whatever it is) just to have a unique ID for each visitor
  $ip = $_SERVER['HTTP_CLIENT_IP'] ?? ($_SERVER['HTTP_X_FORWARDED_FOR'] ?? ($_SERVER['REMOTE_ADDR'] ?? ''));
  $ip = cmb_clean_log_field(trim(explode(',', $ip)[0]), 64);
  $ip_head = substr($ip, 0, 7);
  if ($ip != $myip1 and $ip != $myip2 and $ip != $myip3 and $ip_head != $myip_head_work) {
    // Do a page load count (total for the whole site)
    $counter = (int) @file_get_contents($counter_file) + 1;
    @file_put_contents($counter_file, $counter, LOCK_EX);
    // Add some useful user info statistics
    if ($counter < 100000) {
      $site = cmb_clean_log_field($_SERVER['REQUEST_URI'] ?? '');
      $date = date('Y-m-d H:i:s');
      $ref  = cmb_clean_log_field($_SERVER['HTTP_REFERER'] ?? '');
      @file_put_contents($visitor_file, "$ip $date $site $ref\n", FILE_APPEND | LOCK_EX);
    }
  }
}
$_SESSION['visited'] = true;
?>

<!-- Google code prettify -->
<script src="https://cdn.jsdelivr.net/gh/google/code-prettify@master/loader/run_prettify.js"></script>
<style>
  .prettyprint ol.linenums > li { list-style-type: decimal; }
</style>  

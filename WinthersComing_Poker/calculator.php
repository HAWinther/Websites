<?php
$calculator_tools = [
    'hand' => ['file' => 'index.html', 'title' => 'Hand equity'],
    'icm' => ['file' => 'icm.html', 'title' => 'ICM calculator'],
    'final-table' => ['file' => 'icm-spot.html', 'title' => 'Final-table spot']
];
$requested_tool = $_GET['tool'] ?? 'hand';
$active_tool = is_string($requested_tool) && isset($calculator_tools[$requested_tool]) ? $requested_tool : 'hand';
$calculator_tool = $calculator_tools[$active_tool];
$calculator_src = 'calculator/' . $calculator_tool['file'] . '?embed=1';
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
<?php include('head.php'); ?>
<title><?php echo htmlspecialchars($calculator_tool['title'], ENT_QUOTES, 'UTF-8'); ?> | Poker Tools</title>
<meta name="description" content="Poker hand equity, tournament ICM and final-table calculators on your device">
</head>
<body>
<?php include('header.php'); ?>
<div class="page-wrap">
<main id="main" class="site-main" role="main">
<div class="container calculator-page">
<?php include('calculator_nav.php'); ?>
<iframe id="poker-calculator" class="calculator-frame" title="<?php echo htmlspecialchars($calculator_tool['title'], ENT_QUOTES, 'UTF-8'); ?>" src="<?php echo htmlspecialchars($calculator_src, ENT_QUOTES, 'UTF-8'); ?>"></iframe>
</div>
</main>
</div>
<?php include('footer.php'); ?>
<script>
(function () {
  const frame = document.getElementById('poker-calculator');
  const source = <?php echo json_encode($calculator_src); ?>;
  function loadFragment() { const url = new URL(source, location.href); url.hash = location.hash; if (frame.src !== url.href) frame.src = url.href; }
  loadFragment(); window.addEventListener('hashchange', loadFragment);
  window.addEventListener('message', function (event) {
    if (event.origin !== location.origin || event.source !== frame.contentWindow || event.data?.type !== 'poker-tools-height') return;
    const height = Number(event.data.height);
    if (Number.isFinite(height) && height >= 100 && height <= 100000) frame.style.height = Math.ceil(height) + 'px';
  });
})();
</script>
</body>
</html>

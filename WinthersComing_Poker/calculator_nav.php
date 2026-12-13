<nav class="calculator-tabs" aria-label="Calculators">
<?php
$calculator_tabs = ['hand' => 'Hand equity', 'icm' => 'ICM calculator', 'final-table' => 'Final-table spot'];
foreach ($calculator_tabs as $key => $label) {
    $url = 'calculator.php' . ($key === 'hand' ? '' : '?tool=' . $key);
    $current = (($active_tool ?? 'hand') === $key) ? ' aria-current="page"' : '';
    echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"' . $current . '>' . $label . '</a>';
}
?>
</nav>

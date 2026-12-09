<style>
.stat-table, .stat-table th, .stat-table td {
  border: 1px solid #e2e8f0;
}
</style>

<hr/>
<header class="entry-header text-center">
  <h1 class="entry-title" id="Paper">Statistics (From 9th of February)</h1>
</header>
<hr/>

<p>
<?php
$count1 = file_get_contents('/home/5/w/wintherscoming/cmb/counter.txt');
echo "[cmb] has had " . (int) $count1 . " visitors";
?>
</p>

<div class="table-scroll">
<table class="stat-table">
<tr>
<td><b>Date:</b></td>
<td><b>Time:</b></td>
<td><b>Site:</b></td>
<td><b>Referal:</b></td>
<td><b>ID:</b></td>
</tr>
<?php
$input = file('/home/5/w/wintherscoming/cmb/visitor.txt');
foreach ($input as $rowIndex => $line)
{
    // Skip header.
    if ($rowIndex == 0)
        continue;

    // Trim any unwanted leading whitespace, so the resulting array starts with a usable value.
    // preg_split() will split the line on whitespace, and return an array of all column values.
    $cols = preg_split('/[\s]+/', trim($line));

    // You can now read out the array of column values however you see fit.
    $ip = $cols[0] ?? '';
    $date = $cols[1] ?? '';
    $time = $cols[2] ?? '';
    $site = $cols[3] ?? '';
    $ref = $cols[4] ?? '';
    $id = hash("crc32", $ip, false);

    // The log holds URLs and referrers sent by visitors: escape them so they can't inject HTML/JavaScript here
    $e = function($x) { return htmlspecialchars((string) $x, ENT_QUOTES, 'UTF-8'); };
    echo "<tr><td>{$e($date)}</td><td>{$e($time)}</td><td>{$e($site)}</td><td>{$e($ref)}</td><td>{$e($id)}</td></tr>\n";
}
?>
</table>
</div>

<p>
<?php
$count3 = file_get_contents('/home/5/w/wintherscoming/www/counter.txt');
echo "[www] has had " . (int) $count3 . " visitors";
?>
</p>

<div class="table-scroll">
<table class="stat-table">
<tr>
<td><b>Date:</b></td>
<td><b>Time:</b></td>
<td><b>Site:</b></td>
<td><b>Referal:</b></td>
<td><b>ID:</b></td>
</tr>
<?php
$input = file('/home/5/w/wintherscoming/www/visitor.txt');
foreach ($input as $rowIndex => $line)
{
    // Skip header.
    if ($rowIndex == 0)
        continue;

    // Trim any unwanted leading whitespace, so the resulting array starts with a usable value.
    // preg_split() will split the line on whitespace, and return an array of all column values.
    $cols = preg_split('/[\s]+/', trim($line));

    // You can now read out the array of column values however you see fit.
    $ip = $cols[0] ?? '';
    $date = $cols[1] ?? '';
    $time = $cols[2] ?? '';
    $site = $cols[3] ?? '';
    $ref = $cols[4] ?? '';
    $id = hash("crc32", $ip, false);

    // The log holds URLs and referrers sent by visitors: escape them so they can't inject HTML/JavaScript here
    $e = function($x) { return htmlspecialchars((string) $x, ENT_QUOTES, 'UTF-8'); };
    echo "<tr><td>{$e($date)}</td><td>{$e($time)}</td><td>{$e($site)}</td><td>{$e($ref)}</td><td>{$e($id)}</td></tr>\n";
}
?>
</table>
</div>

<p>
<?php
$count2 = file_get_contents('/home/5/w/wintherscoming/fml/counter.txt');
echo "[fml] has had " . (int) $count2 . " visitors";
?>
</p>

<div class="table-scroll">
<table class="stat-table">
<tr>
<td><b>Date:</b></td>
<td><b>Time:</b></td>
<td><b>Site:</b></td>
<td><b>Referal:</b></td>
<td><b>ID:</b></td>
</tr>
<?php
$input = file('/home/5/w/wintherscoming/fml/visitor.txt');
foreach ($input as $rowIndex => $line)
{
    // Skip header.
    if ($rowIndex == 0)
        continue;

    // Trim any unwanted leading whitespace, so the resulting array starts with a usable value.
    // preg_split() will split the line on whitespace, and return an array of all column values.
    $cols = preg_split('/[\s]+/', trim($line));

    // You can now read out the array of column values however you see fit.
    $ip = $cols[0] ?? '';
    $date = $cols[1] ?? '';
    $time = $cols[2] ?? '';
    $site = $cols[3] ?? '';
    $ref = $cols[4] ?? '';
    $id = hash("crc32", $ip, false);

    // The log holds URLs and referrers sent by visitors: escape them so they can't inject HTML/JavaScript here
    $e = function($x) { return htmlspecialchars((string) $x, ENT_QUOTES, 'UTF-8'); };
    echo "<tr><td>{$e($date)}</td><td>{$e($time)}</td><td>{$e($site)}</td><td>{$e($ref)}</td><td>{$e($id)}</td></tr>\n";
}
?>
</table>
</div>

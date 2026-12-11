<?php
// The visitor statistics for all four sites are now in GoatCounter (see head.php), so this page just sends you there.
// The old counter.txt / visitor.txt logs are no longer written.
header('Location: https://wintherscoming.goatcounter.com/', true, 302);
exit;

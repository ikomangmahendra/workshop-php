<?php
// Session 0: just proving PHP + the pdo_mysql extension are working.
// We'll replace this with a real front controller in Session 11.

$phpVersion = PHP_VERSION;
$pdoMysqlLoaded = extension_loaded('pdo_mysql') ? 'yes' : 'no';
?>
<!doctype html>
<html>
<head><title>Environment check</title></head>
<body>
    <h1>Environment check</h1>
    <p>PHP version: <?= htmlspecialchars($phpVersion) ?></p>
    <p>pdo_mysql extension loaded: <?= htmlspecialchars($pdoMysqlLoaded) ?></p>
</body>
</html>

<?php
session_start();
session_destroy();
header('Location: /CRYPTO/index.php');
exit;
?>

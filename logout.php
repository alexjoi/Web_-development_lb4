<?php
session_start();
session_unset();
session_destroy();

header("Location: page2.php");
exit;
?>
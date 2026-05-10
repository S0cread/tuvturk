<?php
session_start();
session_destroy();
header('Location: yarrak.php');
exit;
?> 
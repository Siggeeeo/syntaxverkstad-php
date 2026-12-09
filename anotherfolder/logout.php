<?php
session_start();

$_SESSION = [];
session_destroy();

header('Location: ../12_sessions.php');
exit;
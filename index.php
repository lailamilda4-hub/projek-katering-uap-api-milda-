<?php
require_once __DIR__.'/config/bootstrap.php';
if(!empty($_SESSION['user'])&&session_role()==='admin'){header('Location: dashboard.php');exit;}
header('Location: pelanggan.php');exit;

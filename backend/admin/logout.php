<?php require dirname(__DIR__).'/bootstrap.php'; if(($_SESSION['role']??'')==='admin'){$_SESSION=[];session_regenerate_id(true);}header('Location: index.php');exit;

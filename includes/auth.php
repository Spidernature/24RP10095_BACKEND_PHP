<?php require_once __DIR__.'/config.php';
function require_login(){if(!isset($_SESSION['user'])){header('Location: /digital_library/login.php');exit;}}
function require_admin(){if(!isset($_SESSION['user'])||$_SESSION['user']['role']!=='admin'){http_response_code(403);echo 'Forbidden';exit;}}
function require_student(){if(!isset($_SESSION['user'])||$_SESSION['user']['role']!=='student'){http_response_code(403);echo 'Forbidden';exit;}}
?>

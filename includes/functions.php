<?php
function input($key){return isset($_POST[$key])?trim($_POST[$key]):'';}
function get_q($key){return isset($_GET[$key])?trim($_GET[$key]):'';}
function redirect($path){header("Location: $path");exit;}
function is_logged_in(){return isset($_SESSION['user']);}
function is_admin(){return is_logged_in() && $_SESSION['user']['role']==='admin';}
?>

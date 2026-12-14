<?php
if(session_status()===PHP_SESSION_NONE) session_start();
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function login_required(){ if(empty($_SESSION['user_id'])){ header('Location:/CivicReport/login.php'); exit; } }
function admin_required(){ login_required(); if(($_SESSION['role']??'')!=='admin'){ http_response_code(403); exit('Access denied'); } }

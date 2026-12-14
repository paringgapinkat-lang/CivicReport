<?php require 'config/database.php'; require 'includes/auth.php'; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
$name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pw=$_POST['password']??'';
if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<8)$error='Enter a name, valid email, and password of at least 8 characters.';
else { try{$q=$pdo->prepare('INSERT INTO users(name,email,password) VALUES(?,?,?)');$q->execute([$name,$email,password_hash($pw,PASSWORD_DEFAULT)]);header('Location:login.php?registered=1');exit;}catch(PDOException $e){$error='Email already registered.';} }
}
$pageTitle='Register'; require 'includes/header.php'; ?>
<div class="auth"><section class="card"><p class="eyebrow">CITIZEN PORTAL</p><h1>Create account</h1><?php if($error): ?><p class="alert"><?= h($error) ?></p><?php endif; ?><form method="post"><label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><button>Create account</button></form><p>Already registered? <a href="login.php">Sign in</a></p></section></div><?php require 'includes/footer.php'; ?>
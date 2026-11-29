<?php
require_once __DIR__ . '/../config/app.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $email=strtolower(trim($_POST['email']??'')); $password=$_POST['password']??'';
    $q=db()->prepare("SELECT id,name,email,phone,password_hash,role FROM users WHERE email=?");
    $q->execute([$email]); $u=$q->fetch();
    if($u && password_verify($password,$u['password_hash'])) {
        session_regenerate_id(true); unset($u['password_hash']); $_SESSION['user']=$u;
        redirect($u['role']==='admin'?'admin.php':'index.php');
    }
    flash('Invalid email or password.','error');
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Login</title></head><body><header><div class="brand">USTED<span> RIDE</span></div><nav><a href="index.php">Home</a><a href="register.php">Register</a></nav></header><main><div class="card"><h2>Sign in</h2><?php show_flash(); ?><form method="post"><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn">Login</button></form></div></main></body></html>

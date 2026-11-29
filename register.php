<?php
require_once __DIR__ . '/../config/app.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??''));
    $phone=trim($_POST['phone']??''); $password=$_POST['password']??'';
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) {
        flash('Enter a name, valid email and password of at least 8 characters.','error');
    } else {
        try {
            $q=db()->prepare("INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?, 'student')");
            $q->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);
            flash('Registration successful. Please log in.'); redirect('login.php');
        } catch(PDOException $e) { flash('That email address may already be registered.','error'); }
    }
}
?><!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/style.css"><title>Register</title></head><body><header><div class="brand">USTED<span> RIDE</span></div><nav><a href="index.php">Home</a><a href="login.php">Login</a></nav></header><main><div class="card"><h2>Create student account</h2><?php show_flash(); ?><form method="post"><label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Phone number (with country code for SMS)<input name="phone" placeholder="+233..."></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn">Register</button></form></div></main></body></html>

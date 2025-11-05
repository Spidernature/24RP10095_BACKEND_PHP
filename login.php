<?php require __DIR__.'/includes/config.php'; require __DIR__.'/includes/functions.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $email=input('email');$password=input('password');
  if($email===''||$password===''){$errors[]='Email and password required';}
  else{
    $stmt=$pdo->prepare('SELECT id,username,email,password_hash,student_id,role FROM users WHERE email=?');
    $stmt->execute([$email]);
    $user=$stmt->fetch();
    if($user && password_verify($password,$user['password_hash'])){
      session_regenerate_id(true);
      $_SESSION['user']=$user;
      if($user['role']==='admin'){
        redirect('/digital_library/admin/dashboard.php');
      } else {
        redirect('/digital_library/dashboard.php');
      }
    } else {$errors[]='Invalid credentials';}
  }
}
require __DIR__.'/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5">
    <h3 class="mb-3">Login</h3>
    <?php if($errors): ?><div class="alert alert-danger"><?php echo implode('<br>',array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
    <form method="post" class="needs-validation" novalidate>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
      <button class="btn btn-primary" type="submit">Login</button>
    </form>
  </div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>

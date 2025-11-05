<?php require __DIR__.'/includes/header.php';
$errors=[];$success='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $username=input('username');$email=input('email');$student_id=input('student_id');$password=input('password');$confirm=input('confirm');
  if($username===''||$email===''||$student_id===''||$password===''){$errors[]='All fields are required';}
  if($password!==$confirm){$errors[]='Passwords do not match';}
  if(!filter_var($email,FILTER_VALIDATE_EMAIL)){$errors[]='Invalid email';}
  if(!$errors){
    $stmt=$pdo->prepare('SELECT id FROM users WHERE email=? OR student_id=?');
    $stmt->execute([$email,$student_id]);
    if($stmt->fetch()){$errors[]='Email or Student ID already exists';}
    else{
      $hash=password_hash($password,PASSWORD_DEFAULT);
      $ins=$pdo->prepare('INSERT INTO users(username,email,password_hash,student_id,role) VALUES (?,?,?,?,?)');
      $ins->execute([$username,$email,$hash,$student_id,'student']);
      $success='Registration successful. You can login now.';
    }
  }
}
?>
<div class="row justify-content-center">
  <div class="col-md-6">
    <h3 class="mb-3">Student Registration</h3>
    <?php if($errors): ?><div class="alert alert-danger"><?php echo implode('<br>',array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
    <form method="post" class="needs-validation" novalidate>
      <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Student ID</label><input name="student_id" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" minlength="6" required></div>
      <div class="mb-3"><label class="form-label">Confirm Password</label><input type="password" name="confirm" class="form-control" minlength="6" required></div>
      <button class="btn btn-primary" type="submit">Register</button>
    </form>
  </div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>

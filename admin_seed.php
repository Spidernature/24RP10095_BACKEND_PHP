<?php
require __DIR__.'/includes/config.php';
// Idempotent admin seed: creates an admin if not exists
$email = 'admin@library.local';
$username = 'Admin';
$student_id = 'ADM001';
$role = 'admin';

try {
  $stmt = $pdo->prepare('SELECT id FROM users WHERE email=? OR student_id=?');
  $stmt->execute([$email,$student_id]);
  if(!$stmt->fetch()){
    $hash = password_hash('admin123', PASSWORD_DEFAULT);
    $ins = $pdo->prepare('INSERT INTO users(username,email,password_hash,student_id,role) VALUES(?,?,?,?,?)');
    $ins->execute([$username,$email,$hash,$student_id,$role]);
    echo "Admin user created: $email / admin123";
  } else {
    echo 'Admin already exists. No changes made.';
  }
} catch(Exception $e){
  http_response_code(500);
  echo 'Seeding failed';
}

<?php require __DIR__.'/includes/config.php'; require __DIR__.'/includes/auth.php'; require_login();
$uid=$_SESSION['user']['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $book_id=(int)($_POST['book_id']??0);
  $pdo->beginTransaction();
  $s=$pdo->prepare('SELECT id FROM borrowed_books WHERE student_id=? AND book_id=? AND return_date IS NULL FOR UPDATE');
  $s->execute([$uid,$book_id]);
  $br=$s->fetch();
  if($br){
    $u=$pdo->prepare('UPDATE borrowed_books SET return_date=NOW() WHERE id=?');
    $u->execute([$br['id']]);
    $b=$pdo->prepare('UPDATE books SET available=1 WHERE book_id=?');
    $b->execute([$book_id]);
    $pdo->commit();
  } else { $pdo->rollBack(); }
}
header('Location: /digital_library/dashboard.php');
exit;

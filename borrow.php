<?php require __DIR__.'/includes/config.php'; require __DIR__.'/includes/auth.php'; require_login();
$uid=$_SESSION['user']['id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $book_id=(int)($_POST['book_id']??0);
  $pdo->beginTransaction();
  $s=$pdo->prepare('SELECT available FROM books WHERE book_id=? FOR UPDATE');
  $s->execute([$book_id]);
  $book=$s->fetch();
  if(!$book||!$book['available']){ $pdo->rollBack(); $_SESSION['flash_error']='Book unavailable'; header('Location: /digital_library/books.php'); exit; }
  $i=$pdo->prepare('INSERT INTO borrowed_books(student_id,book_id) VALUES(?,?)');
  $i->execute([$uid,$book_id]);
  $u=$pdo->prepare('UPDATE books SET available=0 WHERE book_id=?');
  $u->execute([$book_id]);
  $pdo->commit();
}
header('Location: /digital_library/dashboard.php');
exit;

<?php require __DIR__.'/../includes/header.php'; require __DIR__.'/../includes/auth.php'; require_admin();
$id=(int)($_GET['id']??0);
if($id){$stmt=$pdo->prepare('DELETE FROM books WHERE book_id=?');$stmt->execute([$id]);}
header('Location: /digital_library/admin/books.php');
exit;

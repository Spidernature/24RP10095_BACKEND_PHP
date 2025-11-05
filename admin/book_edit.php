<?php require __DIR__.'/../includes/auth.php'; require_admin(); require __DIR__.'/../includes/header.php';
$id=(int)($_GET['id']??0);
$book=$pdo->prepare('SELECT * FROM books WHERE book_id=?');$book->execute([$id]);$book=$book->fetch();
if(!$book){http_response_code(404); echo 'Not found'; require __DIR__.'/../includes/footer.php'; exit;}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=input('title');$author=input('author');$category=input('category');$available=(int)($_POST['available']??0);
  if($title===''||$author===''||$category===''){$errors[]='All fields are required';}
  if(!$errors){$stmt=$pdo->prepare('UPDATE books SET title=?,author=?,category=?,available=? WHERE book_id=?');$stmt->execute([$title,$author,$category,$available,$id]); header('Location: /digital_library/admin/books.php'); exit;}
}
?>
<h3 class="mb-3">Edit Book</h3>
<?php if($errors): ?><div class="alert alert-danger"><?php echo implode('<br>',array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
<form method="post" class="needs-validation" novalidate>
  <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Author</label><input name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Category</label><input name="category" class="form-control" value="<?php echo htmlspecialchars($book['category']); ?>" required></div>
  <div class="mb-3"><label class="form-label">Availability</label>
    <select name="available" class="form-select">
      <option value="1" <?php echo $book['available']? 'selected':''; ?>>Available</option>
      <option value="0" <?php echo !$book['available']? 'selected':''; ?>>Borrowed</option>
    </select>
  </div>
  <button class="btn btn-primary">Update</button>
  <a href="/digital_library/admin/books.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require __DIR__.'/../includes/footer.php'; ?>

<?php require __DIR__.'/../includes/auth.php'; require_admin(); require __DIR__.'/../includes/header.php';
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title=input('title');$author=input('author');$category=input('category');
  if($title===''||$author===''||$category===''){$errors[]='All fields are required';}
  if(!$errors){$stmt=$pdo->prepare('INSERT INTO books(title,author,category,available) VALUES(?,?,?,1)');$stmt->execute([$title,$author,$category]); header('Location: /digital_library/admin/books.php'); exit;}
}
?>
<h3 class="mb-3">Add Book</h3>
<?php if($errors): ?><div class="alert alert-danger"><?php echo implode('<br>',array_map('htmlspecialchars',$errors)); ?></div><?php endif; ?>
<form method="post" class="needs-validation" novalidate>
  <div class="mb-3"><label class="form-label">Title</label><input name="title" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Author</label><input name="author" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Category</label><input name="category" class="form-control" required></div>
  <button class="btn btn-primary">Save</button>
  <a href="/digital_library/admin/books.php" class="btn btn-secondary">Cancel</a>
</form>
<?php require __DIR__.'/../includes/footer.php'; ?>

<?php require __DIR__.'/includes/header.php';
$q=trim(get_q('q'));$cat=trim(get_q('cat'));
$sql='SELECT * FROM books WHERE 1';$params=[];
if($q!==''){ $sql.=' AND (title LIKE ? OR author LIKE ?)'; $params[]="%$q%"; $params[]="%$q%"; }
if($cat!==''){ $sql.=' AND category=?'; $params[]=$cat; }
$sql.=' ORDER BY title ASC';
$stmt=$pdo->prepare($sql);$stmt->execute($params);$books=$stmt->fetchAll();
$cats=$pdo->query('SELECT DISTINCT category FROM books ORDER BY category')->fetchAll();
?>
<h3 class="mb-3">Books</h3>
<form class="row g-2 mb-3" method="get">
  <div class="col-md-6"><input name="q" value="<?php echo htmlspecialchars($q); ?>" class="form-control" placeholder="Search title or author"></div>
  <div class="col-md-4">
    <select name="cat" class="form-select">
      <option value="">All Categories</option>
      <?php foreach($cats as $c): $v=$c['category']; ?>
        <option value="<?php echo htmlspecialchars($v); ?>" <?php echo $cat===$v?'selected':''; ?>><?php echo htmlspecialchars($v); ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="col-md-2 d-grid"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>#</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th></th></tr></thead>
  <tbody>
    <?php foreach($books as $b): ?>
    <tr>
      <td><?php echo (int)$b['book_id']; ?></td>
      <td><?php echo htmlspecialchars($b['title']); ?></td>
      <td><?php echo htmlspecialchars($b['author']); ?></td>
      <td><?php echo htmlspecialchars($b['category']); ?></td>
      <td><?php echo $b['available']?'<span class="badge bg-success">Available</span>':'<span class="badge bg-secondary">Borrowed</span>'; ?></td>
      <td class="text-end">
        <?php if(isset($_SESSION['user']) && $_SESSION['user']['role']==='student' && $b['available']): ?>
        <form method="post" action="/digital_library/borrow.php" class="d-inline">
          <input type="hidden" name="book_id" value="<?php echo (int)$b['book_id']; ?>">
          <button class="btn btn-sm btn-primary">Borrow</button>
        </form>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>

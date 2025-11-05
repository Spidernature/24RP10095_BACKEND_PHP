<?php require __DIR__.'/includes/auth.php'; require_student(); require __DIR__.'/includes/header.php';
$uid=$_SESSION['user']['id'];
$stmt=$pdo->prepare('SELECT b.book_id,b.title,b.author,bb.borrow_date,bb.return_date FROM borrowed_books bb JOIN books b ON b.book_id=bb.book_id WHERE bb.student_id=? ORDER BY bb.borrow_date DESC');
$stmt->execute([$uid]);
$rows=$stmt->fetchAll();
?>
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3">
  <div class="col-lg-8">
    <div class="card"><div class="card-header">My Borrowed Books</div><div class="card-body p-0">
      <div class="table-responsive">
      <table class="table table-striped mb-0">
        <thead><tr><th>Title</th><th>Author</th><th>Borrowed</th><th>Returned</th><th class="text-end">Action</th></tr></thead>
        <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="5" class="text-center">No records</td></tr>
        <?php else: foreach($rows as $r): ?>
          <tr>
            <td><?php echo htmlspecialchars($r['title']); ?></td>
            <td><?php echo htmlspecialchars($r['author']); ?></td>
            <td><?php echo htmlspecialchars($r['borrow_date']); ?></td>
            <td><?php echo $r['return_date']?htmlspecialchars($r['return_date']):'<span class="badge bg-warning">Not returned</span>'; ?></td>
            <td class="text-end">
              <?php if(!$r['return_date']): ?>
              <form method="post" action="/digital_library/return.php" class="d-inline">
                <input type="hidden" name="book_id" value="<?php echo (int)$r['book_id']; ?>">
                <button class="btn btn-sm btn-outline-secondary">Return</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
      </div>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card"><div class="card-body">
      <h5 class="card-title mb-1">Hello, <?php echo htmlspecialchars($_SESSION['user']['username']); ?></h5>
      <div class="text-muted">ID: <?php echo htmlspecialchars($_SESSION['user']['student_id']); ?></div>
      <a href="/digital_library/books.php" class="btn btn-primary mt-3">Browse Books</a>
    </div></div>
  </div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>

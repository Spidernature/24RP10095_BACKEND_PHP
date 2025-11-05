<?php require __DIR__.'/../includes/header.php'; require __DIR__.'/../includes/auth.php'; require_admin();
$stats = [
  'books' => (int)$pdo->query('SELECT COUNT(*) as c FROM books')->fetch()['c'],
  'available' => (int)$pdo->query('SELECT COUNT(*) as c FROM books WHERE available=1')->fetch()['c'],
  'borrowed' => (int)$pdo->query('SELECT COUNT(*) as c FROM borrowed_books WHERE return_date IS NULL')->fetch()['c'],
  'students' => (int)$pdo->query("SELECT COUNT(*) as c FROM users WHERE role='student'")->fetch()['c'],
];
$recent = $pdo->query('SELECT bb.borrow_date, u.username, b.title FROM borrowed_books bb JOIN users u ON u.id=bb.student_id JOIN books b ON b.book_id=bb.book_id ORDER BY bb.borrow_date DESC LIMIT 10')->fetchAll();
?>
<div class="py-3 px-3 bg-dark text-white rounded mb-4">
  <h3 class="mb-1">Admin Dashboard</h3>
  <div class="text-white-50">Manage books and oversee borrowing activity</div>
</div>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Total Books</div><div class="h4 mb-0"><?php echo $stats['books']; ?></div></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Available</div><div class="h4 mb-0 text-success"><?php echo $stats['available']; ?></div></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Borrowed (Active)</div><div class="h4 mb-0 text-warning"><?php echo $stats['borrowed']; ?></div></div></div></div>
  <div class="col-md-3"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Students</div><div class="h4 mb-0"><?php echo $stats['students']; ?></div></div></div></div>
</div>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h5 class="mb-0">Recent Borrowing</h5>
  <a href="/digital_library/admin/books.php" class="btn btn-primary">Manage Books</a>
</div>
<div class="card"><div class="card-body p-0">
  <div class="table-responsive">
  <table class="table table-striped mb-0 align-middle">
    <thead><tr><th>Borrow Date</th><th>Student</th><th>Book</th></tr></thead>
    <tbody>
      <?php if(!$recent): ?>
        <tr><td colspan="3" class="text-center">No records</td></tr>
      <?php else: foreach($recent as $r): ?>
        <tr>
          <td><?php echo htmlspecialchars($r['borrow_date']); ?></td>
          <td><?php echo htmlspecialchars($r['username']); ?></td>
          <td><?php echo htmlspecialchars($r['title']); ?></td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>
  </div>
</div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>

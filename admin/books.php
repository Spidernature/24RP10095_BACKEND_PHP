<?php require __DIR__.'/../includes/auth.php'; require_admin(); require __DIR__.'/../includes/header.php';
$books=$pdo->query('SELECT * FROM books ORDER BY book_id DESC')->fetchAll();
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h3 class="mb-0">Manage Books</h3><a href="/digital_library/admin/book_create.php" class="btn btn-primary">Add Book</a></div>
<div class="table-responsive">
<table class="table table-striped align-middle">
  <thead><tr><th>#</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
  <tbody>
    <?php foreach($books as $b): ?>
    <tr>
      <td><?php echo (int)$b['book_id']; ?></td>
      <td><?php echo htmlspecialchars($b['title']); ?></td>
      <td><?php echo htmlspecialchars($b['author']); ?></td>
      <td><?php echo htmlspecialchars($b['category']); ?></td>
      <td><?php echo $b['available']?'<span class="badge bg-success">Available</span>':'<span class="badge bg-secondary">Borrowed</span>'; ?></td>
      <td class="text-end">
        <a class="btn btn-sm btn-outline-secondary" href="/digital_library/admin/book_edit.php?id=<?php echo (int)$b['book_id']; ?>">Edit</a>
        <a class="btn btn-sm btn-outline-danger" href="/digital_library/admin/book_delete.php?id=<?php echo (int)$b['book_id']; ?>" onclick="return confirm('Delete this book?')">Delete</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>

<?php
require __DIR__.'/includes/config.php';
require __DIR__.'/includes/functions.php';
if (is_logged_in()) {
  if (is_admin()) {
    redirect('/digital_library/admin/dashboard.php');
  } else {
    redirect('/digital_library/dashboard.php');
  }
}
require __DIR__.'/includes/header.php';
?>
<section class="hero rounded-3 p-5 mb-5 text-center text-white">
  <div class="row align-items-center g-4">
    <div class="col-lg-7 mx-auto">
      <h1 class="display-5 fw-bold mb-3">RP Karongi Library</h1>
      <p class="lead mb-4">Discover, borrow, and learn — all in one place. Register as a student or sign in as an admin to manage the collection.</p>
      <div class="d-flex flex-wrap gap-2 justify-content-center">
        <a href="/digital_library/login.php?role=student" class="btn btn-light btn-lg px-4">Student Login</a>
        <a href="/digital_library/login.php?role=admin" class="btn btn-outline-light btn-lg px-4">Admin Login</a>
        <a href="/digital_library/register.php" class="btn btn-success btn-lg px-4">Create Account</a>
      </div>
    </div>
  </div>
  <div class="mt-4 small text-white-50">Offline • Fast • Secure</div>
  
</section>

<section class="mb-5">
  <div class="row g-4">
    <div class="col-md-4">
      <div class="card feature-card h-100">
        <div class="card-body">
          <h5 class="card-title">Browse Books</h5>
          <p class="card-text">Search and filter available books by title, author, and category.</p>
          <a class="btn btn-outline-primary" href="/digital_library/books.php">Explore</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card feature-card h-100">
        <div class="card-body">
          <h5 class="card-title">Borrow Online</h5>
          <p class="card-text">Request a book instantly and track your borrowing history.</p>
          <a class="btn btn-outline-primary" href="/digital_library/login.php?role=student">Start Borrowing</a>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card feature-card h-100">
        <div class="card-body">
          <h5 class="card-title">Admin Management</h5>
          <p class="card-text">Add, edit, or remove books and oversee library activity.</p>
          <a class="btn btn-outline-primary" href="/digital_library/login.php?role=admin">Manage Library</a>
        </div>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="row text-center g-4">
    <div class="col-6 col-md-3">
      <div class="stat-box p-3 rounded">
        <div class="h4 mb-0">Offline</div>
        <div class="text-muted small">Bootstrap Local</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-box p-3 rounded">
        <div class="h4 mb-0">Secure</div>
        <div class="text-muted small">Hashed Passwords</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-box p-3 rounded">
        <div class="h4 mb-0">Fast</div>
        <div class="text-muted small">Local MySQL</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="stat-box p-3 rounded">
        <div class="h4 mb-0">Responsive</div>
        <div class="text-muted small">Mobile-ready UI</div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>

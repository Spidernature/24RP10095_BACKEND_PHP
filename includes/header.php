<?php require_once __DIR__.'/config.php'; require_once __DIR__.'/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>RP Karongi Library</title>
<link rel="stylesheet" href="/digital_library/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="/digital_library/assets/css/custom.css">
<?php $is_admin_page = (strpos($_SERVER['SCRIPT_NAME'], '/digital_library/admin/') !== false); ?>
<?php if($is_admin_page): ?>
<link rel="stylesheet" href="/digital_library/assets/css/admin.css">
<?php endif; ?>
</head>
<body class="<?php echo $is_admin_page ? 'admin' : ''; ?>">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand" href="/digital_library/index.php">Library</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/digital_library/index.php">Home</a></li>
        <?php if(!is_logged_in()): ?>
        <li class="nav-item"><a class="nav-link" href="/digital_library/register.php">Register</a></li>
        <li class="nav-item"><a class="nav-link" href="/digital_library/login.php">Login</a></li>
        <?php endif; ?>
        <li class="nav-item"><a class="nav-link" href="/digital_library/books.php">Books</a></li>
        <?php if(is_admin()): ?>
        <li class="nav-item"><a class="nav-link" href="/digital_library/admin/books.php">Admin</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <?php if(is_logged_in()): ?>
        <li class="nav-item"><a class="nav-link" href="<?php echo is_admin()? '/digital_library/admin/dashboard.php':'/digital_library/dashboard.php'; ?>">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="/digital_library/logout.php">Logout</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">

<?php
$name = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'User';
$id   = isset($_GET['id'])   ? htmlspecialchars($_GET['id'])   : '';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Registration Successful</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-5">
    <div class="col-lg-6 mx-auto">
      <div class="card shadow p-4">
        <h3 class="mb-3">✅ Registration Successful</h3>
        <p>Thank you, <strong><?php echo $name; ?></strong>. Your registration has been completed successfully.</p>
        <?php if ($id): ?>
          <p><strong>ID Number:</strong> <?php echo $id; ?></p>
        <?php endif; ?>
        <a href="index.php" class="btn btn-primary">↩ New Registration</a>
      </div>
    </div>
  </div>
</body>
</html>

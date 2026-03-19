<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Flight</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  </head>
<style>
 body {
      background: #f1f5f9;
      font-family: 'Poppins', sans-serif;
    }
    /* Sidebar */
    .sidebar {
      height: 100vh;
      width: 250px;
      position: fixed;
      left: 0;
      top: 0;
      background: #1a237e;
      color: white;
      padding-top: 20px;
    }
    .sidebar a {
      display: block;
      padding: 12px 20px;
      color: white;
      text-decoration: none;
      font-weight: 500;
      border-radius: 8px;
      margin: 5px 10px;
      transition: 0.3s;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #3949ab;
    }
    .sidebar i {
      margin-right: 10px;
    }
    .content {
      margin-left: 260px;
      padding: 20px;
    }
    .form-card {
      background: #fff;
      border-radius: 15px;
      padding: 30px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .form-card h2 {
      font-weight: 700;
      color: #1a237e;
      text-align: center;
      margin-bottom: 25px;
    }
    .form-label i {
      color: #1a73e8;
      margin-right: 8px;
    }
    .btn-primary {
      background: #1a73e8;
      border: none;
      border-radius: 8px;
      padding: 10px 20px;
      font-weight: 600;
    }
    .btn-primary:hover {
      background: #0c4aad;
    }
</style>

  <!-- Sidebar -->
  <div class="sidebar">
    <h3 class="text-center fw-bold mb-4"><i class="fas fa-plane"></i> Flight Admin</h3>
    <a href="admin.php" ><i class="fas fa-plus-circle"></i> Add Flight</a>
    <a href="show.php" ><i class="fas fa-edit"></i> Edit / Delete Flight</a>
    <a href="logout.php" class="text-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

</body>
</html>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SkyGo — Book Flights</title>
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>

 /* Navbar link hover effect */
.navbar-nav .nav-link {
  position: relative;
  transition: color 0.3s ease;
}

.navbar-nav .nav-link::after {
  content: "";
  position: absolute;
  left: 0;
  bottom: -3px;
  width: 0%;
  height: 2px;
  background-color: #fff; /* underline color */
  transition: width 0.3s ease;
}

.navbar-nav .nav-link:hover {
  color: #ffdd57 !important; /* text color on hover */
}

.navbar-nav .nav-link:hover::after {
  width: 100%;
}

footer {
  position: fixed;
  bottom: 0;
  left: 0;
  width: 100%;
  z-index: 1000;
}

body {
  padding-bottom: 70px; /* footer height adjust */
}

</style>
<body>  

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="display.php"><i class="bi bi-airplane-fill text-light"></i><span class="fw-bold">SkyGo</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="display.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="cancelpanel.php">My Bookings</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>


<?php
session_start();
require "db.php";

if (!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['access']; // user email from session

// FIXED JOIN (origin, destination, depart_date must match)
$sql = "SELECT c.*, f.id AS flight_id 
        FROM confirmed c 
        LEFT JOIN flights f 
          ON c.from_city   = f.origin 
         AND c.to_city     = f.destination 
         AND c.depart_date = f.depart_date
        WHERE c.email=?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="container py-5">
    <h2 class="mb-4 text-center">Your Bookings</h2>

    <table class="table table-bordered table-striped">
        <tr class="table-dark">
            <th>ID</th>
            <th>From</th>
            <th>To</th>
            <th>Depart</th>
            <th>Return</th>
            <th>Seats</th>
            <th>Class</th>
            <th>Action</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['from_city']) ?></td>
                <td><?= htmlspecialchars($row['to_city']) ?></td>
                <td><?= htmlspecialchars($row['depart_date']) ?></td>
                <td><?= htmlspecialchars($row['return_date']) ?></td>
                <td><?= $row['adults'] + $row['children'] ?></td>
                <td><?= htmlspecialchars($row['class_type']) ?></td>
                <td>
                    <a href="cancel.php?id=<?= $row['id'] ?>&seats=<?= $row['adults'] + $row['children'] ?>&flight_id=<?= $row['flight_id'] ?>" 
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Are you sure you want to cancel this booking?');">
                        Cancel
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="8" class="text-center">No bookings found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>


<!-- Footer -->
<footer class="bg-dark text-white mt-5">
  <div class="container py-4">
    <div class="row">
      <div class="col-md-6">
        <h5 class="fw-bold">SkyGo</h5>
        <p class="mb-0">Your trusted partner for comfortable and safe journeys.</p>
      </div>
      <div class="col-md-6 text-md-end">
        <p class="mb-0">&copy; <?php echo date("Y"); ?> SkyGo. All rights reserved.</p>
      </div>
    </div>
  </div>
</footer>


</body>
</html>

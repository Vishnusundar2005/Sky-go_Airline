
<?php
session_start();
if (!isset($_SESSION['access'])) {
  header("Location: login.php");
  exit();
}

require "db.php";

// get values from form
$from = strtoupper(trim($_POST['from']));
$to   = strtoupper(trim($_POST['to']));

// round trip check
if (!empty($_POST['return'])) {
    // ✈️ Round Trip
    $departDate = $_POST['date'];   // departure
    $returnDate = $_POST['return']; // return

    // --- Departure Flights (from → to) ---
    $sql1 = "SELECT * FROM flights 
             WHERE origin=? AND destination=? AND depart_date=?";
    $stmt1 = $conn->prepare($sql1);
    $stmt1->bind_param("sss", $from, $to, $departDate);
    $stmt1->execute();
    $result1 = $stmt1->get_result();

    // --- Return Flights (to → from) ---
    $sql2 = "SELECT * FROM flights 
             WHERE origin=? AND destination=? AND depart_date=?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("sss", $to, $from, $returnDate);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
}
else {
    // ✈️ One Way
    $date = $_POST['date'];
    $sql = "SELECT * FROM flights 
            WHERE origin=? AND destination=? AND depart_date=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $from, $to, $date);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Available Flights</title>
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
<body class="bg-light">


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


<div class="container py-5">
<?php if (!empty($_POST['return'])): ?>
  <h2 class="mb-4">Round Trip: <?= htmlspecialchars($from) ?> ⇄ <?= htmlspecialchars($to) ?></h2>

  <h4>Departure (<?= htmlspecialchars($from) ?> → <?= htmlspecialchars($to) ?> on <?= htmlspecialchars($departDate) ?>)</h4>
  <?php if($result1->num_rows > 0): ?>
    <table class="table table-bordered bg-white mb-5">
      <thead class="table-dark">
        <tr>
          <th>Airline</th><th>Duration</th><th>Price</th><th>Seats</th><th>Book</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result1->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['airline']) ?></td>
            <td><?= htmlspecialchars($row['duration']) ?></td>
            <td>₹<?= number_format($row['price']) ?></td>
            <td><?= $row['seats_available'] ?></td>
            <td><a href="book.php?flight_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Book</a></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-warning">No departure flights found.</div>
  <?php endif; ?>

  <h4>Return (<?= htmlspecialchars($to) ?> → <?= htmlspecialchars($from) ?> on <?= htmlspecialchars($returnDate) ?>)</h4>
  <?php if($result2->num_rows > 0): ?>
    <table class="table table-bordered bg-white">
      <thead class="table-dark">
        <tr>
          <th>Airline</th><th>Duration</th><th>Price</th><th>Seats</th><th>Book</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result2->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['airline']) ?></td>
            <td><?= htmlspecialchars($row['duration']) ?></td>
            <td>₹<?= number_format($row['price']) ?></td>
            <td><?= $row['seats_available'] ?></td>
            <td><a href="book.php?flight_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Book</a></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-warning">No return flights found.</div>
  <?php endif; ?>

<?php else: ?>
  <h2 class="mb-4">Available Flights from <?= htmlspecialchars($from) ?> → <?= htmlspecialchars($to) ?> on <?= htmlspecialchars($date) ?></h2>
  <?php if($result->num_rows > 0): ?>
    <table class="table table-bordered bg-white">
      <thead class="table-dark">
        <tr>
          <th>Airline</th><th>Duration</th><th>Price</th><th>Seats</th><th>Book</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars($row['airline']) ?></td>
            <td><?= htmlspecialchars($row['duration']) ?></td>
            <td>₹<?= number_format($row['price']) ?></td>
            <td><?= $row['seats_available'] ?></td>
            <td>
       <a href="book.php?flight_id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">Book</a>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <div class="alert alert-warning">No flights found for your search.</div>
  <?php endif; ?>
<?php endif; ?>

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

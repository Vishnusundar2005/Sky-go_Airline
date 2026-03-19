<?php
// DB Connection
$servername = "localhost";
$username = "u913997673_vishnu";
$password = "Ko%a/2klklcoj]@o";
$dbname = "u913997673_vishnu";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all flights
$result = $conn->query("SELECT * FROM flights ORDER BY depart_date ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Show Flights</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script>
    function confirmDelete() {
        return confirm("⚠️ Are you sure you want to delete this flight?");
    }
  </script>
</head>
<body class="bg-light">
<?php include('sidebar.php')?>
<div class="container mt-4" style="margin-left:260px; max-width:calc(100% - 270px);">
  <div class="card shadow p-3">
    <h2 class="mb-4 text-center"><i class="fas fa-list"></i> All Flights</h2>
    <table class="table table-bordered table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Origin</th>
          <th>Destination</th>
          <th>Departure Date</th>
          <th>Duration</th>
          <th>Price (₹)</th>
          <th>Airline</th>
          <th>Seats</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result->num_rows > 0): ?>
          <?php while($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= $row['origin'] ?></td>
              <td><?= $row['destination'] ?></td>
              <td><?= $row['depart_date'] ?></td>
              <td><?= $row['duration'] ?></td>
              <td><?= $row['price'] ?></td>
              <td><?= $row['airline'] ?></td>
              <td><?= $row['seats_available'] ?></td>
              <td>
                <a href="flightedit.php?id=<?= $row['id'] ?>" class="btn btn-primary btn-sm">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <a href="flightedit.php?id=<?= $row['id'] ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirmDelete()">
                  <i class="fas fa-trash"></i> Delete
                </a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr>
            <td colspan="9" class="text-center text-danger">No flights available</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
    <a href="admin.php" class="btn btn-success"><i class="fas fa-plus-circle"></i> Add New Flight</a>
  </div>
</div>

</body>
</html>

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

// Get Flight ID
$id = $_GET['id'] ?? null;

// Fetch existing flight details
if ($id) {
    $result = $conn->query("SELECT * FROM flights WHERE id='$id'");
    $flight = $result->fetch_assoc();
}

// ✅ Update logic
if (isset($_POST['update'])) {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $depart_date = $_POST['depart_date'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    $airline = $_POST['airline'];
    $seats_available = $_POST['seats_available'];

    $sql = "UPDATE flights SET 
                 origin='".$origin."',
                destination='".$destination."',
                depart_date='".$depart_date."',
                duration='".$duration."',
                price='".$price."',
                airline='".$airline."',
                seats_available='".$seats_available."'
            WHERE id='".$id."'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('✅ Flight updated successfully!');
                window.location.href='show.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}

// ❌ Delete logic
if (isset($_POST['delete'])) {
    $sql = "DELETE FROM flights WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('🗑️ Flight deleted successfully!');
                window.location.href='show.php';
              </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit / Delete Flight</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <script>
    function confirmDelete() {
        return confirm("⚠️ Are you sure you want to delete this flight?");
    }
  </script>
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow">
    <h2 class="mb-4">✈️ Edit / Delete Flight</h2>
    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Origin</label>
        <input type="text" name="origin" class="form-control" value="<?= $flight['origin'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Destination</label>
        <input type="text" name="destination" class="form-control" value="<?= $flight['destination'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Departure Date</label>
        <input type="date" name="depart_date" class="form-control" value="<?= $flight['depart_date'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Duration</label>
        <input type="text" name="duration" class="form-control" value="<?= $flight['duration'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" value="<?= $flight['price'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Airline</label>
        <input type="text" name="airline" class="form-control" value="<?= $flight['airline'] ?>" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Seats Available</label>
        <input type="number" name="seats_available" class="form-control" value="<?= $flight['seats_available'] ?>" required>
      </div>

      <!-- Buttons -->
      <button type="submit" name="update" class="btn btn-success"> Update Flight</button>
      <button type="submit" name="delete" class="btn btn-danger" onclick="return confirmDelete()"> Delete Flight</button>
      <a href="show.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</div>
</body>
</html>

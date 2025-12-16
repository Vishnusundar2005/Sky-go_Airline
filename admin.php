<?php
session_start();
if(!isset($_SESSION['access'])){
  header('location:adlogin.php');
}
?>

<?php
// DB connection
$servername = "localhost";
$username = "u913997673_vishnu";
$password = "Ko%a/2klklcoj]@o";
$dbname = "u913997673_vishnu";

$conn = new mysqli($servername,$username,$password,$dbname);
if($conn->connect_error){
    die("connection failed:".$conn->connect_error);
}

// Insert logic
if (isset($_POST['submit'])) {
    $origin = $_POST['origin'];
    $destination = $_POST['destination'];
    $depart_date = $_POST['depart_date'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    $airline = $_POST['airline'];
    $seats_available = $_POST['seats_available'];

    $sql = "INSERT INTO flights (origin, destination, depart_date, duration, price, airline, seats_available) 
            VALUES ('".$origin."', '".$destination."', '".$depart_date."', '".$duration."', '".$price."', '".$airline."', '".$seats_available."')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Flight added successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Flight</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include('sidebar.php')?>
  <!-- Main Content -->
  <div class="content">
    <div class="container mt-4 mb-5">
      <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
          <div class="form-card">
            <h2><i class="fas fa-ticket-alt"></i> Add Flight Details</h2>
            <form method="POST">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-plane"></i> Origin</label>
                  <input type="text" name="origin" class="form-control" placeholder="Enter Origin City" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-map-marker-alt"></i> Destination</label>
                  <input type="text" name="destination" class="form-control" placeholder="Enter Destination City" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-calendar-alt"></i> Departure Date</label>
                  <input type="date" name="depart_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label"><i class="fas fa-clock"></i> Duration (hrs)</label>
                  <input type="text" name="duration" class="form-control" placeholder="e.g., 2h 30m" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label"><i class="fas fa-rupee-sign"></i> Price (₹)</label>
                  <input type="number" name="price" class="form-control" placeholder="Ticket Price" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label"><i class="fas fa-building"></i> Airline</label>
                  <input type="text" name="airline" class="form-control" placeholder="e.g., IndiGo, Air India" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label class="form-label"><i class="fas fa-chair"></i> Seats Available</label>
                  <input type="number" name="seats_available" class="form-control" placeholder="e.g., 180" required>
                </div>
              </div>

              <div class="text-center">
                <button type="submit" name="submit" class="btn btn-primary">
                  <i class="fas fa-plus-circle"></i> Add Flight
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['access'])) {
    header('location:login.php');
    exit();
}

require "db.php";

// Get flight details
$flight_id = isset($_GET['flight_id']) ? intval($_GET['flight_id']) : 0;
$flight = null;

if ($flight_id) {
    $stmt = $conn->prepare("SELECT * FROM flights WHERE id = ?");
    $stmt->bind_param("i", $flight_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $flight = $result->fetch_assoc();
    
    if (!$flight) {
        die("Flight not found.");
    }
} else {
    die("No flight selected.");
}

// Define class multipliers
$class_multipliers = [
    'Economy' => 1.0,
    'Business' => 1.5,
    'First' => 2.0
];

// Initialize alert variable
$alertScript = '';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $from = $_POST['from'];
    $to = $_POST['to'];
    $depart = $_POST['depart'];
    $return = $_POST['return'];
    $adults = intval($_POST['adults']);
    $children = intval($_POST['children']);
    $class = $_POST['class'];
    $email = $_POST['email'];
    $total_price = floatval($_POST['total_price']);
    
    $total_passengers = $adults + $children;
    
    // Check available seats
    if ($flight['seats_available'] < $total_passengers) {
        $alertScript = "<script>alert('Not enough seats available!');</script>";
    } else {
        // Insert booking
        $sql = "INSERT INTO confirmed (flight_id, from_city, to_city, depart_date, return_date, adults, children, class_type, email, total_price) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("issssiissd", $flight_id, $from, $to, $depart, $return, $adults, $children, $class, $email, $total_price);
        
        if ($stmt->execute()) {
            // Update available seats
            $update_sql = "UPDATE flights SET seats_available = seats_available - ? WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("ii", $total_passengers, $flight_id);
            $update_stmt->execute();

            // Send confirmation email
            $subject = "Your Flight Booking Confirmation";
            $message = "Hello,\n\nThank you for booking with us!\n\nFrom: $from\nTo: $to\nDeparture: $depart\nPassengers: $total_passengers\nClass: $class\nTotal: ₹$total_price\n\nRegards,\nSkyGO Team";
            $headers = "From: no-reply@vishnu.techmerise.com";

            $mailSent = @mail($email, $subject, $message, $headers);
            
            $alertScript = "<script>
                Swal.fire({
                  title: '✅ Booking Confirmed!',
                  text: 'Your booking is saved. " . ($mailSent ? 'Confirmation email sent.' : 'Email could not be sent.') . "',
                  icon: 'success',
                  confirmButtonText: 'OK',
                  confirmButtonColor: '#3085d6'
                }).then((result) => {
                  if (result.isConfirmed) {
                    window.location.href='display.php';
                  }
                });
            </script>";
        } else {
            $alertScript = "<script>alert('Error creating booking. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Flight</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .booking-card {
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 15px;
            overflow: hidden;
        }
        .flight-info {
            background: linear-gradient(135deg, #3a7bd5, #00d2ff);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
        }
        .price-highlight {
            font-size: 1.5rem;
            font-weight: bold;
            color: #28a745;
        }
        .form-control:read-only {
            background-color: #f8f9fa;
        }
        
        /* Class selection styling */
        .class-option {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .class-price {
            font-size: 0.9rem;
            color: #6c757d;
        }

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
          background-color: #fff;
          transition: width 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
          color: #ffdd57 !important;
        }

        .navbar-nav .nav-link:hover::after {
          width: 100%;
        }
        
        /* Custom dropdown styling */
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            padding-right: 2.5rem;
        }
        
        .price-breakdown {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
        }
    </style>
</head>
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

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="booking-card">
                    <div class="flight-info">
                        <div class="row">
                            <div class="col-md-6">
                                <h3><?php echo htmlspecialchars($flight['origin']); ?> to <?php echo htmlspecialchars($flight['destination']); ?></h3>
                                <p class="mb-1"><?php echo htmlspecialchars($flight['airline']); ?></p>
                                <p class="mb-1">Departure: <?php echo date('M d, Y', strtotime($flight['depart_date'])); ?></p>
                                <p class="mb-0">Duration: <?php echo htmlspecialchars($flight['duration']); ?></p>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <p class="price-highlight mb-0">₹<?php echo number_format($flight['price'], 2); ?></p>
                                <p class="mb-0">per adult (Economy)</p>
                                <p class="mb-0">Seats available: <?php echo $flight['seats_available']; ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <h4 class="card-title mb-4">Complete Your Booking</h4>
                        
                        <form method="POST" id="bookingForm">
                            <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
                            <input type="hidden" name="from" value="<?php echo htmlspecialchars($flight['origin']); ?>">
                            <input type="hidden" name="to" value="<?php echo htmlspecialchars($flight['destination']); ?>">
                            <input type="hidden" name="depart" value="<?php echo $flight['depart_date']; ?>">
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="adults" class="form-label">Adults</label>
                                    <input type="number" class="form-control" id="adults" name="adults" min="1" value="1" required onchange="calculateTotal()">
                                </div>
                                <div class="col-md-6">
                                    <label for="children" class="form-label">Children (2-11 years)</label>
                                    <input type="number" class="form-control" id="children" name="children" min="0" value="0" required onchange="calculateTotal()">
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="return_date" class="form-label">Return Date (Optional)</label>
                                    <input type="date" class="form-control" id="return_date" name="return">
                                </div>
                                <div class="col-md-6">
                                    <label for="class" class="form-label">Class</label>
                                    <select class="form-select" id="class" name="class" onchange="calculateTotal()">
                                        <option value="Economy" data-multiplier="1.0">Economy (Base price)</option>
                                        <option value="Business" data-multiplier="1.5">Business (+50%)</option>
                                        <option value="First" data-multiplier="2.0">First Class (+100%)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo isset($_SESSION['access']) ? $_SESSION['access'] : ''; ?>" required>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body">
                                            <h5 class="card-title">Price Breakdown</h5>
                                            <table class="table table-sm">
                                                <tr>
                                                    <td>Adults (x<span id="adultsCount">1</span>):</td>
                                                    <td class="text-end">₹<span id="adultsTotal"><?php echo number_format($flight['price'], 2); ?></span></td>
                                                </tr>
                                                <tr>
                                                    <td>Children (x<span id="childrenCount">0</span>):</td>
                                                    <td class="text-end">₹<span id="childrenTotal">0.00</span></td>
                                                </tr>
                                                <tr id="classSurchargeRow" style="display: none;">
                                                    <td>Class Surcharge:</td>
                                                    <td class="text-end">+₹<span id="classSurcharge">0.00</span></td>
                                                </tr>
                                                <tr class="table-active">
                                                    <th>Total Amount:</th>
                                                    <th class="text-end">₹<span id="displayTotal"><?php echo number_format($flight['price'], 2); ?></span></th>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="total_price" class="form-label">Total Price (₹)</label>
                                    <input type="text" class="form-control form-control-lg" id="total_price" name="total_price" value="<?php echo $flight['price']; ?>" readonly>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Confirm Booking</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Get the base price from PHP
        const basePrice = <?php echo $flight['price']; ?>;
        
        function calculateTotal() {
            const adults = parseInt(document.getElementById('adults').value) || 0;
            const children = parseInt(document.getElementById('children').value) || 0;
            const classSelect = document.getElementById('class');
            const selectedOption = classSelect.options[classSelect.selectedIndex];
            const classMultiplier = parseFloat(selectedOption.getAttribute('data-multiplier'));
            const className = selectedOption.value;
            
            // Validate passenger count
            if (adults < 1) {
                alert('At least one adult is required');
                document.getElementById('adults').value = 1;
                return;
            }
            
            const totalPassengers = adults + children;
            const availableSeats = <?php echo $flight['seats_available']; ?>;
            
            if (totalPassengers > availableSeats) {
                alert(`Only ${availableSeats} seats available. Please reduce the number of passengers.`);
                document.getElementById('adults').value = Math.min(adults, availableSeats);
                document.getElementById('children').value = Math.max(0, availableSeats - adults);
                calculateTotal();
                return;
            }
            
            // Calculate base prices
            const adultsBaseTotal = adults * basePrice;
            const childrenBaseTotal = children * (basePrice * 0.5); // 50% for children
            
            // Apply class multiplier
            const adultsTotal = adultsBaseTotal * classMultiplier;
            const childrenTotal = childrenBaseTotal * classMultiplier;
            const classSurcharge = (adultsBaseTotal + childrenBaseTotal) * (classMultiplier - 1);
            
            const total = adultsTotal + childrenTotal;
            
            // Update display
            document.getElementById('adultsCount').textContent = adults;
            document.getElementById('childrenCount').textContent = children;
            document.getElementById('adultsTotal').textContent = adultsTotal.toFixed(2);
            document.getElementById('childrenTotal').textContent = childrenTotal.toFixed(2);
            document.getElementById('displayTotal').textContent = total.toFixed(2);
            document.getElementById('total_price').value = total.toFixed(2);
            
            // Show/hide class surcharge row
            const surchargeRow = document.getElementById('classSurchargeRow');
            if (classMultiplier > 1) {
                surchargeRow.style.display = 'table-row';
                document.getElementById('classSurcharge').textContent = classSurcharge.toFixed(2);
            } else {
                surchargeRow.style.display = 'none';
            }
        }
        
        // Initialize calculation on page load
        document.addEventListener('DOMContentLoaded', calculateTotal);
    </script>

    <script>
    document.getElementById("bookingForm").addEventListener("submit", function(event) {
        const returnDate = document.getElementById("return_date").value;

        if (!returnDate) {
            event.preventDefault(); // stop form submission temporarily
            Swal.fire({
                title: "Do you want a return ticket?",
                text: "You haven't selected a return date. Do you want to continue with one-way?",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "One-Way Only",
                cancelButtonText: "Select Return Date",
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Allow one-way booking (submit form)
                    document.getElementById("bookingForm").submit();
                } else {
                    // Focus on return date input
                    document.getElementById("return_date").focus();
                }
            });
        }
    });
    </script>

    <!-- Display alert after script is loaded -->
    <?php 
    if (!empty($alertScript)) {
        echo $alertScript;
    }
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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
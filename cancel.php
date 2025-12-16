<?php
session_start();
require "db.php";

if (!isset($_SESSION['access'])) {
    header("Location: login.php");
    exit();
}

// Start output buffering to prevent headers already sent error
ob_start();

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $email = $_SESSION['access'];

    $conn->begin_transaction();

    try {
        $sql = "SELECT * FROM confirmed WHERE id=? AND email=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("is", $id, $email);
        $stmt->execute();
        $booking = $stmt->get_result()->fetch_assoc();

        if (!$booking) throw new Exception("Booking not found");

        $total_passengers = $booking['adults'] + $booking['children'];
        $flight_id = $booking['flight_id'];

        $del_sql = "DELETE FROM confirmed WHERE id=? AND email=?";
        $del_stmt = $conn->prepare($del_sql);
        $del_stmt->bind_param("is", $id, $email);
        $del_stmt->execute();

        if ($del_stmt->affected_rows > 0) {
            $upd_sql = "UPDATE flights SET seats_available = seats_available + ? WHERE id=?";
            $upd_stmt = $conn->prepare($upd_sql);
            $upd_stmt->bind_param("ii", $total_passengers, $flight_id);
            $upd_stmt->execute();

            $conn->commit();

            // Clear output buffer and send proper HTML with JavaScript
            ob_end_clean();
            ?>
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Cancellation Status</title>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
            </head>
            <body>
            <script>
            Swal.fire({
                title: 'Canceled Successfully!',
                text: 'Seats have been restored.',
                icon: 'success',
                confirmButtonColor: '#3085d6'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'display.php';
                }
            });
            </script>
            </body>
            </html>
            <?php
            exit();
        } else {
            throw new Exception("Delete failed");
        }

    } catch (Exception $e) {
        $conn->rollback();
        // Clear output buffer and send error message
        ob_end_clean();
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
        <script>
        Swal.fire({
            title: '❌ Error!',
            text: 'Something went wrong. Please try again.',
            icon: 'error',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'display.php';
            }
        });
        </script>
        </body>
        </html>
        <?php
        exit();
    }
} else {
    // If no ID provided, redirect
    header("Location: display.php");
    exit();
}
?>
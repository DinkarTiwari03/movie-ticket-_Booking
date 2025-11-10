<?php
session_start();

// Hardcoded payment code for demo
$valid_payment_code = 'DEMO123';

// Check if this is a form submission with booking details
$is_booking_submission = !empty($_POST['fName']);
$is_payment_submission = isset($_POST['payment_code']);

// Get booking details from POST or initialize empty values
if ($is_booking_submission) {
    // Store booking details in session
    $_SESSION['booking'] = [
        'fname' => $_POST['fName'],
        'lname' => $_POST['lName'],
        'email' => $_POST['email'],
        'mobile' => $_POST['pNumber'],
        'theatre' => $_POST['theatre'],
        'type' => $_POST['type'],
        'date' => $_POST['date'],
        'time' => $_POST['hour'],
        'movieid' => $_POST['movie_id'],
        'amount' => $_POST['amount'] ?? 200
    ];
}

// Get booking details from session or use defaults
$booking = $_SESSION['booking'] ?? [
    'fname' => 'Demo',
    'lname' => 'User',
    'email' => 'demo@example.com',
    'mobile' => '',
    'theatre' => 'Demo Theatre',
    'type' => 'Standard',
    'date' => date('Y-m-d'),
    'time' => date('H:i'),
    'movieid' => 0,
    'amount' => 200
];

extract($booking); // Extract variables for easier use in the form

// Initialize variables
$error = '';
$success = false;
$ticket_data = [];

// Process payment form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $is_payment_submission) {
    $payment_code = $_POST['payment_code'] ?? '';
    
    if ($payment_code === $valid_payment_code) {
        // Payment successful, generate ticket data with actual booking details
        $success = true;
        $ticket_data = [
            'ticket_number' => 'TKT' . rand(100000, 999999),
            'movie_name' => 'Movie #' . $movieid, // You might want to fetch actual movie name from database
            'theatre' => $theatre,
            'date' => $date,
            'time' => $time,
            'seats' => $type . ' Seats',
            'amount' => $amount,
            'customer_name' => $fname . ' ' . $lname,
            'email' => $email,
            'phone' => $mobile
        ];
        
        // Store in session for ticket page
        $_SESSION['ticket_data'] = $ticket_data;
        
        // Redirect to ticket page
        header('Location: demo_ticket.php');
        exit();
    } else {
        $error = 'Invalid payment code or amount. Please try again.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo Payment - Movie Ticket Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .payment-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .payment-header h2 {
            color: #2c3e50;
        }
        .form-control:focus {
            border-color: #3498db;
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }
        .btn-pay {
            background: #3498db;
            border: none;
            padding: 12px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
        }
        .btn-pay:hover {
            background: #2980b9;
        }
        .demo-note {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-container">
            <div class="payment-header">
                <h2>Demo Payment</h2>
                <p class="text-muted">Complete your booking with a demo payment</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label for="amount" class="form-label">Amount (₹)</label>
                    <input type="number" class="form-control" id="amount" name="amount" value="200" readonly>
                </div>
                
                <div class="mb-3">
                    <label for="payment_code" class="form-label">Payment Code</label>
                    <input type="text" class="form-control" id="payment_code" name="payment_code" 
                           placeholder="Enter DEMO123 for successful payment" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-pay">
                    Complete Payment
                </button>
                
                <div class="demo-note">
                    <strong>Demo Note:</strong> Use payment code <code>DEMO123</code> for a successful payment.
                </div>
            </form>
            
            <div class="text-center mt-4">
                <a href="index.php" class="text-decoration-none">← Back to Home</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

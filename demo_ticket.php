<?php
session_start();

// Check if ticket data exists in session
if (!isset($_SESSION['ticket_data'])) {
    header('Location: demo_payment_page.php');
    exit();
}

$ticket = $_SESSION['ticket_data'];

// Clear the session data after displaying
echo "<script>
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Movie Ticket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .ticket {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .ticket:before, .ticket:after {
            content: "";
            position: absolute;
            left: 5px;
            height: 20px;
            width: 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        }
        .ticket:before {
            top: -10px;
        }
        .ticket:after {
            bottom: -10px;
        }
        .ticket-header {
            background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }
        .ticket-header h2 {
            margin: 0;
            font-weight: 700;
        }
        .ticket-body {
            padding: 30px;
        }
        .ticket-info {
            margin-bottom: 25px;
        }
        .ticket-info h3 {
            color: #2c3e50;
            margin-bottom: 20px;
            border-bottom: 2px dashed #e1e8ed;
            padding-bottom: 10px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e1e8ed;
        }
        .info-label {
            color: #7f8c8d;
            font-weight: 500;
        }
        .info-value {
            font-weight: 600;
            color: #2c3e50;
        }
        .qr-code {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .qr-placeholder {
            display: inline-block;
            width: 120px;
            height: 120px;
            background: #e1e8ed;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f8c8d;
            font-size: 14px;
        }
        .ticket-footer {
            text-align: center;
            padding: 15px;
            background: #f8f9fa;
            border-top: 1px dashed #ddd;
            font-size: 12px;
            color: #7f8c8d;
        }
        .print-button {
            margin: 30px auto;
            display: block;
            width: 200px;
        }
        @media print {
            body * {
                visibility: hidden;
            }
            .ticket, .ticket * {
                visibility: visible;
            }
            .ticket {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="ticket">
            <div class="ticket-header">
                <h2>E-TICKET</h2>
                <div class="ticket-number">#<?php echo $ticket['ticket_number']; ?></div>
            </div>
            
            <div class="ticket-body">
                <div class="ticket-info">
                    <h3><?php echo htmlspecialchars($ticket['movie_name']); ?></h3>
                    
                    <div class="info-row">
                        <span class="info-label">Theatre:</span>
                        <span class="info-value"><?php echo htmlspecialchars($ticket['theatre']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Date & Time:</span>
                        <span class="info-value">
                            <?php echo date('d M Y', strtotime($ticket['date'])); ?> at 
                            <?php echo date('h:i A', strtotime($ticket['time'])); ?>
                        </span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Seats:</span>
                        <span class="info-value"><?php echo htmlspecialchars($ticket['seats']); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Amount Paid:</span>
                        <span class="info-value">₹<?php echo number_format($ticket['amount'], 2); ?></span>
                    </div>
                    
                    <div class="info-row">
                        <span class="info-label">Customer:</span>
                        <span class="info-value"><?php echo htmlspecialchars($ticket['customer_name']); ?></span>
                    </div>
                </div>
                
                <div class="qr-code">
                    <div class="qr-placeholder">
                        <div>SCAN ME</div>
                    </div>
                    <p class="mt-2 text-muted small">Show this QR code at the theatre entrance</p>
                </div>
                
                <div class="text-center no-print">
                    <button onclick="window.print()" class="btn btn-primary print-button">
                        <i class="fas fa-print me-2"></i>Print Ticket
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
                </div>
            </div>
            
            <div class="ticket-footer">
                <div>Please arrive at least 30 minutes before the showtime</div>
                <div class="mt-1">For any queries, contact: support@democinema.com</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

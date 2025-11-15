<?php
/**
 * Payment Failure Page
 * This page is called when payment fails
 */

session_start();

$orderId = isset($_SESSION['payment_order_id']) ? $_SESSION['payment_order_id'] : 'N/A';
$amount = isset($_SESSION['payment_amount']) ? $_SESSION['payment_amount'] : 0;
$errorMessage = isset($_GET['message']) ? $_GET['message'] : 'Payment could not be processed.';

// Clear session data
unset($_SESSION['payment_order_id']);
unset($_SESSION['payment_amount']);

// Redirect to YouTube.com after 3 seconds
header("Refresh: 3; url=https://www.youtube.com");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - JazzCash</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .failure-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 50px 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }
        
        .failure-icon {
            width: 100px;
            height: 100px;
            background: #eb3349;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            font-size: 50px;
            color: white;
        }
        
        .failure-container h1 {
            color: #eb3349;
            font-size: 32px;
            margin-bottom: 15px;
        }
        
        .failure-container p {
            color: #666;
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .error-message {
            background: #fee;
            border-left: 4px solid #eb3349;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
            color: #c33;
            text-align: left;
        }
        
        .payment-details {
            background: #fff5f5;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
        }
        
        .payment-details h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #666;
            font-weight: 600;
        }
        
        .detail-value {
            color: #333;
            font-weight: 700;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #666;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="failure-container">
        <div class="failure-icon">✗</div>
        <h1>Payment Failed</h1>
        <p>Unfortunately, your payment could not be processed.</p>
        
        <div class="error-message">
            <strong>Error:</strong> <?php echo htmlspecialchars($errorMessage); ?>
        </div>
        
        <div class="payment-details">
            <h3>Transaction Details</h3>
            <div class="detail-row">
                <span class="detail-label">Order ID:</span>
                <span class="detail-value"><?php echo htmlspecialchars($orderId); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Amount:</span>
                <span class="detail-value">PKR <?php echo number_format($amount, 2); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="detail-value" style="color: #eb3349;">Failed</span>
            </div>
        </div>
        
        <p style="margin-top: 20px; color: #666; font-size: 14px;">
            Redirecting to YouTube.com in 3 seconds...
        </p>
        <a href="https://www.youtube.com" class="btn">Go to YouTube.com Now</a>
    </div>
    <script>
        // Auto-redirect after 3 seconds
        setTimeout(function() {
            window.location.href = 'https://www.youtube.com';
        }, 3000);
    </script>
</body>
</html>


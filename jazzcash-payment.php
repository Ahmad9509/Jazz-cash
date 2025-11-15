<?php
/**
 * JazzCash Payment Page
 * This page handles the JazzCash payment integration
 */

session_start();

// Configuration
define('JAZZCASH_MERCHANT_ID', '01000974034');
define('JAZZCASH_API_ENDPOINT', 'https://sandbox.jazzcash.com.pk/api/v1/payment');
// Auto-detect protocol (HTTP/HTTPS)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$base_url = $protocol . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);

define('RETURN_URL_SUCCESS', $base_url . '/payment-success.php');
define('RETURN_URL_FAILURE', $base_url . '/payment-failure.php');

// Handle form submission
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $orderId = isset($_POST['order_id']) ? trim($_POST['order_id']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    
    // Validation
    if ($amount <= 0) {
        $error = 'Please enter a valid amount.';
    } elseif (empty($orderId)) {
        $error = 'Please enter an order ID.';
    } else {
        // Generate unique order ID if not provided
        if (empty($orderId)) {
            $orderId = 'ORDER_' . time() . '_' . rand(1000, 9999);
        }
        
        // Prepare API request parameters
        $request_data = [
            'merchantId' => JAZZCASH_MERCHANT_ID,
            'amount' => intval($amount * 100), // Convert to smallest currency unit (paisa)
            'currency' => 'PKR',
            'orderId' => $orderId,
            'returnUrl' => RETURN_URL_SUCCESS,
            'description' => $description ?: 'Payment for Order ' . $orderId,
            'timestamp' => time()
        ];
        
        // Store order info in session
        $_SESSION['payment_order_id'] = $orderId;
        $_SESSION['payment_amount'] = $amount;
        
        // Send API request
        $ch = curl_init(JAZZCASH_API_ENDPOINT);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // For sandbox, disable in production
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        // Process API response
        if ($curl_error) {
            $error = 'Connection error: ' . $curl_error;
        } else {
            $result = json_decode($response, true);
            
            if ($http_code === 200 && isset($result['status']) && $result['status'] === 'success') {
                // Redirect to JazzCash payment page
                if (isset($result['paymentUrl'])) {
                    header('Location: ' . $result['paymentUrl']);
                    exit;
                } else {
                    $error = 'Payment URL not received from JazzCash.';
                }
            } else {
                $error = isset($result['message']) ? $result['message'] : 'Payment initialization failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JazzCash Payment</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .payment-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
            max-width: 500px;
            width: 100%;
        }
        
        .payment-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .payment-header h1 {
            color: #333;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .payment-header p {
            color: #666;
            font-size: 14px;
        }
        
        .jazzcash-logo {
            width: 120px;
            height: auto;
            margin: 0 auto 20px;
            display: block;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .info-box {
            background: #f0f7ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 13px;
            color: #555;
        }
        
        .info-box strong {
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <div class="payment-header">
            <h1>💳 JazzCash Payment</h1>
            <p>Secure payment processing</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="amount">Amount (PKR) *</label>
                <input 
                    type="number" 
                    id="amount" 
                    name="amount" 
                    step="0.01" 
                    min="1" 
                    required 
                    placeholder="Enter amount"
                    value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : ''; ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="order_id">Order ID *</label>
                <input 
                    type="text" 
                    id="order_id" 
                    name="order_id" 
                    required 
                    placeholder="Enter order ID"
                    value="<?php echo isset($_POST['order_id']) ? htmlspecialchars($_POST['order_id']) : 'ORDER_' . time(); ?>"
                >
            </div>
            
            <div class="form-group">
                <label for="description">Description (Optional)</label>
                <textarea 
                    id="description" 
                    name="description" 
                    placeholder="Payment description"
                ><?php echo isset($_POST['description']) ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
            </div>
            
            <button type="submit" class="submit-btn">
                Proceed to Payment
            </button>
        </form>
        
        <div class="info-box">
            <strong>Note:</strong> You will be redirected to JazzCash secure payment gateway to complete your transaction.
        </div>
    </div>
</body>
</html>


# JazzCash Payment Integration

This is a separate payment page implementation for JazzCash payment gateway integration.

## Files Included

1. **jazzcash-payment.php** - Main payment page with form to initiate payment
2. **payment-success.php** - Success page shown after successful payment
3. **payment-failure.php** - Failure page shown when payment fails

## Configuration

The merchant ID is already configured in `jazzcash-payment.php`:
- **Merchant ID:** 01000974034
- **API Endpoint:** https://sandbox.jazzcash.com.pk/api/v1/payment (Sandbox)

## Features

- ✅ Clean and modern UI design
- ✅ Secure payment processing
- ✅ Form validation
- ✅ Error handling
- ✅ Success and failure pages
- ✅ Session management for order tracking

## Usage

1. Open `jazzcash-payment.php` in your browser
2. Fill in the payment form:
   - Amount (PKR)
   - Order ID (auto-generated if not provided)
   - Description (optional)
3. Click "Proceed to Payment"
4. You will be redirected to JazzCash payment gateway
5. After payment, you'll be redirected to success or failure page

## Important Notes

⚠️ **For Production:**
- Update the API endpoint to production URL
- Enable SSL verification (`CURLOPT_SSL_VERIFYPEER => true`)
- Add proper authentication/security measures
- Implement proper error logging
- Add CSRF protection
- Validate and sanitize all inputs

⚠️ **API Integration:**
- This is a conceptual implementation
- Refer to official JazzCash documentation for actual API endpoints and parameters
- You may need to add additional parameters like:
  - Password/Secret Key
  - Hash/Checksum for security
  - Additional authentication headers

## Requirements

- PHP 7.0 or higher
- cURL extension enabled
- Web server (Apache/Nginx)

## Testing

Use the sandbox environment for testing. Make sure to:
1. Test with different amounts
2. Test success and failure scenarios
3. Verify order ID generation
4. Check session management


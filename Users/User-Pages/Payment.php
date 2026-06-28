<?php


// Sanitize input function
function sanitize_input($data) {
    return htmlspecialchars(trim($data));
}

$message = '';
$httpcode = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cardHolder = sanitize_input($_POST['card-holder'] ?? '');
    $cardNumber = preg_replace('/\D/', '', $_POST['card-number'] ?? '');
    $expiration = sanitize_input($_POST['expiration'] ?? '');
    $cvc = preg_replace('/\D/', '', $_POST['cvc'] ?? '');

    // Basic validation
    if (
        empty($cardHolder) ||
        empty($cardNumber) || strlen($cardNumber) < 13 || strlen($cardNumber) > 19 ||
        empty($expiration) || !preg_match('/^(0[1-9]|1[0-2])\/\d{2}$/', $expiration) ||
        empty($cvc) || strlen($cvc) < 3 || strlen($cvc) > 4
    ) {
        $message = "Please provide valid payment details.";
        $httpcode = 400;
    } else {
        // Prepare Easypaisa API request (replace with real endpoint and parameters)
        $apiUrl = "https://easypaisa-api-endpoint.com/payment";
        $apiKey = "YOUR_API_KEY";
        $merchantId = "YOUR_MERCHANT_ID";

        $data = [
            "merchantId" => $merchantId,
            "amount" => "1000", // Set your amount
            "cardNumber" => $cardNumber,
            "expiry" => $expiration,
            "cvc" => $cvc,
            "cardHolder" => $cardHolder,
            // Add other required fields
        ];

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            "Authorization: Bearer $apiKey"
        ]);
        $response = curl_exec($ch);
        $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpcode == 200) {
            $message = "Payment successful!";
        } else {
            $message = "Payment failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>Secure Payment | Ocean Consultancy</title>
  <style>
    body {
      background: #f4f8fb;
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .payment-container {
      background: #fff;
      max-width: 400px;
      margin: 40px auto;
      padding: 32px 28px 24px 28px;
      border-radius: 12px;
      box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    }
    h2 {
      margin-bottom: 18px;
      color: #1a237e;
      font-weight: 600;
      text-align: center;
    }
    .input-group {
      margin-bottom: 18px;
    }
    label {
      display: block;
      margin-bottom: 6px;
      color: #333;
      font-size: 15px;
      font-weight: 500;
    }
    input[type="text"] {
      width: 100%;
      padding: 10px 12px;
      border: 1px solid #cfd8dc;
      border-radius: 6px;
      font-size: 15px;
      background: #f9fafb;
      transition: border 0.2s;
    }
    input[type="text"]:focus {
      border-color: #1976d2;
      outline: none;
      background: #fff;
    }
    .expiration-cvc {
      display: flex;
      gap: 12px;
    }
    .expiration-cvc .input-group {
      flex: 1;
      margin-bottom: 0;
    }
    .btn {
      width: 100%;
      padding: 12px 0;
      background: linear-gradient(90deg, #1976d2 0%, #42a5f5 100%);
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.2s;
      margin-top: 10px;
    }
    .btn:hover {
      background: linear-gradient(90deg, #1565c0 0%, #1e88e5 100%);
    }
    .message {
      margin-bottom: 18px;
      padding: 10px 14px;
      border-radius: 5px;
      font-weight: 500;
      font-size: 15px;
      text-align: center;
    }
    .message.success {
      background: #e8f5e9;
      color: #2e7d32;
      border: 1px solid #a5d6a7;
    }
    .message.error {
      background: #ffebee;
      color: #c62828;
      border: 1px solid #ef9a9a;
    }
  </style>
</head>
<body>
  <div class="payment-container">
    <h2>Secure Payment</h2>
    <?php if (!empty($message)): ?>
      <div class="message <?= $httpcode==200 ? 'success' : 'error' ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>
    <form method="POST" autocomplete="off" novalidate>
      <div class="input-group">
        <label for="card-holder">Cardholder Name</label>
        <input type="text" id="card-holder" name="card-holder" placeholder="Enter cardholder name" required maxlength="50" value="<?= isset($cardHolder) ? htmlspecialchars($cardHolder) : '' ?>">
      </div>
      <div class="input-group">
        <label for="card-number">Card Number</label>
        <input type="text" id="card-number" name="card-number" placeholder="1234 5678 9012 3456" maxlength="19" required pattern="\d{13,19}" value="<?= isset($cardNumber) ? htmlspecialchars($cardNumber) : '' ?>">
      </div>
      <div class="expiration-cvc">
        <div class="input-group">
          <label for="expiration">Expiration Date</label>
          <input type="text" id="expiration" name="expiration" placeholder="MM/YY" maxlength="5" required pattern="(0[1-9]|1[0-2])\/\d{2}" value="<?= isset($expiration) ? htmlspecialchars($expiration) : '' ?>">
        </div>
        <div class="input-group">
          <label for="cvc">CVC</label>
          <input type="text" id="cvc" name="cvc" placeholder="123" maxlength="4" required pattern="\d{3,4}" value="<?= isset($cvc) ? htmlspecialchars($cvc) : '' ?>">
        </div>
      </div>
      <button type="submit" class="btn">Proceed to Payment</button>
    </form>
  </div>
</body>
</html>
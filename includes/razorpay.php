<?php
declare(strict_types=1);

function razorpayConfig(): array
{
    $configFile = __DIR__ . '/razorpay_config.php';
    if (is_file($configFile)) {
        require_once $configFile;
    }

    return [
        'key_id' => getenv('RAZORPAY_KEY_ID') ?: (defined('RAZORPAY_KEY_ID') ? RAZORPAY_KEY_ID : ''),
        'key_secret' => getenv('RAZORPAY_KEY_SECRET') ?: (defined('RAZORPAY_KEY_SECRET') ? RAZORPAY_KEY_SECRET : ''),
        'currency' => getenv('RAZORPAY_CURRENCY') ?: (defined('RAZORPAY_CURRENCY') ? RAZORPAY_CURRENCY : 'INR'),
        'business_name' => getenv('RAZORPAY_BUSINESS_NAME') ?: (defined('RAZORPAY_BUSINESS_NAME') ? RAZORPAY_BUSINESS_NAME : 'Fashion with Footwear'),
    ];
}

function razorpayIsConfigured(array $config): bool
{
    return $config['key_id'] !== '' && $config['key_secret'] !== '';
}

function createRazorpayOrder(array $config, int $localOrderId, float $amount): array
{
    if (!razorpayIsConfigured($config)) {
        throw new RuntimeException('Razorpay test keys are not configured.');
    }

    if (!function_exists('curl_init')) {
        throw new RuntimeException('Enable the PHP cURL extension to create Razorpay orders.');
    }

    $payload = [
        'amount' => (int) round($amount * 100),
        'currency' => strtoupper($config['currency']),
        'receipt' => 'order_' . $localOrderId,
        'payment_capture' => 1,
        'notes' => [
            'local_order_id' => (string) $localOrderId,
        ],
    ];

    if ($payload['amount'] <= 0) {
        throw new RuntimeException('Razorpay order amount must be greater than zero.');
    }

    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_USERPWD => $config['key_id'] . ':' . $config['key_secret'],
        CURLOPT_TIMEOUT => 30,
    ]);

    $response = curl_exec($ch);
    $statusCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        throw new RuntimeException('Razorpay connection failed: ' . $curlError);
    }

    $data = json_decode($response, true);
    if (!is_array($data)) {
        throw new RuntimeException('Razorpay returned an invalid response.');
    }

    if ($statusCode >= 400 || empty($data['id'])) {
        $message = $data['error']['description'] ?? 'Unable to create Razorpay order.';
        throw new RuntimeException($message);
    }

    return $data;
}

function verifyRazorpaySignature(string $razorpayOrderId, string $paymentId, string $signature, string $secret): bool
{
    $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $paymentId, $secret);

    return hash_equals($expectedSignature, $signature);
}

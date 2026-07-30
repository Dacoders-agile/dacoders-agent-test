<?php

/**
 * Formats a given amount into a currency string.
 *
 * @param float|int|string $amount The price amount to format.
 * @param string $currency The 3-letter currency code (e.g., 'USD', 'EUR', 'GBP').
 * @return string The formatted price string.
 */
function format_price($amount, $currency = 'USD') {
    // Ensure amount is a float
    $amount = (float)$amount;
    $currency = strtoupper($currency);
    
    // Define some currency symbols and their positions
    $symbols = [
        'USD' => ['$', 'prefix'],
        'EUR' => ['€', 'suffix'],
        'GBP' => ['£', 'prefix'],
        'JPY' => ['¥', 'prefix'],
        'PKR' => ['Rs ', 'prefix'],
        'INR' => ['₹', 'prefix'],
    ];

    $decimals = ($currency === 'JPY') ? 0 : 2;
    $formatted_amount = number_format($amount, $decimals);

    if (isset($symbols[$currency])) {
        $symbol = $symbols[$currency][0];
        $position = $symbols[$currency][1];

        if ($position === 'prefix') {
            return $symbol . $formatted_amount;
        } else {
            return $formatted_amount . ' ' . $symbol;
        }
    }

    // Fallback for unknown currencies
    return $formatted_amount . ' ' . $currency;
}

// Example usage if run directly
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    echo format_price(1234.56, 'USD') . PHP_EOL;
    echo format_price(1234.56, 'EUR') . PHP_EOL;
    echo format_price(1234.56, 'JPY') . PHP_EOL;
}

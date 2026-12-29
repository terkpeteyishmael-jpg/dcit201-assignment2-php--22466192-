<?php
declare(strict_types=1);

// Name: Terkpetey Ishmael Teye
// Student ID: 22466192
// Question 3: Polymorphism

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "checkout.php";

echo "===== ONLINE CHECKOUT =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "-------------------------\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\n===== INVALID MOBILE MONEY TEST =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . "\n";
}

echo "\n===== END OF REPORT =====\n";
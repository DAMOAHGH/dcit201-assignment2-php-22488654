<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

$payments = [
    new MobileMoney(Network::Telecel, '0201234567'),
    new CardPayment('5500-0000-0000-9876'),
    new CashPayment(),
    new BankTransfer('Ecobank'),
];

echo "Checkout for GHS 200\n";
$fees = 0.0;
foreach ($payments as $payment) {
    echo '  ' . checkout($payment, 200.0) . "\n";
    $fees += $payment->getFee(200.0);
}
echo sprintf("Total fees: GHS %.2F\n", $fees);

echo "\nNetwork enum\n";
foreach (Network::cases() as $network) {
    echo '  ' . $network->name . ' => ' . $network->value . "\n";
}
echo '  Network::from("MTN") gives ' . Network::from('MTN')->name . "\n";

echo "\nCases that must fail\n";
try {
    new MobileMoney(Network::MTN, '024123456');
} catch (InvalidArgumentException $e) {
    echo '  9 digits: ' . $e->getMessage() . "\n";
}
try {
    new MobileMoney(Network::MTN, '1241234567');
} catch (InvalidArgumentException $e) {
    echo '  Does not start with 0: ' . $e->getMessage() . "\n";
}
try {
    new MobileMoney(Network::MTN, '02412345ab');
} catch (InvalidArgumentException $e) {
    echo '  Letters: ' . $e->getMessage() . "\n";
}
try {
    checkout(new CashPayment(), 0.0);
} catch (InvalidArgumentException $e) {
    echo '  Amount 0: ' . $e->getMessage() . "\n";
}

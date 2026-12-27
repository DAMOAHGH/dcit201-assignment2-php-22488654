<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-27'; // fixed, so the output is the same every time

$oil = new FoodItem('Palm Oil 1L', 38.00, 'FD-310', '2027-05-20');
$bread = new FoodItem('Bread Loaf', 9.50, 'FD-311', '2026-12-24');
$speaker = new ElectronicItem('Bluetooth Speaker', 240.00, 'EL-310', 6);
$phone = new SmartPhone('Infinix Hot 40', 2100.00, 'PH-310', 12, 256);

echo "Summaries\n";
foreach ([$oil, $bread, $speaker, $phone] as $item) {
    echo '  ' . $item->getSummary() . "\n";
}

echo "\nExpiry check on $today\n";
foreach ([$oil, $bread] as $food) {
    echo '  ' . $food->getSku() . ' expired? ' . ($food->isExpired($today) ? 'yes' : 'no') . "\n";
}
echo '  Palm oil on its own expiry date (2027-05-20) expired? '
    . ($oil->isExpired('2027-05-20') ? 'yes' : 'no') . "\n";

echo "\nDiscount\n";
echo '  Before: ' . $phone->getSummary() . "\n";
$phone->applyDiscount(20);
echo '  After 20% off: ' . $phone->getSummary() . "\n";
$speaker->applyDiscount(0);
echo '  0% off leaves the speaker at GHS ' . number_format($speaker->getPrice(), 2) . "\n";
try {
    $phone->applyDiscount(-5);
} catch (InvalidArgumentException $e) {
    echo '  Discount of -5%: ' . $e->getMessage() . "\n";
}

echo "\nIs a SmartPhone a Product?\n";
echo '  $phone instanceof SmartPhone: ' . var_export($phone instanceof SmartPhone, true) . "\n";
echo '  $phone instanceof ElectronicItem: ' . var_export($phone instanceof ElectronicItem, true) . "\n";
echo '  $phone instanceof Product: ' . var_export($phone instanceof Product, true) . "\n";
echo '  $phone instanceof FoodItem: ' . var_export($phone instanceof FoodItem, true) . "\n";
echo '  get_parent_class($phone): ' . get_parent_class($phone) . "\n";
echo '  get_parent_class(ElectronicItem::class): ' . get_parent_class(ElectronicItem::class) . "\n";

echo "\nA bad date must fail\n";
try {
    new FoodItem('Old Stock', 5.00, 'FD-399', 'December 2027');
} catch (InvalidArgumentException $e) {
    echo '  ' . $e->getMessage() . "\n";
}

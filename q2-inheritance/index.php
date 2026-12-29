<?php
declare(strict_types=1);


// Name: Terkpetey IShmael Teye
// Student ID: 22466192
// Question 2: Inheritance


require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";


$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2025-06-15"
);

$food2 = new FoodItem(
    "Milk Powder",
    85.00,
    "FD-002",
    "2027-08-20"
);


$electronic = new ElectronicItem(
    "Samsung TV",
    2500.00,
    "EL-001",
    24
);


$phone = new SmartPhone(
    "Samsung Galaxy S25",
    8500.00,
    "SP-001",
    24,
    256
);


echo "===== PRODUCT SUMMARIES =====\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";


echo "\n===== FOOD EXPIRY CHECK =====\n";

$today = date("Y-m-d");

echo "Jasmine Rice expired: ";
var_dump($food1->isExpired($today));

echo "Milk Powder expired: ";
var_dump($food2->isExpired($today));


echo "\n===== SMARTPHONE DISCOUNT =====\n";

echo "Original Price: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

echo "Updated Summary:\n";
echo $phone->getSummary() . "\n";


echo "\n===== INHERITANCE TEST =====\n";

echo "Is SmartPhone an instance of Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an instance of ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Parent class of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "\n===== END OF REPORT =====\n";
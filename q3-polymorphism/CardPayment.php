<?php
declare(strict_types=1);

// Name: Terkpetey Ishmael Teye
// Student ID: 22466192
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
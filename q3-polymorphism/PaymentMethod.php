<?php
declare(strict_types=1);

// Name: Terkpetey Ishmael Teye
// Student ID: 22466192
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
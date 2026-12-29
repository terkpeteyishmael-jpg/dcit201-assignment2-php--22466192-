<?php
declare(strict_types=1);

// Name: Terkpetey Ishmael Teye
// Student ID: 22466192
// Question 2: Inheritance

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{

    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );

        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " - Storage: " . $this->storageGB . "GB";
    }
}
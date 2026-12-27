<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 2
declare(strict_types=1);

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGb,
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - {$this->storageGb} GB storage";
    }
}

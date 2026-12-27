<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 2
declare(strict_types=1);

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = self::validDate($expiryDate);
    }

    private static function validDate(string $date): string
    {
        $parsed = DateTime::createFromFormat('Y-m-d', $date);
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Expected a date like 2027-01-31, got: $date");
        }
        return $date;
    }

    // Still fine on the expiry date itself; expired only after it
    public function isExpired(string $today): bool
    {
        return strtotime($this->expiryDate) < strtotime(self::validDate($today));
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}

<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private const FEE_RATE = 0.01;

    public function __construct(private Network $network, private string $phone)
    {
        if (preg_match('/^0\d{9}$/D', $phone) !== 1) {
            throw new InvalidArgumentException("Invalid mobile money number: $phone");
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value} {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}

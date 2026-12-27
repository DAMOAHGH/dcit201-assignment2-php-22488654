<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private const FEE_RATE = 0.025;

    private string $digits;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/[\s-]/', '', $cardNumber);
        if (!ctype_digit($digits) || strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must be digits (at least 4)');
        }
        $this->digits = $digits;
    }

    public function getName(): string
    {
        return 'Card ending ' . substr($this->digits, -4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * self::FEE_RATE, 2);
    }
}

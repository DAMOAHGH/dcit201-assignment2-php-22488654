<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// The function never asks "which class is this?". It only calls the two interface methods,
// and the object itself answers. (The amount check below is about the money, not the class.)
function checkout(PaymentMethod $method, float $amount): string
{
    if ($amount <= 0) {
        throw new InvalidArgumentException('Amount must be more than 0');
    }

    $fee = $method->getFee($amount);

    return sprintf(
        'Amount GHS %.2F | %s | Fee GHS %.2F | Total GHS %.2F',
        $amount,
        $method->getName(),
        $fee,
        $amount + $fee
    );
}

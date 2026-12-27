<?php
// Name: Damoah Ebenezer | Student ID: 22488654 | Question 2
declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // Not final: FoodItem, ElectronicItem and SmartPhone all extend the summary
    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2F', $this->name, $this->sku, $this->price);
    }

    // Only here, never rewritten in a subclass
    final public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100');
        }
        $this->price = round($this->price - ($this->price * $percent / 100), 2);
    }
}

<?php

declare(strict_types=1);

namespace FunctionalPHP\Cart;

/**
 * Immutable Cart Item
 * Using readonly properties to ensure immutability
 */
readonly class Item
{
    public function __construct(
        public string $name,
        public float $price,
        public int $quantity,
        public string $category = 'general'
    ) {
    }

    /**
     * Create a new item with updated quantity (immutable update)
     */
    public function withQuantity(int $quantity): self
    {
        return new self($this->name, $this->price, $quantity, $this->category);
    }

    /**
     * Get the total price for this item (price * quantity)
     */
    public function total(): float
    {
        return $this->price * $this->quantity;
    }
}

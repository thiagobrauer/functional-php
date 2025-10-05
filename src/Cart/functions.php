<?php

declare(strict_types=1);

namespace FunctionalPHP\Cart;

use function FunctionalPHP\Functional\map;
use function FunctionalPHP\Functional\filter;
use function FunctionalPHP\Functional\reduce;
use function FunctionalPHP\Functional\pluck;
use function FunctionalPHP\Functional\sum;
use function FunctionalPHP\Functional\pipe;

/**
 * Calculate subtotal (sum of all item totals)
 */
function subtotal(array $items): float
{
    $totals = map(fn(Item $item) => $item->total())($items);
    return sum($totals);
}

/**
 * Apply a percentage discount
 */
function applyDiscount(float $percentage): callable
{
    return fn(float $amount): float => $amount * (1 - $percentage / 100);
}

/**
 * Apply tax
 */
function applyTax(float $percentage): callable
{
    return fn(float $amount): float => $amount * (1 + $percentage / 100);
}

/**
 * Add flat shipping cost
 */
function addShipping(float $cost): callable
{
    return fn(float $amount): float => $amount + $cost;
}

/**
 * Free shipping if amount is above threshold
 */
function freeShippingAbove(float $threshold, float $shippingCost): callable
{
    return fn(float $amount): float =>
        $amount >= $threshold ? $amount : $amount + $shippingCost;
}

/**
 * Calculate total with discount, tax, and shipping
 */
function calculateTotal(
    array $items,
    float $discountPercentage = 0,
    float $taxPercentage = 0,
    float $shippingCost = 0
): float {
    $pipeline = pipe(
        fn($items) => subtotal($items),
        applyDiscount($discountPercentage),
        applyTax($taxPercentage),
        addShipping($shippingCost)
    );

    return $pipeline($items);
}

/**
 * Filter items by category
 */
function itemsByCategory(string $category): callable
{
    return filter(fn(Item $item) => $item->category === $category);
}

/**
 * Filter items by minimum price
 */
function itemsAbovePrice(float $minPrice): callable
{
    return filter(fn(Item $item) => $item->price >= $minPrice);
}

/**
 * Count total quantity of items
 */
function totalQuantity(array $items): int
{
    $quantities = pluck('quantity')($items);
    return (int) sum($quantities);
}

/**
 * Apply bulk discount based on quantity
 */
function bulkDiscount(int $threshold, float $discountPercentage): callable
{
    return function(array $items) use ($threshold, $discountPercentage): array {
        return map(function(Item $item) use ($threshold, $discountPercentage) {
            if ($item->quantity >= $threshold) {
                $newPrice = $item->price * (1 - $discountPercentage / 100);
                return new Item(
                    $item->name,
                    $newPrice,
                    $item->quantity,
                    $item->category
                );
            }
            return $item;
        })($items);
    };
}

/**
 * Get most expensive item
 */
function mostExpensiveItem(array $items): ?Item
{
    if (empty($items)) {
        return null;
    }

    return reduce(
        fn(?Item $max, Item $item) =>
            $max === null || $item->price > $max->price ? $item : $max,
        null
    )($items);
}

/**
 * Group items by category
 */
function groupByCategory(array $items): array
{
    return reduce(
        function(array $groups, Item $item) {
            $groups[$item->category][] = $item;
            return $groups;
        },
        []
    )($items);
}

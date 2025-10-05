<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use FunctionalPHP\Cart\Item;
use function FunctionalPHP\Cart\subtotal;
use function FunctionalPHP\Cart\calculateTotal;
use function FunctionalPHP\Cart\itemsByCategory;
use function FunctionalPHP\Cart\itemsAbovePrice;
use function FunctionalPHP\Cart\totalQuantity;
use function FunctionalPHP\Cart\bulkDiscount;
use function FunctionalPHP\Cart\mostExpensiveItem;
use function FunctionalPHP\Cart\groupByCategory;
use function FunctionalPHP\Functional\pipe;

// Create shopping cart items (immutable objects)
$cart = [
    new Item('Laptop', 999.99, 1, 'electronics'),
    new Item('Mouse', 29.99, 2, 'electronics'),
    new Item('Keyboard', 79.99, 1, 'electronics'),
    new Item('PHP Book', 39.99, 3, 'books'),
    new Item('Desk Lamp', 24.99, 2, 'furniture'),
];

echo "=== Shopping Cart Example ===\n\n";

// Example 1: Basic calculations
echo "1. Basic Calculations\n";
echo "   Items in cart: " . count($cart) . "\n";
echo "   Total quantity: " . totalQuantity($cart) . "\n";
echo "   Subtotal: $" . number_format(subtotal($cart), 2) . "\n\n";

// Example 2: Filtering items
echo "2. Filter Electronics (category)\n";
$electronics = itemsByCategory('electronics')($cart);
echo "   Electronics items: " . count($electronics) . "\n";
echo "   Electronics subtotal: $" . number_format(subtotal($electronics), 2) . "\n\n";

// Example 3: Filter by price
echo "3. Filter Items Above $50\n";
$expensive = itemsAbovePrice(50.00)($cart);
foreach ($expensive as $item) {
    echo "   - {$item->name}: \${$item->price}\n";
}
echo "\n";

// Example 4: Calculate total with discount, tax, and shipping
echo "4. Calculate Total (10% discount, 8% tax, \$15 shipping)\n";
$total = calculateTotal($cart, 10, 8, 15);
echo "   Final Total: $" . number_format($total, 2) . "\n\n";

// Example 5: Apply bulk discount (3+ items get 15% off)
echo "5. Apply Bulk Discount (3+ items = 15% off)\n";
$discountedCart = bulkDiscount(3, 15)($cart);
echo "   Original subtotal: $" . number_format(subtotal($cart), 2) . "\n";
echo "   After bulk discount: $" . number_format(subtotal($discountedCart), 2) . "\n\n";

// Example 6: Find most expensive item
echo "6. Most Expensive Item\n";
$mostExpensive = mostExpensiveItem($cart);
echo "   {$mostExpensive->name}: \${$mostExpensive->price}\n\n";

// Example 7: Group items by category
echo "7. Group by Category\n";
$grouped = groupByCategory($cart);
foreach ($grouped as $category => $items) {
    echo "   {$category}: " . count($items) . " items, ";
    echo "subtotal: $" . number_format(subtotal($items), 2) . "\n";
}
echo "\n";

// Example 8: Complex pipeline
echo "8. Complex Pipeline (filter electronics, apply discount, calculate total)\n";
$complexCalculation = pipe(
    itemsByCategory('electronics'),
    bulkDiscount(2, 10),
    fn($items) => calculateTotal($items, 5, 8.5, 10)
);
$result = $complexCalculation($cart);
echo "   Electronics with discounts + tax + shipping: $" . number_format($result, 2) . "\n\n";

// Example 9: Immutability demonstration
echo "9. Immutability Demonstration\n";
$originalItem = new Item('Monitor', 299.99, 1, 'electronics');
$updatedItem = $originalItem->withQuantity(3);
echo "   Original: {$originalItem->quantity}x {$originalItem->name} = \$" . number_format($originalItem->total(), 2) . "\n";
echo "   Updated:  {$updatedItem->quantity}x {$updatedItem->name} = \$" . number_format($updatedItem->total(), 2) . "\n";
echo "   (Original unchanged: quantity still {$originalItem->quantity})\n";

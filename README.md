# Functional Programming in PHP: Shopping Cart Example

A practical demonstration of functional programming concepts in PHP 8.1+, using a shopping cart calculator as a real-world example.

## Key Functional Programming Concepts Demonstrated

### 1. **Pure Functions**
Functions that always return the same output for the same input, with no side effects.

```php
// Pure function - always returns same result for same inputs
function applyDiscount(float $percentage): callable
{
    return fn(float $amount): float => $amount * (1 - $percentage / 100);
}
```

### 2. **Immutability**
Data that cannot be changed after creation. Using PHP 8.1's `readonly` properties:

```php
readonly class Item
{
    public function __construct(
        public string $name,
        public float $price,
        public int $quantity,
    ) {}

    // Returns a new instance instead of modifying existing one
    public function withQuantity(int $quantity): self
    {
        return new self($this->name, $this->price, $quantity);
    }
}
```

### 3. **Higher-Order Functions**
Functions that take other functions as arguments or return functions.

```php
// map, filter, and reduce are higher-order functions
function map(callable $fn): callable
{
    return fn(array $items): array => array_map($fn, $items);
}

// Usage
$totals = map(fn(Item $item) => $item->total())($items);
```

### 4. **Function Composition**
Combining simple functions to build more complex operations.

```php
// Pipe combines functions left-to-right
$total = pipe(
    fn($items) => subtotal($items),
    applyDiscount(10),
    applyTax(8),
    addShipping(15)
)($cart);
```

### 5. **Currying and Partial Application**
Breaking down multi-argument functions into single-argument functions.

```php
// Curried function
$discountBy10 = applyDiscount(10);  // Returns a function
$result = $discountBy10(100);       // Now apply it: 90
```

## Project Structure

```
functional-php/
├── src/
│   ├── Functional/
│   │   └── functions.php    # Core FP utilities (map, filter, reduce, pipe, compose)
│   └── Cart/
│       ├── Item.php          # Immutable cart item class
│       └── functions.php     # Cart-specific pure functions
├── example.php               # Demonstration of all features
├── composer.json
└── README.md
```

## Installation

```bash
composer install
```

## Running the Example

```bash
php example.php
```

## Core Functional Utilities

Located in `src/Functional/functions.php`:

- **map()** - Transform each element in an array
- **filter()** - Keep only elements that satisfy a predicate
- **reduce()** - Combine all elements into a single value
- **pipe()** - Combine functions left-to-right (f, g, h → h(g(f(x))))
- **compose()** - Combine functions right-to-left (f, g, h → f(g(h(x))))
- **curry()** - Transform multi-argument function to accept arguments one at a time
- **partial()** - Fix some arguments of a function
- **pluck()** - Extract a property from each element

## Shopping Cart Functions

Located in `src/Cart/functions.php`:

### Calculation Functions
- `subtotal(array $items): float` - Calculate sum of all item totals
- `calculateTotal()` - Complete calculation with discount, tax, shipping
- `totalQuantity(array $items): int` - Count all items

### Transformation Functions
- `applyDiscount(float $percentage): callable` - Apply percentage discount
- `applyTax(float $percentage): callable` - Add tax
- `addShipping(float $cost): callable` - Add shipping cost
- `bulkDiscount(int $threshold, float $discount): callable` - Discount for bulk purchases

### Filter Functions
- `itemsByCategory(string $category): callable` - Filter by category
- `itemsAbovePrice(float $minPrice): callable` - Filter by minimum price

### Aggregation Functions
- `mostExpensiveItem(array $items): ?Item` - Find highest price item
- `groupByCategory(array $items): array` - Group items by category

## Example Use Cases

### Basic Calculation
```php
$cart = [
    new Item('Laptop', 999.99, 1, 'electronics'),
    new Item('Mouse', 29.99, 2, 'electronics'),
];

$total = calculateTotal($cart, $discount: 10, $tax: 8, $shipping: 15);
// Applies 10% discount, 8% tax, and $15 shipping
```

### Filtering and Transforming
```php
// Get all electronics
$electronics = itemsByCategory('electronics')($cart);

// Apply bulk discount for items with 3+ quantity
$discounted = bulkDiscount(threshold: 3, discount: 15)($cart);
```

### Complex Pipeline
```php
$result = pipe(
    itemsByCategory('electronics'),
    bulkDiscount(2, 10),
    fn($items) => calculateTotal($items, 5, 8.5, 10)
)($cart);
```

## Benefits of This Functional Approach

1. **Testability** - Pure functions are easy to test
2. **Composability** - Small functions combine to create complex behavior
3. **Readability** - Declarative code that describes "what" not "how"
4. **Predictability** - Same inputs always produce same outputs
5. **Reusability** - Generic utilities work with any data
6. **Maintainability** - Immutability prevents unexpected state changes

## PHP 8.1+ Features Used

- Arrow functions (`fn() => ...`)
- Named arguments
- Readonly properties
- Constructor property promotion
- Union types
- Strict types

## For Your Article

This example showcases:

1. How functional programming can be practical and applied to real-world scenarios
2. PHP's support for functional paradigms despite being primarily imperative
3. The readability and maintainability benefits of pure functions and immutability
4. How to build a functional utility library in PHP
5. Comparison between procedural and functional approaches

You can extract code snippets from any of the files to illustrate specific concepts in your article.

<?php

declare(strict_types=1);

namespace FunctionalPHP\Functional;

/**
 * Map: Transform each element in an array
 */
function map(callable $fn): callable
{
    return fn(array $items): array => array_map($fn, $items);
}

/**
 * Filter: Keep only elements that satisfy the predicate
 */
function filter(callable $predicate): callable
{
    return fn(array $items): array => array_filter($items, $predicate);
}

/**
 * Reduce: Combine all elements into a single value
 */
function reduce(callable $fn, mixed $initial): callable
{
    return fn(array $items): mixed => array_reduce($items, $fn, $initial);
}

/**
 * Compose: Combine functions right-to-left (mathematical composition)
 * compose(f, g, h)(x) = f(g(h(x)))
 */
function compose(callable ...$functions): callable
{
    return fn($value) => array_reduce(
        array_reverse($functions),
        fn($carry, $fn) => $fn($carry),
        $value
    );
}

/**
 * Pipe: Combine functions left-to-right (pipeline)
 * pipe(f, g, h)(x) = h(g(f(x)))
 */
function pipe(callable ...$functions): callable
{
    return fn($value) => array_reduce(
        $functions,
        fn($carry, $fn) => $fn($carry),
        $value
    );
}

/**
 * Curry: Transform a function to accept arguments one at a time
 */
function curry(callable $fn): callable
{
    return function (...$args) use ($fn) {
        $reflection = new \ReflectionFunction($fn);
        $required = $reflection->getNumberOfRequiredParameters();

        if (count($args) >= $required) {
            return $fn(...$args);
        }

        return fn(...$nextArgs) => curry($fn)(...$args, ...$nextArgs);
    };
}

/**
 * Partial application: Fix some arguments of a function
 */
function partial(callable $fn, ...$fixedArgs): callable
{
    return fn(...$remainingArgs) => $fn(...$fixedArgs, ...$remainingArgs);
}

/**
 * Sum all numbers in an array
 */
function sum(array $numbers): float|int
{
    return array_sum($numbers);
}

/**
 * Get a property from an object or array
 */
function prop(string $key): callable
{
    return fn($item) => is_array($item) ? $item[$key] : $item->$key;
}

/**
 * Create an array of values by extracting a property from each item
 */
function pluck(string $key): callable
{
    return map(prop($key));
}

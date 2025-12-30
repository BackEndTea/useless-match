<?php

declare(strict_types=1);

function test(mixed $foo, mixed $bar, mixed $baz, mixed $a): void
{
    match ($foo) {
        true => throw new Exception('foo'),
        default => ''
    };

    match ($foo) {
        false => throw new Exception('foo'),
        default => ''
    };

    // Not reported, multiple arms
    match ($foo) {
        true => throw new Exception('foo'),
        false => throw new Exception('bar'),
        default => ''
    };

    // Not reported, no default
    match ($foo) {
        true => throw new Exception('foo'),
        false => throw new Exception('bar'),
    };
}

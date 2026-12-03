<?php

use JsonataPhp\EvaluationException;
use JsonataPhp\ExpressionService;

it('handles independent tail calls across a large collection', function () {
    $expression = <<<'JSONATA'
(
    $increment := function($value) { $value + 1 };
    $map([1..20000], function($value) { $increment($value) })
)
JSONATA;

    expect((new ExpressionService)->evaluate($expression, []))->toBe(range(2, 20001));
});

it('bounds recursive tail calls', function () {
    $expression = <<<'JSONATA'
(
    $recurse := function($value) { $recurse($value + 1) };
    $recurse(0)
)
JSONATA;

    $observed = [];
    $observer = static function (int $length) use (&$observed): void {
        $observed[] = $length;
    };

    expect(fn () => (new ExpressionService)->evaluateWithTailCallObserver($expression, [], [], $observer))
        ->toThrow(EvaluationException::class, 'Error U1001: Stack overflow error.');
    expect($observed)->toBe([10000]);
});

it('allows a builtin to return after the last permitted recursive tail call', function () {
    $expression = <<<'JSONATA'
(
    $recurse := function($value) {
        $value = 0 ? $string($value) : $recurse($value - 1)
    };
    $recurse(10000)
)
JSONATA;

    expect((new ExpressionService)->evaluate($expression, []))->toBe('0');
});

it('observes each tail call chain, including nested evaluation, without retaining its observer', function () {
    $expression = <<<'JSONATA'
(
    $recurse := function($value) { $value = 0 ? 0 : $recurse($value - 1) };
    [$recurse(3), $recurse(5), $eval('($f := function($n) { $n = 0 ? 0 : $f($n - 1) }; $f(7))')]
)
JSONATA;
    $observed = [];
    $service = new ExpressionService;
    $observer = static function (int $length) use (&$observed): void {
        $observed[] = $length;
    };

    expect($service->evaluateWithTailCallObserver($expression, [], [], $observer))->toBe([0, 0, 0])
        ->and($service->evaluate($expression, []))->toBe([0, 0, 0])
        ->and($observed)->toBe([3, 5, 7]);
});

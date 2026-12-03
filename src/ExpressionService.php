<?php

namespace JsonataPhp;

use Closure;
use JsonataPhp\Formatters\IntegerFormatter;
use JsonataPhp\Formatters\NumberFormatter;

class ExpressionService
{
    public function __construct(
        ?Lexer $lexer = null,
        ?Parser $parser = null,
        ?Evaluator $evaluator = null,
    ) {
        $lexer ??= new Lexer;
        $parser ??= new Parser;
        $evaluator ??= new Evaluator(
            new Functions($lexer, $parser, new IntegerFormatter, new NumberFormatter)
        );

        $this->lexer = $lexer;
        $this->parser = $parser;
        $this->evaluator = $evaluator;
    }

    private readonly Lexer $lexer;

    private readonly Parser $parser;

    private readonly Evaluator $evaluator;

    /**
     * @param  array<string, mixed>  $bindings
     */
    public function evaluate(string $expression, mixed $context, array $bindings = []): mixed
    {
        $tokens = $this->lexer->tokenize($expression);
        $ast = $this->parser->parse($tokens);

        return $this->evaluator->evaluateWithContext($ast, $context, $context, $bindings);
    }

    /**
     * Return empty JSON objects as stdClass, including inside arrays and objects.
     *
     * @param  array<string, mixed>  $bindings
     */
    public function evaluatePreservingEmptyObjects(string $expression, mixed $context, array $bindings = []): mixed
    {
        $tokens = $this->lexer->tokenize($expression);
        $ast = $this->parser->parse($tokens);

        return $this->evaluator->evaluatePreservingEmptyObjects($ast, $context, $bindings);
    }

    /**
     * The observer receives the number of dispatched calls when each chain
     * completes or fails, including chains in nested evaluations.
     *
     * @param  array<string, mixed>  $bindings
     * @param  Closure(int): void  $observer
     */
    public function evaluateWithTailCallObserver(
        string $expression,
        mixed $context,
        array $bindings,
        Closure $observer,
    ): mixed {
        return $this->evaluator->withTailCallObserver(
            $observer,
            fn () => $this->evaluate($expression, $context, $bindings),
        );
    }
}

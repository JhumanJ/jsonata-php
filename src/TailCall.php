<?php

namespace JsonataPhp;

use Closure;

/** @internal */
final readonly class TailCall
{
    /** @param array<int, mixed> $arguments */
    public function __construct(
        public Closure $callee,
        public array $arguments,
        public mixed $context,
        public int $position,
    ) {}
}

<?php

use JsonataPhp\EvaluationException;
use JsonataPhp\ExpressionService;
use PHPUnit\Framework\ExpectationFailedException;

function jsonata_upstream_theme_cases(string $theme): array
{
    $themes = [
        'functions' => [
            'groups' => [
                'function-append',
                'function-contains',
                'function-join',
                'function-keys',
                'function-length',
                'function-lookup',
                'function-lowercase',
                'function-pad',
                'function-replace',
                'function-split',
                'function-substring',
                'function-substringAfter',
                'function-substringBefore',
                'function-trim',
                'function-uppercase',
            ],
            'cases' => [
                'function-append/case000.json',
                'function-append/case001.json',
                'function-append/case002.json',
                'function-contains/case000.json',
                'function-contains/case001.json',
                'function-join/case000.json',
                'function-join/case001.json',
                'function-join/case002.json',
                'function-keys/case000.json',
                'function-length/case000.json',
                'function-length/case006.json',
                'function-length/case010.json',
                'function-lookup/case000.json',
                'function-lookup/case001.json',
                'function-lowercase/case000.json',
                'function-pad/case010.json',
                'function-pad/case011.json',
                'function-replace/case000.json',
                'function-replace/case001.json',
                'function-replace/case002.json',
                'function-split/case000.json',
                'function-split/case001.json',
                'function-split/case002.json',
                'function-substring/case000.json',
                'function-substring/case006.json',
                'function-substring/case010.json',
                'function-substring/case011.json',
                'function-substringAfter/case000.json',
                'function-substringAfter/case001.json',
                'function-substringBefore/case000.json',
                'function-substringBefore/case001.json',
                'function-trim/case000.json',
                'function-trim/case001.json',
                'function-uppercase/case000.json',
            ],
        ],
        'datetime' => [
            'groups' => [
                'function-formatInteger',
                'function-parseInteger',
                'function-tomillis',
                'function-fromMillis',
            ],
            'cases' => [
                'function-formatInteger/formatInteger.json#1',
                'function-formatInteger/formatInteger.json#2',
                'function-formatInteger/formatInteger.json#3',
                'function-parseInteger/parseInteger.json#1',
                'function-parseInteger/parseInteger.json#2',
                'function-tomillis/case001.json',
                'function-tomillis/case002.json',
                'function-tomillis/case003.json',
                'function-fromMillis/case000.json',
                'function-fromMillis/case001.json',
            ],
        ],
        'higher-order' => [
            'groups' => [
                'higher-order-functions',
                'hof-filter',
                'hof-map',
                'hof-reduce',
                'hof-single',
                'lambdas',
                'partial-application',
            ],
            'cases' => [
                'higher-order-functions/case000.json',
                'higher-order-functions/case001.json',
                'hof-filter/case000.json',
                'hof-map/case000.json',
                'hof-map/case001.json',
                'hof-reduce/case002.json',
                'hof-reduce/case005.json',
                'hof-single/case000.json',
                'lambdas/case000.json',
                'lambdas/case001.json',
                'lambdas/case002.json',
                'partial-application/case000.json',
                'partial-application/case001.json',
            ],
        ],
        'signatures' => [
            'groups' => ['function-signatures'],
            'cases' => [
                'function-signatures/case000.json',
                'function-signatures/case002.json',
                'function-signatures/case003.json',
                'function-signatures/case004.json',
                'function-signatures/case005.json',
                'function-signatures/case006.json',
                'function-signatures/case007.json',
                'function-signatures/case008.json',
                'function-signatures/case009.json',
                'function-signatures/case010.json',
                'function-signatures/case011.json',
                'function-signatures/case012.json',
                'function-signatures/case013.json',
                'function-signatures/case014.json',
                'function-signatures/case015.json',
                'function-signatures/case016.json',
                'function-signatures/case017.json',
                'function-signatures/case018.json',
                'function-signatures/case019.json',
                'function-signatures/case020.json',
                'function-signatures/case021.json',
                'function-signatures/case022.json',
                'function-signatures/case023.json',
                'function-signatures/case024.json',
                'function-signatures/case025.json',
                'function-signatures/case026.json',
                'function-signatures/case027.json',
                'function-signatures/case028.json',
                'function-signatures/case029.json',
                'function-signatures/case030.json',
                'function-signatures/case031.json',
                'function-signatures/case032.json',
                'function-signatures/case033.json',
                'function-signatures/case039.json',
                'function-signatures/case040.json',
            ],
        ],
        'paths' => [
            'groups' => [
                'descendent-operator',
                'missing-paths',
                'multiple-array-selectors',
                'parent-operator',
                'predicates',
                'quoted-selectors',
                'simple-array-selectors',
                'wildcards',
            ],
            'cases' => [
                'descendent-operator/case000.json',
                'descendent-operator/case001.json',
                'descendent-operator/case002.json',
                'descendent-operator/case003.json',
                'descendent-operator/case004.json',
                'descendent-operator/case005.json',
                'descendent-operator/case006.json',
                'descendent-operator/case007.json',
                'descendent-operator/case008.json',
                'descendent-operator/case009.json',
                'descendent-operator/case010.json',
                'descendent-operator/case011.json',
                'descendent-operator/case012.json',
                'descendent-operator/case013.json',
                'descendent-operator/case014.json',
                'descendent-operator/case015.json',
                'descendent-operator/case016.json',
                'missing-paths/case000.json',
                'missing-paths/case001.json',
                'multiple-array-selectors/case000.json',
                'multiple-array-selectors/case001.json',
                'multiple-array-selectors/case002.json',
                'parent-operator/parent.json#0',
                'parent-operator/parent.json#1',
                'parent-operator/parent.json#2',
                'parent-operator/parent.json#3',
                'parent-operator/parent.json#4',
                'parent-operator/parent.json#5',
                'parent-operator/parent.json#6',
                'parent-operator/parent.json#7',
                'parent-operator/parent.json#8',
                'parent-operator/parent.json#9',
                'parent-operator/parent.json#10',
                'parent-operator/parent.json#11',
                'parent-operator/parent.json#12',
                'parent-operator/parent.json#13',
                'parent-operator/parent.json#14',
                'parent-operator/parent.json#15',
                'parent-operator/parent.json#16',
                'parent-operator/parent.json#17',
                'parent-operator/parent.json#18',
                'parent-operator/parent.json#19',
                'parent-operator/parent.json#20',
                'parent-operator/parent.json#21',
                'parent-operator/parent.json#22',
                'parent-operator/parent.json#23',
                'parent-operator/parent.json#24',
                'parent-operator/parent.json#25',
                'parent-operator/parent.json#26',
                'parent-operator/parent.json#27',
                'predicates/case001.json',
                'quoted-selectors/case000.json',
                'quoted-selectors/case001.json',
                'simple-array-selectors/case000.json',
                'simple-array-selectors/case001.json',
                'simple-array-selectors/case002.json',
                'simple-array-selectors/case003.json',
                'simple-array-selectors/case004.json',
                'simple-array-selectors/case005.json',
                'simple-array-selectors/case007.json',
                'simple-array-selectors/case008.json',
                'simple-array-selectors/case010.json',
                'simple-array-selectors/case011.json',
                'simple-array-selectors/case016.json',
                'wildcards/case001.json',
                'wildcards/case002.json',
            ],
        ],
        'regex' => [
            'groups' => ['regex'],
            'cases' => [
                'regex/case006.json',
                'regex/case010.json',
                'regex/case030.json',
            ],
        ],
        'eval' => [
            'groups' => ['function-eval'],
            'cases' => [
                'function-eval/case000.json',
                'function-eval/case001.json',
                'function-eval/case002.json',
                'function-eval/case003.json',
                'function-eval/case006.json',
                'function-eval/case008.json#0',
                'function-eval/case008.json#1',
                'function-eval/case008.json#2',
                'function-eval/case008.json#3',
            ],
        ],
        'transforms' => [
            'groups' => ['transforms'],
            'cases' => [
                'transforms/case006.json',
                'transforms/case011.json',
            ],
        ],
        'errors' => [
            'groups' => ['function-contains', 'function-replace', 'function-split'],
            'cases' => [
                'function-contains/case006.json',
                'function-replace/case009.json',
                'function-split/case011.json',
            ],
        ],
    ];

    $config = $themes[$theme];

    return array_map(
        fn (array $case): array => [$case],
        jsonata_test_upstream_cases($config['groups'], $config['cases'])
    );
}

/**
 * Known cases where jsonata-php returns null and jsonata-js returns undefined, or the reverse.
 * The undefined-vs-null check skips these cases. Remove an entry when its fix merges.
 *
 * @return array<string, string>
 */
function jsonata_upstream_known_undefined_divergences(): array
{
    return [
        'function-assert/case001.json' => '$assert() returns null instead of undefined (no PR yet)',
        'function-assert/case007.json' => '$assert() returns null instead of undefined (no PR yet)',
        'function-average/case003.json' => '$average([]) returns null (no PR yet)',
        'function-max/case003.json' => '$max([]) returns null (no PR yet)',
        'function-max/case017.json' => '$min([]) returns null (no PR yet)',
        'function-tomillis/parseDateTime.json#1' => '$toMillis() returns null when the picture does not match (no PR yet)',
        'function-tomillis/parseDateTime.json#34' => '$toMillis() returns null when the picture does not match (no PR yet)',
        'function-typeOf/case001.json' => '$type() of an undefined value returns null (no PR yet)',
        'function-distinct/distinct.json#3' => '$distinct(null) returns undefined instead of null (no PR yet)',
    ];
}

/**
 * Exact PHP results for fixtures where JavaScript returns undefined.
 *
 * @return array<string, bool|string>
 */
function jsonata_upstream_known_scalar_divergences(): array
{
    return [
        // PHP returns false for relational comparisons with a missing operand.
        'comparison-operators/case027.json' => false,
        'comparison-operators/case028.json' => false,
        // PHP converts a missing value to false in $boolean() and to '' in $join().
        'function-boolean/case020.json' => false,
        'function-join/case007.json' => '',
        'function-signatures/case018.json' => '',
    ];
}

/**
 * @return array<string, true>
 */
function jsonata_upstream_enabled_case_ids(): array
{
    static $caseIds = null;

    if ($caseIds !== null) {
        return $caseIds;
    }

    $caseIds = [];

    foreach (['functions', 'datetime', 'higher-order', 'signatures', 'paths', 'regex', 'eval', 'transforms', 'errors'] as $theme) {
        foreach (jsonata_upstream_theme_cases($theme) as [$case]) {
            $caseIds[$case['_case_id']] = true;
        }
    }

    $fullyCompatibleGroups = [
        'array-constructor',
        'comparison-operators',
        'comments',
        'context',
        'blocks',
        'boolean-expresssions',
        'closures',
        'coalescing-operator',
        'conditionals',
        'default-operator',
        'descendent-operator',
        'encoding',
        'errors',
        'fields',
        'flattening',
        'function-abs',
        'function-applications',
        'function-assert',
        'function-append',
        'function-average',
        'function-boolean',
        'function-ceil',
        'function-contains',
        'function-count',
        'function-decodeUrl',
        'function-decodeUrlComponent',
        'function-each',
        'function-encodeUrl',
        'function-encodeUrlComponent',
        'function-error',
        'function-eval',
        'function-exists',
        'function-signatures',
        'function-floor',
        'function-fromMillis',
        'function-formatBase',
        'function-formatInteger',
        'function-formatNumber',
        'function-distinct',
        'function-join',
        'function-keys',
        'function-length',
        'function-lookup',
        'function-lowercase',
        'function-max',
        'function-merge',
        'function-number',
        'function-pad',
        'function-parseInteger',
        'function-power',
        'function-replace',
        'function-round',
        'function-reverse',
        'function-shuffle',
        'function-sift',
        'function-sort',
        'function-split',
        'function-spread',
        'function-sqrt',
        'function-string',
        'function-substring',
        'function-substringAfter',
        'function-substringBefore',
        'function-sum',
        'function-tomillis',
        'function-trim',
        'function-typeOf',
        'function-uppercase',
        'function-zip',
        'higher-order-functions',
        'hof-filter',
        'hof-map',
        'hof-reduce',
        'hof-single',
        'hof-zip-map',
        'inclusion-operator',
        'joins',
        'lambdas',
        'literals',
        'matchers',
        'missing-paths',
        'multiple-array-selectors',
        'null',
        'numeric-operators',
        'object-constructor',
        'parent-operator',
        'parentheses',
        'partial-application',
        'performance',
        'predicates',
        'quoted-selectors',
        'range-operator',
        'regex',
        'simple-array-selectors',
        'sorting',
        'string-concat',
        'tail-recursion',
        'token-conversion',
        'transform',
        'transforms',
        'variables',
        'wildcards',
    ];

    foreach (jsonata_test_upstream_cases($fullyCompatibleGroups) as $case) {
        $caseIds[$case['_case_id']] = true;
    }

    return $caseIds;
}

function jsonata_upstream_all_cases(): array
{
    return array_map(
        fn (array $case): array => [$case],
        jsonata_test_upstream_cases()
    );
}

function jsonata_upstream_input(array $case): mixed
{
    if (array_key_exists('data', $case)) {
        return $case['data'];
    }

    $dataset = $case['dataset'] ?? null;

    if ($dataset === null) {
        return null;
    }

    return jsonata_test_upstream_datasets()[$dataset] ?? null;
}

function jsonata_upstream_normalize(mixed $value, bool $unordered = false): mixed
{
    if (! is_array($value)) {
        return $value;
    }

    $normalized = array_map(
        fn (mixed $item): mixed => jsonata_upstream_normalize($item, $unordered),
        $value
    );

    if ($unordered && array_is_list($normalized)) {
        usort($normalized, fn (mixed $left, mixed $right): int => strcmp(json_encode($left), json_encode($right)));
    }

    return $normalized;
}

function jsonata_upstream_assert_case(ExpressionService $service, array $case): void
{
    $input = jsonata_upstream_input($case);
    $bindings = $case['bindings'] ?? [];

    // This descendant fixture supplies no input. The JavaScript helper sends explicit JSON null.
    $useFixtureOutcome = ($case['_group'] ?? null) === 'tail-recursion'
        || $case['_case_id'] === 'descendent-operator/case016.json';
    $js = $useFixtureOutcome
        ? jsonata_test_expected_upstream_outcome($case)
        : jsonata_test_evaluate_with_local_js(
            $case['expr'],
            $input,
            $bindings
        );

    expect($js)->not->toBeNull($case['_case_id'].' has no expected upstream outcome.');

    try {
        $php = [
            'ok' => true,
            'result' => $service->evaluate($case['expr'], $input, $bindings),
        ];
    } catch (EvaluationException $exception) {
        $php = [
            'ok' => false,
            'error' => [
                'code' => $exception->jsonataCode,
                'position' => $exception->position,
                'message' => $exception->getMessage(),
            ],
        ];
    }

    expect($php['ok'])->toBe($js['ok'], $case['_case_id'].' :: '.$case['expr']);

    if (! $js['ok']) {
        expect($php['error']['code'] ?? null)->toBe($js['error']['code'] ?? null, $case['_case_id']);

        return;
    }

    if ($php['result'] === null || $js['result'] === null) {
        if ($php['result'] !== null && ($js['undefinedResult'] ?? false)) {
            $knownResult = jsonata_upstream_known_scalar_divergences()[$case['_case_id']] ?? null;
            expect($php['result'])->toBe($knownResult, $case['_case_id']);

            return;
        }

        expect($php['result'])->toBe($js['result'], $case['_case_id']);

        if (! isset(jsonata_upstream_known_undefined_divergences()[$case['_case_id']])) {
            // evaluate() exposes both null and undefined as PHP null.
            expect($service->evaluate('$exists(('.$case['expr'].'))', $input, $bindings))
                ->toBe(($js['undefinedResult'] ?? false) !== true, $case['_case_id'].' :: undefined vs null');
        }

        return;
    }

    $unordered = (bool) ($case['unordered'] ?? false);

    expect(jsonata_upstream_normalize($php['result'], $unordered))
        ->toEqual(jsonata_upstream_normalize($js['result'], $unordered), $case['_case_id']);
}

it('rejects a scalar substituted for null or undefined and vice versa', function (string $expression, mixed $phpResult) {
    $service = new class($phpResult) extends ExpressionService
    {
        public function __construct(private mixed $result) {}

        public function evaluate(string $expression, mixed $context, array $bindings = []): mixed
        {
            return $this->result;
        }
    };

    expect(fn () => jsonata_upstream_assert_case($service, [
        'expr' => $expression,
        '_case_id' => 'strict-null-comparison',
    ]))->toThrow(ExpectationFailedException::class, 'strict-null-comparison');
})->with([
    'false instead of null' => ['null', false],
    'zero instead of null' => ['null', 0],
    'empty string instead of undefined' => ['nothing', ''],
    'null instead of false' => ['false', null],
]);

describe('Upstream Jsonata parity fixtures', function () {
    beforeEach(function () {
        $this->service = jsonata_test_resolve(ExpressionService::class);
    });

    it('has the vendored upstream test-suite datasets and groups', function () {
        $upstream = jsonata_test_upstream_dir();

        expect($upstream)->not->toBeNull();
        expect(glob($upstream.'/test-suite/datasets/*.json') ?: [])->toHaveCount(28);
        expect(glob($upstream.'/test-suite/groups/*', GLOB_ONLYDIR) ?: [])->toHaveCount(102);
    });

    it('tracks every vendored upstream fixture case', function (array $case) {
        if (jsonata_test_upstream_dir() === null) {
            $this->markTestSkipped('Unable to locate the vendored upstream jsonata test suite.');
        }

        if (! isset(jsonata_upstream_enabled_case_ids()[$case['_case_id']])) {
            $this->markTestSkipped('Vendored upstream fixture is tracked but not enabled for PHP parity yet.');
        }

        jsonata_upstream_assert_case($this->service, $case);
    })->with(fn (): array => jsonata_upstream_all_cases());
});

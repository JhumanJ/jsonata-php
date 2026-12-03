<?php

use JsonataPhp\EvaluationException;
use JsonataPhp\ExpressionService;

it('preserves empty objects inside JSONata expressions like JavaScript', function (string $expression, mixed $expected) {
    $js = jsonata_test_evaluate_with_local_js($expression, null);

    expect($js['ok'])->toBeTrue();
    expect($js['result'])->toBe($expected);
    expect((new ExpressionService)->evaluate($expression, null))->toBe($expected);
})->with([
    'nested literal' => ['$type([{}][0])', 'object'],
    'array remains distinct' => ['$type([])', 'array'],
    'all object fields are missing' => ['$type({"n": nothing})', 'object'],
    'merge array of objects' => ['$type($merge([{}]))', 'object'],
    'merge singleton object' => ['$type($merge({}))', 'object'],
    'merge with no input objects' => ['$type($merge([]))', 'object'],
    'merge object with missing values' => ['$type($merge([{"a": nothing}]))', 'object'],
    'merge optional fields' => ['$merge([{"a": x.missing}, {"b": 1}])', ['b' => 1]],
    'each' => ['$exists($each({"n": nothing}, function($v){$v}))', false],
    'sift' => ['$exists($sift({}, function($v){true}))', false],
    'keys' => ['$exists($keys({}))', false],
    'spread' => ['$exists($spread({}))', false],
    'spread in an array' => ['$spread([{}, "value"])', ['value']],
    'empty objects are equal' => ['{} = {"n": nothing}', true],
    'empty arrays and objects differ' => ['{"n": nothing} = []', false],
    'stringification' => ['$string({"nested": {}, "list": []})', '{"nested":{},"list":[]}'],
    'nested evaluation' => ['$type($eval("{}"))', 'object'],
    'empty group' => ['$type(missing{"x": 1})', 'object'],
    'cloned nested object' => ['$type($clone({"x": {}}).x)', 'object'],
    'deleting the last field' => ['$type({"x": 1} ~> |$|{}, "x"|)', 'object'],
    'adding a field to an empty object' => ['{} ~> |$|{"x": 1}|', ['x' => 1]],
]);

it('still rejects an array containing an empty array in merge', function () {
    expect(fn () => (new ExpressionService)->evaluate('$merge([[]])', null))
        ->toThrow(EvaluationException::class, 'Error T0412');
});

it('preserves empty objects in the PHP result only when requested', function () {
    $service = new ExpressionService;
    $expression = '{"object": {"n": nothing}, "items": [[], {}]}';

    expect($service->evaluate($expression, null))->toBe(['object' => [], 'items' => [[], []]]);
    expect($service->evaluateWithTailCallObserver($expression, null, [], fn () => null))
        ->toBe(['object' => [], 'items' => [[], []]]);
    expect(json_encode($service->evaluatePreservingEmptyObjects($expression, null), JSON_THROW_ON_ERROR))
        ->toBe('{"object":{},"items":[[],{}]}');
    expect($service->evaluatePreservingEmptyObjects('input', ['input' => new stdClass]))->toBeInstanceOf(stdClass::class);
    expect($service->evaluatePreservingEmptyObjects('input', ['input' => []]))->toBe([]);
});

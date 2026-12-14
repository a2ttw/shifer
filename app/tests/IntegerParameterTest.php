<?php declare(strict_types=1);

namespace App\Tests;

use App\Library\Api\Parameters\ApiParameterErrors;
use App\Library\Api\Parameters\IntegerParameter;
use PHPUnit\Framework\TestCase;

final class IntegerParameterTest extends TestCase {
    public function testNumericValueIsCastToInteger(): void {
        $validated = [];
        $errors    = [];

        (new IntegerParameter())->validate('board_id', ['board_id' => '12'], $validated, $errors);

        self::assertSame(['board_id' => 12], $validated);
        self::assertSame([], $errors);
    }

    public function testMinAndMaxBounds(): void {
        $parameter = (new IntegerParameter())->setMinValue(1)->setMaxValue(5);

        $validated = [];
        $errors    = [];
        $parameter->validate('column_id', ['column_id' => 0], $validated, $errors);
        self::assertSame([ApiParameterErrors::MIN_VALUE], $errors['column_id']);

        $validated = [];
        $errors    = [];
        $parameter->validate('column_id', ['column_id' => 6], $validated, $errors);
        self::assertSame([ApiParameterErrors::MAX_VALUE], $errors['column_id']);
    }

    public function testNonNumericValueIsRejected(): void {
        $validated = [];
        $errors    = [];

        (new IntegerParameter())->validate('card_id', ['card_id' => 'abc'], $validated, $errors);

        self::assertSame([ApiParameterErrors::INVALID_INTEGER], $errors['card_id']);
    }

    public function testNullableFieldWithoutValue(): void {
        $parameter = (new IntegerParameter())->setRequired(false)->setNullable(true);

        $validated = [];
        $errors    = [];
        $parameter->validate('column_id', [], $validated, $errors);

        self::assertSame(['column_id' => null], $validated);
        self::assertSame([], $errors);
    }
}

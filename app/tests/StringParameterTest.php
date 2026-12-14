<?php declare(strict_types=1);

namespace App\Tests;

use App\Library\Api\Parameters\ApiParameterErrors;
use App\Library\Api\Parameters\StringParameter;
use PHPUnit\Framework\TestCase;

final class StringParameterTest extends TestCase {
    public function testRequiredFieldIsMissing(): void {
        $validated = [];
        $errors    = [];

        (new StringParameter())->validate('name', [], $validated, $errors);

        self::assertSame([ApiParameterErrors::REQUIRED], $errors['name']);
        self::assertSame([], $validated);
    }

    public function testLengthBounds(): void {
        $parameter = (new StringParameter())->setMinLength(2)->setMaxLength(4);

        $validated = [];
        $errors    = [];
        $parameter->validate('title', ['title' => 'a'], $validated, $errors);
        self::assertSame([ApiParameterErrors::MIN_LENGTH], $errors['title']);

        $validated = [];
        $errors    = [];
        $parameter->validate('title', ['title' => 'abcde'], $validated, $errors);
        self::assertSame([ApiParameterErrors::MAX_LENGTH], $errors['title']);

        $validated = [];
        $errors    = [];
        $parameter->validate('title', ['title' => '  abc  '], $validated, $errors);
        self::assertSame(['title' => 'abc'], $validated);
        self::assertSame([], $errors);
    }

    public function testNullableFieldWithoutValue(): void {
        $parameter = (new StringParameter())
            ->setRequired(false)
            ->setNullable(true)
            ->setMinLength(6);

        $validated = [];
        $errors    = [];
        $parameter->validate('color', [], $validated, $errors);

        self::assertSame(['color' => null], $validated);
        self::assertSame([], $errors);
    }

    public function testArrayIsRejected(): void {
        $validated = [];
        $errors    = [];

        (new StringParameter())->validate('title', ['title' => ['x']], $validated, $errors);

        self::assertSame([ApiParameterErrors::INVALID_STRING], $errors['title']);
    }
}

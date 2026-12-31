<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../exercises.php';

class SolutionsTest extends TestCase
{
    #[DataProvider('examples')]
    public function test_solution_returns_the_expected_result(string $function, array $input, mixed $expected): void
    {
        $this->assertSame($expected, $function(...$input));
    }

    public static function examples(): array
    {
        $cases = [];

        foreach (exercises() as $exercises) {
            foreach ($exercises as $function => $exercise) {
                foreach ($exercise['examples'] as $number => [$input, $expected]) {
                    $cases["{$function} #{$number}"] = [$function, $input, $expected];
                }
            }
        }

        return $cases;
    }
}

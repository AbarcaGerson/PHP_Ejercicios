<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SolutionsTest extends TestCase
{
    #[DataProvider('examples')]
    public function test_solution_returns_the_expected_result(string $function, array $input, mixed $expected): void
    {
        require_once __DIR__ . "/../solutions/{$function}.php";

        $this->assertSame($expected, $function(...$input));
    }

    public function test_every_solution_is_in_the_list(): void
    {
        $files = array_map(fn ($path) => basename($path, '.php'), glob(__DIR__ . '/../solutions/*.php'));
        $listed = [];

        foreach (require __DIR__ . '/../exercises.php' as $exercises) {
            $listed = array_merge($listed, array_keys($exercises));
        }

        sort($files);
        sort($listed);

        $this->assertSame($files, $listed);
    }

    public static function examples(): array
    {
        $cases = [];

        foreach (require __DIR__ . '/../exercises.php' as $exercises) {
            foreach ($exercises as $function => $exercise) {
                foreach ($exercise['examples'] as $number => [$input, $expected]) {
                    $cases["{$function} #{$number}"] = [$function, $input, $expected];
                }
            }
        }

        return $cases;
    }
}

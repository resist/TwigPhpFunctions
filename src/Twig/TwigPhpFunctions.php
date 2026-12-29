<?php declare(strict_types=1);
/**
 * TwigPhpFunctions: Small Twig extension that allows PHP functions in templates
 * https://github.com/resist/TwigPhpFunctions
 *
 * resist | https://resist.hu
 */

namespace resist\Twig;

use InvalidArgumentException;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Twig extension for allowing built-in PHP functions in templates.
 *
 * Numeric keys register the function under its own name, string keys register it under an alias:
 * `new TwigPhpFunctions(['ceil', 'php_date' => 'date'])` exposes `ceil()` and `php_date()`.
 */
final class TwigPhpFunctions extends AbstractExtension
{
    /** @var array<string, string> Twig function name => PHP function name */
    private readonly array $functions;

    /**
     * @param array<int|string, string> $functions Allowed PHP function names, optionally keyed by Twig alias
     *
     * @throws InvalidArgumentException If an entry is not an existing PHP function
     */
    public function __construct(array $functions)
    {
        $normalized = [];

        foreach ($functions as $alias => $function) {
            if (!is_string($function) || !function_exists($function)) {
                throw new InvalidArgumentException(sprintf('Unknown PHP function "%s".', is_string($function) ? $function : get_debug_type($function)));
            }

            $name = is_string($alias) ? $alias : $function;

            if ($name === '') {
                throw new InvalidArgumentException(sprintf('Empty Twig function name given for PHP function "%s".', $function));
            }

            $normalized[$name] = $function;
        }

        $this->functions = $normalized;
    }

    /** @return list<TwigFunction> */
    public function getFunctions(): array
    {
        return array_map(
            static fn (string $name, string $function): TwigFunction => new TwigFunction($name, $function),
            array_keys($this->functions),
            $this->functions,
        );
    }
}

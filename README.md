# Twig PHP Functions

<img src="https://structure.hu/img/resist.png" alt="" align="left" height="70">

Small Twig extension that allows whitelisted built-in PHP functions in templates.  
[resist.hu](https://resist.hu) | [Github](https://github.com/resist/TwigPhpFunctions)  

---

## Installation

```bash
composer require resist/twigphpfunctions
```

Requires PHP 8.5+ and Twig 3.

## Usage

The constructor takes a list of PHP function names. A string key registers the function under an alias:

```php
use resist\Twig\TwigPhpFunctions;

new TwigPhpFunctions([
    'ceil',                // available as ceil()
    'floor',               // available as floor()
    'php_date' => 'date',  // available as php_date()
]);
```

In templates:

```twig
{{ ceil(price / 3) }}
{{ php_date('Y-m-d', timestamp) }}
```

An `InvalidArgumentException` is thrown if a given name is not an existing PHP function.

### Name collisions with Twig built-ins

A registered function silently overrides a Twig built-in function with the same name
(e.g. `date`, `max`, `min`, `range`, `random`, `constant`, `cycle`). Use an alias for these:

```php
new TwigPhpFunctions(['php_max' => 'max', 'php_date' => 'date']);
```

### Security

Every whitelisted function can be called from any template with arbitrary arguments.
Never allow functions that execute code, run shell commands or touch the file system
(e.g. `system`, `exec`, `shell_exec`, `passthru`, `proc_open`, `popen`, `call_user_func`,
`file_get_contents`, `file_put_contents`, `unlink`), especially if templates can be edited by users.

### Symfony

In `config/services.yaml` (with the default `autoconfigure: true` the extension is tagged automatically):

```yaml
parameters:
    app.allowed_php_functions_in_templates: ['ceil', 'floor']

services:
    resist\Twig\TwigPhpFunctions:
        arguments:
            $functions: '%app.allowed_php_functions_in_templates%'
```

### Without framework

```php
use resist\Twig\TwigPhpFunctions;

/** @var \Twig\Environment $twig */
$twig->addExtension(new TwigPhpFunctions(['ceil', 'floor']));
```

## License

MIT

# Attribute Hashing

[![Latest Version on Packagist](https://img.shields.io/packagist/v/larapack/attribute-hashing.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-hashing)
[![Total Downloads](https://img.shields.io/packagist/dt/larapack/attribute-hashing.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-hashing)
[![PHP Version](https://img.shields.io/packagist/dependency-v/larapack/attribute-hashing/php.svg?style=flat-square)](https://packagist.org/packages/larapack/attribute-hashing)
[![Laravel](https://img.shields.io/badge/laravel-6%20%E2%80%93%2010-FF2D20.svg?style=flat-square&logo=laravel&logoColor=white)](#compatibility)
[![Tests](https://img.shields.io/github/actions/workflow/status/larapack/attribute-hashing/tests.yml?branch=master&label=tests&style=flat-square)](https://github.com/larapack/attribute-hashing/actions/workflows/tests.yml)
[![License](https://img.shields.io/packagist/l/larapack/attribute-hashing.svg?style=flat-square)](LICENSE)

Hash chosen Eloquent attributes, such as passwords, whenever they're set. It uses Laravel's `Hash` facade, so your configured hashing driver (bcrypt or Argon2) applies.

> [!IMPORTANT]
> **On Laravel 10 or newer? Use the built-in `hashed` cast instead.** Laravel 10 added the [`hashed` cast](https://laravel.com/docs/eloquent-mutators#attribute-casting), which does the same job out of the box. This package supports Laravel 6 – 10 to help older apps and to give you time to [migrate](#migrating-to-the-built-in-hashed-cast).

## Installation

```bash
composer require larapack/attribute-hashing
```

## Usage

Add the `Manipulateable` and `Hashable` traits to your model and list the attributes to hash:

```php
use Illuminate\Database\Eloquent\Model;
use Larapack\AttributeHashing\Hashable;
use Larapack\AttributeManipulation\Manipulateable;

class User extends Model
{
    use Manipulateable;
    use Hashable;

    protected $hash = ['password'];
}
```

```php
$user = new User;
$user->password = 'secret';

$user->password;                            // "$2y$10$..."
Hash::check('secret', $user->password);     // true
```

- `null` is left as `null`.
- A value that is already a hash is stored as it is, so it's never hashed twice.
- Override the `hash($value)` method on your model to hash differently.

## Migrating to the built-in `hashed` cast

From Laravel 10 you can drop this package. Existing hashes keep working, so **no data migration is needed**.

**1. Swap the traits for the cast** on your model:

```diff
 class User extends Model
 {
-    use Manipulateable;
-    use Hashable;
-
-    protected $hash = ['password'];
+    protected $casts = [
+        'password' => 'hashed',
+    ];
 }
```

**2. Remove the packages:** `composer remove larapack/attribute-hashing larapack/attribute-manipulation`

The `hashed` cast also skips values that are already hashed. It checks that a hash matches your configured algorithm, so make sure `config/hashing.php` matches the hashes you already have.

## Compatibility

| larapack/attribute-hashing | Laravel | PHP |
|---|---|---|
| 1.1.x | 6 – 10 | 7.2 – 8.3 |
| 1.0.0 | 5.x | 5.5+ |

For Laravel 11 and newer, use the built-in [`hashed` cast](#migrating-to-the-built-in-hashed-cast).

## Testing

```bash
composer test
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for what changed between releases.

## Contributing

Contributions are welcome. See [CONTRIBUTING.md](CONTRIBUTING.md).

## License

The MIT License (MIT). See [LICENSE](LICENSE) for details.

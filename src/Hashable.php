<?php

namespace Larapack\AttributeHashing;

use Illuminate\Support\Facades\Hash;
use Larapack\AttributeManipulation\Manipulateable;
use LogicException;

trait Hashable
{
    /*
     * List the attributes to hash on your model:
     *
     * protected $hash = ['password'];
     */

    /**
     * Boot the Hashable trait for a model.
     *
     * @return void
     */
    public static function bootHashable()
    {
        if (! in_array(Manipulateable::class, class_uses_recursive(static::class), true)) {
            throw new LogicException(sprintf(
                'You must use the %s trait in %s to use the Hashable trait.',
                Manipulateable::class,
                static::class
            ));
        }

        static::addSetterManipulator(function ($model, $key, $value) {
            if (is_null($value) || ! in_array($key, $model->getHashAttributes(), true)) {
                return $value;
            }

            // Don't hash a value twice, for example when copying it from another model.
            if (password_get_info((string) $value)['algo']) {
                return $value;
            }

            return $model->hash($value);
        });
    }

    /**
     * Hash a value.
     *
     * @param string $value
     *
     * @return string
     */
    public function hash($value)
    {
        return Hash::make($value);
    }

    /**
     * Get the attributes that are hashed.
     *
     * @return array
     */
    public function getHashAttributes()
    {
        return property_exists($this, 'hash') ? $this->hash : [];
    }
}

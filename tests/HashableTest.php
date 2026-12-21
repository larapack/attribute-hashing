<?php

namespace Larapack\AttributeHashing\Tests;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Larapack\AttributeHashing\Hashable;
use Larapack\AttributeManipulation\Manipulateable;
use LogicException;

class HashableTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('password')->nullable();
            $table->string('name')->nullable();
        });
    }

    public function testListedAttributesAreHashed()
    {
        $user = new User(['password' => 'secret']);

        $this->assertNotSame('secret', $user->password);
        $this->assertTrue(Hash::check('secret', $user->password));
    }

    public function testHashesSurviveARoundTripThroughTheDatabase()
    {
        User::create(['password' => 'secret']);

        $this->assertTrue(Hash::check('secret', User::first()->password));
    }

    public function testAnAlreadyHashedValueIsNotHashedAgain()
    {
        $hash = Hash::make('secret');

        $user = new User(['password' => $hash]);

        $this->assertSame($hash, $user->password);
    }

    public function testNullAndOtherAttributesAreUntouched()
    {
        $user = new User(['password' => null, 'name' => 'Taylor']);

        $this->assertNull($user->password);
        $this->assertSame('Taylor', $user->name);
    }

    public function testItExplainsWhenManipulateableIsMissing()
    {
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage('You must use the '.Manipulateable::class);

        new UserWithoutManipulateable();
    }
}

class User extends Model
{
    use Manipulateable;
    use Hashable;

    protected $table = 'users';
    protected $guarded = [];
    protected $hash = ['password'];
    public $timestamps = false;
}

class UserWithoutManipulateable extends Model
{
    use Hashable;

    protected $table = 'users';
}

<?php

use Nimbly\Entitle\Validators\RequireAnyExcept;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RequireAnyExcept::class)]
class RequireAnyExceptTest extends TestCase
{
	public function test_valid(): void
	{
		$validator = new RequireAnyExcept("foo", "bar");
		$valid = $validator->validate("baz");
		$this->assertTrue($valid);
	}

	public function test_invalid(): void
	{
		$validator = new RequireAnyExcept("foo", "bar");
		$valid = $validator->validate("foo");
		$this->assertFalse($valid);
	}

	public function test_empty_user_entitlement_is_invalid(): void
	{
		$validator = new RequireAnyExcept("foo", "bar");
		$valid = $validator->validate();
		$this->assertFalse($valid);
	}

	public function test_resource_based_valid(): void
	{
		$validator = new RequireAnyExcept("foo:read", "bar:read,write");
		$valid = $validator->validate("baz:read");
		$this->assertTrue($valid);
	}

	public function test_resource_based_invalid(): void
	{
		$validator = new RequireAnyExcept("foo:read", "bar:read,write");
		$valid = $validator->validate("foo:read,write", "bar:read", "baz:read");
		$this->assertFalse($valid);
	}
}
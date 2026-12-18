<?php

use Nimbly\Entitle\Validators\RequireAnyOf;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RequireAnyOf::class)]
class RequireAnyOfTest extends TestCase
{
	public function test_valid(): void
	{
		$validator = new RequireAnyOf("foo", "bar");
		$valid = $validator->validate("bar");
		$this->assertTrue($valid);
	}

	public function test_invalid(): void
	{
		$validator = new RequireAnyOf("foo", "bar");
		$valid = $validator->validate("baz");
		$this->assertFalse($valid);
	}

	public function test_empty_entitlement_is_invalid(): void
	{
		$validator = new RequireAnyOf("foo", "bar");
		$valid = $validator->validate();
		$this->assertFalse($valid);
	}

	public function test_resource_based_valid(): void
	{
		$validator = new RequireAnyOf("foo:read", "bar:read,write");
		$valid = $validator->validate("bar:read");
		$this->assertTrue($valid);
	}

	public function test_resource_based_invalid(): void
	{
		$validator = new RequireAnyOf("foo:read", "bar:read,write");
		$valid = $validator->validate("baz:read");
		$this->assertFalse($valid);
	}
}
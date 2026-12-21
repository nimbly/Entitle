<?php

use Nimbly\Entitle\Validators\RequireAllOf;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RequireAllOf::class)]
class RequireAllOfTest extends TestCase
{
	public function test_valid(): void
	{
		$validator = new RequireAllOf("foo", "bar");
		$valid = $validator->validate("foo", "bar", "baz");
		$this->assertTrue($valid);
	}

	public function test_invalid(): void
	{
		$validator = new RequireAllOf("foo", "bar");
		$valid = $validator->validate("foo");
		$this->assertFalse($valid);
	}

	public function test_empty_entitlement_is_invalid(): void
	{
		$validator = new RequireAllOf("foo", "bar");
		$valid = $validator->validate();
		$this->assertFalse($valid);
	}

	public function test_resource_based_valid(): void
	{
		$validator = new RequireAllOf("foo:read", "bar:read,write");
		$valid = $validator->validate("foo:read,write", "bar:read,write", "baz:read");
		$this->assertTrue($valid);
	}

	public function test_resource_based_invalid(): void
	{
		$validator = new RequireAllOf("foo:read", "bar:read,write");
		$valid = $validator->validate("foo:read,write", "bar:read", "baz:read");
		$this->assertFalse($valid);
	}

	public function test_resource_based_empty_entitlement_is_invalid(): void
	{
		$validator = new RequireAllOf("foo:read", "bar:read,write");
		$valid = $validator->validate();
		$this->assertFalse($valid);
	}

	public function test_resource_based_malformed_entitlement_is_invalid(): void
	{
		$validator = new RequireAllOf("foo:read", "bar:read,write");
		$valid = $validator->validate("bar:read:write");
		$this->assertFalse($valid);
	}
}
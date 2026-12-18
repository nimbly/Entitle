<?php

use Nimbly\Entitle\Validators\RequireExactlyOneOf;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(RequireExactlyOneOf::class)]
class RequireExactlyOneOfTest extends TestCase
{
	public function test_valid(): void
	{
		$validator = new RequireExactlyOneOf("foo", "bar");
		$valid = $validator->validate("bar");
		$this->assertTrue($valid);
	}

	public function test_invalid_no_intersection(): void
	{
		$validator = new RequireExactlyOneOf("foo", "bar");
		$valid = $validator->validate("baz");
		$this->assertFalse($valid);
	}

	public function test_invalid_intersection_greater_than_one(): void
	{
		$validator = new RequireExactlyOneOf("foo", "bar");
		$valid = $validator->validate("foo", "bar", "baz");
		$this->assertFalse($valid);
	}

	public function test_resource_based_valid(): void
	{
		$validator = new RequireExactlyOneOf("foo:read", "bar:read,write");
		$valid = $validator->validate("foo:read");
		$this->assertTrue($valid);
	}

	public function test_resource_based_invalid(): void
	{
		$validator = new RequireExactlyOneOf("foo:read", "bar:read,write");
		$valid = $validator->validate("foo:read", "bar:read");
		$this->assertFalse($valid);
	}
}
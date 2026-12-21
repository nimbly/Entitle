<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\CoversClass;
use Nimbly\Entitle\HasEntitlements;
use Nimbly\Entitle\UnauthorizedException;

#[CoversClass(UnauthorizedException::class)]
class UnauthorizedExceptionTest extends TestCase
{
	public function test_unauthorized_exception_get_entity(): void
	{
		$user = new class implements HasEntitlements {
			public function getEntitlements(): array
			{
				return ["foo", "bar"];
			}
		};

		$exception = new UnauthorizedException($user);
		$this->assertSame($user, $exception->getEntity());
	}
}
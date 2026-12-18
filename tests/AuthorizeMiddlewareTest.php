<?php

use Nimbly\Capsule\HttpMethod;
use Nimbly\Capsule\Response;
use Nimbly\Capsule\ResponseStatus;
use Nimbly\Capsule\ServerRequest;
use Nimbly\Entitle\AuthorizeMiddleware;
use Nimbly\Entitle\HasEntitlements;
use Nimbly\Entitle\UnauthorizedException;
use Nimbly\Entitle\Validators\RequireAllOf;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;

#[CoversClass(AuthorizeMiddleware::class)]
class AuthorizeMiddlewareTest extends TestCase
{
	private function getRequest(): ServerRequestInterface
	{
		return new ServerRequest(
			method: HttpMethod::GET,
			uri: "/v1/foo",
		);
	}

	public function test_attribute_not_instance_of_has_entitlements_throws_unexpected_value_exception(): void
	{
		$middleware = new AuthorizeMiddleware("user", new RequireAllOf("foo", "bar"));

		$this->expectException(UnexpectedValueException::class);

		$middleware->process(
			$this->getRequest()->withAttribute("user", "john@example.com"),
			new class implements RequestHandlerInterface {
				public function handle(ServerRequestInterface $request): ResponseInterface
				{
					return new Response(ResponseStatus::OK);
				}
			}
		);
	}

	public function test_validation_failure_throws_unauthorized_exception(): void
	{
		$user = new class implements HasEntitlements {
			#[Override]
			public function getEntitlements(): array
			{
				return ["foo"];
			}
		};

		$middleware = new AuthorizeMiddleware("user", new RequireAllOf("bar"));
		$this->expectException(UnauthorizedException::class);

		$middleware->process(
			$this->getRequest()->withAttribute("user", $user),
			new class implements RequestHandlerInterface {
				public function handle(ServerRequestInterface $request): ResponseInterface
				{
					return new Response(ResponseStatus::OK);
				}
			}
		);
	}

	public function test_validation_success_continues_to_process(): void
	{
		$user = new class implements HasEntitlements {
			#[Override]
			public function getEntitlements(): array
			{
				return ["foo"];
			}
		};

		$middleware = new AuthorizeMiddleware("user", new RequireAllOf("foo"));

		$response = $middleware->process(
			$this->getRequest()->withAttribute("user", $user),
			new class implements RequestHandlerInterface {
				public function handle(ServerRequestInterface $request): ResponseInterface
				{
					return new Response(ResponseStatus::OK);
				}
			}
		);

		$this->assertEquals(
			ResponseStatus::OK->value,
			$response->getStatusCode()
		);
	}
}
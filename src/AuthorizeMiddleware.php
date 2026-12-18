<?php

namespace Nimbly\Entitle;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use UnexpectedValueException;

/**
 * Apply this middleware to routes to enforce entitlements.
 */
class AuthorizeMiddleware implements MiddlewareInterface
{
	/**
	 * @param string $attribute The attribute name on the ServerRequestInterface that contains the entity that you would like to enforce the entitlement check against.
	 * @param Validator $validator The validator to apply.
	 */
	public function __construct(
		protected string $attribute,
		protected Validator $validator,
	)
	{
	}

	/**
	 * @inheritDoc
	 */
	public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
	{
		/** @var HasEntitlements|null $entity */
		$entity = $request->getAttribute($this->attribute);

		if( $entity instanceof HasEntitlements === false ){
			throw new UnexpectedValueException(
				\sprintf(
					"The ServerRequestInterface attribute \"%s\" is not an instance of HasEntitlements.",
					$this->attribute
				)
			);
		}

		if( $this->validator->validate(...$entity->getEntitlements()) === false ){
			throw new UnauthorizedException(
				$entity,
				"User not authorized"
			);
		}

		return $handler->handle($request);
	}
}
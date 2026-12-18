<?php

namespace Nimbly\Entitle;

use Exception;
use Throwable;

class UnauthorizedException extends Exception
{
	public function __construct(
		protected HasEntitlements $entity,
		string $message = "",
		int $code = 0,
		Throwable|null $previous = null)
	{
		parent::__construct($message, $code, $previous);
	}

	/**
	 * Get the entity that failed authorization.
	 *
	 * @return HasEntitlements
	 */
	public function getEntity(): HasEntitlements
	{
		return $this->entity;
	}
}
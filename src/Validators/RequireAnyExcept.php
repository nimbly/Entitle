<?php

namespace Nimbly\Entitle\Validators;

use Nimbly\Entitle\Validator;
use Override;

/**
 * Require any entitlement _except_ the entitlements given.
 * This also implies that the user must have at least ONE
 * entitlement that is not in the inclusion list.
 */
class RequireAnyExcept implements Validator
{
	use ResourceEntitlement;

	/**
	 * @var array<string>
	 */
	protected array $entitlements;

	public function __construct(
		string ...$entitlements,
	)
	{
		$this->entitlements = $entitlements;
	}

	/**
	 * @inheritDoc
	 */
	#[Override]
	public function validate(string ...$entitlements): bool
	{
		$required_entitlements = \array_unique(
			$this->normalize($this->entitlements)
		);

		$provided_entitlements = \array_unique(
			$this->normalize($entitlements)
		);

		$intersection = \array_intersect(
			$required_entitlements,
			$provided_entitlements,
		);

		return count($entitlements) && count($intersection) === 0;
	}
}
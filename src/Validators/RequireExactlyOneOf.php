<?php

namespace Nimbly\Entitle\Validators;

use Nimbly\Entitle\Validator;
use Override;

/**
 * Require exactly ONE (and only one) of the given entitlments.
 */
class RequireExactlyOneOf implements Validator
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

		return count($intersection) === 1;
	}
}
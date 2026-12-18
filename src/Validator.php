<?php

namespace Nimbly\Entitle;

interface Validator
{
	/**
	 * Given a list of entitlements, validate.
	 *
	 * @param string ...$entitlements
	 * @return boolean
	 */
	public function validate(string ...$entitlements): bool;
}
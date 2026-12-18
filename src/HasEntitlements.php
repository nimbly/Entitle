<?php

namespace Nimbly\Entitle;

interface HasEntitlements
{
	/**
	 * Get all entitlements assigned.
	 *
	 * @return array<string>
	 */
	public function getEntitlements(): array;
}
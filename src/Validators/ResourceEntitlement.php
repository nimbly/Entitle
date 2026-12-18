<?php

namespace Nimbly\Entitle\Validators;

trait ResourceEntitlement
{
	/**
	 * Parse the entitlements and normalize in the case of a resource
	 * based entitlement.
	 *
	 * Resource based entitlements take the form resource:grant,grant,...
	 *
	 * For example: books:read,write or authors:read
	 *
	 * @param array<string> $entitlements
	 * @return array<string>
	 */
	protected function normalize(array $entitlements): array
	{
		$provided = [];

		foreach( $entitlements as $entitlement ){
			$parts = \explode(":", $entitlement);

			if( count($parts) === 1 ){
				$provided[] = $parts[0];
			}
			elseif( count($parts) === 2 ){
				[$resource, $grants] = $parts;

				$grant = \explode(",", $grants);

				foreach( $grant as $g ){
					$provided[] = \trim($resource) . ":" . \trim($g);
				}
			}
			else {
				continue;
			}
		}

		return $provided;
	}
}
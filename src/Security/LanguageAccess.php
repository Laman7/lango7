<?php
/**
 * Which languages an action touches, and whether the user may edit them all.
 * No WordPress calls, so it can be unit tested.
 *
 * @package Lango7
 */

declare( strict_types=1 );

namespace Lango7\Security;

final class LanguageAccess {

	/**
	 * @param string[]               $codes Language codes.
	 * @param callable(string): bool $can   Whether the user may edit one language.
	 */
	public static function canAll( array $codes, callable $can ): bool {
		foreach ( array_unique( $codes ) as $code ) {
			if ( ! $can( (string) $code ) ) {
				return false;
			}
		}
		return true;
	}

	/**
	 * Languages a settings save would remove or change. Added ones are not listed.
	 *
	 * @param array<int, array<string, mixed>> $before Rows now saved.
	 * @param array<int, array<string, mixed>> $after  Rows to be saved.
	 * @return string[]
	 */
	public static function affected( array $before, array $after ): array {
		$new = array_column( $after, null, 'code' );
		$out = array();
		foreach ( $before as $old ) {
			$row = $new[ $old['code'] ] ?? null;
			if ( null === $row || $row['prefix'] !== $old['prefix'] || $row['engine'] !== $old['engine'] ) {
				$out[] = (string) $old['code'];
			}
		}
		return $out;
	}
}

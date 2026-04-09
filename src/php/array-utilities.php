<?php
/**
 * Utility functions for dealing with arrays.
 *
 * @package @maddimathon/utility-php@___CURRENT_VERSION___
 * @since ___PKG_VERSION___
 */

namespace MM_Utils;

require_once __DIR__ . '/init.php';

/**
 * Flattens a multilevel array into a single level.  Keyed arrays may have some
 * values overwritten.
 *
 * @param array $arr  To be flattened.
 *
 * @since ___PKG_VERSION___
 */
function array_flatten( array $arr ): array {

    $is_multidimensional = \boolval(
        \count( $arr, COUNT_NORMAL ) !== \count( $arr, COUNT_RECURSIVE )
    );

    if ( ! $is_multidimensional ) {
        return $arr;
    }

    $return = [];

    foreach ( $arr as $key => $value ) {

        if ( \is_array( $value ) ) {
            $return = \array_replace( $return, array_flatten( $value ) );
        } else {
            $return[ $key ] = $value;
        }
    }

    return $return;
}

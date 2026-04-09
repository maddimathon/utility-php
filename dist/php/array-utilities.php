<?php
/**
 * Utility functions for dealing with arrays.
 *
 * @package @maddimathon/utility-php@0.1.0-alpha.draft
 * @since 0.1.0-alpha.draft
 */

namespace MM_Utils;

require_once __DIR__ . '/init.php';

/**
 * Flattens a multilevel array into a single level.  Keyed arrays may have some
 * values overwritten.
 *
 * @param array $arr  To be flattened.
 *
 * @since 0.1.0-alpha.draft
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

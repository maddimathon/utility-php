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

/**
 * Joins an array using a different separator for the last join.
 *
 * @param string  $separator           Separator.
 * @param string  $separator_ultimate  Separator for the last item(s).
 * @param array   $arr                 To be joined.
 * @param ?string $separator_single   Optional. Separator for only two items.
 *
 * @since ___PKG_VERSION___
 */
function join_ultimate(
    string $separator,
    string $separator_ultimate,
    array $arr,
    ?string $separator_single = null,
): string {
    // returns
    if ( ! \count( $arr ) ) {
        return '';
    }

    $last_item = \array_pop( $arr );

    $leading_item_count = \count( $arr );

    // returns
    if ( ! $leading_item_count ) {
        return $last_item;
    }

    $joined = \join( $separator, $arr );

    // returns
    if ( ! $joined ) {
        return $last_item;
    }

    // returns
    if ( $leading_item_count === 1 ) {
        return $joined . ( $separator_single ?? $separator_ultimate ) . $last_item;
    }

    return $joined . $separator_ultimate . $last_item;
}

<?php
/**
 * Utility functions for dealing with arrays.
 *
 * @package @maddimathon/utility-php@___CURRENT_VERSION___
 * @since 0.1.0-beta
 */

namespace MM_Utils;

require_once __DIR__ . '/init.php';

/**
 * Flattens a multilevel array into a single level.  Keyed arrays may have some
 * values overwritten.
 *
 * @param array $arr  To be flattened.
 *
 * @since 0.1.0-beta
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
 * @since 0.1.0-beta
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

/**
 * Checks for arrays with matching values.
 *
 * @param array $array_a  To compare.
 * @param array $array_b  To compare.
 *
 * @since 0.1.0-beta
 */
function arrays_are_equivolent(
    array $array_a,
    array $array_b,
): bool {
    $keys_a = \array_keys( $array_a );
    $keys_b = \array_keys( $array_b );

    $keys_a_count = \count( $keys_a );

    // returns - false - different number of keys
    if ( \count( $keys_b ) !== $keys_a_count ) {
        return false;
    }

    // returns - false - differently named keys
    if ( \count( \array_intersect( $keys_a, $keys_b ) ) !== $keys_a_count ) {
        return false;
    }

    // returns false on the first mismatch
    foreach ( $keys_a as $key ) {
        // returns - false - we missed something and they don't match; this should theoretically never be used
        if ( ! isset( $array_b[ $key ] ) ) {
            return false;
        }

        $_value_a = $array_a[ $key ];
        $_value_b = $array_b[ $key ];

        // returns or continues - this is a simple compare test, they are not both arrays or both objects
        if (
            ! ( \is_array( $_value_a ) && \is_array( $_value_b ) )
            || ! ( \is_object( $_value_a ) && \is_object( $_value_b ) )
        ) {
            // returns - false - no match
            if ( $_value_a !== $_value_b ) {
                return false;
            }
            // continues - they match, now for the next key
            continue 1;
        }

        $_subarray_a = \is_object( $_value_a ) ? \get_object_vars( $_value_a ) : $_value_a;
        $_subarray_b = \is_object( $_value_b ) ? \get_object_vars( $_value_b ) : $_value_b;

        // returns - false - sub arrays don't match
        if ( ! arrays_are_equivolent( $_subarray_a, $_subarray_b ) ) {
            return false;
        }
    }

    // since we haven't returned yet, then everything matched
    return true;
}

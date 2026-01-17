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
 * Turns any given string into a slug with only a-z, 0-9, -, and _.
 *
 * @param string $slug  String to convert.
 *
 * @return string  Updated $slug.
 *
 * @since ___PKG_VERSION___
 */
function slugify( string $slug ): string {

    $slug = \strtolower( $slug );

    // replace accented letters
    $slug = \preg_replace( '/(À|Á|Â|Ä|Ã|Æ|Å|Ā|à|á|â|ä|ã|æ|å|ā)/i', 'a', $slug );
    $slug = \preg_replace( '/(È|É|Ê|Ë|Ē|Ė|Ę|è|é|ê|ë|ē|ė|ę)/i', 'e', $slug );
    $slug = \preg_replace( '/(Î|Ï|Í|Ī|Į|Ì|î|ï|í|ī|į|ì)/i', 'i', $slug );
    $slug = \preg_replace( '/(Ô|Ö|Ò|Ó|Œ|Ø|Ō|Õ|ô|ö|ò|ó|œ|ø|ō|õ)/i', 'o', $slug );
    $slug = \preg_replace( '/(Û|Ü|Ù|Ú|Ū|û|ü|ù|ú|ū)/i', 'u', $slug );
    $slug = \preg_replace( '/(Ñ|Ń|ñ|ń)/i', 'n', $slug );

    // change ampersands to 'and'
    $slug = \preg_replace( '/(\s)&+(\s)/i', '$1and$2', $slug );

    // remove non-letters & non-digits (except spaces & some punctuation,
    // which will become dashes)
    $slug = \preg_replace( '/[^\s|a-z|\d|\n|\-|–|—|_|\:|\;|\/]/i', '', $slug );

    // and now everything else is a dash!
    $slug = \preg_replace( '/[^\d|a-z]/i', '-', $slug );

    // remove leading/trailing "whitespace"
    $slug = \preg_replace( '/(^[\n|\s|\-]|[\n|\s|\-]$)/i', '', $slug );

    // remove multi-dashes
    $slug = \preg_replace( '/-+/i', '-', $slug );

    return $slug;
}

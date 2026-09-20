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
 * Turns any given string into a slug with only a-z, 0-9, -, and _.
 *
 * @param string $slug  String to convert.
 *
 * @return string  Updated $slug.
 *
 * @since 0.1.0-beta
 */
function slugify( string $slug ): string {

    $slug = \strtolower( \html_entity_decode( $slug ) );

    // replace accented letters
    $slug = \preg_replace( '/(À|Á|Â|Ä|Ã|Æ|Å|Ā|à|á|â|ä|ã|æ|å|ā)/iu', 'a', $slug );
    $slug = \preg_replace( '/(È|É|Ê|Ë|Ē|Ė|Ę|è|é|ê|ë|ē|ė|ę)/iu', 'e', $slug );
    $slug = \preg_replace( '/(Î|Ï|Í|Ī|Į|Ì|î|ï|í|ī|į|ì)/iu', 'i', $slug );
    $slug = \preg_replace( '/(Ô|Ö|Ò|Ó|Œ|Ø|Ō|Õ|ô|ö|ò|ó|œ|ø|ō|õ)/iu', 'o', $slug );
    $slug = \preg_replace( '/(Û|Ü|Ù|Ú|Ū|û|ü|ù|ú|ū)/iu', 'u', $slug );
    $slug = \preg_replace( '/(Ñ|Ń|ñ|ń)/iu', 'n', $slug );

    // change ampersands to 'and'
    $slug = \preg_replace( '/(\s)&+(\s)/iu', '$1and$2', $slug );

    // remove non-letters & non-digits (except spaces & some punctuation,
    // which will become dashes)
    $slug = \preg_replace( '/[^\s|a-z|\d|\n|\-|–|—|_|\:|\;|\/]/iu', '', $slug );

    // and now everything else is a dash!
    $slug = \preg_replace( '/[^\d|a-z]+/iu', '-', $slug );

    // remove leading/trailing "whitespace"
    $slug = \preg_replace( '/(^[\n|\s|\-]+|[\n|\s|\-]+$)/iu', '', $slug );

    // remove multi-dashes
    $slug = \preg_replace( '/-+/iu', '-', $slug );

    return $slug;
}

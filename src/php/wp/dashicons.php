<?php
/**
 * Utilities for the WordPress dashicons.
 *
 * @package @maddimathon/utility-php@___CURRENT_VERSION___
 * @since ___PKG_VERSION___
 */

namespace MM_Utils\WP;

require_once __DIR__ . '/../init.php';

/**
 * Gets the CSS font-ison string (used in content property) for the given dashicons id slug.
 *
 * @param string $icon_id  Icon to convert.
 */
function get_dashicon_css( string $icon_id ): ?string {

    // returns on match
    switch ( $icon_id ) {

        case 'dashicons-admin-page':
            return '\f105';

        case 'dashicons-calendar':
            return '\f145';

        case 'dashicons-calendar-alt':
            return '\f508';

        case 'dashicons-clipboard':
            return '\f481';

        case 'dashicons-editor-ol':
            return '\f204';

        case 'dashicons-editor-ul':
            return '\f203';

        case 'dashicons-format-quote':
            return '\f122';

        case 'dashicons-format-video':
            return '\f126';

        case 'dashicons-info':
            return '\f348';

        case 'dashicons-paperclip':
            return '\f546';

        case 'dashicons-rest-api':
            return '\f124';

        case 'dashicons-text':
            return '\f478';

        case 'dashicons-video-alt':
            return '\f234';

        case 'dashicons-video-alt2':
            return '\f235';

        case 'dashicons-video-alt3':
            return '\f236';
    }

    return null;
}

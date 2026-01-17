<?php
/**
 * Defines timezone utilities to use with WordPress.
 *
 * @package @maddimathon/utility-php@___CURRENT_VERSION___
 * @since ___PKG_VERSION___
 */

namespace MM_Utils\WP;

require_once __DIR__ . '/../../init.php';
require_once __DIR__ . '../../dates/timezone-utilities.php';


/**
 * Converts a timezone abbreviation (like EST) to its full name (Eastern
 * Standard Time).
 *
 * @param string $tz_abbr  Abbreviation (from formatting).
 * @param string $tz_id    PHP timezone ID.
 *
 * @since ___PKG_VERSION___
 */
function timezone_abbreviation_to_name(
    string $tz_abbr,
    string $tz_id,
): string {

    // returns - no WP functions/info
    if ( ! function_exists( '_x' ) || ! '___PKG_TEXT_DOMAIN___' ) {
        return MM_Utils\timezone_abbreviation_to_name( $tz_abbr, $tz_id );
    }

    $tz_name = $tz_id;

    switch ( $tz_abbr ) {

        case 'ACDT':
            switch ( $tz_id ) {

                case 'Australia/Adelaide':
                case 'Australia/Broken_Hill':
                case 'Australia/Darwin':
                case 'Australia/North':
                case 'Australia/South':
                case 'Australia/Yancowinna':
                    $tz_name = _x( 'Australian Central Daylight Saving Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'ACST':
            switch ( $tz_id ) {

                case 'Australia/Adelaide':
                case 'Australia/Broken_Hill':
                case 'Australia/Darwin':
                case 'Australia/North':
                case 'Australia/South':
                case 'Australia/Yancowinna':
                    $tz_name = _x( 'Australian Central Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'ADT':
            switch ( $tz_id ) {

                case 'America/Halifax':
                case 'America/Moncton':
                case 'America/Barbados':
                case 'America/Blanc-Sablon':
                case 'America/Glace_Bay':
                case 'America/Goose_Bay':
                case 'America/Martinique':
                case 'America/Pangnirtung':
                case 'America/Thule':
                case 'Atlantic/Bermuda':
                case 'Canada/Atlantic':
                    $tz_name = _x( 'Atlantic Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AEDT':
            switch ( $tz_id ) {

                case 'Australia/Melbourne':
                case 'Antarctica/Macquarie':
                case 'Australia/ACT':
                case 'Australia/Brisbane':
                case 'Australia/Canberra':
                case 'Australia/Currie':
                case 'Australia/Hobart':
                case 'Australia/Lindeman':
                case 'Australia/NSW':
                case 'Australia/Queensland':
                case 'Australia/Sydney':
                case 'Australia/Tasmania':
                case 'Australia/Victoria':
                    $tz_name = _x( 'Australian Eastern Daylight Saving Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AEST':
            switch ( $tz_id ) {

                case 'Australia/Melbourne':
                case 'Antarctica/Macquarie':
                case 'Australia/ACT':
                case 'Australia/Brisbane':
                case 'Australia/Canberra':
                case 'Australia/Currie':
                case 'Australia/Hobart':
                case 'Australia/LHI':
                case 'Australia/Lindeman':
                case 'Australia/Lord_Howe':
                case 'Australia/NSW':
                case 'Australia/Queensland':
                case 'Australia/Sydney':
                case 'Australia/Tasmania':
                case 'Australia/Victoria':
                    $tz_name = _x( 'Australian Eastern Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AHDT':
            switch ( $tz_id ) {

                case 'America/Anchorage':
                    $tz_name = _x( 'Alaska-Hawaii Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AHST':
            switch ( $tz_id ) {

                case 'America/Anchorage':
                case 'America/Adak':
                case 'America/Atka':
                    $tz_name = _x( 'Australian Eastern Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AKDT':
            switch ( $tz_id ) {

                case 'America/Anchorage':
                case 'America/Juneau':
                case 'America/Metlakatla':
                case 'America/Nome':
                case 'America/Sitka':
                case 'America/Yakutat':
                    $tz_name = _x( 'Alaska Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AKST':
            switch ( $tz_id ) {

                case 'America/Anchorage':
                case 'America/Juneau':
                case 'America/Metlakatla':
                case 'America/Nome':
                case 'America/Sitka':
                case 'America/Yakutat':
                    $tz_name = _x( 'Alaska Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AST':
            switch ( $tz_id ) {

                case 'America/Anguilla':
                case 'America/Antigua':
                case 'America/Aruba':
                case 'America/Barbados':
                case 'America/Blanc-Sablon':
                case 'America/Curacao':
                case 'America/Dominica':
                case 'America/Glace_Bay':
                case 'America/Goose_Bay':
                case 'America/Grand_Turk':
                case 'America/Grenada':
                case 'America/Guadeloupe':
                case 'America/Halifax':
                case 'America/Kralendijk':
                case 'America/Lower_Princes':
                case 'America/Marigot':
                case 'America/Martinique':
                case 'America/Miquelon':
                case 'America/Moncton':
                case 'America/Montserrat':
                case 'America/Pangnirtung':
                case 'America/Port_of_Spain':
                case 'America/Puerto_Rico':
                case 'America/Santo_Domingo':
                case 'America/St_Barthelemy':
                case 'America/St_Kitts':
                case 'America/St_Lucia':
                case 'America/St_Thomas':
                case 'America/St_Vincent':
                case 'America/Thule':
                case 'America/Tortola':
                case 'America/Virgin':
                case 'Atlantic/Bermuda':
                case 'Canada/Atlantic':
                    $tz_name = _x( 'Atlantic Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AWDT':
            switch ( $tz_id ) {

                case 'Australia/Perth':
                case 'Australia/West':
                    $tz_name = _x( 'Australian Western Daylight Savings Time ', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'AWST':
            switch ( $tz_id ) {

                case 'Australia/Perth':
                case 'Australia/West':
                    $tz_name = _x( 'Australian Western Standard Time ', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'BST':
            switch ( $tz_id ) {

                case 'America/Adak':
                case 'America/Atka':
                case 'America/Nome':
                    break;

                case 'Asia/Dacca':
                case 'Asia/Dhaka':
                    $tz_name = _x( 'Bangladesh Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Europe/Belfast':
                case 'Europe/Dublin':
                case 'Europe/Gibraltar':
                case 'Europe/Guernsey':
                case 'Europe/Isle_of_Man':
                case 'Europe/Jersey':
                case 'Europe/London':
                case 'GB':
                    $tz_name = _x( 'British Summer Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'CAT':
            switch ( $tz_id ) {

                case 'Africa/Khartoum':
                case 'Africa/Blantyre':
                case 'Africa/Bujumbura':
                case 'Africa/Gaborone':
                case 'Africa/Harare':
                case 'Africa/Juba':
                case 'Africa/Kigali':
                case 'Africa/Lubumbashi':
                case 'Africa/Lusaka':
                case 'Africa/Maputo':
                case 'Africa/Windhoek':
                    $tz_name = _x( 'Central Africa Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'CDT':
            switch ( $tz_id ) {

                case 'America/Havana':
                    $tz_name = _x( 'Cuba Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'America/Chicago':
                case 'America/Atikokan':
                case 'America/Bahia_Banderas':
                case 'America/Belize':
                case 'America/Cambridge_Bay':
                case 'America/Cancun':
                case 'America/Chihuahua':
                case 'America/Coral_Harbour':
                case 'America/Costa_Rica':
                case 'America/El_Salvador':
                case 'America/Fort_Wayne':
                case 'America/Guatemala':
                case 'America/Indiana/Indianapolis':
                case 'America/Indiana/Knox':
                case 'America/Indiana/Marengo':
                case 'America/Indiana/Petersburg':
                case 'America/Indiana/Tell_City':
                case 'America/Indiana/Vevay':
                case 'America/Indiana/Vincennes':
                case 'America/Indiana/Winamac':
                case 'America/Indianapolis':
                case 'America/Iqaluit':
                case 'America/Kentucky/Louisville':
                case 'America/Kentucky/Monticello':
                case 'America/Knox_IN':
                case 'America/Louisville':
                case 'America/Managua':
                case 'America/Matamoros':
                case 'America/Menominee':
                case 'America/Merida':
                case 'America/Mexico_City':
                case 'America/Monterrey':
                case 'America/North_Dakota/Beulah':
                case 'America/North_Dakota/Center':
                case 'America/North_Dakota/New_Salem':
                case 'America/Ojinaga':
                case 'America/Pangnirtung':
                case 'America/Rainy_River':
                case 'America/Rankin_Inlet':
                case 'America/Resolute':
                case 'America/Tegucigalpa':
                case 'America/Winnipeg':
                case 'Canada/Central':
                case 'Mexico/General':
                    $tz_name = _x( 'Central Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Asia/Chongqing':
                case 'Asia/Chungking':
                case 'Asia/Harbin':
                case 'Asia/Macao':
                case 'Asia/Macau':
                case 'Asia/Shanghai':
                case 'Asia/Taipei':
                case 'PRC':
                case 'ROC':
                    break;
            }
            break;

        case 'CEST':
            switch ( $tz_id ) {

                case 'Europe/Berlin':
                case 'Africa/Algiers':
                case 'Africa/Ceuta':
                case 'Africa/Tripoli':
                case 'Africa/Tunis':
                case 'Arctic/Longyearbyen':
                case 'Atlantic/Jan_Mayen':
                case 'Europe/Amsterdam':
                case 'Europe/Andorra':
                case 'Europe/Athens':
                case 'Europe/Belgrade':
                case 'Europe/Bratislava':
                case 'Europe/Brussels':
                case 'Europe/Budapest':
                case 'Europe/Busingen':
                case 'Europe/Chisinau':
                case 'Europe/Copenhagen':
                case 'Europe/Gibraltar':
                case 'Europe/Kaliningrad':
                case 'Europe/Kiev':
                case 'Europe/Lisbon':
                case 'Europe/Ljubljana':
                case 'Europe/Luxembourg':
                case 'Europe/Madrid':
                case 'Europe/Malta':
                case 'Europe/Minsk':
                case 'Europe/Monaco':
                case 'Europe/Oslo':
                case 'Europe/Paris':
                case 'Europe/Podgorica':
                case 'Europe/Prague':
                case 'Europe/Riga':
                case 'Europe/Rome':
                case 'Europe/San_Marino':
                case 'Europe/Sarajevo':
                case 'Europe/Simferopol':
                case 'Europe/Skopje':
                case 'Europe/Sofia':
                case 'Europe/Stockholm':
                case 'Europe/Tallinn':
                case 'Europe/Tirane':
                case 'Europe/Tiraspol':
                case 'Europe/Uzhgorod':
                case 'Europe/Vaduz':
                case 'Europe/Vatican':
                case 'Europe/Vienna':
                case 'Europe/Vilnius':
                case 'Europe/Warsaw':
                case 'Europe/Zagreb':
                case 'Europe/Zaporozhye':
                case 'Europe/Zurich':
                    $tz_name = _x( 'Central European Summer Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'CET':
            switch ( $tz_id ) {

                case 'Africa/Algiers':
                case 'Africa/Ceuta':
                case 'Africa/Tripoli':
                case 'Africa/Tunis':
                case 'Arctic/Longyearbyen':
                case 'Atlantic/Jan_Mayen':
                case 'Europe/Amsterdam':
                case 'Europe/Andorra':
                case 'Europe/Athens':
                case 'Europe/Belgrade':
                case 'Europe/Berlin':
                case 'Europe/Bratislava':
                case 'Europe/Brussels':
                case 'Europe/Budapest':
                case 'Europe/Busingen':
                case 'Europe/Chisinau':
                case 'Europe/Copenhagen':
                case 'Europe/Gibraltar':
                case 'Europe/Kaliningrad':
                case 'Europe/Kiev':
                case 'Europe/Lisbon':
                case 'Europe/Ljubljana':
                case 'Europe/Luxembourg':
                case 'Europe/Madrid':
                case 'Europe/Malta':
                case 'Europe/Minsk':
                case 'Europe/Monaco':
                case 'Europe/Oslo':
                case 'Europe/Paris':
                case 'Europe/Podgorica':
                case 'Europe/Prague':
                case 'Europe/Riga':
                case 'Europe/Rome':
                case 'Europe/San_Marino':
                case 'Europe/Sarajevo':
                case 'Europe/Simferopol':
                case 'Europe/Skopje':
                case 'Europe/Sofia':
                case 'Europe/Stockholm':
                case 'Europe/Tallinn':
                case 'Europe/Tirane':
                case 'Europe/Tiraspol':
                case 'Europe/Uzhgorod':
                case 'Europe/Vaduz':
                case 'Europe/Vatican':
                case 'Europe/Vienna':
                case 'Europe/Vilnius':
                case 'Europe/Warsaw':
                case 'Europe/Zagreb':
                case 'Europe/Zaporozhye':
                case 'Europe/Zurich':
                    $tz_name = _x( 'Central European Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'CST':
            switch ( $tz_id ) {

                case 'America/Havana':
                    $tz_name = _x( 'Cuba Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'America/Chicago':
                case 'America/Atikokan':
                case 'America/Bahia_Banderas':
                case 'America/Belize':
                case 'America/Cambridge_Bay':
                case 'America/Cancun':
                case 'America/Chihuahua':
                case 'America/Coral_Harbour':
                case 'America/Costa_Rica':
                case 'America/Detroit':
                case 'America/El_Salvador':
                case 'America/Fort_Wayne':
                case 'America/Guatemala':
                case 'America/Hermosillo':
                case 'America/Indiana/Indianapolis':
                case 'America/Indiana/Knox':
                case 'America/Indiana/Marengo':
                case 'America/Indiana/Petersburg':
                case 'America/Indiana/Tell_City':
                case 'America/Indiana/Vevay':
                case 'America/Indiana/Vincennes':
                case 'America/Indiana/Winamac':
                case 'America/Indianapolis':
                case 'America/Iqaluit':
                case 'America/Kentucky/Louisville':
                case 'America/Kentucky/Monticello':
                case 'America/Knox_IN':
                case 'America/Louisville':
                case 'America/Managua':
                case 'America/Matamoros':
                case 'America/Mazatlan':
                case 'America/Menominee':
                case 'America/Merida':
                case 'America/Mexico_City':
                case 'America/Monterrey':
                case 'America/North_Dakota/Beulah':
                case 'America/North_Dakota/Center':
                case 'America/North_Dakota/New_Salem':
                case 'America/Ojinaga':
                case 'America/Pangnirtung':
                case 'America/Rainy_River':
                case 'America/Rankin_Inlet':
                case 'America/Regina':
                case 'America/Resolute':
                case 'America/Swift_Current':
                case 'America/Tegucigalpa':
                case 'America/Thunder_Bay':
                case 'America/Winnipeg':
                case 'Canada/Central':
                case 'Canada/Saskatchewan':
                case 'Mexico/BajaSur':
                case 'Mexico/General':
                    $tz_name = _x( 'Central Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Asia/Chongqing':
                case 'Asia/Chungking':
                case 'Asia/Harbin':
                case 'Asia/Macao':
                case 'Asia/Macau':
                case 'Asia/Shanghai':
                case 'Asia/Taipei':
                case 'PRC':
                case 'ROC':
                    $tz_name = _x( 'China Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'EAT':
            switch ( $tz_id ) {

                case 'Africa/Addis_Ababa':
                case 'Africa/Khartoum':
                case 'Africa/Asmara':
                case 'Africa/Asmera':
                case 'Africa/Dar_es_Salaam':
                case 'Africa/Djibouti':
                case 'Africa/Juba':
                case 'Africa/Kampala':
                case 'Africa/Mogadishu':
                case 'Africa/Nairobi':
                case 'Indian/Antananarivo':
                case 'Indian/Comoro':
                case 'Indian/Mayotte':
                    $tz_name = _x( 'East Africa Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'EDT':
            switch ( $tz_id ) {

                case 'America/Cancun':
                case 'America/Detroit':
                case 'America/Fort_Wayne':
                case 'America/Grand_Turk':
                case 'America/Indiana/Indianapolis':
                case 'America/Indiana/Marengo':
                case 'America/Indiana/Petersburg':
                case 'America/Indiana/Tell_City':
                case 'America/Indiana/Vevay':
                case 'America/Indiana/Vincennes':
                case 'America/Indiana/Winamac':
                case 'America/Indianapolis':
                case 'America/Iqaluit':
                case 'America/Jamaica':
                case 'America/Kentucky/Louisville':
                case 'America/Kentucky/Monticello':
                case 'America/Louisville':
                case 'America/Montreal':
                case 'America/Nassau':
                case 'America/New_York':
                case 'America/Nipigon':
                case 'America/Pangnirtung':
                case 'America/Port-au-Prince':
                case 'America/Santo_Domingo':
                case 'America/Thunder_Bay':
                case 'America/Toronto':
                case 'Canada/Eastern':
                    $tz_name = _x( 'Eastern Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'EEST':
            switch ( $tz_id ) {

                case 'Africa/Cairo':
                case 'Asia/Amman':
                case 'Asia/Beirut':
                case 'Asia/Damascus':
                case 'Asia/Famagusta':
                case 'Asia/Gaza':
                case 'Asia/Hebron':
                case 'Asia/Istanbul':
                case 'Asia/Nicosia':
                case 'Europe/Athens':
                case 'Europe/Bucharest':
                case 'Europe/Chisinau':
                case 'Europe/Helsinki':
                case 'Europe/Istanbul':
                case 'Europe/Kaliningrad':
                case 'Europe/Kiev':
                case 'Europe/Mariehamn':
                case 'Europe/Minsk':
                case 'Europe/Moscow':
                case 'Europe/Nicosia':
                case 'Europe/Riga':
                case 'Europe/Simferopol':
                case 'Europe/Sofia':
                case 'Europe/Tallinn':
                case 'Europe/Tiraspol':
                case 'Europe/Uzhgorod':
                case 'Europe/Vilnius':
                case 'Europe/Warsaw':
                case 'Europe/Zaporozhye':
                    $tz_name = _x( 'Eastern European Summer Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'EET':
            switch ( $tz_id ) {

                case 'Africa/Cairo':
                case 'Africa/Tripoli':
                case 'Asia/Amman':
                case 'Asia/Beirut':
                case 'Asia/Damascus':
                case 'Asia/Famagusta':
                case 'Asia/Gaza':
                case 'Asia/Hebron':
                case 'Asia/Istanbul':
                case 'Asia/Nicosia':
                case 'Europe/Athens':
                case 'Europe/Bucharest':
                case 'Europe/Chisinau':
                case 'Europe/Helsinki':
                case 'Europe/Istanbul':
                case 'Europe/Kaliningrad':
                case 'Europe/Kiev':
                case 'Europe/Mariehamn':
                case 'Europe/Minsk':
                case 'Europe/Moscow':
                case 'Europe/Nicosia':
                case 'Europe/Riga':
                case 'Europe/Simferopol':
                case 'Europe/Sofia':
                case 'Europe/Tallinn':
                case 'Europe/Tiraspol':
                case 'Europe/Uzhgorod':
                case 'Europe/Vilnius':
                case 'Europe/Warsaw':
                case 'Europe/Zaporozhye':
                    $tz_name = _x( 'Eastern European Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'EST':
            switch ( $tz_id ) {

                case 'America/Atikokan':
                case 'America/Cambridge_Bay':
                case 'America/Cancun':
                case 'America/Cayman':
                case 'America/Chicago':
                case 'America/Coral_Harbour':
                case 'America/Detroit':
                case 'America/Fort_Wayne':
                case 'America/Grand_Turk':
                case 'America/Indiana/Indianapolis':
                case 'America/Indiana/Knox':
                case 'America/Indiana/Marengo':
                case 'America/Indiana/Petersburg':
                case 'America/Indiana/Tell_City':
                case 'America/Indiana/Vevay':
                case 'America/Indiana/Vincennes':
                case 'America/Indiana/Winamac':
                case 'America/Indianapolis':
                case 'America/Iqaluit':
                case 'America/Jamaica':
                case 'America/Kentucky/Louisville':
                case 'America/Kentucky/Monticello':
                case 'America/Knox_IN':
                case 'America/Louisville':
                case 'America/Managua':
                case 'America/Menominee':
                case 'America/Merida':
                case 'America/Moncton':
                case 'America/Montreal':
                case 'America/Nassau':
                case 'America/New_York':
                case 'America/Nipigon':
                case 'America/Panama':
                case 'America/Pangnirtung':
                case 'America/Port-au-Prince':
                case 'America/Rankin_Inlet':
                case 'America/Resolute':
                case 'America/Santo_Domingo':
                case 'America/Thunder_Bay':
                case 'America/Toronto':
                case 'Canada/Eastern':
                    $tz_name = _x( 'Eastern Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'GMT':
            switch ( $tz_id ) {

                case 'Africa/Abidjan':
                case 'Africa/Accra':
                case 'Africa/Bamako':
                case 'Africa/Banjul':
                case 'Africa/Bissau':
                case 'Africa/Conakry':
                case 'Africa/Dakar':
                case 'Africa/Freetown':
                case 'Africa/Lome':
                case 'Africa/Monrovia':
                case 'Africa/Nouakchott':
                case 'Africa/Ouagadougou':
                case 'Africa/Sao_Tome':
                case 'Africa/Timbuktu':
                case 'America/Danmarkshavn':
                case 'Atlantic/Reykjavik':
                case 'Atlantic/St_Helena':
                case 'Etc/GMT':
                case 'Etc/Greenwich':
                case 'Europe/Belfast':
                case 'Europe/Bratislava':
                case 'Europe/Dublin':
                case 'Europe/Dublin':
                case 'Europe/Gibraltar':
                case 'Europe/Guernsey':
                case 'Europe/Isle_of_Man':
                case 'Europe/Jersey':
                case 'Europe/London':
                case 'Europe/Prague':
                case 'GB':
                    $tz_name = _x( 'Greenwich Mean Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'HDT':
            switch ( $tz_id ) {

                case 'Pacific/Honolulu':
                case 'America/Adak':
                case 'America/Atka':
                case 'Pacific/Johnston':
                    $tz_name = _x( 'Hawaii-Aleutian Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'HKT':
            switch ( $tz_id ) {

                case 'Asia/Hong_Kong':
                    $tz_name = _x( 'Hong Kong Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'HST':
            switch ( $tz_id ) {

                case 'America/Adak':
                case 'America/Atka':
                case 'Pacific/Honolulu':
                case 'Pacific/Johnston':
                    $tz_name = _x( 'Hawaii-Aleutian Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'IDT':
            switch ( $tz_id ) {

                case 'Asia/Gaza':
                case 'Asia/Hebron':
                    break;

                case 'Asia/Jerusalem':
                case 'Asia/Tel_Aviv':
                    $tz_name = _x( 'Israel Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'IST':
            switch ( $tz_id ) {

                case 'Asia/Gaza':
                case 'Asia/Hebron':
                    break;

                case 'Asia/Calcutta':
                case 'Asia/Kolkata':
                    $tz_name = _x( 'Indian Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Asia/Jerusalem':
                case 'Asia/Tel_Aviv':
                    $tz_name = _x( 'Israel Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Europe/Dublin':
                    $tz_name = _x( 'Irish Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'JST':
            switch ( $tz_id ) {

                case 'Asia/Tokyo':
                case 'Asia/Hong_Kong':
                case 'Asia/Manila':
                case 'Asia/Pyongyang':
                case 'Asia/Seoul':
                case 'Asia/Taipei':
                case 'ROC':
                case 'ROK':
                    $tz_name = _x( 'Japan Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'KDT':
            switch ( $tz_id ) {

                case 'Asia/Pyongyang':
                case 'Asia/Seoul':
                case 'ROK':
                    $tz_name = _x( 'Korea Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'KST':
            switch ( $tz_id ) {

                case 'Asia/Pyongyang':
                case 'Asia/Seoul':
                case 'ROK':
                    $tz_name = _x( 'Korea Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'MDT':
            switch ( $tz_id ) {

                case 'America/Bahia_Banderas':
                case 'America/Boise':
                case 'America/Cambridge_Bay':
                case 'America/Chihuahua':
                case 'America/Denver':
                case 'America/Edmonton':
                case 'America/Hermosillo':
                case 'America/Inuvik':
                case 'America/Mazatlan':
                case 'America/North_Dakota/Beulah':
                case 'America/North_Dakota/Center':
                case 'America/North_Dakota/New_Salem':
                case 'America/Ojinaga':
                case 'America/Phoenix':
                case 'America/Regina':
                case 'America/Shiprock':
                case 'America/Swift_Current':
                case 'America/Yellowknife':
                case 'Canada/Mountain':
                case 'Canada/Saskatchewan':
                case 'Mexico/BajaSur':
                    $tz_name = _x( 'Mountain Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'MEST':
            switch ( $tz_id ) {

                case 'MET':
                    $tz_name = _x( 'Middle European Summer Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'MET':
            switch ( $tz_id ) {

                case 'MET':
                    $tz_name = _x( 'Middle European Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'MSK':
            switch ( $tz_id ) {

                case 'Europe/Chisinau':
                case 'Europe/Kaliningrad':
                case 'Europe/Kiev':
                case 'Europe/Minsk':
                case 'Europe/Moscow':
                case 'Europe/Riga':
                case 'Europe/Simferopol':
                case 'Europe/Tallinn':
                case 'Europe/Tiraspol':
                case 'Europe/Uzhgorod':
                case 'Europe/Vilnius':
                case 'Europe/Zaporozhye':
                    $tz_name = _x( 'Moscow Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'MST':
            switch ( $tz_id ) {

                case 'America/Bahia_Banderas':
                case 'America/Boise':
                case 'America/Cambridge_Bay':
                case 'America/Chihuahua':
                case 'America/Creston':
                case 'America/Dawson_Creek':
                case 'America/Denver':
                case 'America/Edmonton':
                case 'America/Ensenada':
                case 'America/Fort_Nelson':
                case 'America/Hermosillo':
                case 'America/Inuvik':
                case 'America/Mazatlan':
                case 'America/Mexico_City':
                case 'America/North_Dakota/Beulah':
                case 'America/North_Dakota/Center':
                case 'America/North_Dakota/New_Salem':
                case 'America/Ojinaga':
                case 'America/Phoenix':
                case 'America/Regina':
                case 'America/Santa_Isabel':
                case 'America/Shiprock':
                case 'America/Swift_Current':
                case 'America/Tijuana':
                case 'America/Yellowknife':
                case 'Canada/Mountain':
                case 'Canada/Saskatchewan':
                case 'Mexico/BajaNorte':
                case 'Mexico/BajaSur':
                case 'Mexico/General':
                    $tz_name = _x( 'Mountain Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'NDDT':
            switch ( $tz_id ) {

                case 'America/St_Johns':
                case 'Canada/Newfoundland':
                    $tz_name = _x( 'Newfoundland Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'NDT':
            switch ( $tz_id ) {

                case 'America/Goose_Bay':
                case 'America/St_Johns':
                case 'Canada/Newfoundland':
                    $tz_name = _x( 'Newfoundland Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'NST':
            switch ( $tz_id ) {

                case 'America/Adak':
                case 'America/Atka':
                case 'America/Nome':
                    break;

                case 'America/Goose_Bay':
                case 'America/St_Johns':
                case 'Canada/Newfoundland':
                    $tz_name = _x( 'Newfoundland Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Europe/Amsterdam':
                    break;
            }
            break;

        case 'NZDT':
            switch ( $tz_id ) {

                case 'Antarctica/McMurdo':
                case 'Antarctica/South_Pole':
                case 'NZ':
                case 'Pacific/Auckland':
                    $tz_name = _x( 'New Zealand Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'NZST':
            switch ( $tz_id ) {

                case 'Antarctica/McMurdo':
                case 'Antarctica/South_Pole':
                case 'NZ':
                case 'Pacific/Auckland':
                    $tz_name = _x( 'New Zealand Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'PDT':
            switch ( $tz_id ) {

                case 'America/Boise':
                case 'America/Dawson_Creek':
                case 'America/Dawson':
                case 'America/Ensenada':
                case 'America/Fort_Nelson':
                case 'America/Juneau':
                case 'America/Los_Angeles':
                case 'America/Metlakatla':
                case 'America/Santa_Isabel':
                case 'America/Sitka':
                case 'America/Tijuana':
                case 'America/Vancouver':
                case 'America/Whitehorse':
                case 'Canada/Pacific':
                case 'Canada/Yukon':
                case 'Mexico/BajaNorte':
                    $tz_name = _x( 'Pacific Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Asia/Manila':
                    break;
            }
            break;

        case 'PKT':
            switch ( $tz_id ) {

                case 'Asia/Karachi':
                    $tz_name = _x( 'Pakistan Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'PST':
            switch ( $tz_id ) {

                case 'America/Los_Angeles':
                case 'America/Bahia_Banderas':
                case 'America/Boise':
                case 'America/Creston':
                case 'America/Dawson':
                case 'America/Dawson_Creek':
                case 'America/Ensenada':
                case 'America/Fort_Nelson':
                case 'America/Hermosillo':
                case 'America/Inuvik':
                case 'America/Juneau':
                case 'America/Mazatlan':
                case 'America/Metlakatla':
                case 'America/Santa_Isabel':
                case 'America/Sitka':
                case 'America/Tijuana':
                case 'America/Vancouver':
                case 'America/Whitehorse':
                case 'Canada/Pacific':
                case 'Canada/Yukon':
                case 'Mexico/BajaNorte':
                case 'Mexico/BajaSur':
                    $tz_name = _x( 'Pacific Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;

                case 'Asia/Manila':
                    break;
            }
            break;

        case 'SAST':
            switch ( $tz_id ) {

                case 'Africa/Johannesburg':
                case 'Africa/Maseru':
                case 'Africa/Mbabane':
                case 'Africa/Windhoek':
                    $tz_name = _x( 'South African Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'SST':
            switch ( $tz_id ) {

                case 'Pacific/Midway':
                case 'Pacific/Pago_Pago':
                case 'Pacific/Samoa':
                    $tz_name = _x( 'Samoa Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'UTC':
            switch ( $tz_id ) {

                case 'Etc/Universal':
                case 'Etc/UTC':
                case 'Etc/Zulu':
                case 'UTC':
                    $tz_name = _x( 'Coordinated Universal Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WAST':
            switch ( $tz_id ) {

                case 'Africa/Windhoek':
                case 'Africa/Ndjamena':
                    $tz_name = _x( 'West Africa Summer Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WAT':
            switch ( $tz_id ) {

                case 'Africa/Bangui':
                case 'Africa/Brazzaville':
                case 'Africa/Douala':
                case 'Africa/Kinshasa':
                case 'Africa/Lagos':
                case 'Africa/Libreville':
                case 'Africa/Luanda':
                case 'Africa/Malabo':
                case 'Africa/Ndjamena':
                case 'Africa/Niamey':
                case 'Africa/Porto-Novo':
                case 'Africa/Sao_Tome':
                case 'Africa/Windhoek':
                    $tz_name = _x( 'West Africa Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WEST':
            switch ( $tz_id ) {

                case 'Africa/Algiers':
                case 'Africa/Ceuta':
                case 'Atlantic/Canary':
                case 'Atlantic/Faeroe':
                case 'Atlantic/Faroe':
                case 'Atlantic/Madeira':
                case 'Europe/Brussels':
                case 'Europe/Lisbon':
                case 'Europe/Luxembourg':
                case 'Europe/Madrid':
                case 'Europe/Monaco':
                case 'Europe/Paris':
                    $tz_name = _x( 'Western European Summer Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WET':
            switch ( $tz_id ) {

                case 'Africa/Algiers':
                case 'Africa/Ceuta':
                case 'Atlantic/Azores':
                case 'Atlantic/Canary':
                case 'Atlantic/Faeroe':
                case 'Atlantic/Faroe':
                case 'Atlantic/Madeira':
                case 'Europe/Andorra':
                case 'Europe/Brussels':
                case 'Europe/Lisbon':
                case 'Europe/Luxembourg':
                case 'Europe/Madrid':
                case 'Europe/Monaco':
                case 'Europe/Paris':
                    $tz_name = _x( 'Western European Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WIB':
            switch ( $tz_id ) {

                case 'Asia/Jakarta':
                case 'Asia/Pontianak':
                    $tz_name = _x( 'Western Indonesian Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WITA':
            switch ( $tz_id ) {

                case 'Asia/Makassar':
                case 'Asia/Pontianak':
                case 'Asia/Ujung_Pandang':
                    $tz_name = _x( 'Central Indonesia Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'WIT':
            switch ( $tz_id ) {

                case 'Asia/Jayapura':
                    $tz_name = _x( 'Eastern Indonesian Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'YDT':
            switch ( $tz_id ) {

                case 'America/Dawson':
                case 'America/Juneau':
                case 'America/Whitehorse':
                case 'America/Yakutat':
                case 'Canada/Yukon':
                    $tz_name = _x( 'Yukon Daylight Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;

        case 'YST':
            switch ( $tz_id ) {

                case 'America/Anchorage':
                case 'America/Dawson':
                case 'America/Juneau':
                case 'America/Nome':
                case 'America/Sitka':
                case 'America/Whitehorse':
                case 'America/Yakutat':
                case 'Canada/Yukon':
                    $tz_name = _x( 'Yukon Standard Time', 'time zone', '___PKG_TEXT_DOMAIN___' );
                    break;
            }
            break;
    }

    return $tz_name;
}

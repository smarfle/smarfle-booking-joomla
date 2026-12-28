<?php

/**
 * @package     Smarfle.Site
 * @subpackage  mod_smarflebooking
 *
 * @copyright   (C) 2026 Rathly LLC <https://www.smarfle.com>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Smarfle\Module\Smarflebooking\Site\Helper;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Helper for mod_smarflebooking
 *
 * @since  1.0.0
 */
class SmarflebookingHelper
{
    /**
     * The address of the booking form for a booking link from Smarfle, or an empty string when the link is not one.
     *
     * @param   string  $link  For example https://www.smarfle.com/p/your-business/book
     *
     * @return  string
     *
     * @since   1.0.0
     */
    public static function formUrl(string $link): string
    {
        $pattern = '~^\s*(?:https?://)?(?:www\.)?smarfle\.com/(?:p|w|embed/book)/([a-z0-9-]+)(?:[/?#].*)?$~i';

        if (!preg_match($pattern, trim($link), $match)) {
            return '';
        }

        return 'https://www.smarfle.com/embed/book/' . strtolower($match[1]) . '?utm_source=joomla&utm_medium=extension';
    }
}

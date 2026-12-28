<?php

/**
 * @package     Smarfle.Site
 * @subpackage  mod_smarflebooking
 *
 * @copyright   (C) 2026 Rathly LLC <https://www.smarfle.com>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Smarfle\Module\Smarflebooking\Site\Dispatcher;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\CMS\Router\Route;
use Smarfle\Module\Smarflebooking\Site\Helper\SmarflebookingHelper;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Dispatcher class for mod_smarflebooking
 *
 * @since  1.0.0
 */
class Dispatcher extends AbstractModuleDispatcher
{
    /**
     * Returns the layout data, or false (nothing is shown) while there is no valid booking link.
     *
     * @return  array|false
     *
     * @since   1.0.0
     */
    protected function getLayoutData()
    {
        $data    = parent::getLayoutData();
        $formUrl = SmarflebookingHelper::formUrl((string) $data['params']->get('booking_link', ''));

        if ($formUrl === '') {
            return false;
        }

        $data['formUrl']     = $formUrl;
        $data['thankYouUrl'] = $this->thankYouUrl((int) $data['params']->get('thank_you', 0));

        return $data;
    }

    /**
     * The address of the chosen thank-you page, or an empty string when there is none or it is no longer published.
     *
     * @param   int  $itemId  The menu item
     *
     * @return  string
     *
     * @since   1.0.0
     */
    private function thankYouUrl(int $itemId): string
    {
        if ($itemId < 1 || !$this->app->getMenu()->getItem($itemId)) {
            return '';
        }

        return Route::_('index.php?Itemid=' . $itemId, false);
    }
}

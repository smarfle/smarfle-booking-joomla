<?php

/**
 * @package     Smarfle.Site
 * @subpackage  mod_smarflebooking
 *
 * @copyright   (C) 2026 Rathly LLC <https://www.smarfle.com>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

\defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

/**
 * Set by the dispatcher:
 *
 * @var  \Joomla\CMS\Application\SiteApplication  $app
 * @var  string                                   $formUrl      The address of the booking form
 * @var  string                                   $thankYouUrl  The page to open after a booking, or empty
 */

$wa = $app->getDocument()->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('mod_smarflebooking');
$wa->useScript('mod_smarflebooking.booking');

// The script sets the address once it listens, so the form's first message about its height is never missed.
?>
<div class="mod-smarflebooking">
    <iframe
        data-smarfle-booking="<?php echo htmlspecialchars($formUrl, ENT_QUOTES, 'UTF-8'); ?>"
        data-thank-you="<?php echo htmlspecialchars($thankYouUrl, ENT_QUOTES, 'UTF-8'); ?>"
        title="<?php echo htmlspecialchars(Text::_('MOD_SMARFLEBOOKING_FORM_TITLE'), ENT_QUOTES, 'UTF-8'); ?>"
        width="100%"
        height="640"
        style="display:block;width:100%;border:0"
    ></iframe>
</div>

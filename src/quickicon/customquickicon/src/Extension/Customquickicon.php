<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Quickicon.customquickicon
 *
 * @copyright   Copyright (c) 2024 Petitpoisson (Xavier Spirlet). All rights reserved
 * @license     GNU/GPL 3 or later - http://www.gnu.org/licenses/old-licenses/gpl-3.0.html
 */

namespace Joomla\Plugin\Quickicon\Customquickicon\Extension;

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use Joomla\Module\Quickicon\Administrator\Event\QuickIconsEvent;

\defined('_JEXEC') or die;

final class Customquickicon extends CMSPlugin implements SubscriberInterface
{
    /**
     * Returns an array of events this subscriber will listen to.
     *
     * @return  array
     *
     * @since   4.3.0
     */
    public static function getSubscribedEvents(): array
    {
        return [
            'onGetIcons' => 'onGetIcons',
        ];
    }

    public function onGetIcons(QuickIconsEvent $event): void
    {
        $context = $event->getContext();

        if ($context != $this->params->get('context', 'mod_quickicon')) {
            return;
        }

        $result = $event->getArgument('result', []);
        
        // Retrieve the repeatable subform data from params
        $icons = $this->params->get('icons', []);

        if (!empty($icons)) {
            foreach ($icons as $index => $icon) {
                // Cast to object to ensure consistent property access
                $iconData = (object) $icon;

                // Ensure at least the button text is present before rendering
                if (!empty($iconData->button_text)) {
                    $result[] = [
                        [
                            'link'  => $iconData->dest_url ?? '#',
                            'image' => $iconData->button_class ?? 'picture fa fa-calendar-check',
                            'text'  => $iconData->button_text,
                            'title' => $iconData->tooltip_text ?? '',
                            // Append an index to ensure unique DOM IDs for each icon
                            'id'    => 'plg_quickicon_customquickicon_' . (int) $index
                        ],
                    ];
                }
            }
        }

        $event->setArgument('result', $result);
    }
}

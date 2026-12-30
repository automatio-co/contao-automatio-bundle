<?php

declare(strict_types=1);

namespace Automatio\ContaoBundle\Module;

use Contao\BackendModule;
use Contao\StringUtil;
use Contao\System;

/**
 * The page of the back end module. Contao shows it only to users whose group may use the module.
 */
class ResearchModule extends BackendModule
{
    public function generate(): string
    {
        $container = System::getContainer();
        $url = $container->get('router')->generate('automatio_desk');
        $fields = json_encode(['REQUEST_TOKEN' => $container->get('contao.csrf.token_manager')->getDefaultTokenValue()], JSON_THROW_ON_ERROR);
        $labels = json_encode($GLOBALS['TL_LANG']['automatio']['panel'] ?? new \stdClass(), JSON_THROW_ON_ERROR);

        return sprintf(
            '<link rel="stylesheet" href="%1$s/desk.css"><div style="padding:18px"><p style="margin-bottom:12px">%2$s</p>'
            .'<div data-automatio-desk data-url="%3$s" data-draft="1" data-fields="%4$s" data-labels="%5$s"></div></div><script src="%1$s/desk.js"></script>',
            '/bundles/automatiocontao',
            StringUtil::specialchars($GLOBALS['TL_LANG']['automatio']['intro']),
            StringUtil::specialchars($url),
            StringUtil::specialchars($fields),
            StringUtil::specialchars($labels),
        );
    }

    protected function compile(): void
    {
    }
}

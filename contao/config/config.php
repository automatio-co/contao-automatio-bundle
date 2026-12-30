<?php

declare(strict_types=1);

use Automatio\ContaoBundle\Module\ResearchModule;

$GLOBALS['BE_MOD']['content']['automatio_research'] = ['callback' => ResearchModule::class];

<?php

declare(strict_types=1);

use Automatio\ContaoBundle\Controller\DeskController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return static function (RoutingConfigurator $routes): void {
    $routes->add('automatio_desk', '%contao.backend.route_prefix%/automatio/desk')
        ->controller(DeskController::class)
        ->methods(['POST'])
        ->defaults(['_scope' => 'backend', '_token_check' => false]) // The controller checks the token itself.
    ;
};

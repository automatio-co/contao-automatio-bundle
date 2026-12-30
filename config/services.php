<?php

declare(strict_types=1);

use Automatio\ContaoBundle\Controller\DeskController;
use Automatio\ContaoBundle\NewsDraft;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $container): void {
    $container->parameters()
        ->set('env(AUTOMATIO_API_KEY)', '')
        ->set('env(AUTOMATIO_NEWS_ARCHIVE)', '0')
    ;

    $container->services()
        ->set(NewsDraft::class)
            ->args([
                service('contao.framework'),
                service('security.helper'),
                service('contao.slug'),
                service('router'),
                '%env(int:AUTOMATIO_NEWS_ARCHIVE)%',
            ])
        ->set(DeskController::class)
            ->public()
            ->args([
                service('security.helper'),
                service('contao.csrf.token_manager'),
                service(NewsDraft::class),
                '%env(AUTOMATIO_API_KEY)%',
            ])
    ;
};

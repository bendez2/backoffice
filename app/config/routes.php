<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */
use Hyperf\HttpServer\Router\Router;

Router::addRoute(['OPTIONS'], '/{any:.*}', function () {
    return '';
});

Router::get('/favicon.ico', function () {
    return '';
});

Router::addGroup('/api', function () {
    Router::addGroup('/contractor-type', function () {
        Router::get('/for-diler', 'Port\Controller\ContractorTypeController@getAllForDiler');
        Router::get('/for-monocompany', 'Port\Controller\ContractorTypeController@getAllForMonocompany');
        Router::get('/for-satil', 'Port\Controller\ContractorTypeController@getAllForSatil');
        Router::get('/{contractorTypeName}', 'Port\Controller\ContractorTypeController@getByName');
        Router::get('', 'Port\Controller\ContractorTypeController@getAll');
    });

    Router::get('/payment-type', 'Port\Controller\PaymentTypeController@getAll');
    Router::get('/tariff', 'Port\Controller\TariffController@getAll');
    Router::get('/tariff-payment-type', 'Port\Controller\TariffPaymentTypeController@getAll');

    Router::addGroup('/satil', function () {
        Router::post('', 'Port\Controller\SatilController@create');
        Router::put('', 'Port\Controller\SatilController@update');
    });

    Router::addGroup('/contractor', function () {
        Router::post('', 'Port\Controller\ContractorController@create');
        Router::put('', 'Port\Controller\ContractorController@update');
    });

    Router::addGroup('/organization', function () {
        Router::get('/satil-all', 'Port\Controller\OrganizationController@getAllSatil');
        Router::get('/satil-active', 'Port\Controller\OrganizationController@getActiveSatil');
        Router::get('/find-by-inn-kpp', 'Port\Controller\OrganizationController@getOrganizationByInnKpp');
        Router::get('/diler-all', 'Port\Controller\OrganizationController@getAllDilers');
        Router::get('/diler-active', 'Port\Controller\OrganizationController@getActiveDilers');
        Router::get('/client-all', 'Port\Controller\OrganizationController@getAllClients');
        Router::get('/{organizationId}', 'Port\Controller\OrganizationController@getById');
        Router::get('/{organizationId}/client', 'Port\Controller\OrganizationController@getDilerClients');
        Router::get('/{organizationId}/diler', 'Port\Controller\OrganizationController@GetClientDiler');
        Router::get('/{organizationId}/satil', 'Port\Controller\OrganizationController@getDilerSatil');
        Router::get('/download-satil-contractor-report/{format}', 'Port\Controller\OrganizationController@downloadSatilContractorReport');
        Router::get('/download-diler-contractor-report/{format}', 'Port\Controller\OrganizationController@DownloadDilerContractorReport');
        Router::put('/{organizationId}/activate', 'Port\Controller\OrganizationController@activate');
        Router::put('/{organizationId}/deactivate', 'Port\Controller\OrganizationController@deactivate');

        Router::addGroup('/{organizationId}/contract', function () {
            Router::put('/{contractId}/suspend', 'Port\Controller\ContractController@suspend');
            Router::put('/{contractId}/approve', 'Port\Controller\ContractController@approve');
            Router::put('/{contractId}/request-approval', 'Port\Controller\ContractController@requestApproval');

            Router::addGroup('/{contractId}/agreement', function () {
                Router::put('/{agreementId}/suspend', 'Port\Controller\AgreementController@suspend');
                Router::put('/{agreementId}/approve', 'Port\Controller\AgreementController@approve');
                Router::put('/{agreementId}/request-approval', 'Port\Controller\AgreementController@requestApproval');
            });
        });
    });
});

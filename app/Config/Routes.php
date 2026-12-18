<?php

use App\Controllers\GenCodeCont;
use App\Controllers\ApiConfig;
use App\Controllers\ApiTest;
use App\Controllers\DemoCont;
use App\Controllers\DemoRepoCont;
use App\Controllers\EntityCont as EntityCont;
use App\Controllers\ExecCont;
use App\ThirdParty\AppCiHelper;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
//routes->post('/codegen', 'Codegen::index');
//$routes->match(['GET', 'POST'], 'codegen', 'CodegenCont::index');

// ---------API Routes
//$routes->post('/testpost', 'Api::testpost');
//$routes->get('/testget', 'Api::testpost');

AppCiHelper::addRoutePost($routes, 'genCode', GenCodeCont::class);
AppCiHelper::addRoutePost($routes, 'execCmd', ExecCont::class);

AppCiHelper::addRouteGet($routes, 'getDbProfiles', ApiConfig::class);
AppCiHelper::addRoutePost($routes, 'getEntityList', EntityCont::class);

// --------Test Routes
//AppCiHelper::addRouteGet($routes, 'testget', DemoCont::class);
AppCiHelper::registerAttributeRoutes($routes, DemoCont::class);


AppCiHelper::addRouteGet($routes, 'test', DemoCont::class);
AppCiHelper::addRouteGet($routes, 'test1', ApiTest::class);
AppCiHelper::addRoutePost($routes, 'testpost', DemoCont::class);
AppCiHelper::addRouteGet($routes, 'selTest', DemoRepoCont::class);

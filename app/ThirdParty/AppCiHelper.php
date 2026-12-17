<?php

namespace App\ThirdParty;

use CodeIgniter\Router\RouteCollection;
use Engtuncay\Phputils8\FiCiHelpers\FiCiHelper;

class AppCiHelper
{
  public static function addRouteGet(RouteCollection $routes, string $txMethodName, mixed $controller)
  {
    $fiRouteEnt = FiCiHelper::getRouteEnt($txMethodName, $controller);
    //log_message('info', 'AppCiHelper::addRouteGet - ' . $fiRouteEnt->getTxRelUrl() . ' -> ' . $fiRouteEnt->getClassMethodTarget());
    $routes->get($fiRouteEnt->getTxRelUrl(), $fiRouteEnt->getClassMethodTarget());
  }

  public static function addRoutePost(RouteCollection $routes, string $txRouteName, mixed $controller)
  {
    $fiRouteEnt = FiCiHelper::getRouteEnt($txRouteName, $controller);
    //log_message('info', 'AppCiHelper::addRoutePost - ' . $fiRouteEnt->getTxRelUrl() . ' -> ' . $fiRouteEnt->getClassMethodTarget());
    $routes->post($fiRouteEnt->getTxRelUrl(), $fiRouteEnt->getClassMethodTarget());
  }

  public static function registerAttributeRoutes(RouteCollection $routes, string $class): void
  {
     $fiRouteEnts = FiCiHelper::getRouteDefsByAtt($class);

     foreach ($fiRouteEnts as $fiRouteEnt) {
       $routes->match($fiRouteEnt->getVerbs(), $fiRouteEnt->getFullPath(), $fiRouteEnt->getHandler(), $fiRouteEnt->getOptions());
     }
  }
}

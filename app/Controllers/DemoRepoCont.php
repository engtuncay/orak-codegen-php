<?php

namespace App\Controllers;

use App\OcgApps\OcgConfigs\OcgFdrResponse;
use App\OcgApps\OcgRepos\RepoTest;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;

class DemoRepoCont extends ResourceController
{
  // 
  public function selTest(): ResponseInterface
  {
    $txDbProfile = "default";
    $repo = new RepoTest($txDbProfile);
    $fdrGetTableFields = $repo->selTest();

    return $this->respond(OcgFdrResponse::genFdrResponse1($fdrGetTableFields), 200);
  }



}

<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;
use Engtuncay\Phputils8\FiCiHelpers\FiCiRoute;
use Engtuncay\Phputils8\FiDbs\FiQuery;
use Engtuncay\Phputils8\FiPdos\FiPdo;

// #[FiCiRoute('api/users', options: ['filter' => 'auth'])]
class DemoCont extends ResourceController
{
  public function index()
  {
    return $this->respond(['message' => 'DemoController is working']);
  }

  public function testpost()
  {
    $request = Services::request();
    $data = $request->getJSON();
    //$musTXTEMAIL = $this->request->getJSON()->musTXTEMAIL;
    return $this->respond(['result' => ['refValue' => 'Gelen veri: ' . json_encode($data, JSON_UNESCAPED_UNICODE)]]);
  }

  #[FiCiRoute('testget', method: 'GET')]
  public function testget(): ResponseInterface
  {
    return $this->respond(['message' => 'API is working (testget)']);
  }

  public function test1()
  {
    //$ocgAppConfig = new OcgCLogger
    //FiAppConfig::$fiConfig->getProfile()
    $fiPdo = FiPdo::buiWithProfile("");

    $fiQuery = new FiQuery();
    $sql = "SELECT * FROM seta";
    $fiQuery->setSql($sql);

    $fdr = $fiPdo->selectFkb($fiQuery);

    return $this->respond(['message' => 'API Test is working (test1)', 'data' => print_r($fdr, true)]);
  }

  
}

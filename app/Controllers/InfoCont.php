<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class InfoCont extends ResourceController
{
  public function index()
  {
    return $this->respond(['message' => 'InfoCont is working']);
  }
}

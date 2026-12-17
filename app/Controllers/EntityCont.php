<?php

namespace App\Controllers;

use App\OcgApps\OcgBuss\CgbCodegen;
use App\OcgApps\OcgBuss\CgbUtils;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;
use Engtuncay\Phputils8\FiDtos\Fkb;
use Engtuncay\Phputils8\FiDtos\FkbList;

class EntityCont extends ResourceController
{
  // 
  public function getEntityList()
  {
    log_message('info', 'Api::getEntityList called');

    $request = Services::request();
    $file = $request->getFile('excelFile');

    if ($file && $file->isValid() && !$file->hasMoved()) {
      $originalName = $file->getClientName();

      $fdr = CgbCodegen::convertFileToFkbList($file);

      /** @var FkbList[] $mapEntityToFkbList */
      $fiwEntity = CgbUtils::genFkbAsEntityList($fdr->getFkbListInit());

      // $satirBilgi = 'Satır Sayısı: ' . $fdr->getFkbListInit()->size();

      // if ($fdr->getFkbListInit()->size() > 0) {
      // }
      session()->set('fkblist', $fdr->getFkbListInit());

      $fkbResponse = new Fkb();
      $fkbResponse->add('filename', $originalName);
      $fkbResponse->add('lnRows', $fdr->getFkbListInit()->size());
      $fkbResponse->add('entities', $fiwEntity->getArrValue());

      // ['lnRows' => $fdr->getFkbListInit()->size(), 'fileName' => $originalName ], status: 200);
      return $this->respond($fkbResponse->getParams(), status: 200);
    }

    return $this->respond(['error' => 'Dosya yok veya geçersiz'], 400);
  }
}

<?php

namespace App\Controllers;

use App\OcgApps\OcgBuss\CgbUidGen;
use App\OcgApps\OcgBuss\CgbUtils;
use App\OcgApps\OcgBuss\CogDbDefs;
use App\OcgApps\OcgFims\FimOcgForm;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;
use Engtuncay\Phputils8\FiDtos\Fdr;

class ExecCont extends ResourceController
{

  public function execCmd()
  {
    $request = Services::request();
    $command = $request->getPost(FimOcgForm::txCustomCmd()->key());
    $txDbProfile = $request->getPost(FimOcgForm::selDbProfile()->key());

    $arrCliArgs = CgbUtils::parseCliParameters($command);

    // Güvenlik kontrolü: Sadece belirli komutlara izin ver
    $allowedCommands = ['excel', 'dml', 'cuid', 'uid', 'table-list', 'sfid']; // İzin verilen komutlar
    $txCmd = $arrCliArgs['cmd'] ?? '';
    if (!in_array($txCmd, $allowedCommands)) {
      $fdr = new Fdr();
      $fdr->setTxMessage('Bu komuta izin verilmiyor.');
      //$fdr->setCode(403);

      return $this->respond($fdr->genArrResponse(), 403);
    }

    if (strcasecmp($txCmd, 'dml') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CogDbDefs::getCodeByTable($txDbProfile, $arrCliArgs);

      if ($fdr->isTrueBoResult()) {
        return response()
          ->setHeader('Content-Type', 'text/csv')
          ->setHeader('Content-Disposition', 'attachment; filename="export.csv"')
          ->setBody($fdr->getTxValue());
      } else {
        //$fdr->setTxValue('DML komutu çalıştırılırken hata oluştu. Parametreler: ' . json_encode($arrCliArgs));
      }

      //$fdr->setTxValue('DML komutu çalıştırıldı. Parametreler: ' . json_encode($arrCliArgs));
      return $this->respond($fdr->genArrResponse(), 200);
    }

    if (strcasecmp($txCmd, 'cuid') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CgbUidGen::genCuid($arrCliArgs['count'] ?? 1);

      $fdr->setArrValue($arrCliArgs);

      // Komutu çalıştır ve çıktıyı yakala
      // $output = shell_exec($command . ' 2>&1'); // Hata çıktısını da yakalamak için

      return $this->respond($fdr->genArrResponse(), 200);
    }


    if (strcasecmp($txCmd, 'uid') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CgbUidGen::genUid($arrCliArgs['count'] ?? 1);

      $fdr->setArrValue($arrCliArgs);

      // Komutu çalıştır ve çıktıyı yakala
      // $output = shell_exec($command . ' 2>&1'); // Hata çıktısını da yakalamak için

      return $this->respond($fdr->genArrResponse(), 200);
    }

    if (strcasecmp($txCmd, 'table-list') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CogDbDefs::getTableList($txDbProfile, $arrCliArgs);

      if ($fdr->isTrueBoResult()) {
        return $this->respond($fdr->genArrResponse(), 200);
      } else {
        //$fdr->setTxValue('DML komutu çalıştırılırken hata oluştu. Parametreler: ' . json_encode($arrCliArgs));
      }

      //$fdr->setTxValue('DML komutu çalıştırıldı. Parametreler: ' . json_encode($arrCliArgs));
      return $this->respond($fdr->genArrResponse(), 200);
    }

    if (strcasecmp($txCmd, 'sfid') === 0) {
      // Excel komutu için özel işlem yapabilirsiniz
      // Örneğin, belirli bir Excel dosyasını işlemek gibi
      $fdr = CgbUidGen::genSfId($arrCliArgs['count'] ?? 1);

      if ($fdr->isTrueBoResult()) {
        return $this->respond($fdr->genArrResponse(), 200);
      } else {
        //$fdr->setTxValue('DML komutu çalıştırılırken hata oluştu. Parametreler: ' . json_encode($arrCliArgs));
      }

      //$fdr->setTxValue('DML komutu çalıştırıldı. Parametreler: ' . json_encode($arrCliArgs));
      return $this->respond($fdr->genArrResponse(), 200);
    }
  } // end-execCmd

}

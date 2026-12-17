<?php

namespace App\Controllers;

use Codegen\FiMetas\App\FimOcgForm;
use Codegen\Modals\CgbCodegen;
use Codegen\Modals\CogMssql;
use Codegen\Modals\CogDbDefs;
use Codegen\Modals\CogDbSqlite;
use Codegen\Modals\CogMysql;
use Codegen\Modals\CgbUidGen;
use Codegen\Modals\CgbUtils;
use Codegen\Modals\CogPhpFicClass;
use Codegen\Modals\CogSpecsCsharp;
use Codegen\Modals\CogCsharpFecClass;
use Codegen\Modals\CogCsharpFiMeta;
use Codegen\Modals\CogCSharpFkbCol;
use Codegen\Modals\CogSpecsJava;
use Codegen\Modals\CogJavaFecClass;
use Codegen\Modals\CogJavaFicClass;
use Codegen\Modals\CogJavaFiMeta;
use Codegen\Modals\CogJavaFkbCol;
use Codegen\Modals\CogSpecsJs;
use Codegen\Modals\CogJsFiMeta;
use Codegen\Modals\CogJsFkbCol;
use Codegen\Modals\CogPhpFecClass;
use Codegen\Modals\CogSpecsPhp;
use Codegen\Modals\CogPhpFiColClass;
use Codegen\Modals\CogPhpFiMeta;
use Codegen\Modals\CogPhpFkbCol;
use Codegen\Modals\CogTsFiMeta;
use Codegen\Modals\CogTsFkbCol;
use Codegen\Modals\CogSpecsTs;
use Codegen\OcgConfigs\OcgLogger;
use CodeIgniter\RESTful\ResourceController;
use Config\Services;
use Engtuncay\Phputils8\FiDtos\Fdr;
use Engtuncay\Phputils8\FiDtos\Fkb;
use Engtuncay\Phputils8\FiCores\FiStrbui;
use Engtuncay\Phputils8\FiCsvs\FiCsv;
use Engtuncay\Phputils8\FiDbs\FiQuery;
use Engtuncay\Phputils8\FiDtos\FiResponse;
use Engtuncay\Phputils8\FiDtos\FkbList;
use Engtuncay\Phputils8\FiExcels\FiExcel;
use Engtuncay\Phputils8\FiPdos\FiPdo;

class GenCodeCont extends ResourceController
{
  public function index()
  {
    return $this->respond(['message' => 'API is working (index)']);
  }

  public function genCode()
  {
    OcgLogger::debug("genCode() called");

    $request = Services::request();
    //$uploadedFile = $request->getFile('excelFile');

    //log_message('info', print_r($request,true));
    //log_message('info', print_r($request->getPost(),true));

    //$fkbPost = new Fkb($request->getPost());
    //if ($file && $file->isValid() && !$file->hasMoved()) {

    $fdrData = new Fdr();
    //---- Code Üretimi
    $fdrCodegen = new Fdr();

    // $txCodeGenExtra = "";

    // /** @var DtoCodeGen[] $arrDtoCodeGenPack */
    // $arrDtoCodeGenPack = [];

    // $sbTxCodeGen = new FiStrbui();
    // $fkbListData = new FkbList();
    // $data = $request->getPost();

    // Form verilerini al
    $selCsharp = $request->getPost('selCsharp');
    $selTs = $request->getPost('selTs');
    $selPhp = $request->getPost('selPhp');
    $selJava = $request->getPost('selJava');
    $selSql = $request->getPost('selSql');
    $selJs = $request->getPost('selJs');
    $selMysql = $request->getPost('selMysql');
    $selSqlite = $request->getPost('selSqlite');
    $formTxEntity = $request->getPost('selEntity');

    // $uploadedFile = $this->request->getFile('excelFile'); // $_FILES['excelFile'];
    // log_message('info', 'File uploaded: ' . print_r($uploadedFile, true));

    // Dosya geçici olarak kaydediliyor
    // $_SESSION["uploaded_file"] = $_FILES["excelFile"]["name"];

    // if ($uploadedFile['error'] !== UPLOAD_ERR_OK) {
    //   //die('Dosya yüklenirken hata oluştu.');
    //   $fdrData->setTxValue("Dosya yüklenirken Hata oluştu.");
    //   //goto endExcelOkuma;
    // }

    // Dosya uzantısını al
    // $fileExtension = pathinfo($uploadedFile->getClientPath(), PATHINFO_EXTENSION);

    // //log_message('info', 'file extension:' . $fileExtension);

    // $allowedExtensions = ['xlsx', 'xls', 'csv'];

    // if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
    //   $mess = 'Geçersiz dosya formatı. Sadece csv dosyaları yükleyebilirsiniz.';
    //   $fdrData->setTxValue($mess);
    //   goto endExcelOkuma;
    // }

    // $fdrData = CgbCodegen::convertFileToFkbList($uploadedFile);
    // $fkbListData = $fdrData->getFkbListInit();
    // MEDFIX fkblist meta'dan almalı
    $fkbListData = session()->get('fkblist');

    /** @var Fkb $fkbEntityToFkbList */
    $fkbEntityToFkbList = CgbUtils::genFkbMapAsTxEntityToFkl($fkbListData);

    $fkbListEntity = null;

    if ($fkbEntityToFkbList->has($formTxEntity)) {
      $fkbListEntity = $fkbEntityToFkbList->getValue($formTxEntity);
      //$fdrCodegen = CgmMssqlserver::actGenSqlCreateTableByEntity($fkbListEntity);
    }

    if ($formTxEntity && !$fkbListEntity) {
      $fdrData->setTxValue("Seçilen entity bulunamadı: " . $formTxEntity);
      // MEDFIX goto yerine direk return edilmeli
      goto endExcelOkuma;
    }

    // echo var_export($fdr->getFkbList(), true);
    // echo PHP_EOL;

    //stdClass nesnesine dönüştür
    //$formObject = (object)$formData;

    $cogSpecs = null;
    $cogGenCode = null;

    // FiCol
    if ($selCsharp > 0) $cogSpecs = new CogSpecsCsharp();
    if ($selPhp > 0) $cogSpecs = new CogSpecsPhp();
    if ($selJava > 0) $cogSpecs = new CogSpecsJava();
    if ($selTs > 0) $cogSpecs = new CogSpecsTs();
    if ($selJs > 0) $cogSpecs = new CogSpecsJs();

    #---- Csharp
    if ($selCsharp == 1) $cogGenCode = new CogCsharpFecClass();
    if ($selCsharp == 2 || $selCsharp == 4) $cogGenCode = new CogCsharpFiMeta();
    if ($selCsharp == 3) $cogGenCode = new CogCSharpFkbCol();

    #---- Php
    if ($selPhp == 1) $cogGenCode = new CogPhpFecClass();
    if ($selPhp == 2 || $selPhp == 4) $cogGenCode = new CogPhpFiMeta();
    if ($selPhp == 3) $cogGenCode = new CogPhpFkbCol();
    if ($selPhp == 4) $cogGenCode = new CogPhpFicClass();

    //---- Java
    if ($selJava == 1) $cogGenCode = new CogJavaFecClass();
    if ($selJava == 2) $cogGenCode = new CogJavaFiMeta();
    if ($selJava == 3) $cogGenCode = new CogJavaFkbCol();
    if ($selJava == 4) $cogGenCode = new CogJavaFicClass();

    //---- Typescript
    if ($selTs == 3) $cogGenCode = new CogTsFkbCol();
    if ($selTs == 2 || $selTs == 4) $cogGenCode = new CogTsFiMeta();

    if ($selJs == 3) $cogGenCode = new CogJsFkbCol();
    if ($selJs == 2 || $selJs == 4) $cogGenCode = new CogJsFiMeta();

    // ColClass üretimi (C#, Java, Php, Js)
    $selClassType = max($selPhp, $selJava, $selCsharp, $selTs, $selJs);

    if ($selClassType > 0 && $cogSpecs && $cogGenCode) {
      $fdrCodegen = CgbCodegen::genCodeColClass($fkbListEntity, $cogSpecs, $cogGenCode, $selClassType);
    }

    if ($selSql == 1) {
      $fdrCodegen = CogMssql::actGenCreateTableByEntity($fkbListEntity);
    }

    if ($selSql == 2) {
      $fdrCodegen = CogMssql::actGenAlterTableByEntity($fkbListEntity);
    }

    if ($selMysql == 1) {
      $fdrCodegen = CogMysql::actGenCreateTableByEntity($fkbListEntity);
    }

    if ($selMysql == 2) {
      $fdrCodegen = CogMysql::actGenAlterTableByEntity($fkbListEntity);
    }

    if ($selSqlite == 1) {
      $fdrCodegen = CogDbSqlite::actGenCreateTableByEntity($fkbListEntity);
    }

    endExcelOkuma:

    //$fkbReturn = CgmApiUtil::genFkbReturn($fdrCodegen);
    // (codegen)[../Views/codegen.php] 

    return $this->respond($fdrCodegen->genArrResponse(), 200);

    // return $this->response->setJSON([
    //     'status' => 'error',
    //     'message' => 'File upload failed'
    // ]);
  }


}

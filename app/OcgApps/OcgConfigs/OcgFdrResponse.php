<?php

namespace App\OcgApps\OcgConfigs;

use Engtuncay\Phputils8\FiDtos\Fdr;
use Engtuncay\Phputils8\FiDtos\Fkb;

class OcgFdrResponse
{

  /**
   * Farklı uygulamalar için response formatını bozmamak için statik alan ile tanımlandı.
   *
   * @param Fdr $fdr
   * @return array
   */
  public static function genFdrResponse1(Fdr $fdr): array
  {
    $fkbReturn = new Fkb();

    if ($fdr->getBoResult() !== null) {
      $fkbReturn->add('fdBoResult', $fdr->getBoResult());
    }

    if ($fdr->getTxValue() !== null) {
      $fkbReturn->add('fdTxValue', $fdr->getTxValue());
    }

    if ($fdr->getRefValue() !== null) {
      $fkbReturn->add('fdRefValue', $fdr->getRefValue());
    }

    if ($fdr->getArrValue() !== null) {
      $fkbReturn->add('fdArrValue', $fdr->getArrValue());
    }

    if ($fdr->getFkbValue() !== null) {
      $fkbReturn->add('fdFkbValue', $fdr->getFkbValue()?->getVal());
    }

    if ($fdr->getFkbList() !== null) {
      $fkbReturn->add('fdFkbListVal', $fdr->getFkbList());
    }

//    if ($fdr->getLnResponseCode() !== null) {
//      $fkbReturn->add('fdLnResponseCode', $fdr->getLnResponseCode());
//    }
//    if ($fdr->getTxId() !== null) {
//      $fkbReturn->add('fdTxId', $fdr->getTxId());
//    }
//    if ($fdr->getTxName() !== null) {
//      $fkbReturn->add('fdTxName', $fdr->getTxName());
//    }

//    if (!empty($fdr->getLogList())) {
//      $fkbReturn->add('fdLogList', $fdr->getLogList());
//    }

    if ($fdr->getRowsAffectedV1() !== null) {
      $fkbReturn->add('fdLnRowsAffected', $fdr->getRowsAffectedV1());
    }

    // if($fdr->getLnTotalCount() !== null) $fkbReturn->add('fdLnTotalCount', $fdr->getLnTotalCount());
    if ($fdr->getException() !== null) {
      $fkbReturn->add('fdException', $fdr->getException());
    }

//    if (!empty($fdr->getListException())) {
//      $fkbReturn->add('fdListException', $fdr->getListException());
//    }

    return $fkbReturn->getArr();
  }
}

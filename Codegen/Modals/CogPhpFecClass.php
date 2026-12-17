<?php

namespace Codegen\Modals;

use Engtuncay\Phputils8\FiCores\FiBool;
use Engtuncay\Phputils8\FiCores\FiStrbui;
use Engtuncay\Phputils8\FiCores\FiString;
use Engtuncay\Phputils8\FiCols\FicFiCol;
use Engtuncay\Phputils8\FiCols\FicValue;
use Engtuncay\Phputils8\FiCores\FiTemplate;
use Engtuncay\Phputils8\FiDtos\Fkb;
use Engtuncay\Phputils8\FiDtos\FkbList;
use Engtuncay\Phputils8\FiMetas\FimFiCodeTemp;
use Engtuncay\Phputils8\FiMetas\FimFiCol;

class CogPhpFecClass implements ICogGenClassCode
{
  public function genClassCode(FkbList $fkbList): string
  {
    $iCogSpecs = new CogSpecsPhp();

    //if (FiCollection.isEmpty(fiCols)) return;
    $sbClassContent = new FiStrbui(); 
    $sbFiColMethodsAll = new FiStrbui(); 

    //int
    //$index = 0;

    $sbGetTableColsContent = new FiStrbui();
    //$sbFclListBodyExtra = new FiStrbui();
    //$sbFclListBodyTrans = new FiStrbui();
    //$sbFiColAddDescDetail = new FiStrbui();

    
    //$templateFiColMethodExtra = $iFiColClass->getTemplateFiColMethodExtra();

    /**
     * Entity alanları döngüsü
     * 
     * @var Fkb $fkbItem
     */
    foreach ($fkbList as $fkbItem) {

      //String
      $fcTxFieldName = $fkbItem->getFimValue(FimFiCol::fcTxFieldName());

      if (FiString::isEmpty($fcTxFieldName)) continue;

      $this->processFiColsMethods($sbFiColMethodsAll, $fkbItem);

      $this->processGetTableColsContent($sbGetTableColsContent, $fkbItem);

      //$index++;
    }

    // String
    $txGetTableColsMethodFull = FiTemplate::replaceParamsByFim($this->getTempMethodGetTableCols(), FimFiCodeTemp::methodContent(), $sbGetTableColsContent->toString());

    $sbClassContent->append("\n")->append($txGetTableColsMethodFull)->append("\n");

    $sbClassContent->append("\n");
    $sbClassContent->append($sbFiColMethodsAll->toString());

    //
    $classPref = "Fec";

    // MEDFIX entity name çekilecek

    // String
    $txEntityName = $fkbList->get(0)?->getFicVal(FicFiCol::fcTxEntityName());

    $txTablePrefix = $fkbList->get(0)?->getFicVal(FicFiCol::fcTxPrefix());
    //fikeysExcelFiCols.get(0).getTosOrEmpty(FiColsMetaTable.fcTxEntityName());
    //
    $fkbParamsMain = new Fkb();

    $fkbParamsMain->addFim(FimFiCodeTemp::classPref(), $classPref);
    $fkbParamsMain->addFim(FimFiCodeTemp::entityName(), $iCogSpecs->checkClassNameStd($txEntityName));
    $fkbParamsMain->addFim(FimFiCodeTemp::tableName(), $txEntityName);
    $fkbParamsMain->addFim(FimFiCodeTemp::tablePrefix(), $txTablePrefix);
    $fkbParamsMain->addFim(FimFiCodeTemp::classContent(), $sbClassContent->toString());
    //$fkbParamsMain->addFim(FimFiCodeTemp::classBlockExtra(), $sbClassBodyExtra->toString());
    //$fkbParamsMain->add("addFieldDescDetail", $sbFiColAddDescDetail->toString());

    //$sbExtra = $this->genClassBlockExtra($iCogSpecs, $fkbList);

    //$fkbParamsMain->addFim(FimFiCodeTemp::classBlockExtra(),  $sbExtra->toString());

    // String
    $templateMain = $this->getTemplateClass();
    $txClassFull = FiTemplate::replaceParams($templateMain, $fkbParamsMain);

    return $txClassFull;
  }

  public function getTemplateClass(): string
  {
    $plahClassContent = FimFiCodeTemp::classContent()->getTxKeyAsPlah();
    //String
    $templateMain = <<<EOD
      
use Engtuncay\Phputils8\FiDtos\FiMeta;
use Engtuncay\Phputils8\FiDtos\FicList;
use Engtuncay\Phputils8\FiDtos\FkbList;
use Engtuncay\Phputils8\FiCols\AbsFecTable;
use Engtuncay\Phputils8\FiDtos\FiCol;


class {{classPref}}{{entityName}} extends AbsFecTable {

$plahClassContent

}
EOD;

    return $templateMain;
  }

  public function getTemplateColMethod(): string
  {
    $plahColMethodContent1 = FimFiCodeTemp::methodContent()->getTxKeyAsPlah();

    return <<<EOD
public function {{fieldMethodName}}() : FiCol
{ 
  \$fiCol = new FiCol("{{fieldName}}");
$plahColMethodContent1
  return \$fiCol;
}
EOD;
  }

  public function getFiColMethodContent(Fkb $fkbItem): FiStrbui
  {
    //StringBuilder
    $sbFiColMethodBody = new FiStrbui(); // new StringBuilder();

    //String
    //$fieldType = FiCodeGen::convertExcelTypeToOzColType($fiCol->getTosOrEmpty(FicMeta::fcTxFieldType()));
    //$txKey = $fkb->getValueByFiCol(FicFiMeta::txKey());
    //if ($txKey != null) {
    //  $sbFmtMethodBodyFieldDefs->append(sprintf(" \$fiMeta->txKey = '%s';\n", $txKey));
    //}

    $fcTxHeader = $fkbItem->getFicVal(FicFiCol::fcTxHeader());
    if ($fcTxHeader != null)
      $sbFiColMethodBody->append(sprintf("  \$fiCol->fcTxHeader = '%s';\n", $fcTxHeader));

    $fcTxFieldType = $fkbItem->getFicVal(FicFiCol::fcTxFieldType());
    if ($fcTxFieldType != null)
      $sbFiColMethodBody->append(sprintf("  \$fiCol->fcTxFieldType = '%s';\n", $fcTxFieldType));

    // $fcTxDbField = $fkbItem->getValueByFiCol(FicFiCol::fcTxDbField());
    // if ($fcTxDbField != null)
    //   $sbFiColMethodBody->append(sprintf("  fiCol.fcTxDbField = \"%s\";\n", $fcTxDbField));

    // {
    //   $fcTxRefField = $fkbItem->getValueByFiCol(FicFiCol::fcTxRefField());
    //   if ($fcTxRefField != null)
    //     $sbFiColMethodBody->append(sprintf("  \$fiCol->fcTxRefField = \"%s\";\n", $fcTxRefField));
    // }


    //$fcTxIdType = $fiCol->fcTxIdType;
    //CgmCodeGen::convertExcelIdentityTypeToFiColAttribute($fiCol->fcTxIdType);

    // if (!FiString.isEmpty(ofiTxIdType)) {
    // sbFiColMethodBody.append("\tfiCol.boKeyIdField = true;\n");
    // sbFiColMethodBody.append(String.format("\tfiCol.ofiTxIdType = FiIdGenerationType.%s.toString();\n", ofiTxIdType));
    // }

    // $fcBoTransient = $fkbItem->getValueAsBoolByFiCol(FicFiCol::fcBoTransient());
    // if ($fcBoTransient) {
    //   $sbFiColMethodBody->append("  fiCol.fcBoTransient = true;\n");
    // }

    // $fcLnLength = FicValue::toInt($fkbItem->getValueByFiCol(FicFiCol::fcLnLength()));
    // if ($fcLnLength != null) {
    //   $sbFiColMethodBody->append(sprintf("  fiCol.fcLnLength = %s;\n", $fcLnLength));
    // }

    // $fcLnPrecision = FicValue::toInt($fkbItem->getValueByFiCol(FicFiCol::fcLnPrecision()));
    // if ($fcLnPrecision != null) {
    //   $sbFiColMethodBody->append(sprintf("  fiCol.fcLnPrecision = %s;\n", $fcLnPrecision));
    // }

    // $fcLnScale = FicValue::toInt($fkbItem->getValueByFiCol(FicFiCol::fcLnScale()));
    // if ($fcLnScale != null) {
    //   $sbFiColMethodBody->append(sprintf("  fiCol.fcLnScale = %s;\n", $fcLnScale));
    // }

    // if (FiBool::isFalse($fkbItem->getValueAsBoolByFiCol(FicFiCol::fcBoNullable()))) {
    //   $sbFiColMethodBody->append("  fiCol.fcBoNullable = false;\n");
    // }


    //    if (FiBool::isTrue($fiCol->fcBoNullable)) {
    //      $sbFiColMethodBody->append("fiCol.fcBoNullable = true;\n");
    //    }

    //        if (FiBool.isTrue(fiCol.getFcBoUnique())) {
    //          sbFiColMethodBody.append("\tfiCol.fcBoUnique = true;\n");
    //        }
    //
    //        if (FiBool.isTrue(fiCol.getFcBoUniqGro1())) {
    //          sbFiColMethodBody.append("\tfiCol.fcBoUniqGro1 = true;\n");
    //        }
    //
    //        if (FiBool.isTrue(fiCol.getFcBoUtfSupport())) {
    //          sbFiColMethodBody.append("\tfiCol.fcBoUtfSupport = true;\n");
    //        }
    //
    //        if (!FiString.isEmpty(fiCol.getFcTxDefValue())) {
    //          sbFiColMethodBody.append(String.format("\tfiCol.fcTxDefValue = \"%s\";\n", fiCol.getFcTxDefValue()));
    //        }
    //
    //        if (FiBool.isTrue(fiCol.getBoFilterLike())) {
    //          sbFiColMethodBody.append("\tfiCol.fcBoFilterLike = true;\n");
    //        }
    //
    //        // fcTxCollation	fcTxTypeName

    return $sbFiColMethodBody;
  }


  public function genColMethodBodyDetailExtra(Fkb $fkbItem): FiStrbui
  {
    //StringBuilder
    $sbFiColMethodBody = new FiStrbui(); // new StringBuilder();

    $fcTxDesc = $fkbItem->getValueByFiCol(FicFiCol::fcTxDesc());
    //if ($fcTxDesc != null)
    $sbFiColMethodBody->append(sprintf("  \$fiCol->fcTxDesc = \"%s\";\n", $fcTxDesc));

    return $sbFiColMethodBody;
  }

  /**
   * @return string
   */
  public function getTemplateFiColsTransListMethod(): string
  {
    return <<<EOD
public function genTableColsTrans() : FicList {
  \$ficList = new FicList();

  {{ficListBodyTrans}}

  return \$ficList;
}
EOD;
  }


  /**
   * @return string
   */
  public function getTempMethodGetTableCols(): string
  {
    $plahMethodContent = FimFiCodeTemp::methodContent()->getTxKeyAsPlah();

    return <<<EOD
public function getTableCols() : FicList {
  \$ficList = new FicList();
  
$plahMethodContent

  return \$ficList;
}
EOD;
  }


  /**
   * @param FiStrbui $sbFclListBody
   * @param Fkb $fkbItem
   * @param ICogSpecs $iCogSpecs
   * @return void
   */
  public function doNonTransientFieldOps(FiStrbui $sbFclListBody, Fkb $fkbItem, ICogSpecs $iCogSpecs): void
  {
    //$sbFclListBody->append("\$ficList->add(self::$methodName());\n");
    $fieldName = $fkbItem->getValueByFiCol(FicFiCol::fcTxFieldName());
    $methodName = $iCogSpecs->checkMethodNameStd($fieldName);
    $sbFclListBody->append("\$ficList->add(\$this->$methodName());\n");
  }

  /**
   * GetTableCols Method İçeriği (Transient alanlar dahil) , daha sonra method template ile replace edilecek
   * 
   * @param FiStrbui $sbGetTableColsContent
   * @param Fkb $fkbItem
   * @return void
   */
  public function processGetTableColsContent(FiStrbui $sbGetTableColsContent, Fkb $fkbItem): void
  {
    $fcBoTransient = FicValue::toBool($fkbItem->getValueByFiCol(FicFiCol::fcBoTransient()));

    if ($fcBoTransient === true) return;

    $iCogSpecs = $this->getCogSpecs();
    $fieldName = $fkbItem->getValueByFiCol(FicFiCol::fcTxFieldName());
    $methodName = $iCogSpecs->checkMethodNameStd($fieldName);
    //$sbGetTableColsContent->append("ficList.add($methodName());\n");
    //$sbGetTableColsContent->append("\$ficList->add(self::$methodName());\n");
    $sbGetTableColsContent->append("\$ficList->add(\$this->$methodName());\n");
  }


  public function genFiColAddDescMethodBody(Fkb $fkbItem, ICogSpecs $iCogSpecs): FiStrbui
  {
    //StringBuilder
    $sbText = new FiStrbui(); // new StringBuilder();

    $fcTxFielDesc = $fkbItem->getValueByFiCol(FicFiCol::fcTxDesc());

    if (!FiString::isEmpty($fcTxFielDesc)) {
      $methodNameStd = $iCogSpecs->checkMethodNameStd($fkbItem->getValueByFiCol(FicFiCol::fcTxFieldName()));

      $sbText->append(
        <<<EOD

    if(FiString.Equals(fiCol.fcTxFieldName,$methodNameStd().fcTxFieldName)){
      fiCol.fcTxFieldDesc = "$fcTxFielDesc";
    }
      
EOD
      );
    }

    return $sbText;
  }

  public function getCogSpecs()
  {
    return new CogSpecsPhp();
  }

  public function processFiColsMethods(FiStrbui $sbFiColMethodsAll, Fkb  $fkbItem): void
  {

    $tempFiColMethod = $this->getTemplateColMethod();
    
    /**
     * Alanların FiCol Metod İçeriği (özellikleri tanımlanır)
     */
    $sbFiColMethodBody = $this->getFiColMethodContent($fkbItem);

    /** @var Fkb */
    $fkbFiColMethodParams = new Fkb();
    $iCogSpecs = $this->getCogSpecs();

    $fcTxHeader = FiString::orEmpty($fkbItem->getFicVal(FicFiCol::fcTxHeader()));
    //String
    $fcTxFieldName = $fkbItem->getFimValue(FimFiCol::fcTxFieldName());

    //fkbFiColMethodBody.add("fieldMethodName", FiString.capitalizeFirstLetter(fieldName));
    $fkbFiColMethodParams->addFim(FimFiCodeTemp::fieldMethodName(), $iCogSpecs->checkMethodNameStd($fcTxFieldName));
    $fkbFiColMethodParams->addFim(FimFiCodeTemp::fieldName(), $fcTxFieldName);
    $fkbFiColMethodParams->addFim(FimFiCodeTemp::fieldHeader(), $fcTxHeader);
    $fkbFiColMethodParams->addFim(FimFiCodeTemp::methodContent(), $sbFiColMethodBody->toString());

    /**
     * @var string $txFiColMethodFull
     */
    $txFiColMethodFull = FiTemplate::replaceParams($tempFiColMethod, $fkbFiColMethodParams);

    $sbFiColMethodsAll->append($txFiColMethodFull)->append("\n\n");
  }
}

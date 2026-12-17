<?php
namespace App\OcgApps\OcgRepos;

use Codegen\OcgConfigs\OcgConfig;
use Codegen\OcgConfigs\OcgLogger;
use Engtuncay\Phputils8\FiApps\FiAppConfig;
use Engtuncay\Phputils8\FiDbs\FiAbsRepoGeneric;
use Engtuncay\Phputils8\FiDbs\FiQuery;
use Engtuncay\Phputils8\FiDtos\Fdr;
use Engtuncay\Phputils8\FiDtos\Fkb;

class RepoTest extends FiAbsRepoGeneric
{
  // 
  public function __construct(?string $connProfile = null)
  {
    parent::__construct($connProfile);
  }

  public function selTest(): Fdr
  {
    OcgLogger::info("selTest() called");

    //FiAppConfig::$fiConfig = new OcgConfig();

    //sq...
    $sql = "
select * from tbltest
";

    $fkbParams = new Fkb();
    $fiQuery = new FiQuery($sql, $fkbParams);
    $fdr = $this->getDbHelper()->fiSelFkbList($fiQuery);
    return $fdr;
  }
}

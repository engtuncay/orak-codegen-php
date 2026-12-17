<?php

namespace App\OcgApps\OcgConfigs;

use App\OcgApps\OcgConfigs\OcgLogger;
use Engtuncay\Phputils8\FiLogs\IFiLogManager;

/**
 * Util Library tarafında loglama işleri için
 * 
 * @package Codegen\OcgConfigs
 */
class OcgLibLogger implements IFiLogManager
{
  public function debug(string $message): void
  {
    OcgLogger::debug($message);
  }

  public function error(string $message): void
  {
    OcgLogger::error($message);
  }
}

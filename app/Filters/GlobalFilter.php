<?php
namespace App\Filters;

use App\OcgApps\OcgConfigs\OcgConfig;
use App\OcgApps\OcgConfigs\OcgLibLogger;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Engtuncay\Phputils8\FiApps\FiAppConfig;

class GlobalFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Her istekte çalışacak kod buraya yazılır
        // Örnek: loglama
        // UBOM AppConfig ayarlama
        log_message('info', 'GlobalFilter (before) was executed.');
        $ospConfig = new OcgConfig();
        FiAppConfig::$fiConfig = $ospConfig;
        FiAppConfig::$fiLog = new OcgLibLogger();
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // İstekten sonra çalışacak kod (opsiyonel)
    }
}

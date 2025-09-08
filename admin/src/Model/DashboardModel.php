<?php
namespace Nico\Component\Psr4inspector\Administrator\Model;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Model\BaseDatabaseModel;
use Joomla\CMS\Filesystem\Path;

class DashboardModel extends BaseDatabaseModel
{
    public function getAutoloadMap(): array
    {
        $cacheFile = JPATH_ADMINISTRATOR . '/cache/autoload_psr4.php';
        $map = [];
        if (is_file($cacheFile)) {
            $data = include $cacheFile;
            if (is_array($data)) {
                $map = $data;
            }
        }
        return $map;
    }

    public function summarizeMap(array $map): array
    {
        $totalPrefixes = count($map);
        $totalPaths = 0;
        $missing = 0;
        $items = [];

        foreach ($map as $prefix => $paths) {
            if (!is_array($paths)) {
                $paths = [$paths];
            }
            foreach ($paths as $p) {
                $totalPaths++;
                $exists = is_dir($p) || is_file($p);
                if (!$exists) { $missing++; }
                $items[] = [
                    'prefix' => $prefix,
                    'path'   => $p,
                    'exists' => $exists,
                ];
            }
        }

        return [
            'prefixes' => $totalPrefixes,
            'paths'    => $totalPaths,
            'missing'  => $missing,
            'items'    => $items,
        ];
    }

    public function getSelfCheck(): array
    {
        $expectedPrefix = 'Nico\\Component\\Psr4inspector\\Administrator\\';
        $expectedAdminSrc = JPATH_ADMINISTRATOR . '/components/com_psr4inspector/src';

        $map = $this->getAutoloadMap();
        $okPrefix = array_key_exists($expectedPrefix, $map);
        $okPath   = false;

        if ($okPrefix) {
            $paths = $map[$expectedPrefix];
            if (!is_array($paths)) { $paths = [$paths]; }
            foreach ($paths as $p) {
                if (rtrim($p, DIRECTORY_SEPARATOR) === rtrim($expectedAdminSrc, DIRECTORY_SEPARATOR)) {
                    $okPath = true;
                    break;
                }
            }
        }

        $provider = JPATH_ADMINISTRATOR . '/components/com_psr4inspector/services/provider.php';
        $hasProvider = is_file($provider);

        return [
            'expectedPrefix' => $expectedPrefix,
            'expectedAdminSrc' => $expectedAdminSrc,
            'okPrefix' => $okPrefix,
            'okPath' => $okPath,
            'hasProvider' => $hasProvider,
        ];
    }
}

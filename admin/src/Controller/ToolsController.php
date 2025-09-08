<?php
namespace Nico\Component\Psr4inspector\Administrator\Controller;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\Controller\BaseController;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Filesystem\File;
use Joomla\CMS\Session\Session;
use Joomla\CMS\Component\ComponentHelper;

$params = ComponentHelper::getParams('com_psr4inspector');
$allowManage = (int) $params->get('allow_manage_regen', 0);

$user = \Joomla\CMS\Factory::getApplication()->getIdentity();
$canRegen = $user->authorise('core.admin')
    || ($allowManage && $user->authorise('core.manage', 'com_psr4inspector'))
    || $user->authorise('com_psr4inspector.regen', 'com_psr4inspector');

if (!$canRegen) {
    throw new \Exception(\Joomla\CMS\Language\Text::_('COM_PSR4INSPECTOR_ERROR_NOT_AUTH'), 403);
}


class ToolsController extends BaseController
{
    public function regen()
    {

        $user = \Joomla\CMS\Factory::getApplication()->getIdentity();
        if (!$user->authorise('com_psr4inspector.regen', 'com_psr4inspector') && !$user->authorise('core.admin')) {
            throw new \Exception(\Joomla\CMS\Language\Text::_('COM_PSR4INSPECTOR_ERROR_NOT_AUTH'), 403);
        }

        // CSRF
        if (!Session::checkToken()) {
            throw new \Exception(Text::_('JINVALID_TOKEN'), 403);
        }

        // Solo Super Users
        $user = Factory::getApplication()->getIdentity();
        if (!$user->authorise('core.admin')) {
            throw new \Exception(Text::_('COM_PSR4INSPECTOR_ERROR_NOT_AUTH'), 403);
        }

        $cacheFile = JPATH_ADMINISTRATOR . '/cache/autoload_psr4.php';
        $ok = false;

        if (is_file($cacheFile) && is_writable($cacheFile)) {
            $ok = File::delete($cacheFile);
        } elseif (!file_exists($cacheFile)) {
            $ok = true; // nada que borrar
        }

        if ($ok) {
            $this->setMessage(Text::_('COM_PSR4INSPECTOR_REGEN_OK'));
        } else {
            $this->setMessage(Text::_('COM_PSR4INSPECTOR_REGEN_FAIL'), 'error');
        }

        $this->setRedirect('index.php?option=com_psr4inspector&view=dashboard');
        return true;
    }
}

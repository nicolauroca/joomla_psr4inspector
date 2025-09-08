<?php
namespace Nico\Component\Psr4inspector\Administrator\View\Dashboard;

defined('_JEXEC') or die;

use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Toolbar\ToolbarHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Factory;
use Joomla\CMS\Component\ComponentHelper;

class HtmlView extends BaseHtmlView
{
    protected array $summary = [];
    protected array $items = [];
    protected array $selfcheck = [];

    public function display($tpl = null)
    {
        // ↓ Obtener params del componente en ADMIN correctamente
        $params = ComponentHelper::getParams('com_psr4inspector');

        $filterPrefix    = (string) $params->get('filter_prefix', '');
        $showMissingOnly = (int) $params->get('show_missing_only', 0);

        /** @var \Nico\Component\Psr4inspector\Administrator\Model\DashboardModel $model */
        $model = $this->getModel();
        $map   = $model->getAutoloadMap();
        $s     = $model->summarizeMap($map);

        // Filtrar items in-memory
        $items = array_filter($s['items'], function ($row) use ($filterPrefix, $showMissingOnly) {
            if ($filterPrefix !== '' && strpos($row['prefix'], $filterPrefix) !== 0) {
                return false;
            }
            if ($showMissingOnly && $row['exists']) {
                return false;
            }
            return true;
        });

        $this->summary   = [
            'prefixes' => $s['prefixes'],
            'paths'    => $s['paths'],
            'missing'  => $s['missing'],
        ];
        $this->items     = $items;
        $this->selfcheck = $model->getSelfCheck();

        // Toolbar y render del layout
        $this->addToolbar();
        return parent::display($tpl);
    }

    protected function addToolbar(): void
    {
        ToolbarHelper::title(Text::_('COM_PSR4INSPECTOR_TITLE'), 'cog');

        $user = Factory::getApplication()->getIdentity();
        $canRegen = $user->authorise('com_psr4inspector.regen', 'com_psr4inspector')
                   || $user->authorise('core.admin'); // fallback admin total

        if ($canRegen) {
            ToolbarHelper::custom(
                'tools.regen',
                'refresh',
                'refresh',
                Text::_('COM_PSR4INSPECTOR_TOOLBAR_REGEN'),
                false
            );
        }
    }
}

<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\HTML\HTMLHelper;
?>
<form action="<?php echo Route::_('index.php?option=com_psr4inspector&view=dashboard'); ?>" method="post" name="adminForm" id="adminForm">

  <div class="container">
    <h2><?php echo Text::_('COM_PSR4INSPECTOR_HEADING'); ?></h2>

    <div class="card mt-3">
      <div class="card-header">
        <strong><?php echo Text::_('COM_PSR4INSPECTOR_SUMMARY_TITLE'); ?></strong>
      </div>
      <div class="card-body">
        <ul>
          <li><?php echo Text::_('COM_PSR4INSPECTOR_SUMMARY_PREFIXES'); ?>: <?php echo (int)$this->summary['prefixes']; ?></li>
          <li><?php echo Text::_('COM_PSR4INSPECTOR_SUMMARY_PATHS'); ?>: <?php echo (int)$this->summary['paths']; ?></li>
          <li><?php echo Text::_('COM_PSR4INSPECTOR_SUMMARY_MISSING'); ?>: <?php echo (int)$this->summary['missing']; ?></li>
        </ul>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header">
        <strong><?php echo Text::_('COM_PSR4INSPECTOR_SELFCHECK_TITLE'); ?></strong>
      </div>
      <div class="card-body">
        <p><strong><?php echo Text::_('COM_PSR4INSPECTOR_EXPECTED_PREFIX'); ?></strong> <code><?php echo $this->selfcheck['expectedPrefix']; ?></code></p>
        <p><strong><?php echo Text::_('COM_PSR4INSPECTOR_EXPECTED_PATH'); ?></strong> <code><?php echo $this->selfcheck['expectedAdminSrc']; ?></code></p>
        <ul>
          <li><?php echo Text::_('COM_PSR4INSPECTOR_CHECK_PREFIX'); ?>:
            <?php echo $this->selfcheck['okPrefix'] ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">Missing</span>'; ?>
          </li>
          <li><?php echo Text::_('COM_PSR4INSPECTOR_CHECK_PATH'); ?>:
            <?php echo $this->selfcheck['okPath'] ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">Mismatch</span>'; ?>
          </li>
          <li><?php echo Text::_('COM_PSR4INSPECTOR_CHECK_PROVIDER'); ?>:
            <?php echo $this->selfcheck['hasProvider'] ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">Missing</span>'; ?>
          </li>
        </ul>
        <p class="small text-muted"><?php echo Text::_('COM_PSR4INSPECTOR_REGEN_HINT'); ?></p>
      </div>
    </div>

    <div class="card mt-3">
      <div class="card-header">
        <strong><?php echo Text::_('COM_PSR4INSPECTOR_LIST_TITLE'); ?></strong>
      </div>
      <div class="card-body">
        <table class="table table-striped table-sm">
          <thead>
            <tr>
              <th><?php echo Text::_('COM_PSR4INSPECTOR_LIST_PREFIX'); ?></th>
              <th><?php echo Text::_('COM_PSR4INSPECTOR_LIST_PATH'); ?></th>
              <th><?php echo Text::_('COM_PSR4INSPECTOR_LIST_STATUS'); ?></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($this->items as $row): ?>
            <tr>
              <td><code><?php echo htmlspecialchars($row['prefix'], ENT_QUOTES, 'UTF-8'); ?></code></td>
              <td><code><?php echo htmlspecialchars($row['path'], ENT_QUOTES, 'UTF-8'); ?></code></td>
              <td>
                <?php echo $row['exists']
                  ? '<span class="badge bg-success">OK</span>'
                  : '<span class="badge bg-danger">Missing</span>'; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <input type="hidden" name="task" value="">
  <?php echo HTMLHelper::_('form.token'); ?>
</form>

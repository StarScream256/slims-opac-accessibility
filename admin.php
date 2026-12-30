<?php
/**
 * OPAC Accessibility Toolbar — Admin Settings Page
 * Registered under: Admin -> System -> Accessibility
 */

if (!defined('INDEX_AUTH')) {
    die('Direct access not allowed.');
}

require SB . 'admin/default/session.inc.php';
require SB . 'admin/default/session_check.inc.php';
require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/config.php';

$can_read  = utility::havePrivilege('system', 'r');
$can_write = utility::havePrivilege('system', 'w');

if (!$can_read) {
    die('<div class="errorBox">' . a11yt('You don\'t have enough privileges to view this section') . '</div>');
}

$selfUrl = $_SERVER['PHP_SELF'] . '?' . http_build_query([
    'mod' => $_GET['mod'] ?? 'system',
    'id'  => $_GET['id'] ?? '',
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['a11y_save']) && $can_write) {
    header('Content-Type: application/json; charset=UTF-8');
    $pos = in_array($_POST['position'] ?? 'bottom-left', ['bottom-left', 'bottom-right'], true)
        ? $_POST['position']
        : 'bottom-left';

    $newConfig = [
        'enabled'  => !empty($_POST['enabled']),
        'position' => $pos,
    ];

    $ok = a11y_save_config($dbs, $newConfig);
    echo json_encode([
        'ok'      => $ok,
        'message' => $ok ? a11yt('Accessibility settings saved.') : a11yt('Failed to save settings.'),
    ]);
    exit;
}

$cfg = a11y_get_config($dbs);
?>
<div class="menuBox">
  <div class="menuBoxInner systemIcon">
    <div class="per_title">
      <h2><?= a11yt('OPAC Accessibility Toolbar') ?></h2>
    </div>
    <div class="infoBox">
      <?= a11yt('Configure the floating accessibility toolbar displayed on public OPAC pages. Works across all SLiMS themes.') ?>
    </div>
  </div>
</div>

<div class="container-fluid py-3">
  <form id="a11ySettingsForm" action="<?= htmlspecialchars($selfUrl) ?>" method="post">
    <input type="hidden" name="a11y_save" value="1">
    <div class="card" style="max-width: 680px;">
      <div class="card-header font-weight-bold"><?= a11yt('Toolbar Settings') ?></div>
      <div class="card-body">
        <div class="form-group">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="a11yEnabled" name="enabled" value="1" <?= !empty($cfg['enabled']) ? 'checked' : '' ?>>
            <label class="custom-control-label" for="a11yEnabled"><?= a11yt('Show accessibility button on OPAC') ?></label>
          </div>
        </div>

        <div class="form-group mb-0">
          <label for="a11yPosition" class="font-weight-bold"><?= a11yt('Button Position') ?></label>
          <select id="a11yPosition" name="position" class="form-control" style="max-width: 260px;">
            <option value="bottom-left" <?= ($cfg['position'] ?? 'bottom-left') === 'bottom-left' ? 'selected' : '' ?>>
              <?= a11yt('Bottom Left') ?>
            </option>
            <option value="bottom-right" <?= ($cfg['position'] ?? '') === 'bottom-right' ? 'selected' : '' ?>>
              <?= a11yt('Bottom Right') ?>
            </option>
          </select>
        </div>
      </div>
      <?php if ($can_write): ?>
        <div class="card-footer d-flex justify-content-end">
          <button type="submit" id="a11ySaveBtn" class="btn btn-primary"><?= a11yt('Save Settings') ?></button>
        </div>
      <?php endif; ?>
    </div>
  </form>
</div>

<script>
(function () {
  var form = document.getElementById('a11ySettingsForm');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = document.getElementById('a11ySaveBtn');
    if (btn) btn.disabled = true;

    fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (window.toastr) {
          if (res.ok) toastr.success(res.message, 'Accessibility');
          else toastr.error(res.message, 'Accessibility');
        } else {
          alert(res.message);
        }
      })
      .catch(function () {
        if (window.toastr) toastr.error('Request failed', 'Accessibility');
      })
      .finally(function () { if (btn) btn.disabled = false; });
  });
})();
</script>

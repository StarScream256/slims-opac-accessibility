<?php
/**
 * Plugin Name: OPAC Accessibility Toolbar
 * Plugin URI: https://github.com/slims/slims9_bulian
 * Description: Theme-neutral OPAC accessibility toolbar with text scaling, high contrast, grayscale, readable spacing, link highlight, reading guide, large cursor, and pause animations.
 * Version: 1.0.0
 * Author: Raindrop
 */

use SLiMS\Plugins;

require_once __DIR__ . '/lang.php';

$plugins = Plugins::getInstance();

// Admin submenu: System -> Accessibility
$plugins->registerMenu('system', a11yt('Accessibility'), __DIR__ . '/admin.php');

// Inject accessibility widget on all OPAC pages (CONTENT_BEFORE_LOAD fires on every route including ?p=...)
$plugins->register(Plugins::CONTENT_BEFORE_LOAD, function ($opac) {
    global $dbs;

    static $injected = false;
    if ($injected) {
        return;
    }
    $injected = true;

    // Skip non-HTML, kiosk, stream, and download endpoints
    $page = $_GET['p'] ?? '';
    if (in_array($page, [
        'hours_api',
        'visitor',
        'fstream',
        'fstream-pdf',
        'multimediastream',
        'download_current_loan',
        'download_member_loan_report',
        'download_loan_history',
    ], true)) {
        return;
    }

    require_once __DIR__ . '/config.php';
    $a11yConfig = a11y_get_config($dbs);
    if (empty($a11yConfig['enabled'])) {
        return;
    }

    ob_start();
    include __DIR__ . '/widget.php';
    $widgetSnippet = ob_get_clean();

    $opac->js = ($opac->js ?? '') . "\n" . $widgetSnippet;
});

<?php

/**
 * Drop-in: WordPress shows it while a `.maintenance` file sits next to its
 * core (template G10): during an update, or set by `wp maintenance-mode activate`.
 * The page is the copy written by the theme (OptelyaSystemPage).
 *
 * @package optelya
 */

require_once __DIR__ . '/themes/optelya/inc/enums/OptelyaSystemPage.php';

OptelyaSystemPage::Maintenance->serve(__DIR__);

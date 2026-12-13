<?php

/**
 * Drop-in: WordPress shows it on a fatal error, in place of its own message (template G9, « 500 »).
 * The page is the copy written by the theme (OptelyaSystemPage).
 *
 * @package optelya
 */

require_once __DIR__ . '/themes/optelya/inc/enums/OptelyaSystemPage.php';

OptelyaSystemPage::ServerError->serve(__DIR__);

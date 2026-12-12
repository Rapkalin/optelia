<?php

/**
 * Where an event stands for the visitor, which decides its card and the end
 * of its page (OptelyaEvent::state()).
 *
 * @package optelya
 */

if (! defined('ABSPATH')) {
    exit;
}

enum OptelyaEventState
{
    /** Registration on the site, open. */
    case Open;
    /** Registration on the organiser's site. */
    case External;
    /** Registration on the site, open, but no place left. */
    case Full;
    /** Deadline passed, or the event started. */
    case Closed;
    /** The last day is over. */
    case Ended;
}

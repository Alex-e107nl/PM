<?php
/**
 * PM Plugin - Default Configuration
 *
 * @package	e107_plugins
 * @subpackage	pm
 */

if (!defined('e107_INIT')) { exit; }

// Default PM preferences
$pref = array(
	'pm_class'           => '',
	'sendall_class'      => e_UC_NOBODY,
	'send_to_class'      => '',
	'animate'            => '1',
	'dropdown'           => '0',
	'read_timeout'       => '0',
	'unread_timeout'     => '0',
	'popup'              => '0',
	'popup_delay'        => '0',
	'perpage'            => '20',
	'wysiwyg'            => '1',
	'quote_readonly'     => '0',  // NEW: Make quoted text non-editable (requires HugeRTE/TinyMCE 6+)
	'notify_class'       => '',
	'receipt_class'      => '',
	'attach_class'       => '',
	'attach_size'        => '5000000',
	'multi_class'        => '',
	'opt_userclass'      => e_UC_NOBODY,
	'pm_max_send'        => '50'
);

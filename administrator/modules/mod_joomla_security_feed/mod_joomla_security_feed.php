<?php
/**
 * @package    Joomla.Site
 * @copyright  Copyright (C) 2005 - 2026 Open Source Matters, Inc.
 * @license    GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\Helper\ModuleHelper;
use Joomla\CMS\Factory;

require_once __DIR__ . '/helper.php';

$feedUrl = $params->get('feed_url', 'https://developer.joomla.org/security-centre.feed?type=rss');
$limit = (int) $params->get('count', 3);

$items = ModJoomlaSecurityFeedHelper::getFeedItems($feedUrl, $limit);

require ModuleHelper::getLayoutPath('mod_joomla_security_feed', $params->get('layout', 'default'));

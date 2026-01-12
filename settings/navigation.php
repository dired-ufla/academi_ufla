<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Admin settings configuration for navigation section
 *
 * @package    theme_academi
 * @copyright  2026 onwards LMSACE Dev Team (http://www.lmsace.com)
 * @author    LMSACE Dev Team
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Navigation section.
$temp = new admin_settingpage('theme_academi_navigation', get_string('navigationheading', 'theme_academi'));

// Show username in navbar option.
$name = 'theme_academi/showusernamenavbar';
$title = get_string('showusernamenavbar', 'theme_academi');
$description = get_string('showusernamenavbar_desc', 'theme_academi');
$setting = new admin_setting_configcheckbox($name, $title, $description, '1');
$temp->add($setting);

// Add page to tabs.
$settings->add($temp);

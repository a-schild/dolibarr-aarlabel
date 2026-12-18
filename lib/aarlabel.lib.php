<?php
/* <one line to give the program's name and a brief idea of what it does.>
 * Copyright (C) <year>  <name of author>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

/**
 *	\file		lib/aarlabel.lib.php
 *	\ingroup	aarlabel
 *	\brief		This file is an example module library
 *				Put some comments here
 */

function aarlabelAdminPrepareHead()
{
	global $langs, $conf;

	$object = null; // No object on the module setup pages (needed by complete_head_from_modules)
        
	$langs->load("aarlabel@aarlabel");

	$h = 0;
	$head = array();

	$head[$h][0] = dol_buildpath("/aarlabel/admin/admin_aarlabel.php", 1);
	$head[$h][1] = $langs->trans("Settings");
	$head[$h][2] = 'settings';
	$h++;
	$head[$h][0] = dol_buildpath("/aarlabel/admin/about.php", 1);
	$head[$h][1] = $langs->trans("About");
	$head[$h][2] = 'about';
	$h++;

	// Show more tabs from modules
	// Entries must be declared in modules descriptor with line
	//$this->tabs = array(
	//	'entity:+tabname:Title:@aarlabel:/aarlabel/mypage.php?id=__ID__'
	//); // to add new tab
	//$this->tabs = array(
	//	'entity:-tabname:Title:@aarlabel:/aarlabel/mypage.php?id=__ID__'
	//); // to remove a tab
	complete_head_from_modules($conf, $langs, $object, $head, $h, 'aarlabel');

	return $head;
}

/**
 * Number of PDF label formats that can be configured (formats 1 .. AARLABEL_MAX_FORMATS - 1)
 */
if (!defined('AARLABEL_MAX_FORMATS')) {
	define('AARLABEL_MAX_FORMATS', 7);
}

/**
 * Read a module setting of the current entity.
 * getDolGlobalString() exists in Dolibarr 15 and later and always returns a string.
 *
 * @param	string	$name	Name of the constant
 * @return	string			Value, '' when not set
 */
function aarlabelGetConf($name)
{
	return getDolGlobalString($name);
}

/**
 * Check if the given user may use the aarlabel exports.
 * User::hasRight() exists in Dolibarr 15 and later.
 *
 * @param	User	$user	User to check
 * @return	bool
 */
function aarlabelUserCanExport($user)
{
	if (!is_object($user)) {
		return false;
	}
	return (bool) $user->hasRight('aarlabel', 'Export', 'Export');
}

/**
 * Split a layout definition (one field definition per line) into its lines.
 * Handles \r\n / \r line endings (values saved by older versions from a textarea)
 * and drops empty lines.
 *
 * @param	string	$layout		Layout definition
 * @return	string[]			Field definitions
 */
function aarlabelSplitLayout($layout)
{
	$retVal = array();
	foreach (preg_split('/\r\n|\r|\n/', (string) $layout) as $line) {
		$line = trim($line);
		if ($line !== '') {
			$retVal[] = $line;
		}
	}
	return $retVal;
}

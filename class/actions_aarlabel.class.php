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
 * \file    class/actions_aarlabel.class.php
 * \ingroup aarlabel
 * \brief   This file is an example hook overload class file
 *          Put some comments here
 */

/**
 * Class ActionsAarlabel
 */
require_once DOL_DOCUMENT_ROOT . "/core/lib/admin.lib.php";
dol_include_once('/aarlabel/lib/aarlabel.lib.php');

class ActionsAarlabel
{
	/**
	 * @var DoliDB Database handler (passed by HookManager in Dolibarr >= 16)
	 */
	public $db;

	/**
	 * @var array Hook results. Propagated to $hookmanager->resArray for later reuse
	 */
	public $results = array();

	/**
	 * @var string String displayed by executeHook() immediately after return
	 */
	public $resprints;

	/**
	 * @var string Error message (reset by HookManager before each call)
	 */
	public $error = '';

	/**
	 * @var array Errors
	 */
	public $errors = array();

	/**
	 * @var array Warnings (reset by HookManager before each call in Dolibarr >= 18)
	 */
	public $warnings = array();

	/**
	 * Constructor
	 *
	 * @param	DoliDB	$db		Database handler
	 */
	public function __construct($db = null)
	{
		$this->db = $db;
	}

	/**
	 * Print the export buttons below lists (printFieldListFooter hook)
	 *
	 * @param   array           $parameters     Hook metadatas (context, sql, ...)
	 * @param   CommonObject    $object         The object to process
	 * @param   string          $action         Current action (if set). Generally create or edit or null
	 * @param   HookManager     $hookmanager    Hook manager propagated to allow calling another hook
	 * @return  int                             < 0 on error, 0 on success, 1 to replace standard code
	 */
	public function printFieldListFooter($parameters, &$object, &$action, $hookmanager)
	{
		global $user;

		if (empty($parameters['sql']) || !aarlabelUserCanExport($user)) {
			return 0;
		}

		$exportKey = uniqid("aarlabel_");
		$_SESSION[$exportKey] = base64_encode($parameters['sql']);
		$context = (string) $action;
		$urlPart1 = dol_buildpath('/aarlabel/lib/export.php', 1).'?exportKey='.urlencode($exportKey).'&context='.urlencode($context);
		dol_syslog("aarlabel printFieldListFooter context=".(isset($parameters['context']) ? $parameters['context'] : '')." action=".$context, LOG_DEBUG);

		$out = 'Export als <a href="'.dol_escape_htmltag($urlPart1.'&type=xlsx').'" target="_blank" class="butAction">Excel</a>';
		for ($i = 1; $i < AARLABEL_MAX_FORMATS; $i++) {
			$pdfFormat = aarlabelGetConf("AARLABEL_PDF_".$i."_FORMAT");
			if ($pdfFormat !== '') {
				$buttonCaption = aarlabelGetConf("AARLABEL_PDF_".$i."_NAME");
				if ($buttonCaption === '') {
					$buttonCaption = $pdfFormat;
				}
				$out .= '<a href="'.dol_escape_htmltag($urlPart1.'&type=labels&format='.$i).'" target="_blank" class="butAction">'.dol_escape_htmltag($buttonCaption).'</a>';
			}
		}
		$out .= '<a href="'.dol_escape_htmltag($urlPart1.'&type=list').'" target="_blank" class="butAction">Liste</a>';

		// Printed directly (as before): the buttons appear right after the list table footer
		echo $out;

		return 0; // Return OK
	}

	/**
	 * Add fields to the SELECT of the member list (printFieldListSelect hook)
	 *
	 * The member list appends $hookmanager->resPrint right after its own fields,
	 * so the string must start with a comma (Dolibarr 15 strips a leading comma,
	 * Dolibarr 16+ appends it as is, both work).
	 *
	 * @param   array           $parameters     Hook metadatas (context, etc...)
	 * @param   CommonObject    $object         The object to process
	 * @param   string          $action         Current action (if set). Generally create or edit or null
	 * @param   HookManager     $hookmanager    Hook manager propagated to allow calling another hook
	 * @return  int                             < 0 on error, 0 on success, 1 to replace standard code
	 */
	public function printFieldListSelect($parameters, &$object, &$action, $hookmanager)
	{
		$contexts = explode(':', isset($parameters['context']) ? $parameters['context'] : '');
		if (in_array('memberlist', $contexts)) {
			$this->resprints = ", d.civility as civility, (SELECT cv.label FROM ".MAIN_DB_PREFIX."c_civility as cv WHERE cv.code = d.civility) as civility_label";
			$this->resprints .= ", (SELECT concat(left(cc.code, 1), '-') FROM ".MAIN_DB_PREFIX."c_country as cc WHERE cc.rowid = d.country AND d.country != 6) as country_code";
		}
		return 0;
	}
}

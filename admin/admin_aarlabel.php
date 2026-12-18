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
 * 	\file		admin/admin_aarlabel.php
 * 	\ingroup	aarlabel
 * 	\brief		Setup page of the aarlabel module (PDF label formats)
 */
// Dolibarr environment
$res = @include "../../main.inc.php"; // From htdocs directory
if (! $res) {
	$res = @include "../../../main.inc.php"; // From "custom" directory
}

global $langs, $user, $db, $conf;

// Libraries
require_once DOL_DOCUMENT_ROOT . "/core/lib/admin.lib.php";
require_once '../lib/aarlabel.lib.php';
// Translations
$langs->load("aarlabel@aarlabel");

// Access control
if (! $user->admin) {
	accessforbidden();
}

// Settings of one PDF label format: request field => constant suffix
$aarlabelFields = array(
	'name'        => 'NAME',
	'format'      => 'FORMAT',
	'watermark'   => 'WATERMARK',
	'paddingleft' => 'PADDING_LEFT',
	'paddingtop'  => 'PADDING_TOP',
	'layout'      => 'LAYOUT',
);

// Parameters
$action = GETPOST('action', 'aZ09');
$formatNo = GETPOSTINT('format_no');

/*
 * Actions
 * Forms are POSTed with a CSRF token (newToken()), main.inc.php checks it.
 */
if ($action == 'update' && $formatNo >= 1 && $formatNo < AARLABEL_MAX_FORMATS) {
	$error = 0;
	foreach ($aarlabelFields as $field => $suffix) {
		if (!GETPOSTISSET($field)) {
			continue;
		}
		$value = GETPOST($field, 'alphanohtml');
		if ($field == 'layout') {
			// Normalize line endings of the textarea, export.php splits on "\n"
			$value = str_replace(array("\r\n", "\r"), "\n", $value);
		}
		$result = dolibarr_set_const($db, "AARLABEL_PDF_".$formatNo."_".$suffix, $value, 'chaine', 0, '', $conf->entity);
		if ($result < 0) {
			$error++;
		}
	}
	if ($error) {
		setEventMessages($langs->trans("Error"), null, 'errors');
	} else {
		setEventMessages($langs->trans("SetupSaved"), null, 'mesgs');
	}
	header("Location: ".$_SERVER["PHP_SELF"]);
	exit;
}


/*
 * View
 */
$page_name = "Aarlabel Setup";
llxHeader('', $langs->trans($page_name));

// Subheader
$linkback = '<a href="' . DOL_URL_ROOT . '/admin/modules.php">'
	. $langs->trans("BackToModuleList") . '</a>';
print load_fiche_titre($langs->trans($page_name), $linkback);

// Configuration header
$head = aarlabelAdminPrepareHead();
print dol_get_fiche_head(
	$head,
	'settings',
	$langs->trans("Module112000Name"),
	0,
	"aarlabel@aarlabel"
);

// Setup page goes here
echo $langs->trans("AarlabelSetupPage");

/**
 * Print one table row with a text input
 *
 * @param	string	$label		Label of the row
 * @param	string	$name		Field name
 * @param	string	$value		Current value
 * @param	int		$size		Input size
 * @return	void
 */
function aarlabelPrintInputRow($label, $name, $value, $size)
{
	print '<tr class="oddeven">';
	print '<td>'.$label.'</td>';
	print '<td><input size="'.((int) $size).'" type="text" class="flat" name="'.$name.'" value="'.dol_escape_htmltag($value).'"></td>';
	print '</tr>';
}

for ($i = 1; $i < AARLABEL_MAX_FORMATS; $i++) {
	print '<form method="post" action="'.dol_escape_htmltag($_SERVER["PHP_SELF"]).'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="update">';
	print '<input type="hidden" name="format_no" value="'.$i.'">';

	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<td>'.$langs->trans("AarLabelsPDFFormats").' '.$i.'</td>';
	print '<td>'.$langs->trans("Value").'</td>';
	print "</tr>\n";

	aarlabelPrintInputRow('Caption button', 'name', aarlabelGetConf("AARLABEL_PDF_".$i."_NAME"), 30);
	aarlabelPrintInputRow('Label format', 'format', aarlabelGetConf("AARLABEL_PDF_".$i."_FORMAT"), 8);
	aarlabelPrintInputRow('PDF watermark file (Must be a pdf document in the documents directory aarlabel/)', 'watermark', aarlabelGetConf("AARLABEL_PDF_".$i."_WATERMARK"), 30);
	aarlabelPrintInputRow('PDF padding left on label in mm', 'paddingleft', aarlabelGetConf("AARLABEL_PDF_".$i."_PADDING_LEFT"), 30);
	aarlabelPrintInputRow('PDF padding top on label in mm', 'paddingtop', aarlabelGetConf("AARLABEL_PDF_".$i."_PADDING_TOP"), 30);

	// PDF Layout
	print '<tr class="oddeven">';
	print '<td>PDF layout<br><br>';
	print 'Enter each line definition in a new line<br>';
	print 'Before the : enter the field(s) concated with +<br>the value after the : is not used for PDF exports<br>';
	print '<br>Default value when empty:';
	print '<pre>name:Name<br>';
	print 'address<br>';
	print 'zip+town:PLZ Ort</pre><br>';
	print '</td>';
	print '<td><textarea class="flat" name="layout" cols="80" rows="10">';
	print dol_escape_htmltag(aarlabelGetConf("AARLABEL_PDF_".$i."_LAYOUT"), 0, 1);
	print '</textarea></td>';
	print '</tr>';

	print '</table>';
	print '<div class="center"><input type="submit" class="button button-save" value="'.dol_escape_htmltag($langs->trans("Modify")).'"></div>';
	print '</form>';
	print '<br>';
}


print '<br>';
print 'Supported formats are:';
print '<ul>';
print '<li>Avery 3422</li>';
print '<li>Avery 3424</li>';
print '<li>Avery 3651</li>';
print '<li>Avery 5160</li>';
print '<li>Avery 5161</li>';
print '<li>Avery 5162</li>';
print '<li>Avery 5163</li>';
print '<li>Avery 5164</li>';
print '<li>Avery L7163</li>';
print '<li>Avery 8600</li>';
print '</ul>';
print "Leave the format field empty if you don't wish to use that PDF format<br>";
// Page end
print dol_get_fiche_end();
llxFooter();
$db->close();

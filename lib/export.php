<?php
$res = @include "../../main.inc.php"; // From htdocs directory
if (! $res) {
	$res = @include "../../../main.inc.php"; // From "custom" directory
}

global $langs, $user, $db;

// Libraries
require_once DOL_DOCUMENT_ROOT . "/core/lib/admin.lib.php";
require_once DOL_DOCUMENT_ROOT . "/includes/phpoffice/phpspreadsheet/src/autoloader.php";
require_once  '../lib/aarlabel.lib.php';
require_once  "../lib/Htmloutput.php";
require_once  "../lib/PHPExceloutput.php";
require_once  "../lib/Labelsoutput.php";
require_once  "../class/exporthelper.class.php";
// Translations
$langs->load("aarlabel@aarlabel");

// Access control
if (! aarlabelUserCanExport($user)) {
	accessforbidden();
}

$printFields = null;

$exportType = GETPOST('type', 'aZ09');
$export_xlsx = ($exportType == 'xlsx');
$export_labels = ($exportType == 'labels');
$export_labels_format = GETPOSTINT('format');
$export_list = ($exportType == 'list');
$exportKey = GETPOST('exportKey', 'aZ09');
$export_stmt = '';
// The key is created by ActionsAarlabel::printFieldListFooter() and points to the list SQL in the session
if (preg_match('/^aarlabel_[0-9a-f]+$/', $exportKey) && isset($_SESSION[$exportKey])) {
	$export_stmt = (string) base64_decode($_SESSION[$exportKey]);
}

if ($export_xlsx) {
	$outDoc = new PHPExceloutput();
} elseif ($export_labels && $export_labels_format >= 1 && $export_labels_format < AARLABEL_MAX_FORMATS) {
	$printFieldsLayout = aarlabelGetConf("AARLABEL_PDF_".$export_labels_format."_LAYOUT");
	if ($printFieldsLayout === '') {
		$printFields = array("name:Name", "address", "zip+town:PLZ Ort");
	} else {
		$printFields = aarlabelSplitLayout($printFieldsLayout);
	}

	$outDoc = new Labelsoutput($export_labels_format);
} elseif ($export_list) {
	// $printFields= array("name:Name", "zip+town:PLZ Ort");
	// $printFields= array("name", "zip", "town");
	$outDoc = new Htmloutput();
} else {
	$outDoc = new Htmloutput();
	dol_syslog("Aarlabel export request, unknown format", LOG_WARNING);
}

$exportHelper = new ExporthelperClass($printFields);

if (strrpos($export_stmt, "LIMIT") !== false) {
	$export_stmt = substr($export_stmt, 0, strrpos($export_stmt, "LIMIT"));
}

dol_syslog("SQL statement for label building: ".$export_stmt, LOG_DEBUG);

$notDone = 1;
$resql = ($export_stmt !== '') ? $db->query($export_stmt) : false;
if ($resql) {
	$num = $db->num_rows($resql);
	$i = 0;
	$header_written = false;
	if ($num) {
		$outDoc->startDocument();
		while ($i < $num) {
			$data = $db->fetch_object($resql);
			if (!$data) {
				break;
			}
			if (!$header_written) {
				$outDoc->writeHeader($exportHelper->processHeader($data));
				$header_written = true;
			}
			$outDoc->writeData($exportHelper->processDataRow($data));
			$i++;
		}
		$outDoc->endDocument();
		$notDone = 0;
	}
}
if (!$notDone) {
	echo $outDoc->getContent();
} else {
	?>
<!--
<h1>Exported</h1>
<ul>
	<?php if ($export_xlsx) { ?>
	<li>export_xlsx</li>
	<?php } ?>
	<?php if ($export_labels) { ?>
	<li>export_labels</li>
	<?php } ?>
	<li>context<br />
	<?php
	echo dol_escape_htmltag(str_replace('--', '', GETPOST('context', 'aZ09')));
	?>
	</li>
</ul>
-->
<h1>Keine Daten zum exportieren gefunden</h1>
	<?php
}

# Changelog

## 5.0.0

Compatibility release for Dolibarr 21 to 24 and PHP 8.x. Still runs on
Dolibarr 15 with PHP 7.4.

- Removed the unused bundled PHP_XLSXWriter (`lib/xlsxwriter.class.php`,
  `lib/Xlsxoutput.php`). It did not parse on PHP 8 (`$value{0}` string
  offsets); the Excel export uses Dolibarr's PhpSpreadsheet.
- PHP 8: the PDF label class used a PHP 4 style constructor, which PHP 8
  does not call any more, so label PDFs were created with wrong page
  settings. It is now `__construct()`.
- PHP 8: no more warnings for undefined variables, array keys and
  properties, `trim()`/`strlen()` on NULL, empty padding values or
  dynamic properties (PHP 8.2+). An empty padding setting no longer
  stops the label PDF with a TypeError.
- Label layout lines are trimmed and empty lines skipped. With the Windows
  line endings of the setup textarea, a field without label such as
  `address` kept a trailing `\r` and was not found.
- Setup page: uses `GETPOST()`, a CSRF token from `newToken()` and escaped
  values; one form and one save button per label format.
- Export buttons and the export page check the module permission
  `List export` with `$user->hasRight()`.
- Export: the export key and the label format are validated, the watermark
  file must be inside `documents/aarlabel/`, the SQL of the list is no longer
  echoed into the page and links are built with `dol_buildpath()` (module no
  longer needs to be installed in `htdocs/custom`).
- Member list hook: uses `MAIN_DB_PREFIX` and qualified column names
  instead of a fixed `llx_` prefix.
- Excel columns after `Z` are numbered with PhpSpreadsheet instead of
  `$col++` on strings.
- The About page uses the Markdown parser bundled with Dolibarr. The
  composer `vendor/` folder (Parsedown 1.6) was removed.
- Removed unused module-builder example files (`mypage.php`,
  `scripts/myscript.php`, `class/aarlabel.class.php`) and the stale
  `.gitmodules`.
- Requires PHP 7.4 and Dolibarr 15 or later.

## 4.0

- Upgraded to Dolibarr v15.

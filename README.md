Dolibarr Aarlabel module
========================

This module allows you to export any list from
dolibarr into xlsx, a simple html list or
up to six predefined PDF documents.

![Export view](doc/example-export-view.png)

You can also define several avery label formats
to print stickers with your address information
or product informations

Supported formats are:

    Avery 3422
    Avery 3424
    Avery 3651
    Avery 5160
    Avery 5161
    Avery 5162
    Avery 5163
    Avery 5164
    Avery L7163
    Avery 8600
	
For PDF outputs you can also specify a template to use
which can for example contain your company logo
or some other images

Example settings for address labels with avery 3424 format and
a pdf template in logo.pdf

![Example settings](doc/example-avery-3424-settings.png)

# Requirements

- Dolibarr 15.0 or later, tested against the APIs of Dolibarr 15, 21, 22, 23 and 24
- PHP 7.4 or later, including PHP 8.4
- The PHP mbstring, xml and zip extensions (xlsx export)

Module version 5.0.0 is the first version for Dolibarr 21+ / PHP 8.x.
It still runs on Dolibarr 15 with PHP 7.4. See [CHANGELOG.md](CHANGELOG.md).

# Installation
Just put the content of this distribution into
a folder named aarlabel in your /custom dolibarr
folder and activate it in the module config.

After upgrading from a 4.x version, disable and enable the module once
so the hooks and permissions are registered again.

Users need the permission "List export" of the module to see the
export buttons below lists and to run the exports.

# Label layouts
A label layout contains one line per label line. Before the `:` enter the
field(s) of the list, concatenated with `+`, for example
`firstname+lastname:Name`. The field names are the column names of the
list SQL of the Dolibarr page. Some of them were renamed by Dolibarr,
for example in the member list `statut` is `status` and `date_update` is
`date_modification` since Dolibarr 21, and `fk_soc` is `socid` since
Dolibarr 24. Lines with unknown fields are left empty.

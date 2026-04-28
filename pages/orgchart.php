<?php
$page_security = 'SA_ORGCHART'; $path_to_root = "../../..";
include_once($path_to_root . "/includes/session.inc");
include_once($path_to_root . "/includes/ui.inc");
include_once($path_to_root . "/modules/FA_OrgChart/includes/orgchart_db.inc");
page(_("Organization Chart"), false, false, "", "");
$chart = get_org_chart();
start_table(TABLESTYLE);
table_header([_('Title'), _('Employee'), _('Status')]);
while ($p = db_fetch($chart)) { alt_table_row($p); label_cell($p['title']); label_cell($p['employee_id'] ? get_employee_name($p['employee_id']) : '-'); label_cell($p['status']); }
end_table(1); end_page(true);
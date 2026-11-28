// OpenClaw listing filters (widget button deep links via URL hash)

var openclawSummaryFilter = function (colNumber, d) {
    if (d.search.value.match(/^openclaw_summary_yes$/)) {
        d.columns[colNumber].search.value = '= 1';
        d.search.value = '';
    }
    if (d.search.value.match(/^openclaw_summary_no$/)) {
        d.columns[colNumber].search.value = '= 0';
        d.search.value = '';
    }
};

// Yes = installed (bad) → red; No = clean → green
var formatOpenClawYesNo = function (col, row) {
    var cell = $('td:eq(' + col + ')', row);
    var value = cell.text();
    if (value == '1') {
        cell.html(mr.label(i18n.t('yes'), 'danger'));
    } else if (value === '0') {
        cell.html(mr.label(i18n.t('no'), 'success'));
    } else {
        cell.html('');
    }
};

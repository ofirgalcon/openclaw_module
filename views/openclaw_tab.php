<h2><span data-i18n="openclaw.title"></span></h2>

<div id="openclaw-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>
<div id="openclaw-tab" class="hide"></div>

<script>
$(document).on('appReady', function(){
    var $msg = $('#openclaw-msg');
    var $tab = $('#openclaw-tab');

    $.getJSON(appUrl + '/module/openclaw/get_data/' + serialNumber, function(data){
        if (!data || $.isEmptyObject(data)) {
            $msg.text(i18n.t('no_data'));
            return;
        }

        $msg.text('');
        $tab.removeClass('hide');

        var $tbody = $('<tbody>');
        $.each(data, function(key, val){
            var thText = i18n.t('openclaw.column.' + key);
            if (thText === 'openclaw.column.' + key) {
                thText = key;
            }
            var $th = $('<th>').text(thText);
            var $td;
            if (key === 'summary') {
                // Yes = installed (bad) → red; No = clean → green
                var present = (val == 1 || val === true || val === '1');
                $td = $('<td>').append(
                    $('<span>')
                        .addClass('label')
                        .addClass(present ? 'label-danger' : 'label-success')
                        .text(i18n.t(present ? 'yes' : 'no'))
                );
            } else {
                if (val === null || val === undefined) {
                    val = '';
                }
                $td = $('<td>').text(val);
            }

            if ((val === '' || val === null) && key !== 'summary') {
                return;
            }

            $tbody.append($('<tr>').append($th, $td));
        });

        $tab.empty().append(
            $('<div style="max-width:700px;">')
                .append(
                    $('<table>')
                        .addClass('table table-striped table-condensed')
                        .append($tbody)
                )
        );
    }).fail(function(){
        $msg.text(i18n.t('no_data'));
    });
});
</script>

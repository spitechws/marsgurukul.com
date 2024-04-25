<script src="<?php assets(); ?>js/bootstrap.bundle.js"></script>


<script src="<?php assets(); ?>js/bootstrap-datepicker.js"></script>
<script src="<?php assets(); ?>js/select2.js"></script>
<script src="<?php assets(); ?>js/bootstrap-clockpicker.js"></script>
<script src="<?php assets(); ?>bootstrap-table/bootstrap-table.js"></script>
<script src="<?php assets(); ?>bootstrap-table/extensions/reorder-rows/jquery.tablednd.js"></script>
<script src="<?php assets(); ?>bootstrap-table/extensions/reorder-rows/bootstrap-table-reorder-rows.js"></script>
<script src="<?php assets(); ?>js/jquery.tablednd_0_5.js"></script>
<script type="text/javascript">
    $('.clockpicker').clockpicker();
    // $('select').select2({
    //     minimumResultsForSearch: -1,
    //     placeholder: function () {
    //         $(this).data('placeholder');
    //     }
    // });
    $('.date').datepicker({
        format: "dd-M-yyyy",
        //todayBtn: true,
        //clearBtn: true,
        autoclose: true,
        todayHighlight: true
    });
    //------row sorting------------
    $(".row-sorting tbody").tableDnD({
        onDrop: function(table, row) {
            var sequences = $.tableDnD.serialize();
            $.ajax({
                url: BASE_URL + 'common/row_sorting/',
                type: 'POST',
                data: {
                    sequences: sequences,
                    csrf_token_name: csrf_value,
                    module_id: MODULE_ID
                },
                dataType: 'json',
                success: function(response) {
                    csrf_token_name = response.csrf_token_name;
                    csrf_value = response.csrf_hash;
                }
            });

        }
    });
</script>
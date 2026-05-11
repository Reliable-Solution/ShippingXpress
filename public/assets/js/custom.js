/*
 * You can use jquery here
 */

// Globally disable DataTables sorting by default, except for the Orders page
// We use a self-invoking function and a short interval to ensure this catches DataTables if it loads late
(function () {
    var checkDt = setInterval(function () {
        if (typeof $ !== 'undefined' && $.fn && $.fn.dataTable) {
            $.extend(true, $.fn.dataTable.defaults, {
                ordering: window.location.pathname.includes('/admin/orders') ? true : false
            });
            clearInterval(checkDt);
        }
    }, 100);
    // Safety clear after 5 seconds
    setTimeout(function () { clearInterval(checkDt); }, 5000);
})();

// Scroll to top of table on pagination to prevent staying at the footer
$(document).on('page.dt', function (e, settings) {
    var tableElement = $(settings.nTable);
    if (tableElement.length) {
        $('html, body').animate({
            scrollTop: tableElement.offset().top - 500
        }, 200);
    }
});

$('.calculate_vol_weight').keyup(function () {
    $('#vol_weight').val('');
    var l = $("#length").val();
    var b = $("#breadth").val();
    var h = $("#height").val();
    var total_weight = $("#weight").val();

    len = l.replace(/\s/g, '');
    bre = b.replace(/\s/g, '');
    hei = h.replace(/\s/g, '');

    var sum = len * bre * hei;

    var totalsum = sum / 5000;
    var weight = (totalsum * 1000);

    $('#errmsgbox').html('');

    if (weight >= 50001)
        $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");

    if (total_weight >= 50001)
        $("#errmsgbox").html("<b>Note:</b> Enter weight is greater then 50 kg please cross verify before order created");

    var bs = totalsum.toString().split(".")[0]; ///before  
    var as = totalsum.toString().split(".")[1]; ///after

    $('#volumetric_weight').val(Math.round(weight));

    if (bs > 0) {
        $('#vol_weight').val(totalsum.toFixed(2));
        $("#weight_in").html("Kg");
    } else {
        $('#vol_weight').val(Math.round(weight));
        $("#weight_in").html("Grams");
    }
});

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Example starter JavaScript for disabling form submissions if there are invalid fields
(function () {
    'use strict'

    // Fetch all the forms we want to apply custom Bootstrap validation styles to
    var forms = document.querySelectorAll('.needs-validation')

    // Loop over them and prevent submission
    Array.prototype.slice.call(forms)
        .forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }

                form.classList.add('was-validated')
            }, false)
        })
})();

function roundToTwo(num) {
    return +(Math.round(num + "e+2") + "e-2");
}

function select_all(obj) {

    if (obj.checked) {
        $(".checkbox").each(function () {
            $(this).prop("checked", "checked");
            $(this).parent().addClass("checked");
        });
    } else {
        $('.checkbox').each(function () {
            this.checked = false;
            $(this).parent().removeClass("checked");
        });
    }
}

$(document).on('click', '.styled', function () {
    var numberOfChecked = $('.order-check-box:checked').length;
    $('#count_row').html(numberOfChecked);

    // consider mobile < 768px (Bootstrap md breakpoint)
    var isMobile = $(window).width() < 768;
    if (numberOfChecked > 0) {
        if (isMobile) {
            $('.tab-2').removeClass('d-none');
            $('.tab-1').filter(function () { return $(this).hasClass('d-md-none'); }).addClass('d-none');
        } else {
            $('.tab-2').removeClass('d-none');
            $('.tab-1').filter(function () { return $(this).hasClass('d-md-none'); }).removeClass('d-none');
        }
    }
    else {
        $('.tab-2').addClass('d-none');
        $('.tab-1').filter(function () { return $(this).hasClass('d-md-none'); }).removeClass('d-none');
        $('.tab-1').filter(function () { return $(this).hasClass('d-md-block'); }).addClass('d-none');
    }
});

$(document).on('click', '.label-print', function () {
    var newArray = [];
    $(".order-check-box:checked").each(function () {
        newArray.push($(this).attr('id'));
    });
    window.open(print_label_route + '=' + newArray, '_blank');
});

$(document).on('click', '.invoice-print', function () {
    var newArray = [];
    $(".order-check-box:checked").each(function () {
        newArray.push($(this).attr('id'));
    });
    window.open(print_invoice_route + '=' + newArray, '_blank');
});

$(document).on('click', '.print-pick-list', function () {
    var newArray = [];
    $(".order-check-box:checked").each(function () {
        newArray.push($(this).attr('id'));
    });
    window.open(print_pickup_list_route + '=' + newArray, '_blank');
});

// $(document).on('click', '.cancel-order', function () 
// {
//     var newArray=[];
//     $(".order-check-box:checked").each(function(){
//         newArray.push($(this).attr('id'));
//     });
//     window.open(cancel_multiple_order_route+'='+newArray, '_blank');
// });

$(".author-report").on("change", "select#year", function () {
    window.location.href = '/web/author/report?year=' + $(this).val();
});

$(".subscribe-create #subscribe-phone").mask("+7 (999) 999-99-99");

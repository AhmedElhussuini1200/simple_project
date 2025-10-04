window['onAjaxSuccess'] = () => {
    $("#crud_modal").modal('hide')
    // datatable.draw();
    if (typeof datatable !== 'undefined') {
        datatable.draw(); // only runs if datatable is defined
    }
}

window['onAjaxError'] = (status, response) => {
    $(".restore-item").on('click', function (e) {
        e.preventDefault();
        UIBlocker.block();

        $.ajax({
            type: "get",
            url: $(this).attr('href'),
            success: function (data) {
                datatable.draw();

                $("#crud_modal").modal('hide')
                showToast(__("Item has been restored successfully"));
                removeValidationMessages();

                UIBlocker.release();
            }
        });
    });
}

window['onAjaxSuccessDragAndDrop'] = () => {
    $("#createBannerModal").modal('hide');
    retrieveBannersFormBackend();


}

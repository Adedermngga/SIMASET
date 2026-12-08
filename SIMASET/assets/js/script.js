
document.addEventListener("DOMContentLoaded", function () {

    const forms = document.querySelectorAll(".form-hapus");

    forms.forEach(function(form) {
        form.addEventListener("submit", function(event) {
            if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                event.preventDefault();
            }
        });
    });

});

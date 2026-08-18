
document.addEventListener('DOMContentLoaded', function () {
    renderAdminNavbar();
});
document.addEventListener('DOMContentLoaded', function () {

    // Flash message ko 3 second baad khud fade out kar do (bade sites jaisa look)
    const flashMessage = document.getElementById('flashMessage');
    if (flashMessage) {
        setTimeout(function () {
            const alert = bootstrap.Alert.getOrCreateInstance(flashMessage);
            alert.close();
        }, 3000);
    }

    // Delete se pehle SweetAlert confirm (abhi sirf UI hai, backend baad me lagana)
    document.querySelectorAll('.delete-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            Swal.fire({
                title: 'Kya aap sure hain?',
                text: 'Ye category delete ho jayegi, ye action wapas nahi ho sakta.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Haan, delete karo',
                cancelButtonText: 'Cancel'
            }).then(function (result) {
                if (result.isConfirmed) {
                    // Yaha baad me actual delete request (form submit / AJAX) lagana
                    Swal.fire('Deleted!', 'Category delete kar di gayi.', 'success');
                }
            });
        });
    });

});

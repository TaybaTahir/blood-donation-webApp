import './bootstrap';
import Swal from 'sweetalert2';

window.confirmLogout = function (event) {
    event.preventDefault();

    Swal.fire({
        title: 'Are you sure?',
        text: "You want to logout.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#7e22ce', // Tailwind purple-600
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, log out!',
        cancelButtonText: 'Cancel'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
}

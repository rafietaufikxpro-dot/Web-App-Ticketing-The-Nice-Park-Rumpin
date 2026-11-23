import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';
import { Html5Qrcode } from 'html5-qrcode';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Chart = Chart;
window.Html5Qrcode = Html5Qrcode;
window.Swal = Swal;

const parkSwalBase = {
    customClass: {
        popup: 'park-swal',
        title: 'park-swal-title',
        htmlContainer: 'park-swal-html',
        confirmButton: 'park-swal-confirm',
        cancelButton: 'park-swal-cancel',
    },
    buttonsStyling: true,
    backdrop: 'rgba(22, 54, 41, 0.45)',
};

window.showParkAlert = function ({ icon = 'info', title = 'Informasi', text = '' }) {
    return Swal.fire({
        ...parkSwalBase,
        icon,
        title,
        text,
        confirmButtonText: 'Mengerti',
    });
};

window.confirmParkSubmit = function (form, {
    title = 'Konfirmasi Tindakan',
    text = 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    confirmText = 'Ya, Lanjutkan',
    cancelText = 'Batal',
    icon = 'question',
    danger = false,
} = {}) {
    Swal.fire({
        ...parkSwalBase,
        icon,
        title,
        text,
        showCancelButton: true,
        confirmButtonText: confirmText,
        cancelButtonText: cancelText,
        reverseButtons: true,
        customClass: {
            ...parkSwalBase.customClass,
            confirmButton: danger ? 'park-swal-confirm-danger' : 'park-swal-confirm',
        },
    }).then((result) => {
        if (result.isConfirmed) {
            form.dataset.swalConfirmed = 'true';
            form.submit();
        }
    });
};

// Otomatis pasang konfirmasi SweetAlert2 pada form yang memiliki atribut data-confirm-title
document.addEventListener('submit', function (event) {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;
    if (!form.dataset.confirmTitle) return;
    if (form.dataset.swalConfirmed === 'true') return;

    event.preventDefault();
    window.confirmParkSubmit(form, {
        title: form.dataset.confirmTitle,
        text: form.dataset.confirmText || 'Apakah Anda yakin ingin melanjutkan?',
        confirmText: form.dataset.confirmButton || 'Ya, Lanjutkan',
        cancelText: form.dataset.cancelButton || 'Batal',
        icon: form.dataset.confirmIcon || 'warning',
        danger: form.dataset.confirmDanger === 'true',
    });
});

Alpine.start();

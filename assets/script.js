function konfirmasiHapus(url) {
    if (confirm('Yakin ingin menghapus data ini?\nTindakan ini tidak bisa dibatalkan.')) {
        window.location.href = url;
    }
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.alert').forEach(function (el) {
        setTimeout(function () {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        }, 3000);
    });
});
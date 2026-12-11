// assets/js/app.js
// 1) Kotak "Cari..." yang menyaring baris tabel secara langsung
// 2) Notifikasi hilang sendiri setelah beberapa detik

document.querySelectorAll('input[data-cari]').forEach(function (input) {
    var tabel = document.querySelector(input.getAttribute('data-cari'));
    if (!tabel) { return; }
    input.addEventListener('input', function () {
        var kata = input.value.toLowerCase();
        tabel.querySelectorAll('tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().indexOf(kata) > -1 ? '' : 'none';
        });
    });
});

var notif = document.getElementById('notif');
if (notif) {
    setTimeout(function () {
        notif.style.opacity = '0';
        setTimeout(function () { notif.style.display = 'none'; }, 400);
    }, 4000);
}

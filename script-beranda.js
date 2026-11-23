document.addEventListener('DOMContentLoaded', function () {
  // 1. Validasi & penanganan form pencarian (search-main & search-top)
  var formsCari = document.querySelectorAll('form[action="informasi_kos.php"]');
  var pesanPencarian = document.getElementById('pesan-cari');

  formsCari.forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var inputCari = form.querySelector('input[name="cari"]');
      if (!inputCari) return;

      var nilai = inputCari.value.trim();

      // Jika input hanya spasi, rapikan jadi kosong lalu izinkan submit ke informasi_kos.php
      if (nilai === '' && inputCari.value !== '') {
        inputCari.value = '';
      }

      if (pesanPencarian) {
        pesanPencarian.textContent = '';
      }
    });
  });

  // 2. Cadangan (fallback) jika foto kamar gagal dimuat
  var fotoKos = document.querySelectorAll('.kos-photo img');
  fotoKos.forEach(function (img) {
    img.addEventListener('error', function () {
      var kotakFoto = img.parentElement;
      if (!kotakFoto || kotakFoto.querySelector('.foto-kosong')) return;

      img.style.display = 'none';
      var infoKosong = document.createElement('div');
      infoKosong.className = 'foto-kosong';
      infoKosong.textContent = 'Foto belum tersedia';
      infoKosong.style.cssText =
        'height:100%;display:flex;align-items:center;justify-content:center;' +
        'font-size:12px;color:#64748B;background:#E2E8F0;padding:8px;text-align:center;';
      kotakFoto.appendChild(infoKosong);
    });
  });
});

var rating = 0;
var semuaBintang = document.querySelectorAll('#rating span');

// FUNGSI MENGUBAH WARNA BINTANG
function warnaiBintang() {
    for (var i = 0; i < semuaBintang.length; i++) {
        if (i < rating) {
            semuaBintang[i].classList.add('aktif');
        } else {
            semuaBintang[i].classList.remove('aktif');
        }
    }
}

// KLIK BINTANG RATING
for (var i = 0; i < semuaBintang.length; i++) {
    semuaBintang[i].onclick = function () {
        rating = Number(this.getAttribute('data-nilai'));

        warnaiBintang();

        var errorRating = document.getElementById('error-rating');

        if (errorRating) {
            errorRating.innerHTML = '';
        }
    };
}

// KLIK TOMBOL KIRIM
document.getElementById('kirim').onclick = function () {
    var nama = document.getElementById('nama').value;
    var pesan = document.getElementById('pesan').value;
    var error = document.getElementById('error');
    var errorRating = document.getElementById('error-rating');

    // hapus peringatan sebelumnya
    error.innerHTML = '';

    if (errorRating) {
        errorRating.innerHTML = '';
    }

    // VALIDASI NAMA
    if (nama.trim() == '') {
        error.innerHTML = 'Nama belum diisi!';
        return;
    }

    // VALIDASI RATING
    if (rating == 0) {
        if (errorRating) {
            errorRating.innerHTML = 'Rating belum diisi!';
        } else {
            error.innerHTML = 'Rating belum diisi!';
        }
        return;
    }

    // VALIDASI ULASAN
    if (pesan.trim() == '') {
        error.innerHTML = 'Ulasan belum diisi!';
        return;
    }

    // AMBIL TANGGAL HARI INI
    var tanggal = new Date().toLocaleDateString('id-ID', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });

    // MEMBUAT BINTANG
    var bintang = '';

    for (var j = 1; j <= 5; j++) {
        if (j <= rating) {
            bintang += '★';
        } else {
            bintang += '<span class="kosong">★</span>';
        }
    }

    // MEMBUAT KOTAK TESTIMONI BARU
    var item = document.createElement('div');
    item.className = 'item';

    item.innerHTML =
        '<div class="foto"></div>' +
        '<div class="konten">' +
            '<div class="baris-atas">' +
                '<span class="nama"></span>' +
                '<span class="tanggal">' + tanggal + '</span>' +
            '</div>' +
            '<div class="bintang">' + bintang + '</div>' +
            '<p class="teks"></p>' +
        '</div>';

    // MENGISI DATA TESTIMONI
    item.querySelector('.foto').textContent =
        nama.trim().charAt(0).toUpperCase();

    item.querySelector('.nama').textContent = nama.trim();
    item.querySelector('.teks').textContent = pesan.trim();

    // MENAMPILKAN TESTIMONI PALING ATAS
    var daftar = document.getElementById('daftar');
    daftar.insertBefore(item, daftar.firstChild);

    // MENGOSONGKAN FORM
    document.getElementById('nama').value = '';
    document.getElementById('pesan').value = '';

    rating = 0;
    warnaiBintang();

    error.innerHTML = '';

    if (errorRating) {
        errorRating.innerHTML = '';
    }
};

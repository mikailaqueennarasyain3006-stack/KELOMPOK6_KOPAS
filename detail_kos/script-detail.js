
// GALERI FOTO
const mainPhoto = document.getElementById("mainPhoto");
const thumbnails = document.querySelectorAll(".thumbnail");

thumbnails.forEach(thumbnail => {
    thumbnail.addEventListener("click", function () {

        mainPhoto.src = this.dataset.image;

        thumbnails.forEach(item => {
            item.classList.remove("active");
        });

        this.classList.add("active");
    });
});


// PILIH JANGKA WAKTU SEWA
const durationButtons = document.querySelectorAll(".duration-btn");

const currentPrice = document.getElementById("currentPrice");
const oldPrice = document.getElementById("oldPrice");
const finalPrice = document.getElementById("finalPrice");
const totalPrice = document.getElementById("totalPrice");

const bookingButton = document.getElementById("bookingButton");

let selectedMonths = 3;
let selectedDiscount = 15;
let selectedTotal = 1912500;
let selectedMonthlyPrice = 637500;

const hargaBulanan = 750000;
const hargaTahunan = 9000000;

function formatRupiah(angka) {
    return "Rp" + angka.toLocaleString("id-ID");
}

function updatePrice(months, discount) {

    selectedMonths = months;
    selectedDiscount = discount;

    let hargaNormal;
    let hargaDiskon;
    let total;

    if (months === 12) {

        hargaNormal = hargaTahunan;
        hargaDiskon = hargaTahunan;
        total = hargaTahunan;

        currentPrice.innerHTML =
            formatRupiah(hargaTahunan) + " <small>/tahun</small>";

        oldPrice.style.display = "none";

        finalPrice.innerHTML =
            formatRupiah(hargaTahunan) + " <small>/tahun</small>";

        totalPrice.textContent =
            "Total " + formatRupiah(total) + " / 1 Tahun";

        selectedTotal = total;
        selectedMonthlyPrice = hargaTahunan;

        return;
    }

    hargaNormal = hargaBulanan * months;
    hargaDiskon = hargaNormal - (hargaNormal * discount / 100);
    total = hargaDiskon;

    selectedTotal = total;
    selectedMonthlyPrice = hargaDiskon / months;

    currentPrice.innerHTML =
        formatRupiah(hargaBulanan) + " <small>/bulan</small>";

    if (discount > 0) {
        oldPrice.style.display = "block";
        oldPrice.textContent =
            formatRupiah(hargaBulanan + (hargaBulanan * discount / (100 - discount)));
    } else {
        oldPrice.style.display = "none";
    }

    finalPrice.innerHTML =
        formatRupiah(selectedMonthlyPrice) + " <small>/bulan</small>";

    totalPrice.textContent =
        "Total " + formatRupiah(total) + " / " + months + " Bulan";
}

durationButtons.forEach(button => {

    button.addEventListener("click", function () {

        durationButtons.forEach(item => {
            item.classList.remove("active");
        });

        this.classList.add("active");

        const months = Number(this.dataset.months);
        const discount = Number(this.dataset.discount);

        updatePrice(months, discount);
    });

});


// BOOKING WHATSAPP
bookingButton.addEventListener("click", function () {

    const nomorPengelola = "6285274663448";

    let periode;

    if (selectedMonths === 12) {
        periode = "1 Tahun";
    } else {
        periode = selectedMonths + " Bulan";
    }

    const pesan =
        "Halo, saya tertarik memesan Kamar 1 di Kos Buk Yen.%0A%0A" +
        "Jangka waktu sewa: " + periode + "%0A" +
        "Diskon: " + selectedDiscount + "%25%0A" +
        "Total harga: " + formatRupiah(selectedTotal) + "%0A%0A" +
        "Apakah kamar masih tersedia?";

    window.open(
        "https://wa.me/" + nomorPengelola + "?text=" + pesan,
        "_blank"
    );

});


// PENCARIAN
const searchRoom = document.getElementById("searchRoom");

searchRoom.addEventListener("keydown", function(event) {

    if (event.key === "Enter") {

        const keyword = this.value.trim();

        if (keyword !== "") {
            window.location.href =
                "../index.php?search=" + encodeURIComponent(keyword);
        }

    }

});


// TAMPILAN AWAL
updatePrice(3, 15);

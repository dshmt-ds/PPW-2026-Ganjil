const form = document.querySelector("#formPendaftaran");
const inputNim = document.querySelector("#nim");
const inputNama = document.querySelector("#nama");
const inputEmail = document.querySelector("#email");
const selectProdi = document.querySelector("#prodi");
const checkboxSetuju = document.querySelector("#setuju");
const daftar = document.querySelector("#daftarMahasiswa");
const totalMahasiswa = document.querySelector("#totalMahasiswa");

const dataMahasiswa = [];

function tampilkanError(input, pesan) {
    const group = input.closest(".form-group");
    const error = group.querySelector(".error-message");
    input.classList.add("is-invalid");
    input.setAttribute("aria-invalid", "true");
    error.textContent = pesan;
}

function hapusError(input) {
    if (input === checkboxSetuju) {
        input.classList.remove("is-invalid");
        input.removeAttribute("aria-invalid");
        document.querySelector("#errorSetuju").textContent = "";
        return;
    }

    const group = input.closest(".form-group");
    const error = group.querySelector(".error-message");
    input.classList.remove("is-invalid");
    input.removeAttribute("aria-invalid");
    error.textContent = "";
}

function validasiNim() {
    const nim = inputNim.value.trim();
    if (nim === "") {
        tampilkanError(inputNim, "NIM wajib diisi.");
        return false;
    }
    if (!/^\d+$/.test(nim)) {
        tampilkanError(inputNim, "NIM harus berupa angka.");
        return false;
    }
    if (dataMahasiswa.some((item) => item.nim === nim)) {
        tampilkanError(inputNim, "NIM sudah terdaftar.");
        return false;
    }
    hapusError(inputNim);
    return true;
}

function validasiNama() {
    const nama = inputNama.value.trim();
    if (nama === "") {
        tampilkanError(inputNama, "Nama wajib diisi.");
        return false;
    }
    if (nama.length < 3) {
        tampilkanError(inputNama, "Nama minimal 3 karakter.");
        return false;
    }
    hapusError(inputNama);
    return true;
}

function validasiEmail() {
    const email = inputEmail.value.trim();
    if (email === "" || !inputEmail.validity.valid) {
        tampilkanError(inputEmail, "Masukkan email yang valid.");
        return false;
    }
    hapusError(inputEmail);
    return true;
}

function validasiProdi() {
    if (selectProdi.value === "") {
        tampilkanError(selectProdi, "Pilih program studi.");
        return false;
    }
    hapusError(selectProdi);
    return true;
}

function validasiSetuju() {
    const error = document.querySelector("#errorSetuju");
    if (!checkboxSetuju.checked) {
        checkboxSetuju.classList.add("is-invalid");
        checkboxSetuju.setAttribute("aria-invalid", "true");
        error.textContent = "Persetujuan wajib dicentang.";
        return false;
    }
    checkboxSetuju.classList.remove("is-invalid");
    checkboxSetuju.removeAttribute("aria-invalid");
    error.textContent = "";
    return true;
}

form.addEventListener("submit", (event) => {
    event.preventDefault();

    const nimValid = validasiNim();
    const namaValid = validasiNama();
    const emailValid = validasiEmail();
    const prodiValid = validasiProdi();
    const setujuValid = validasiSetuju();
    const valid = nimValid && namaValid && emailValid && prodiValid && setujuValid;

    if (!valid) {
        form.querySelector(".is-invalid")?.focus();
        return;
    }

    dataMahasiswa.push({
        nim: inputNim.value.trim(),
        nama: inputNama.value.trim(),
        email: inputEmail.value.trim(),
        prodi: selectProdi.value
    });

    renderData();
    form.reset();
    [inputNim, inputNama, inputEmail, selectProdi, checkboxSetuju].forEach(hapusError);
    inputNim.focus();
});

function renderData() {
    daftar.textContent = "";

    if (dataMahasiswa.length === 0) {
        const pesan = document.createElement("p");
        pesan.classList.add("empty");
        pesan.textContent = "Belum ada mahasiswa yang mendaftar.";
        daftar.append(pesan);
    }

    dataMahasiswa.forEach((item) => {
        const card = document.createElement("article");
        card.classList.add("card-mahasiswa");

        const nama = document.createElement("h3");
        nama.textContent = item.nama;

        const detail = document.createElement("p");
        detail.textContent = `${item.nim} | ${item.email} | ${item.prodi}`;

        const tombolHapus = document.createElement("button");
        tombolHapus.type = "button";
        tombolHapus.textContent = "Hapus";
        tombolHapus.classList.add("btn-hapus");
        tombolHapus.dataset.action = "hapus";
        tombolHapus.dataset.id = item.nim;
        tombolHapus.setAttribute("aria-label", `Hapus data ${item.nama}`);

        card.append(nama, detail, tombolHapus);
        daftar.append(card);
    });

    totalMahasiswa.textContent = dataMahasiswa.length;
}

// Event delegation untuk tombol hapus yang dibuat secara dinamis.
daftar.addEventListener("click", (event) => {
    const tombol = event.target.closest("[data-action='hapus']");
    if (!tombol) return;

    const index = dataMahasiswa.findIndex((item) => item.nim === tombol.dataset.id);
    if (index !== -1) {
        dataMahasiswa.splice(index, 1);
        renderData();
    }
});

// Validasi ketika pengguna meninggalkan input atau mengubah pilihan.
inputNim.addEventListener("blur", validasiNim);
inputNama.addEventListener("blur", validasiNama);
inputEmail.addEventListener("blur", validasiEmail);
selectProdi.addEventListener("change", validasiProdi);
checkboxSetuju.addEventListener("change", validasiSetuju);

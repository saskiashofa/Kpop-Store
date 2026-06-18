let keranjang = [];
let total = 0;

function tambahKeranjang(nama, harga) {
  const ada = keranjang.find((item) => item.nama === nama);
  if (ada) {
    Swal.fire({
      icon: "warning",
      title: "Oops... produk sudah ada!",
      text: "Produk yang kamu pilih sudah ada dalam keranjang!",
    });
  } else {
    keranjang.push({ nama, harga });
    total += harga;
    updateKeranjang();
    Swal.fire({
      icon: "success",
      title: "Berhasil!",
      text: `${nama} telah ditambahkan ke keranjang.`,
    });
  }
}

function hapusProduk(nama) {
  Swal.fire({
    title: "Apakah kamu yakin?",
    showCancelButton: true,
    confirmButtonText: "Yakin",
    confirmButtonColor: "maroon",
    cancelButtonText: "Batal",
    cancelButtonColor: "#71b696ff",
  }).then((result) => {
    if (result.isConfirmed) {
      const index = keranjang.findIndex((p) => p.nama === nama);
      if (index !== -1) {
        total -= keranjang[index].harga;
        keranjang.splice(index, 1);
        updateKeranjang();
      }
      Swal.fire("Cancel!", `${nama} telah dibatalkan.`, "success");
    }
  });
}

function updateKeranjang() {
  document.getElementById(
    "totalHarga"
  ).textContent = `Total : Rp ${total.toLocaleString("id-ID")}`;

  const list = document.getElementById("listKeranjang");
  list.innerHTML = "";

  keranjang.forEach((item) => {
    const li = document.createElement("li");
    li.classList.add("item-keranjang");
    li.innerHTML = `
      <span class="nama-produk">${item.nama}</span>
      <span class="harga-produk">Rp ${item.harga.toLocaleString("id-ID")}</span>
      <button class="hapus-btn" onclick="hapusProduk('${
        item.nama
      }')">Batalkan</button>
    `;
    list.appendChild(li);
  });
}

function filterProduk(grup) {
  const cards = document.querySelectorAll(".card");
  const buttons = document.querySelectorAll(".btn");

  buttons.forEach((btn) => btn.classList.remove("aktif"));
  event.target.classList.add("aktif");

  cards.forEach((card) => {
    if (grup === "all" || card.dataset.grup === grup) {
      card.style.display = "block";
    } else {
      card.style.display = "none";
    }
  });
}

function toggleSidebar() {
  if (window.innerWidth <= 768) {
    document.body.classList.toggle('mobile-sidebar-open');
  } else {
    document.body.classList.toggle('sidebar-collapsed');
  }
}

function applySparepartPrice() {
  const sel = document.getElementById('servis-sparepart');
  const opt = sel.options[sel.selectedIndex];
  const hargaPart = Number(opt?.getAttribute('data-harga') || 0);
  const inputBiaya = document.getElementById('servis-biaya');
  if (inputBiaya) {
    inputBiaya.value = hargaPart > 0 ? hargaPart + 100000 : 150000;
  }
}

function autofillPelanggan(sel) {
  const opt = sel.options[sel.selectedIndex];
  const namaInput = document.getElementById('servis-nama-pelanggan');
  const hpInput = document.getElementById('servis-hp-pelanggan');
  if (opt.value !== "") {
    namaInput.value = opt.getAttribute('data-nama');
    hpInput.value = opt.getAttribute('data-hp');
  } else {
    namaInput.value = '';
    hpInput.value = '';
  }
}
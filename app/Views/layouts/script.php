<!-- Pustaka SweetAlert2 via CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.25/dist/sweetalert2.all.min.js"></script>

<script>
    function formatRupiah(element) {
        let angkaMurni = element.value.replace(/[^0-9]/g, '');
        if (angkaMurni) {
            element.value = 'Rp ' + formatRibuan(angkaMurni);
        } else {
            element.value = '';
        }
    }
    
    function formatRibuan(angka) {
        let numberString = angka.toString();
        let sisa = numberString.length % 3;
        let rupiah = numberString.substr(0, sisa);
        let ribuan = numberString.substr(sisa).match(/\d{3}/g);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        return rupiah;
    }

    // SweetAlert2 
    <?php if (session()->getFlashdata('success')): ?>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?= session()->getFlashdata('success') ?>',
            timer: 3000,
            showConfirmButton: false
        });
    <?php endif; ?>
    
    <?php if (session()->getFlashdata('errors')): ?>
        <?php $errorMessages = implode('<br>', session()->getFlashdata('errors')); ?>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: '<?= $errorMessages ?>',
                confirmButtonColor: '#007bff'
            });
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= session()->getFlashdata('error') ?>',
            confirmButtonColor: '#007bff'
        });
    <?php endif; ?>
    
    function konfirmasiHapus(id, namaProduk) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: `Produk "${namaProduk}" akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `/products/delete/${id}`;
            }
        });
    }
    
    function prosesSimpanDataBarang(event) {
        event.preventDefault(); 
        const form = document.getElementById('formTambahProduk');
        const inputHarga = document.getElementById('inputHarga');
        const angkaClean = inputHarga.value.replace(/[^0-9]/g, '');
        inputHarga.value = angkaClean;

        
        Swal.fire({
            title: 'Menyimpan Data...',
            text: 'Mohon tunggu, sistem sedang memproses data.',
            allowOutsideClick: false, 
            allowEscapeKey: false,    
            allowEnterKey: false,     
            showConfirmButton: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        form.submit();
    }


    // =========================================================
    // MODAL EDIT 
    // =========================================================
    function bukaModalEdit(id, name, category, price, stock) {
        // Konversi harga dari database ke format tampilan Rp
        let hargaFormat = 'Rp ' + formatRibuan(Math.round(price));

        Swal.fire({
            title: '📝 Edit Data & Gambar Produk',
            html: `
                <form id="formEditProduk" action="/products/update/${id}" method="POST" enctype="multipart/form-data" style="display:flex; flex-direction:column; gap:12px; text-align:left;">
                    <?= csrf_field() ?>
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Nama Produk</label>
                        <input type="text" name="name" class="input-control" value="${name}" required style="width:100%;">
                    </div>
                    
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Kategori</label>
                        <input type="text" name="category" class="input-control" value="${category}" required style="width:100%;">
                    </div>
                    
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Harga</label>
                        <input type="text" name="price" id="editHarga" class="input-control" value="${hargaFormat}" onkeyup="formatRupiah(this)" required style="width:100%;">
                    </div>
                    
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Stok</label>
                        <input type="number" name="stock" class="input-control" value="${stock}" min="0" required style="width:100%;">
                    </div>
                    
                    <div>
                        <label style="font-size:12px; font-weight:600; color:#64748b;">Ganti Foto Produk (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="image" class="input-control" style="width:100%; padding:7px 10px;">
                    </div>
                </form>
            `,
            showCancelButton: true,
            confirmButtonColor: '#10b981',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Perbarui Data',
            cancelButtonText: 'Batal',
            focusConfirm: false,
            preConfirm: () => {
                const form = document.getElementById('formEditProduk');
                
                if (!form.checkValidity()) {
                    form.reportValidity();
                    return false; 
                }
               
                const inputHargaEdit = document.getElementById('editHarga');
                if (inputHargaEdit) {
                    const hargaMurni = inputHargaEdit.value.replace(/[^0-9]/g, '');
                    inputHargaEdit.value = hargaMurni; 
                }

                return true; 
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formEditProduk').submit();
            }
        });
    }





</script>


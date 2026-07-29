<?= $this->extend('layouts/template') ?>

<?= $this->section('content') ?>

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">📦 Modul Product Management Service</h1>
            
            <div class="btn-toolbar mb-2 mb-md-0">
                <form action="/products" method="GET">
                    <input type="text" name="keyword" placeholder="Cari nama atau kategori..." value="<?= esc($keyword) ?>">
                    <button type="submit">Cari</button>
                    <a href="/products"><button type="button">Reset</button></a>
                </form>
            </div>
          
        </div>
        
        <div class="table-responsive small">

    <fieldset>
        <form id="formTambahProduk" action="/products/store" method="POST" enctype="multipart/form-data" onsubmit="prosesSimpanDataBarang(event)">
            <?= csrf_field() ?>
            
            <div class="form-group-container">
                
                <div class="form-group w-name">
                    <label for="name">Nama Produk</label>
                    <input type="text" name="name" class="input-control" placeholder="Contoh: Kopi Susu Gula Aren" value="<?= old('name') ?>" required>
                </div>
                
                <div class="form-group w-category">
                    <label for="category">Kategori</label>
                    <input type="text" name="category" class="input-control" placeholder="Minuman / Makanan" value="<?= old('category') ?>" required>
                </div>
                
                <div class="form-group w-price">
                    <label for="inputHarga">Harga</label>
                    <input type="text" name="price" id="inputHarga" class="input-control" placeholder="Rp 0" onkeyup="formatRupiah(this)" required>
                </div>
                
                <div class="form-group w-stock">
                    <label for="stock">Stok</label>
                    <input type="number" name="stock" class="input-control" placeholder="0" min="0" value="<?= old('stock') ?>" required>
                </div>
                
                <div class="form-group w-file">
                    <label for="image">Foto Produk</label>
                    <input type="file" name="image" class="input-control" style="padding: 7px 10px;">
                </div>
                
                <button type="submit" style="background-color: #28a745; height: 41px; padding: 0 24px;">Simpan Produk</button>
            </div>
        </form>

        <!-- Pesan Eror Validasi jika ada -->
        <?php if (session()->getFlashdata('errors')): ?>
            <ul class="error">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </fieldset>

    <!-- Tabel Tampil Data -->
    <table>
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td>
                            <?php if ($p['image'] && file_exists(ROOTPATH . 'public/uploads/' . $p['image'])): ?>
                                <img src="/uploads/<?= $p['image'] ?>" class="img-preview" alt="Gambar">
                            <?php else: ?>
                                <small style="color: #999;">No Image</small>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($p['name']) ?></td>
                        <td><?= esc($p['category']) ?></td>
                        <td>Rp <?= number_format($p['price'], 2, ',', '.') ?></td>
                        <td><?= esc($p['stock']) ?></td>
                        <td>
                            <button class="btn-delete" onclick="konfirmasiHapus('<?= $p['id'] ?>', '<?= esc($p['name']) ?>')">Hapus</button>
                            <button type="button" class="btn-edit" onclick="bukaModalEdit('<?= $p['id'] ?>', '<?= esc($p['name'], 'js') ?>', '<?= esc($p['category'], 'js') ?>', '<?= $p['price'] ?>', '<?= $p['stock'] ?>')">Edit</button>
                        </td>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" style="text-align: center; color: #999;">Data produk kosong atau tidak ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
        </div>
        
    </main>
     

<?= $this->endSection() ?>
<h1>Produk</h1>
<table border="1" width="100%" cellpadding="10" cellspacing="0">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>
    <tr>
        <td>1</td>
        <td>Laptop</td>
        <td>Rp 10.000.000</td>
        <td>
            <a href="<?= base_url('produk/edit/1'); ?>" style="color: blue; text-decoration: none; margin-right: 10px;">
            <b>[ Edit ]</b>
        </a>
        
        <a href="<?= base_url('produk/delete/1'); ?>" 
           style="color: red; text-decoration: none;" 
           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
            <b>[ Hapus ]</b>
        </a>
        </td>
    </tr>
    <tr>
        <td>2</td>
        <td>Handphone</td>
        <td>Rp 8.000.000</td>
        <td>
            <a href="<?= base_url('produk/edit/1'); ?>" style="color: blue; text-decoration: none; margin-right: 10px;">
            <b>[ Edit ]</b>
        </a>
        
        <a href="<?= base_url('produk/delete/1'); ?>" 
           style="color: red; text-decoration: none;" 
           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
            <b>[ Hapus ]</b>
        </a>
        </td>
    </tr>
    <tr>
        <td>3</td>
        <td>Tv</td>
        <td>Rp 5.000.000</td>
        <td>
            <a href="<?= base_url('produk/edit/1'); ?>" style="color: blue; text-decoration: none; margin-right: 10px;">
            <b>[ Edit ]</b>
        </a>
        
        <a href="<?= base_url('produk/delete/1'); ?>" 
           style="color: red; text-decoration: none;" 
           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
            <b>[ Hapus ]</b>
        </a>
        </td>
    </tr>
    <tr>
        <td>4</td>
        <td>Radio</td>
        <td>Rp 500.000</td>
        <td>
           <a href="<?= base_url('produk/edit/1'); ?>" style="color: blue; text-decoration: none; margin-right: 10px;">
            <b>[ Edit ]</b>
        </a>
        
        <a href="<?= base_url('produk/delete/1'); ?>" 
           style="color: red; text-decoration: none;" 
           onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
            <b>[ Hapus ]</b>
        </a>
        </td>
    </tr>
</table>
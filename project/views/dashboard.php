<?php
// Contoh pemakaian function helper (Latihan 2): formatRupiah, hitungDiskon, hitungTotal, ringkasTeks
$produk = [
    ['nama' => 'Buku PHP Dasar',  'harga' => 85000,  'jumlah' => 2],
    ['nama' => 'Flashdisk 64 GB', 'harga' => 120000, 'jumlah' => 1],
    ['nama' => 'Keyboard Mini',   'harga' => 250000, 'jumlah' => 1],
];
$deskripsi = 'Aplikasi ini adalah hasil refactoring CRUD menjadi struktur modular: konfigurasi terpisah, template bersama, helper, modul fitur, dan router dengan whitelist rute sehingga setiap halaman mudah dipelihara.';
?>
<section>
    <h2>Dashboard</h2>
    <p><?= e(ringkasTeks($deskripsi, 120)) ?></p>

    <h3>Contoh Keranjang Belanja (diskon 10%)</h3>
    <table>
        <tr><th>Produk</th><th>Harga</th><th>Jumlah</th><th>Total</th><th>Diskon</th><th>Bayar</th></tr>
        <?php $grand = 0; foreach ($produk as $p):
            $total  = hitungTotal($p['harga'], $p['jumlah']);
            $diskon = hitungDiskon($total);          // default 10%
            $bayar  = $total - $diskon;
            $grand += $bayar;
        ?>
        <tr>
            <td><?= e($p['nama']) ?></td>
            <td><?= formatRupiah($p['harga']) ?></td>
            <td><?= (int) $p['jumlah'] ?></td>
            <td><?= formatRupiah($total) ?></td>
            <td><?= formatRupiah($diskon) ?></td>
            <td><?= formatRupiah($bayar) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr><th colspan="5">Total pembayaran</th><th><?= formatRupiah($grand) ?></th></tr>
    </table>
</section>

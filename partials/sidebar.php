        <aside class="sidebar">
            <h2>Cari buku</h2>
            <form action="index.php" method="get" class="form-cari">
                <input type="hidden" name="kategori" value="<?= $kategoriTerpilih ?>">
                <input type="hidden" name="urut" value="<?= htmlspecialchars($urut) ?>">
                <label for="cari">Judul atau penulis</label>
                <input type="text" id="cari" name="cari"
                       value="<?= htmlspecialchars($kunci) ?>">
                <button type="submit">Cari</button>
            </form>

            <h2>Kategori</h2>
            <ul class="daftar-kategori">
                <li>
                    <a href="index.php" class="<?= $kategoriTerpilih === 0 ? "aktif" : "" ?>">
                        Semua kategori
                    </a>
                </li>
                <?php foreach ($kategori as $id => $nama): ?>
                    <li>
                        <a href="index.php?kategori=<?= $id ?>"
                           class="<?= $kategoriTerpilih === $id ? "aktif" : "" ?>">
                            <?= htmlspecialchars($nama) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <h2>Tampilan</h2>
            <p class="pilih-tema">
                <?php $dasar = array_filter(["kategori" => $kategoriTerpilih ?: null, "cari" => $kunci ?: null, "urut" => $urut]); ?>
                <a href="index.php?<?= http_build_query($dasar + ["tema" => "terang"]) ?>"
                   class="<?= $tema === "terang" ? "aktif" : "" ?>">Terang</a>
                <a href="index.php?<?= http_build_query($dasar + ["tema" => "gelap"]) ?>"
                   class="<?= $tema === "gelap" ? "aktif" : "" ?>">Gelap</a>
            </p>

            <h2>Ringkasan</h2>
            <ul class="ringkasan">
                <li><span>Judul terdaftar</span><strong><?= $ringkas["judul"] ?></strong></li>
                <li><span>Total stok</span><strong><?= $ringkas["stok"] ?></strong></li>
                <li><span>Kategori</span><strong><?= count($kategori) ?></strong></li>
            </ul>
        </aside>

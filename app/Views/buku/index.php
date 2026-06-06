<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="page-header">
    <div>
        <h1>Daftar Buku</h1>
    </div>
    <a href="<?= base_url('buku/tambah') ?>" class="btn btn-primary">Tambah Buku</a>
</div>

<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($buku_list)): ?>
                    <?php foreach ($buku_list as $i => $row): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= esc($row['judul']) ?></td>
                        <td><?= esc($row['penulis']) ?></td>
                        <td><?= esc($row['penerbit']) ?></td>
                        <td>
                            <span class="year-badge"><?= $row['tahun_terbit'] ?></span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="<?= base_url('buku/edit/' . $row['id']) ?>"
                                   class="btn btn-sm btn-secondary">Edit</a>
                                <a href="<?= base_url('buku/hapus/' . $row['id']) ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">Belum ada data buku.</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
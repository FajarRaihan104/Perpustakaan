<div class="container"> 
    <center> 
        <table> 
            <tr> 
                <td> 
                    <div class="table-responsive full-width"> 
                        <table class="table table-bordered table-striped table-hover" id="table-datatable">
                            <tr>
                                <th>No Pinjam</th>
                                <th>No Seri</th>
                                <th>Tanggal Pinjam</th>
                                <th>ID User</th>
                                <th>ID Buku</th>
                                <th>Tanggal Pengembalian</th>
                                <th>Status</th>
                                <th>Pilihan</th>
                            </tr>

                            <?php foreach ($pinjam as $p) { ?>
                                <tr>
                                    <td><?= $p['no_pinjam']; ?></td>
                                    <td><?= isset($p['no_seri']) ? $p['no_seri'] : '-'; ?></td>
                                    <td><?= $p['tgl_pinjam']; ?></td>
                                    <td><?= $p['id_user']; ?></td>
                                    <td><?= $p['id_buku']; ?></td>
                                    <td>
                                        <?= date('Y-m-d'); ?>
                                        <input type="hidden" name="tgl_pengembalian" value="<?= date('Y-m-d'); ?>">
                                    </td>

                                    <td>
                                        <?php if ($p['status'] == 'Pinjam') { ?>
                                            <span class="badge badge-success">Pinjam</span>
                                        <?php } else { ?>
                                            <span class="badge badge-danger">Kembali</span>
                                        <?php } ?>
                                    </td>
                                    
                                    <td nowrap>
                                        <a class="btn btn-sm btn-outline-info" href="<?= base_url('pinjam/ubahStatus/') . $p['id_buku'] . '/' . $p['no_pinjam']; ?>">
                                            <i class="fas fa-fw fa-edit"></i> Ubah Status
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                </td>
            </tr>
        </table>
    </center>
</div>
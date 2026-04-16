<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-body">

            <h2 class="text-center fw-bold mb-3">
                HISTORY REQUEST SERVICE
            </h2>
    <hr style="width:100px; border:2px solid #00bcd4; margin:auto;">

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-info">
            <tr>
                <th>No</th>
                <th>No Request</th>
                <th>Nama Karyawan</th>
                <th>Departemen</th>
                <th>Kategori</th>
                <th>Tanggal Request</th>
                <th>Durasi Pengerjaan</th>
                <th>Tanggal Selesai</th>
                <th>Keterangan Request</th>
                <th>Keterangan Pengerjaan</th>
                <th>IT Support</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($request)): ?>
                <?php $no=1; foreach($request as $r): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= !empty($r['no_request']) ? $r['no_request'] : '-'; ?></td>
                    <td><?= !empty($r['nama_karyawan']) ? $r['nama_karyawan'] : '-'; ?></td>
                    <td><?= !empty($r['departemen']) ? $r['departemen'] : '-'; ?></td>
                    <td><?= !empty($r['kategori']) ? $r['kategori'] : '-'; ?></td>
                    <td>
                        <?= !empty($r['created_date']) ? date('d-m-Y H:i:s', strtotime($r['created_date'])) : '-'; ?>
                    </td>

                    <td>
                        <?php
                            if(!empty($r['start_date']) && !empty($r['end_date'])){
                                echo date('d-m-Y H:i', strtotime($r['start_date'])) 
                                    . ' s/d ' . 
                                date('d-m-Y H:i', strtotime($r['end_date']));
                            } else {
                                echo '-';
                            }
                        ?>
                    </td>

                    <td>
                    <?= !empty($r['finished_date']) 
                        ? date('d-m-Y H:i', strtotime($r['finished_date'])) 
                        : '-' ?>
                    </td>

                    <td>
                        <?= !empty($r['keterangan_request']) ? $r['keterangan_request'] : '-' ?>
                        <?php if(isset($r['id_status']) && $r['id_status'] == 3): ?>
                            <br>
                            <small class="text-danger">
                                Alasan ditolak: <?= !empty($r['keterangan']) ? $r['keterangan'] : '-' ?>
                            </small>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php
                        if($r['id_status'] == 3){
                            echo '-'; // ditolak → ga ada pengerjaan
                        } else {
                            echo !empty($r['keterangan']) ? $r['keterangan'] : '-';
                        }
                        ?>
                    </td>

                    <td>
                        <?php
                        if(!empty($r['worked_by'])){
                            $it = $this->rm->get_nama_it($r['worked_by']);
                            echo !empty($it['nama_karyawan']) ? $it['nama_karyawan'] : '-';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>

                    <td>
                        <?php if($r['id_status'] == 1): ?>
                            <span class="badge bg-warning text-dark">Pending</span>

                        <?php elseif($r['id_status'] == 2): ?>
                            <span class="badge bg-primary">Diproses</span>

                        <?php elseif($r['id_status'] == 3): ?>
                            <span class="badge bg-danger">Ditolak</span>

                        <?php elseif($r['id_status'] == 4): ?>
                            <span class="badge bg-secondary">Selesai</span>

                        <?php elseif($r['id_status'] == 5): ?>
                            <span class="badge bg-success">Selesai</span>

                        <?php else: ?>
                            <span class="badge bg-dark">-</span>
                        <?php endif; ?>
                    </td ="text-center">

                <td class="text-center">

                <?php if($r['id_status'] == 4): ?>
                    <a href="<?= base_url('request_service/konfirmasi/'.$r['id_request']) ?>"
                    class="btn btn-success btn-sm"
                    onclick="return confirm('Yakin sudah selesai?')">
                    Konfirmasi
                    </a>

                <?php elseif($r['id_status'] == 5): ?>
                    <button class="btn btn-secondary btn-sm" disabled>
                        Selesai
                    </button>

                <?php else: ?>
                    -
                <?php endif; ?>

            </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center">Belum ada request</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
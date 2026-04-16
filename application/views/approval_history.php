<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-body">

            <h2 class="text-center fw-bold mb-3">
                HISTORY PENGERJAAN
            </h2>
    <hr style="width:120px; border:2px solid #00bcd4; margin:auto; margin-bottom:30px;">

    <a href="<?= base_url('index.php/approval/export_excel') ?>" class="btn btn-success mb-3">
        Export Excel
     </a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-info text-center">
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
            </tr>
        </thead>   
        <tbody>
            <?php if(!empty($approval_history)): ?>
                <?php $no=1; foreach($approval_history as $ah): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= !empty($ah['no_request']) ? $ah['no_request'] : '-'; ?></td>
                    <td><?= !empty($ah['nama_karyawan']) ? $ah['nama_karyawan'] : '-'; ?></td>
                    <td><?= !empty($ah['departemen']) ? $ah['departemen'] : '-'; ?></td>
                    <td><?= !empty($ah['kategori']) ? $ah['kategori'] : '-'; ?></td>
                    <td>
                        <?= !empty($ah['created_date']) ? date('d-m-Y H:i:s', strtotime($ah['created_date'])) : '-'; ?>
                    </td>

                    <td>
                        <?php
                            if(!empty($ah['start_date']) && !empty($ah['end_date'])){
                                echo date('d-m-Y H:i', strtotime($ah['start_date'])) 
                                    . ' s/d ' . 
                                date('d-m-Y H:i', strtotime($ah['end_date']));
                            } else {
                                echo '-';
                            }
                        ?>
                    </td>

                    <td>
                    <?= !empty($ah['finished_date']) 
                        ? date('d-m-Y H:i', strtotime($ah['finished_date'])) 
                        : '-' ?>
                    </td>

                    <td>
                        <?= !empty($ah['keterangan_request']) ? $ah['keterangan_request'] : '-' ?>
                        <?php if(isset($ah['id_status']) && $ah['id_status'] == 3): ?>
                            <br>
                            <small class="text-danger">
                                Alasan ditolak: <?= !empty($ah['keterangan']) ? $ah['keterangan'] : '-' ?>
                            </small>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php
                        if($ah['id_status'] == 3){
                            echo '-'; // ditolak → ga ada pengerjaan
                        } else {
                            echo !empty($ah['keterangan']) ? $ah['keterangan'] : '-';
                        }
                        ?>
                    </td>

                    <td>
                        <?php
                        if(!empty($ah['worked_by'])){
                            $it = $this->rm->get_nama_it($ah['worked_by']);
                            echo !empty($it['nama_karyawan']) ? $it['nama_karyawan'] : '-';
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>

                    <td>
                        <?php if($ah['id_status'] == 1): ?>
                            <span class="badge bg-warning text-dark">Pending</span>

                        <?php elseif($ah['id_status'] == 2): ?>
                            <span class="badge bg-primary">Diproses</span>

                        <?php elseif($ah['id_status'] == 3): ?>
                            <span class="badge bg-danger">Ditolak</span>

                        <?php elseif($ah['id_status'] == 4): ?>
                            <span class="badge bg-secondary">Selesai</span>

                        <?php elseif($ah['id_status'] == 5): ?>
                            <span class="badge bg-success">Selesai</span>

                        <?php else: ?>
                            <span class="badge bg-dark">-</span>
                        <?php endif; ?>
                    </td ="text-center">

                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" class="text-center">Belum ada keterangan pengerjaan</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
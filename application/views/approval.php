<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-body">

            <h2 class="text-center fw-bold mb-3">
                APPROVAL
            </h2>

            <hr style="width:120px; border:2px solid #00bcd4; margin:auto; margin-bottom:30px;">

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
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th width="250">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if(!empty($approval)): ?>
                            <?php $no=1; foreach($approval as $a): ?>
                            <tr>
                                <td class="text-center"><?= $no++ ?></td>
                                <td><?= $a['no_request'] ?></td>
                                <td><?= $a['nama_karyawan'] ?></td>
                                <td><?= $a['departemen'] ?></td>
                                <td><?= $a['kategori'] ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($a['tanggal_request'])) ?></td>
                                <td><?= $a['keterangan_request'] ?></td>

                                <!-- STATUS -->
                                <td class="text-center">
                                    <?php if($a['id_status']==1): ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php elseif($a['id_status']==2): ?>
                                        <span class="badge bg-primary">Diproses</span>
                                    <?php elseif($a['id_status']==4): ?>
                                        <span class="badge bg-success">Selesai</span>
                                    <?php elseif($a['id_status']==3): ?>
                                        <span class="badge bg-danger">Ditolak</span>
                                    <?php endif; ?>
                                </td>

                                <!-- AKSI -->
                                <td class="text-center">

                                    <!-- PROSES -->
                                    <a href="<?= base_url('approval/proses/'.$a['id_request']) ?>"
                                       class="btn btn-primary btn-sm mb-1"
                                       <?= ($a['id_status'] != 1) ? 'style="pointer-events:none; opacity:0.6;"' : '' ?>>
                                       Proses
                                    </a>

                                    <!-- SELESAI -->
                                    <!-- <a href="<?= base_url('approval/selesai/'.$a['id_request']) ?>"
                                       class="btn btn-success btn-sm mb-1"
                                       <?= ($a['id_status'] != 2) ? 'style="pointer-events:none; opacity:0.6;"' : '' ?>>
                                       Selesai
                                    </a> -->

                                     <button type="button"
                                        class="btn btn-success btn-sm mb-1"
                                        onclick="setIdPenyelesaian(<?= $a['id_request'] ?>)"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalSelesai"
                                        <?= ($a['id_status'] != 2) ? 'disabled' : '' ?>>
                                        Selesai
                                    </button>

                                    <!-- TOLAK -->
                                    <button type="button"
                                        class="btn btn-danger btn-sm mb-1"
                                        onclick="setId(<?= $a['id_request'] ?>)"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalTolak"
                                        <?= ($a['id_status'] != 1) ? 'disabled' : '' ?>>
                                        Tolak
                                    </button>

                                      <!-- TOLAK -->
                                    <button type="button"
                                        class="btn btn-warning btn-sm mb-1"
                                        onclick="setIdAsign(<?= $a['id_request'] ?>)"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalAsign"
                                        <?= ($a['worked_by'] != $this->session->userdata['id_karyawan']) ? 'disabled' : '' ?>>
                                        Asign
                                    </button>
                                 

                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="text-center text-muted">Belum ada data approval</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>


<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalTolak" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- FORM WAJIB DI SINI -->
      <form method="post" action="<?= base_url('approval/tolak') ?>">

        <div class="modal-header">
          <h5 class="modal-title">Alasan Penolakan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <!-- INI KUNCI MASALAH KAMU -->
          <input type="hidden" name="id_request" id="id_request">

          <div class="mb-3">
            <label>Alasan</label>
            <textarea name="alasan" class="form-control" required></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <!-- INI HARUS SUBMIT -->
          <button type="submit" class="btn btn-danger">Tolak</button>
        </div>

      </form>

    </div>
  </div>
</div>


<!-- ================= MODAL ================= -->
<div class="modal fade" id="modalSelesai" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- FORM WAJIB DI SINI -->
      <form method="post" action="<?= base_url('approval/selesai') ?>">

        <div class="modal-header">
          <h5 class="modal-title">Ulasan Pengerjaan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <!-- INI KUNCI MASALAH KAMU -->
          <input type="hidden" name="idRequest" id="idRequest">

          <div class="mb-3">
            <label>Alasan</label>
            <textarea name="alasan" class="form-control" required></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <!-- INI HARUS SUBMIT -->
          <button type="submit" class="btn btn-primary">Penyelesaian</button>
        </div>

      </form>

    </div>
  </div>
</div>

  <!-- ================= MODAL ================= -->
<div class="modal fade" id="modalAsign" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- FORM WAJIB DI SINI -->
      <form method="post" action="<?= base_url('approval/asign') ?>">

        <div class="modal-header">
          <h5 class="modal-title">Ulasan Pengerjaan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <!-- INI KUNCI MASALAH KAMU -->
          <input type="hidden" name="idRequestAsign" id="idRequestAsign">

          <div class="mb-3">
            <label>PIC</label>
            <select name="asign" id="asign" class="form-control">
              <option value="">-- Pilih Karyawan --</option>
              <?php foreach($teams as $key){?>
              <option value="<?php echo $key['id']?>"><?php echo $key['nama_karyawan']?></option>
              <?php }?>
              
          </select>
          </div>

          <div class="mb-3">
            <label>Alasan</label>
            <textarea name="alasan" class="form-control" required></textarea>
          </div>

        </div>

        <div class="modal-footer">
          <!-- INI HARUS SUBMIT -->
          <button type="submit" class="btn btn-primary">Penyelesaian</button>
        </div>

      </form>

    </div>
  </div>
</div>
<script>
function setId(id){
    document.getElementById('id_request').value = id;
}
</script>
<script>
function setIdPenyelesaian(id){
    document.getElementById('idRequest').value = id;
}
</script>

<script>
function setIdAsign(id){
    document.getElementById('idRequestAsign').value = id;
}
</script>
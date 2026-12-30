<div class="container-xl">
    <div class="row">
      <div class="card mb-1">
        <div class="card-body p-1">
          <table class="table table-bordered font-kecil">
            <tr>
              <td class="p-2">Di Input :</td>
              <td class="p-2"><?= datauser($data['user_add']).' - '.$data['dept_id'] ?></td>
            </tr>
          </table>
        </div>
      </div>
      <div class="col-6">
        <div class="card">
          <div class="card-header p-1 text-center">
            <div class="text-center w-100 bg-red-lt">
              <h5 class="m-0 p-0 text-black">Sampling Verifikator</h5>
            </div>
          </div>
          <div class="card-body p-2">
            <?php if($data['hasil_sampling1']==0){ ?>
              Sample Not Found
            <?php }else{ ?>
              <table class="table table-bordered font-kecil">
                <tr>
                  <td class="p-1">Sample Oleh</td>
                  <td class="p-1"><?= datauser($data['user_sampling1']) ?></td>
                </tr>
                <tr>
                  <td class="p-1">Pada</td>
                  <td class="p-1"><?= $data['tgl_sampling1'] ?></td>
                </tr>
                <tr>
                  <td class="p-1">Hasil Sample</td>
                  <td class="p-1"><?php if($data['hasil_sampling1']==1){ echo "<span class='badge bg-green text-green-fg'>Sesuai</span>"; }else{ echo "<span class='badge bg-red text-red-fg'>Tidak Sesuai</span>";  } ?></td>
                </tr>
                <tr>
                  <td class="p-1">Kategori</td>
                  <td class="p-1"><?= getkodeerrorsampling($data['error_sampling1']) ?></td>
                </tr>
                <tr>
                  <td class="p-1">Keterangan</td>
                  <td class="p-1"><?= $data['ket_sampling1'] ?></td>
                </tr>
                <tr>
                  <td class="p-1">Evidence</td>
                  <td class="p-1">
                    <?php $fotodulu = FCPATH . 'assets/image/doksample/' . $data['filefoto1']; if (file_exists($fotodulu) && $data['filefoto1']!=NULL) {  ?>
                      <img id="imagePreview" alt="<?= $data['filefoto1'] ?>" src="<?= base_url() . 'assets/image/doksample/' . $data['filefoto1']; ?>" alt="Preview" style="max-width: 100%; margin-top: 10px; border-radius: 5px;">
                    <?php } ?>
                  </td>
                </tr>
              </table>
            <?php } ?>
          </div>
        </div>
      </div>
      <div class="col-6">
        <div class="card">
          <div class="card-header p-1 text-center">
            <div class="text-center w-100 bg-green-lt">
              <h5 class="m-0 p-0 text-black">Sampling KAP</h5>
            </div>
          </div>
          <div class="card-body p-2">
            <?php if($data['hasil_sampling2']==0){ ?>
              Sample Not Found
            <?php }else{ ?>
              <table class="table table-bordered font-kecil">
                <tr>
                  <td class="p-1">Sample Oleh</td>
                  <td class="p-1"><?= datauser($data['user_sampling2']) ?></td>
                </tr>
                <tr>
                  <td class="p-1">Pada</td>
                  <td class="p-1"><?= $data['tgl_sampling2'] ?></td>
                </tr>
                <tr>
                  <td class="p-1">Hasil Sample</td>
                  <td class="p-1"><?php if($data['hasil_sampling2']==1){ echo "<span class='badge bg-green text-green-fg'>Sesuai</span>"; }else{ echo "<span class='badge bg-red text-red-fg'>Tidak Sesuai</span>";  } ?></td>
                </tr>
                <tr>
                  <td class="p-1">Kategori</td>
                  <td class="p-1"><?= getkodeerrorsampling($data['error_sampling2']) ?></td>
                </tr>
                <tr>
                  <td class="p-1">Keterangan</td>
                  <td class="p-1"><?= $data['ket_sampling2'] ?></td>
                </tr>
                <tr>
                  <td class="p-1">Evidence</td>
                  <td class="p-1">
                    <?php $fotodulu = FCPATH . 'assets/image/doksample/' . $data['filefoto2']; if (file_exists($fotodulu) && $data['filefoto2']!=NULL) {  ?>
                      <img id="imagePreview" alt="<?= $data['filefoto2'] ?>" src="<?= base_url() . 'assets/image/doksample/' . $data['filefoto2']; ?>" alt="Preview" style="max-width: 100%; margin-top: 10px; border-radius: 5px;">
                    <?php } ?>
                  </td>
                </tr>
              </table>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>
</div>
<div class="modal-footer py-1">
    <button type="button" class="btn btn-sm me-auto" data-bs-dismiss="modal">Close/Batal</button>
</div>
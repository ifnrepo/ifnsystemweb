<div class="container-xl">
  <?php $ke = $msn==1 ? 'simpansamplingkapmsn' : 'simpansamplingkap'; ?>
    <form id="uploadFormo" action="<?= base_url().'opname/'.$ke.'/'.$page.'/'.$head ?>" method="post" enctype="multipart/form-data">
        <input type="text" id="id" name="id" class="hilang" value="<?= $id ?>">
        <input type="text" id="page" name="page" class="hilang" value="<?= $page ?>">
        <input type="text" id="idhead" name="idhead" class="hilang" value="<?= $head ?>">
        <div class="row px-5 mb-1">
          <label class="col-3 col-form-label font-kecil">Sampling Noted</label>
          <div class="col">
            <select name="hasil_sampling2" id="hasil_sampling2" class="form-control form-select">
              <option value="">-- Pilih --</option>
              <option value="1" <?php if($data['hasil_sampling2']==1){ echo "selected"; } ?>>Sesuai</option>
              <option value="2" <?php if($data['hasil_sampling2']==2){ echo "selected"; } ?>>Tidak Sesuai</option>
            </select>
          </div>
        </div>
        <?php $tampil = $data['hasil_sampling2']==2 ? '' : 'hilang';  ?>
        <div class="row px-5 mb-1 <?= $tampil ?>" id="jenistidaksesuai">
          <label class="col-3 col-form-label font-kecil">Jenis KetidakSesuaian</label>
          <div class="col">
            <select name="error_sampling2" id="error_sampling2" class="form-control form-select">
              <option value="">-- Pilih --</option>
              <?php foreach($dataerror->result_array() as $dataerr): ?>
                  <option value="<?= $dataerr['id'] ?>" <?php if($data['error_sampling2']==$dataerr['id']){ echo "selected"; } ?>><?= $dataerr['keterangan_error'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="row px-5">
          <label class="col-3 col-form-label font-kecil">Keterangan</label>
          <div class="col">
            <textarea name="ket_sampling2" id="ket_sampling2" class="form-control" rows="4"><?= $data['ket_sampling2'] ?></textarea>
          </div>
        </div>
        <?php $fotodulu = FCPATH . 'assets/image/doksample/' . $data['filefoto2']; if (file_exists($fotodulu) && $data['filefoto2']!=NULL) {  ?>
        <hr class="mx-0 my-1">
        <label class="form-check font-kecil mb-1">
            <input class="form-check-input" type="checkbox" name="hapusfoto" id="hapusfoto">
            <span class="form-check-label">Hapus Foto</span>
        </label>
        <?php } ?>
        <hr class="mx-0 my-1">
        <div class="form-group p-2 mb-1">
            <label>Foto</label>
            <input type="file" name="dok" id="photoInput" class="form-control-file" accept="image/*;capture=camera">
        </div>
        <?php 
        if (file_exists($fotodulu) && $data['filefoto2']!=NULL) {  ?>
          <img id="imagePreview" src="<?= base_url() . 'assets/image/doksample/' . $data['filefoto2']; ?>" alt="Preview" style="max-width: 100%; margin-top: 10px; border-radius: 5px;">
        <?php }else{ ?>
          <img id="imagePreview" src="#" alt="Preview" style="display:none; max-width: 100%; margin-top: 10px; border-radius: 5px;">
        <?php } ?>
    </form>
</div>
<div class="modal-footer py-1">
    <button type="button" class="btn btn-sm me-auto" data-bs-dismiss="modal">Close/Batal</button>
    <button type="button" class="btn btn-sm btn-primary" id="simpanfoto">Simpan</button>
</div>
<script>
$(document).ready(function() {
  // 1. Live Image Preview before uploading
  $('#photoInput').change(function() {
    const file = this.files[0];
    if (file) {
      let reader = new FileReader();
      reader.onload = function(event) {
        $('#imagePreview').attr('src', event.target.result).show();
      }
      reader.readAsDataURL(file);
    }
  });
  $("#hasil_sampling2").change(function(){
    var akses = $(this).val();
    if(akses==2){
      $("#jenistidaksesuai").removeClass('hilang');
    }else{
      $("#jenistidaksesuai").addClass('hilang');
    }
  })
  $("#simpanfoto").click(function(){
    if($("#hasil_sampling2").val()==''){
      pesan('Pilih Hasil Sampling','info');
      return false;
    }
    if($("#hasil_sampling2").val()=='2' && $("#error_sampling2").val()==''){
      pesan('Pilih Jenis KetidakSesuaian','info');
      return false;
    }
    document.getElementById('uploadFormo').submit();
  })
  $("#hapusfoto").change(function(){
    var stat = $('#hapusfoto').is(':checked');
    if(stat){
      $("#imagePreview").addClass('hilang');
    }else{
      $("#imagePreview").removeClass('hilang');
    }
  })

  // 2. AJAX Form Submission
//   $('#uploadFormo').on('submit', function(e) {
//     alert('CEKCK');
//     e.preventDefault();

//     var formData = new FormData(this);
//     $.ajax({
//       url: "<?= base_url('opname/simpansampling') ?>", // Update to your controller/method
//       type: "POST",
//       data: formData,
//       dataType: "JSON",
//       processData: false, // Required for file upload
//       contentType: false, // Required for file upload
//       beforeSend: function() {
//         $('#simpanfoto').text('Uploading...').attr('disabled', true);
//       },
//       success: function(response) {
//         // $('#btnSave').text('Upload').attr('disabled', false);
        
//         if (response.status === true) {
//           alert('Upload successful!');
//         //   $('#uploadModal').modal('hide');
//         //   $('#uploadForm')[0].reset();
//         //   $('#imagePreview').hide();
//           // Optional: reload your DataTable or append to your list here
//         } else {
//           alert('Error: ' + response.message);
//         }
//       },
//       error: function(xhr, status, error) {
//         // $('#btnSave').text('Upload').attr('disabled', false);
//         alert('AJAX Error: ' + error);
//       }
//     });
//   });
});
</script>
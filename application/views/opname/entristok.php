<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<div class="page-header d-print-none m-2">
    <div class="container-xl">
        <div class="row g-0 d-flex align-items-between">
            <div class="col-md-6">
                <div class="page-pretitle pl-2">
                    Entry Data Periode <span class><?= tglmysql($detailperiode['tgl']) ?></span>
                </div>
                <h2 class="page-title px-2">
                    Data Stok Taking
                </h2>
            </div>
            <div class="col-md-6 d-flex justify-content-end" style="text-align: right;">
                <a href="<?= base_url() . 'opname/entrydata'; ?>" style="height: 38px;" class="btn btn-primary btn-sm ml-1"><i class="fa fa-arrow-left"></i><span class="ml-1">Kembali </span></a>
            </div>
        </div>
    </div>
</div>
<div class="page-body mt-0">
    <input type="text" id="pages" value="<?= $this->uri->segment(4); ?>" class="hilang">
    <div class="container-xl">
        <div class="card">
            <div class="card-body p-2">
                <div class="card card-active mb-2">
                    <div class="card-body p-2">
                        <div class="row">
                            <div class="col-12 col-md-4">
                                <div class="row">
                                    <label class="col-3 col-form-label font-kecil font-bold">Departemen</label>
                                    <div class="col mb-1">
                                        <input type="text" name="id" id="id" value="<?= $header['id'] ?>" class="hilang">
                                        <input type="text" name="deptid" id="deptid" value="<?= $header['dept_id'] ?>" class="hilang">
                                       <input type="text" name="namadept" id="namadept" class="form-control btn-flat font-bold font-kecil" value="<?= $header['departemen'] ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col-3 col-form-label font-kecil font-bold">Sub Lokasi</label>
                                    <div class="col mb-1">
                                        <input type="text" name="namadept" id="namadept" class="form-control btn-flat font-bold font-kecil" value="<?= $header['nama_lokasi'].' ( '.$header['kode_lokasi'].' )' ?>">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-5 mb-1">
                                <table class="table table-bordered m-0">
                                    <thead class="bg-primary-lt">
                                        <tr>
                                            <th class="bg-orange-lt text-center text-black" colspan="3"><span class="text-black">Rekap Dokumen</span></th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody">
                                        <?php $pembagi = $header['item']==0 ? 1 : $header['item']; ?>
                                        <?php $persenverif = rupiah($header['persen_verif'],0); ?>
                                        <?php $persenrilis = rupiah($header['persen_rilis'],0); ?>
                                        <?php $persensampling = rupiah($header['persen_sampling'],0); ?>
                                        <tr>
                                            <?php $pcs = $header['pcs']==0 ? '0' : rupiah($header['pcs'],2); $kgs = $header['kgs']==0 ? '0' : rupiah($header['kgs'],2); ?>
                                            <td class="font-kecil"><?= $pcs ?> Pcs</td>
                                            <td class="font-kecil">Input : <span class="text-cyan font-bold"><?= rupiah($header['item'],0) ?> Item</span></td>
                                            <td class="font-kecil">Verifikasi 1 : <span class="text-cyan font-bold"><?= rupiah($header['item_verif'],0) ?> Item</span> (<?= round(($header['item_verif']/$pembagi)*100,0).'% / '.$persenverif.'%'  ?>) <span class="text-pink"></span></td>
                                        </tr>
                                        <tr>
                                            <td class="font-kecil"><?= $kgs ?> Kgs</td>
                                            <td class="font-kecil">Sampling : </td>
                                            <td class="font-kecil">Verifikasi 2 : <span class="text-cyan font-bold"><?= rupiah($header['item_rilis'],0) ?> Item</span> (<?= round(($header['item_rilis']/$pembagi)*100,0).'% / '.$persenrilis.'%'  ?>)</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-12 col-md-3">
                                <span class="font-kecil text-pink <?php if($this->session->userdata('periodeopname')!=''){ echo "hilang"; } ?>">Periode Stok Opname belum dipilih !</span>
                                <input type="text" name="periode" id="periode" class="hilang" value="<?= $this->session->userdata('periodeopname') ?>">
                                <textarea name="carientri" id="carientri" class="form-control font-kecil" placeholder="Cari PO, Insno, Spek Barang ..."><?= $this->session->userdata('cari-entri'); ?></textarea>
                                <div class="d-flex">
                                    <a href="#" class="btn btn-sm btn-success form-control mt-1" id="caridataentry">Cari</a>
                                    <a href="#" class="btn btn-sm btn-danger form-control mt-1 w-25" id="resetdataentry">Reset</a>
                                </div>
                            </div>
                        </div>
                        <hr class="m-1">
                        <div class="font-kecil float-left">
                            <?php $kolomsampling1 = $header['status']<=1 ? $header['item_sampling1'] : $header['item_sampling2']; ?>
                            Sampling Verifikasi 1 : <span class="text-cyan font-bold"><?= rupiah($header['item_sampling1'],0) ?> Item</span> (<?= round(($header['item_sampling1']/$pembagi)*100,0).'% / '.$persensampling.'%'  ?>)<br>
                            Sampling Verifikasi 2 : <span class="text-cyan font-bold"><?= rupiah($header['item_sampling2'],0) ?> Item</span> (<?= round(($header['item_sampling2']/$pembagi)*100,0).'% / '.$persensampling.'%'  ?>)
                        </div>
                        <div class="text-right">
                            <?php $disableverifikasi = (float) $header['persen_verif'] > (float) (round($header['item_verif']/$pembagi,2)*100) ? ' disabled' : ''; ?>
                            <?php $disableverifikasi2 = (float) $header['persen_sampling'] > (float) (round($header['item_sampling1']/$pembagi,2)*100) ? ' disabled' : ''; ?>
                            <?php $disablerilis = (float) $header['persen_rilis'] > (float) (round($header['item_rilis']/$pembagi,2)*100) ? ' disabled' : ''; ?>
                            <?php $disablerilis2 = (float) $header['persen_sampling'] > (float) (round($header['item_sampling2']/$pembagi,2)*100) ? ' disabled' : ''; ?>
                            <?php if($header['status']==0 && ($this->session->userdata('rolestokopname')==2 || $this->session->userdata('rolestokopname')==99)): ?>
                                <a href="#" data-href="<?= base_url().'opname/selesaiinput/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$header['id'] ?>" class="btn btn-sm btn-warning btn-flat mt-1" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Akan menyelesaikan input stok opname ini, Data tidak bisa diedit kembali"><span class="text-black">Input Data Selesai</span></a>
                            <?php elseif($header['status']==1): ?>
                                <?php if($this->session->userdata('rolestokopname')==2 || $this->session->userdata('rolestokopname')==99): ?>
                                    <a href="#" data-href="<?= base_url().'opname/batalinput/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$header['id'] ?>" class="btn btn-sm btn-danger btn-flat mt-1" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Akan merubah kembali status Stok agar bisa kembali di Edit"><span class="">Kembali Edit Data</span></a>
                                <?php endif; ?>
                                <?php if($this->session->userdata('rolestokopname')==3 || $this->session->userdata('rolestokopname')==99): ?>
                                    <a href="#" data-href="<?= base_url().'opname/selesaiverifikasi1/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$header['id'] ?>" class="btn btn-sm btn-info btn-flat mt-1 <?= $disableverifikasi.$disableverifikasi2 ?>" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Akan menyelesaikan Verifikasi stok opname ini, Data tidak bisa diedit kembali"><span class="">Selesai Verifikasi Data</span></a>
                                <?php endif; ?>
                            <?php elseif($header['status']==2 && ($this->session->userdata('rolestokopname')==4 || $this->session->userdata('rolestokopname')==99)): ?>
                                <?php if($this->session->userdata('rolestokopname')==99): ?>
                                    <a href="#" data-href="<?= base_url().'opname/batalverifikasi1/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$header['id'] ?>" class="btn btn-sm btn-danger btn-flat mt-1" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Akan merubah kembali status menjadi Selesai Input"><span class="">Kembali Verifikasi Data</span></a>
                                <?php endif; ?>
                                <a href="#" data-href="<?= base_url().'opname/selesairilis/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$header['id'] ?>" class="btn btn-sm btn-info btn-flat mt-1 <?= $disablerilis.$disablerilis2 ?>" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Akan menyelesaikan Verifikasi stok opname ini, Data tidak bisa diedit kembali"><span class="">Selesai Verifikasi KAP</span></a>
                            <?php elseif($this->session->userdata('rolestokopname')==99): ?>
                                <a href="#" data-href="<?= base_url().'opname/batalrilis/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$header['id'] ?>" class="btn btn-sm btn-danger btn-flat mt-1" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Akan merubah kembali status menjadi Selesai Input"><span class="">Kembali Verifikasi KAP</span></a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>  
                <hr class="m-1">
                <div class="row">
                    <div class="col-12 col-md-4 <?php if($header['status']!=0){ echo "hilang"; } ?>">
                        <div class="card card-active">
                            <div class="card-body p-2">
                                <h4 class="mb-2">Form Input Stok</h4>
                                <div id="form-cari">
                                    <hr class="m-1">
                                    <div class="d-flex justify-content-between m-2">
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" value="cariidbarang" name="radios-filter"  <?php if($this->session->userdata('sel-cari')=='barang'){ echo "checked"; } ?>>
                                            <span class="form-check-label font-kecil font-bold">ID Barang</span>
                                        </label>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" value="caripo" name="radios-filter" <?php if($this->session->userdata('sel-cari')=='insnopo'){ echo "checked"; } ?>>
                                            <span class="form-check-label font-kecil font-bold">PO / Insno</span>
                                        </label>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" value="carispek" name="radios-filter" <?php if($this->session->userdata('sel-cari')=='spekbar'){ echo "checked"; } ?>>
                                            <span class="form-check-label font-kecil font-bold">Spek Barang</span>
                                        </label>
                                        <?php if($header['dept_id']=='GF' || $header['dept_id']=='GW' ):  ?>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" value="carinobale" name="radios-filter" <?php if($this->session->userdata('sel-cari')=='nobale'){ echo "checked"; } ?>>
                                            <span class="form-check-label font-kecil font-bold">Bale</span>
                                        </label>
                                        <?php endif; ?>
                                        <?php if(in_array($header['dept_id'],daftardeptsubkon())):  ?>
                                        <label class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" value="carinobc" name="radios-filter" <?php if($this->session->userdata('sel-cari')=='nomorbc'){ echo "checked"; } ?>>
                                            <span class="form-check-label font-kecil font-bold">Nomor BC</span>
                                        </label>
                                        <?php endif; ?>
                                    </div>
                                    <div class="input-group">
                                        <input type="text" class="form-control font-kecil btn-flat text-uppercase" id="keywordinputstok" placeholder="Search for…">
                                        <button class="btn btn-blue btn-flat font-kecil" type="button" id="cariinputstok">Cari !</button>
                                        <button href="#" class="hilang" id="caribarangdouble" data-bs-target="#modal-large" data-bs-toggle="modal" data-title="Pilih">caribarang</button>
                                    </div>
                                </div>
                                <div id="form-hasilcari" class="hilang">
                                    <hr class="m-1">
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">SKU</label>
                                        <div class="col mb-1">
                                            <input type="text" class="hilang" name="idbarang" id="idbarang">
                                            <input type="text" class="hilang" name="po" id="po">
                                            <input type="text" class="hilang" name="item" id="item">
                                            <input type="text" class="hilang" name="dis" id="dis">
                                            <input type="text" class="hilang" name="dln" id="dln">
                                            <input type="text" class="hilang" name="identristok" id="identristok">
                                            <input type="text" name="sku" id="sku" class="form-control btn-flat font-bold font-kecil" value="" readonly>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Spek Barang</label>
                                        <div class="col mb-1">
                                            <!-- <input type="text" name="spek" id="spek" class="form-control btn-flat font-bold font-kecil" value=""> -->
                                            <textarea name="spek" id="spek" class="form-control btn-flat font-kecil"></textarea>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Color</label>
                                        <div class="col mb-1">
                                            <input type="text" name="color" id="color" class="form-control btn-flat font-kecil" value="" disabled>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Insno</label>
                                        <div class="col mb-1">
                                            <input type="text" name="insno" id="insno" class="form-control btn-flat font-kecil" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Nomor IB</label>
                                        <div class="col mb-1">
                                            <input type="text" name="nobontr" id="nobontr" class="form-control btn-flat font-kecil" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Stok/Grade</label>
                                        <div class="col mb-1">
                                            <select name="stok" id="stok" class="form-control form-select btn-flat font-kecil">
                                                <option value="0">Non Grade</option>
                                                <option value="1">Grade A</option>
                                                <option value="2">Grade B</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row <?php if(!in_array($header['dept_id'],array('GF','GW'))){ echo "hilang"; } ?>">
                                        <label class="col-3 col-form-label font-kecil font-bold">No Bale</label>
                                        <div class="col mb-1">
                                            <input type="text" name="nobale" id="nobale" class="form-control btn-flat font-kecil" value="">
                                        </div>
                                    </div>
                                    <div class="row <?php if($header['dept_id']!='GP'){ echo "hilang"; } ?>">
                                        <label class="col-3 col-form-label font-kecil font-bold">Eks Netting</label>
                                        <div class="col mb-1">
                                            <select name="exnet" id="exnet" class="form-control form-select btn-flat font-kecil">
                                                <option value="0">Tidak</option>
                                                <option value="1">Ya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row <?php if(!in_array($header['dept_id'],daftardeptsubkon())){ echo "hilang"; } ?>">
                                        <label class="col-3 col-form-label font-kecil font-bold">Nomor BC</label>
                                        <div class="col mb-1">
                                            <input type="text" name="nomor_bc" id="nomor_bc" class="form-control btn-flat font-bold font-kecil" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Satuan</label>
                                        <div class="col mb-1">
                                            <select name="satuan" id="satuan" class="form-control form-select btn-flat font-kecil">
                                                <option value="X">Pilih Satuan</option>
                                                <option value="KGS">KGS</option>
                                                <option value="PCS">PCS</option>
                                                <option value="SET">SET</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row <?php if($header['dept_id']!='GP'){ echo "hilang"; } ?>">
                                        <label class="col-3 col-form-label font-kecil font-bold">Jns Bobbin</label>
                                        <div class="col mb-1">
                                            <select name="kodebob" id="kodebob" class="form-control form-select btn-flat font-kecil">
                                                <option value="">Pilih Bobbin</option>
                                                <?php foreach($databobin->result_array() as $bob): ?>
                                                    <option value="<?= $bob['kodebob'] ?>"><?= $bob['namabob'] ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Pcs</label>
                                        <div class="col mb-1">
                                            <input type="text" name="pcs" id="pcs" class="form-control btn-flat font-bold font-kecil inputangka text-right" value="">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Kgs</label>
                                        <div class="col mb-1">
                                            <input type="text" name="kgs" id="kgs" class="form-control btn-flat font-bold font-kecil inputangka text-right" value="">
                                        </div>
                                    </div>
                                    <div class="row bg-danger-lt pt-1">
                                        <label class="col-3 col-form-label font-kecil font-bold text-black">Breakdown</label>
                                        <div class="col mb-1">
                                            <select name="urai" id="urai" class="form-control form-select btn-flat font-kecil">
                                                <option value="0">Tidak</option>
                                                <option value="1">Ya</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <label class="col-3 col-form-label font-kecil font-bold">Keterangan</label>
                                        <div class="col mb-1">
                                            <input type="text" name="ket" id="ket" class="form-control btn-flat font-bold font-kecil" value="">
                                        </div>
                                    </div>
                                    <div class="row" id="urutdata">
                                        <label class="col-3 col-form-label font-kecil font-bold">No Urut</label>
                                        <div class="col mb-1">
                                            <input type="text" name="urut" id="urut" class="form-control btn-flat font-bold font-kecil" value="">
                                        </div>
                                    </div>
                                    <hr class="m-1">
                                    <div class="d-flex justify-content-between">
                                        <a href="#" class="btn btn-sm btn-ghost-danger btn-flat" id="resetinputstok">Reset</a>
                                        <a href="#" class="btn btn-sm btn-success btn-flat" id="simpaninputstok">Simpan</a>
                                        <a href="#" class="btn btn-sm btn-info btn-flat hilang" id="updateinputstok">Update</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php $lebar =  $header['status']!=0 ? 'col-md-12' : 'col-md-8'; ?>
                    <div class="col-12 <?= $lebar ?> overflow-auto">
                        <table class="table table-bordered m-0 table-hover">
                            <thead class="bg-primary-lt">
                                <tr>
                                    <th class="text-black">Urut</th>
                                    <th class="text-black">Spek Barang</th>
                                    <th class="text-black">Sat</th>
                                    <th class="text-black">Qty</th>
                                    <th class="text-black">Kgs</th>
                                    <th class="text-black">No<br>Bale</th>
                                    <th class="text-black">Grd</th>
                                    <th class="text-black">Ket</th>
                                    <?php if($header['status'] == 0): ?>
                                        <th class="text-black">Aksi</th>
                                    <?php endif; ?>
                                    <?php if($header['status'] > 0): ?>
                                        <th class="text-black">Cek</th>
                                        <th class="text-black">Smpl</th>
                                    <?php endif; ?>
                                </tr>
                            </thead>
                            <tbody class="table-tbody">
                                <?php if($data->num_rows() > 0): ?>
                                    <?php foreach($data->result_array() as $dt): ?>
                                    <?php 
                                        $sku = trim($dt['po'])=='' ? namaspekbarang($dt['id_barang'],'kode') : viewsku($dt['po'],$dt['item'],$dt['dis']);
                                        $spek = trim($dt['po'])=='' ? '<span class="text-cyan font-11"> SKU. '.$sku.'</span></br>'.namaspekbarang($dt['id_barang']) : '<span class="text-cyan font-11"> SKU. '.$sku.'</span></br>'.spekpo($dt['po'],$dt['item'],$dt['dis']);
                                        $nobontr = trim($dt['nobontr'])=='' ? '' : '<br><span class="text-pink font-11"> IB. '.$dt['nobontr'].'</span>';
                                        $insno = trim($dt['insno'])=='' ? '' : '<br><span class="text-pink font-11"> INSNO. '.$dt['insno'].'</span>';
                                        $nobc = trim($dt['nomor_bc'])=='' ? '' : '-<span class="text-cyan font-11"> BC NO. '.$dt['nomor_bc'].'</span>';
                                        $grd = $dt['stok']==1 ? 'A' : ($dt['stok']==2 ? 'B' : '');
                                        $bob = $header['dept_id']=='GP' ? '<br><span class="text-pink">'.$dt['kodebob'].'</span>' : '';
                                        $urai = $dt['urai']==1 ? 'bg-danger-lt' : '';
                                    ?>
                                        <tr>
                                            <td class="font-kecil <?= $urai ?>"><span class="text-black"><?= $dt['urut'] ?></span></td>
                                            <td class="font-kecil line-11"><?= $spek.$insno.$nobontr.$nobc ?></td>
                                            <td class="font-kecil"><?= $dt['satuan'] ?></td>
                                            <td class="font-kecil text-right"><?= rupiah($dt['pcs'],1) ?></td>
                                            <td class="font-kecil text-right"><?= rupiah($dt['kgs'],2) ?></td>
                                            <td class="font-kecil"><?= $dt['nobale'] ?></td>
                                            <td class="font-kecil text-center"><?= $grd ?></td>
                                            <td class="font-kecil line-11"><?= $dt['ket'].$bob ?></td>
                                            <?php if($header['status'] == 0): ?>
                                            <td style="white-space: nowrap;" class="font-kecil text-center line-11">
                                                <a href="#" id="editentristok" rel="<?= $dt['id'] ?>" rel2="<?= $this->uri->segment(3) ?>" rel3="<?= $this->uri->segment(4) ?>" class="btn btn-sm btn-flat btn-info" style="padding: 2px 6px !important;">Edit</a>
                                                <a href="#" data-href="<?= base_url().'opname/hapusentristok/'.$this->uri->segment(3).'/'.$this->uri->segment(4).'/'.$dt['id'] ?>" data-bs-target="#modal-danger" data-bs-toggle="modal" data-message="Akan menghapus data ini" class="btn btn-sm btn-flat btn-danger" style="padding: 2px 6px !important;">Hapus</a>
                                                <br>
                                                <span class="font-10 text-primary"><?= datauser($dt['user_add']) ?></span>
                                            </td>
                                            <?php endif; ?>
                                            <?php if($header['status'] > 0): ?>
                                                <td class="font-kecil text-center line-11" id="kolomverif<?= $dt['id'] ?>">
                                                    <?php if($header['status']==1 && ($this->session->userdata('rolestokopname')==3 || $this->session->userdata('rolestokopname')==99)): ?> <!-- Status Selesai -->
                                                        <?php if($dt['user_verif']!=0): ?>
                                                            <div class="font-kecil line-11 text-blue"><a href="#" data-href="<?= base_url().'opname/batalkanverifstok/'.$this->uri->segment(3).'/'.$dt['id'] ?>" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Batalkan Verifikasi">Verified<br><?= strtoupper(datauser($dt['user_verif'],'username')) ?> <span class="font-10"><?= tglmysql2($dt['tgl_verif']) ?></span></a></div>
                                                        <?php else: ?>
                                                            <a id="verifentristok" rel="<?= $dt['id'] ?>" rel2="<?= $this->uri->segment(3) ?>" rel3="<?= $this->uri->segment(4) ?>" class="btn btn-sm btn-flat btn-info" style="padding: 2px 6px !important;">Verify</a>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <?php if($dt['user_verif']!=0 && $this->session->userdata('rolestokopname')!=4): ?>
                                                            <div class="font-kecil line-11 text-blue"><a href="#">Verified<br><?= strtoupper(datauser($dt['user_verif'],'username')) ?> <span class="font-10"><?= tglmysql2($dt['tgl_verif']) ?></span></div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                    <?php if($header['status']==2 && ($this->session->userdata('rolestokopname')==4 || $this->session->userdata('rolestokopname')==99)): ?> <!-- Status Verifikasi 1 -->
                                                        <?php if($dt['user_rilis']!=0): ?>
                                                            <div class="font-kecil line-11 text-blue"><a href="#" data-href="<?= base_url().'opname/batalkanrilisstok/'.$this->uri->segment(3).'/'.$dt['id'] ?>" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Batalkan Verifikasi">Verified KAP<br><?= strtoupper(datauser($dt['user_rilis'],'username')) ?> <span class="font-10"><?= tglmysql2($dt['tgl_rilis']) ?></span></a></div>
                                                        <?php else: ?>
                                                            <a id="rilisentristok" rel="<?= $dt['id'] ?>" rel2="<?= $this->uri->segment(3) ?>" rel3="<?= $this->uri->segment(4) ?>" class="btn btn-sm btn-flat btn-info" style="padding: 2px 6px !important;">Verify</a>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <?php if($dt['user_rilis']!=0): ?>
                                                            <hr class="m-1">
                                                            <div class="font-kecil line-11"><a href="#" class="text-info">Verified KAP<br><?= strtoupper(datauser($dt['user_rilis'],'username')) ?> <span class="font-10"><?= tglmysql2($dt['tgl_rilis']) ?></span></div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                    <br>
                                                    <span class="text-primary font-10"><?= datauser($dt['user_add']) ?></span>
                                                </td>
                                                <td class="text-center line-11" id="kolomsampling<?= $dt['id'] ?>">
                                                    <?php if($this->session->userdata('rolestokopname')==3 || $this->session->userdata('rolestokopname')==4 || $this->session->userdata('rolestokopname')==99): ?>
                                                        <?php if($header['status']==1){ ?>
                                                            <?php if($dt['user_sampling1']!=0){ $wrn = $dt['hasil_sampling1']==1 ? 'btn-success' : ($dt['hasil_sampling1']==2 ? 'btn-danger' : 'btn-info'); ?>
                                                                <div class="font-kecil line-11 text-blue"><a href="#" data-href="<?= base_url().'opname/batalkansamplingstok/'.$this->uri->segment(3).'/'.$dt['id'] ?>" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Batalkan Sampling Data">Sampled : <span class="font-10"><?= strtoupper(datauser($dt['user_sampling1'],'username')) ?></span></a></div>
                                                                <div class="font-kecil"><a href="<?= base_url().'opname/addevidence/'.$dt['id'].'/'.$this->uri->segment(3).'/'.$this->uri->segment(4) ?>" data-title="Add Evidence" data-bs-toggle="modal" data-bs-target="#modal-large-opname" class="btn <?= $wrn ?> btn-sm btn-flat" style="padding: 0px 2px !important;">Evidence</a></div>
                                                            <?php }else{ ?>
                                                                <a id="samplingentristok" rel="<?= $dt['id'] ?>" rel2="<?= $this->uri->segment(3) ?>" rel3="<?= $this->uri->segment(4) ?>" class="btn btn-sm btn-flat btn-orange" style="padding: 2px 6px !important;">Sampling</a>
                                                            <?php } ?>
                                                        <?php } ?>
                                                        <?php if($header['status']==2){ ?>
                                                            <?php if($dt['user_sampling2']!=0){ $wrx = $dt['hasil_sampling2']==1 ? 'btn-success' : ($dt['hasil_sampling2']==2 ? 'btn-danger' : 'btn-info'); ?>
                                                                <div class="font-kecil line-11 text-blue"><a href="#" data-href="<?= base_url().'opname/batalkansamplingkap/'.$this->uri->segment(3).'/'.$dt['id'] ?>" data-bs-toggle="modal" data-bs-target="#modal-info" data-message="Batalkan Sampling Data">Sampled KAP : <?= strtoupper(datauser($dt['user_sampling2'],'username')) ?></span></a></div>
                                                                <div class="font-kecil"><a href="<?= base_url().'opname/addevidencekap/'.$dt['id'].'/'.$this->uri->segment(3).'/'.$this->uri->segment(4) ?>" data-title="Add Evidence" data-bs-toggle="modal" data-bs-target="#modal-large-opname" class="btn <?= $wrx ?> btn-sm btn-flat" style="padding: 0px 2px !important;">Evidence</a></div>
                                                            <?php }else{ ?>
                                                                <a id="samplingentrikap" rel="<?= $dt['id'] ?>" rel2="<?= $this->uri->segment(3) ?>" rel3="<?= $this->uri->segment(4) ?>" class="btn btn-sm btn-flat btn-yellow" style="padding: 2px 6px !important;">Sampling</a>
                                                            <?php } ?>
                                                        <?php } ?>
                                                    <?php else: ?>
                                                        <?php if($header['status']==1){ ?>
                                                            <?php if($dt['user_sampling1'] > 0): ?>
                                                                <br><span class="font-10 text-pink"><?= datauser($dt['user_sampling1']) ?></span>
                                                            <?php endif; ?>
                                                        <?php }else{ ?>
                                                            <?php if($dt['user_sampling2'] > 0): ?>
                                                                <br><span class="font-10"><?= datauser($dt['user_sampling2']) ?></span>
                                                            <?php endif; ?>
                                                        <?php } ?>
                                                    <?php endif; ?>
                                                </td>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="9"  class="text-center font-kecil">-- Data Kosong --</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-between mt-1">
                            <div class="mt-1 font-kecil">
                                Jumlah Record <?= rupiah($jumlahrek,0) ?>
                            </div>
                            <div>
                                <?= $links; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
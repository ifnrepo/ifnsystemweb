<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<div class="page-header d-print-none m-2">
    <div class="container-xl">
        <div class="row g-0 d-flex align-items-between">
            <div class="col-md-6 line-12">
                <h2 class="page-title p-2">
                    Rekap Sampling Stok Opname
                    <?= $this->session->userdata('currdeptopnamespl') ?>
                </h2>
                <small class="pl-2">Periode <?= tglmysql($this->session->userdata('periodeopname')) ?></small>
            </div>
            <div class="col-md-6 d-flex justify-content-end" style="text-align: right;">
                <a href="<?= base_url() . 'opname/dataopname'; ?>" style="height: 38px;" class="btn btn-primary btn-sm ml-1"><i class="fa fa-arrow-left"></i><span class="ml-1">Kembali </span></a>
            </div>
        </div>
    </div>
</div>
<div class="page-body mt-0">
    <div class="container-xl">
        <div class="card">
            <div class="card-body">
                <div class="row mb-1 d-flex align-items-between">
                    <div class="col-sm-6 d-flex">
                        <select class="form-control form-sm font-kecil font-bold mr-1 bg-teal text-white" title="Departemen" id="currdeptopnamespl" name="currdeptopnamespl">
                            <?php
                            $dep = $this->session->userdata('hakstokopname');
                            $akses_so = str_split($dep, 2);
                            ?>
                            <option value="">Semua</option>
                            <?php foreach ($datadept->result_array() as $dep) : ?>
                                <?php if (in_array($dep['dept_id'], $akses_so)) : ?>
                                    <option value="<?= $dep['dept_id'] ?>" <?= ($this->session->userdata('currdeptopnamespl') == $dep['dept_id']) ? 'selected' : ''; ?>>
                                        <?= $dep['departemen'] ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        <a href="#" class="btn btn-success btn-sm font-bold <?php if ($this->session->userdata('periodeopname') == '') {
                                                                                echo "disabled";
                                                                            } ?>" id="updateopnamespl"><i class="fa fa-refresh"></i><span class="ml-1">UPDATE</span></a>
                    </div>
                    <div class="col-sm-6 d-flex flex-row-reverse" style="text-align: right;">
                        <a href="<?= base_url() . 'opname/spltoexcel'; ?>" class="btn btn-success btn-sm font-bold mr-1 <?php if ($this->session->userdata('currdeptopnamespl') == '') {
                                                                                                                                echo "";
                                                                                                                            } ?>" id="toexcel">
                                                                                                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-type-xls"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M5 12v-7a2 2 0 0 1 2 -2h7l5 5v4" /><path d="M4 15l4 6" /><path d="M4 21l4 -6" /><path d="M17 20.25c0 .414 .336 .75 .75 .75h1.25a1 1 0 0 0 1 -1v-1a1 1 0 0 0 -1 -1h-1a1 1 0 0 1 -1 -1v-1a1 1 0 0 1 1 -1h1.25a.75 .75 0 0 1 .75 .75" /><path d="M11 15v6h3" /></svg><span class="ml-1">Excel</span></a>
                    </div>
                </div>
                <div class="card card-active mb-2">
                    <div class="card-body p-2 font-kecil">
                        <div class="row">
                            <div class="col-3 ">
                                <div class="row" id="div-sublok">
                                    <label class="col-3 col-form-label font-kecil font-bold">Sublok</label>
                                    <div class="col mb-1">
                                        <?php $sublokdisable = $this->session->userdata('currdeptopnamespl')=='' ? 'disabled' : ''; ?>
                                        <select name="datasublokspl" id="datasublokspl" style="height: 32px;" class="form-control form-select form-sm font-kecil py-1" <?= $sublokdisable ?>>
                                            <option value="all">All</option>
                                            <?php foreach($sublok->result_array() as $sbl): $selek = $this->session->userdata('sublokasi-rekapopnamespl')==$sbl['kode_lokasi'] ? 'selected' : ''; ?>
                                                <option value="<?= $sbl['kode_lokasi'] ?>" <?= $selek ?>><?= $sbl['kode_lokasi'].' -'.$sbl['nama_lokasi'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="row" id="div-sublok">
                                    <label class="col-3 col-form-label font-kecil font-bold">Filter</label>
                                    <div class="col mb-1">
                                        <select name="fltsample" id="fltsample" style="height: 32px;" class="form-control form-select form-sm font-kecil py-1">
                                            <option value="all">All</option>
                                            <option value="1" <?php if($this->session->userdata('fltsample')==1){ echo "selected"; } ?>>Sesuai</option>
                                            <option value="2" <?php if($this->session->userdata('fltsample')==2){ echo "selected"; } ?>>Tidak Sesuai</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="row">
                                    <div class="col-6">
                                        
                                    </div>
                                </div>
                                <!-- <div class="text-blue font-bold mt-2 ">Jumlah Dok : <span id="jumlahrekod" style="font-weight: normal;">Loading ..</span></div> -->
                                <div class="text-blue font-bold">Jumlah Sesuai : <span id="jumlahpcs" style="font-weight: normal;">0</span></div>
                                <div class="text-pink font-bold">Jumlah Tak Sesuai : <span id="jumlahkgs" style="font-weight: normal;">0</span></div>
                                <div class="font-kecil">
                                    <?php if ($this->session->userdata('periodeopname') == '') { ?>
                                        <span class="text-pink">Pilih periode Stok Taking dahulu (Halaman dashboard)</span>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col-3">
                                <div class="">
                                    <div class="">
                                        <textarea class="form form-control p-2 m-0 font-kecil" id='textcarirekapopnamespl' style="text-transform: uppercase;" placeholder="Cari PO, Insno, Kode Barang.."><?= $this->session->userdata('cari-rekapopnamespl') ?></textarea>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <button type="button" id="buttoncarirekapopnamespl" class="btn btn-sm btn-success btn-flat w-100 mt-1">Cari</button>
                                        <button type="button" id="buttonresetrekapopnamespl" class="btn btn-sm btn-danger btn-flat w-25 mt-1">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-1" id="div-page">
                    <div class="col-md-3 col-12">
                        <div class="row">
                        <label class="col-3 col-form-label font-kecil">Per Page</label>
                        <div class="col mb-1">
                            <select name="rekapopnamespl-perpage" id="rekapopnamespl-perpage" style="height: 32px;" class="form-control form-select form-sm font-kecil py-1 w-50">
                                <option value="10" <?php if($this->session->userdata('perpage-rekapopnamespl')==10){ echo "selected"; } ?>>10</option>
                                <option value="25" <?php if($this->session->userdata('perpage-rekapopnamespl')==25){ echo "selected"; } ?>>25</option>
                                <option value="50" <?php if($this->session->userdata('perpage-rekapopnamespl')==50){ echo "selected"; } ?>>50</option>
                                <option value="100" <?php if($this->session->userdata('perpage-rekapopnamespl')==100){ echo "selected"; } ?>>100</option>
                            </select>
                        </div>
                        </div>
                    </div>
                </div>
                <table id="tabelnyau" class="table order-column table-hover table-bordered mt-1" style="width: 100% !important; border-collapse: collapse;">
                    <thead>
                        <tr class="text-left">
                            <th class="text-center">No</th>
                            <th class="text-center">Dept</th>
                            <th class="text-left line-11"><span class="text-blue">Sku</span><br>Spesifikasi</th>
                            <th class="text-center">Grd</th>
                            <th>Sat</th>
                            <th class="line-11">Insno/Nobontr<br><span class="text-pink">Nomor BC</span></th>
                            <th>Sublok</th>
                            <th>Nobale</th>
                            <th>Exnet</th>
                            <th class="text-center">Qty</th>
                            <th class="text-center">Kgs</th>
                            <th>Spl 1</th>
                            <th>Spl 2</th>
                        </tr>
                    </thead>
                    <tbody class="table-tbody" id="body-table" style="font-size: 13px !important;">
                        <?php $jmlsesuai=0; $jmltaksesuai=0; if($data->num_rows() > 0): ?>
                        <?php  $no= (int) $this->uri->segment(3) + 1; foreach($data->result_array() as $dt): ?>
                        <?php 
                            $spek = trim($dt['po'])=='' ? $dt['nama_barang'] : $dt['spek'];
                            $sku = trim($dt['po'])=='' ? $dt['kode'] : $dt['skupo'];
                            $grade = $dt['stok']==1 ? 'Grd A' : ($dt['stok']==2 ? 'Grd B' : '');
                            $exnet = $dt['exnet']==1 ? 'Y' : '';
                            $jmlsesuai = $dt['sesuai'];
                            $jmltaksesuai = $dt['tdksesuai'];
                            $urai = $dt['urai']==1 ? 'bg-danger-lt' : '';
                            $err_urai = $dt['err_urai']==1 ? 'text-pink' : 'text-black';
                            $view_urai = $dt['urai']==1 ? '<a class="'.$err_urai.'" href="'.base_url('opname/viewuraidata/'.$dt['id']).'" data-bs-toggle="modal" data-bs-target="#modal-large" data-title="View Urai Data" title="View Detail">'.$spek.'</a>'  : '<a title="View Detail">'.$spek.'</a>' ;
                            $datainsno = trim($dt['insno'])!='' ? $dt['insno'] : $dt['nobontr'];
                            $machno = $dt['machno']==0 ? '' : '<br><span class="font-10 text-pink">Mach No.'.$dt['machno'].'</span>';
                            $warnaspl1 = $dt['hasil_sampling1']==0 ? 'badge bg-blue text-blue-fg' : ($dt['hasil_sampling1']==1 ? 'badge bg-green text-green-fg' : 'badge bg-red text-red-fg');
                            $captspl1 = $dt['hasil_sampling1']==0 ? '' : ($dt['hasil_sampling1']==1 ? 'Sesuai' : 'Tak Sesuai');
                            $warnaspl2 = $dt['hasil_sampling2']==0 ? 'badge bg-blue text-blue-fg' : ($dt['hasil_sampling2']==1 ? 'badge bg-green text-green-fg' : 'badge bg-red text-red-fg');
                            $captspl2 = $dt['hasil_sampling2']==0 ? '' : ($dt['hasil_sampling2']==1 ? 'Sesuai' : 'Tak Sesuai');
                        ?>
                            <tr>
                                <!-- style="background: linear-gradient(135deg, #ff0000 50%, #0000ff 50%);" -->
                                <td class="text-center <?= $urai ?>"><span class="text-black"><?= $no++ ?></span></td>
                                <td class="font-kecil line-11"><?= $dt['dept_id'].$machno ?></td> 
                                <td class="font-kecil line-11"><span class="text-blue"><?= $sku ?></span><br><?= $view_urai ?></td>
                                <td class="font-kecil"><?= $grade ?></td> 
                                <td class="font-kecil"><?= $dt['kodesatuan'] ?></td> 
                                <?php $nobc = trim($dt['nomor_bc'])!='' ? 'BC No. '.trim($dt['nomor_bc']) : ''; ?>
                                <td class="font-kecil line-11"><?= $datainsno ?><br><span class="text-pink"><?= $nobc ?></span></td>
                                <td class="font-kecil"><?= $dt['kode_lokasi'].'-'.$dt['nama_lokasi'] ?></td> 
                                <td class="font-kecil"><?= $dt['nobale'] ?></td> 
                                <td class="font-kecil text-center"><?= $exnet ?></td> 
                                <td class="font-kecil text-right"><?= rupiah($dt['pcs'],0) ?></td> 
                                <td class="font-kecil text-right"><?= rupiah($dt['kgs'],2) ?></td> 
                                <?php if($dt['hasil_sampling1'] > 0){ ?>
                                    <td class="text-center"><a href="<?= base_url().'opname/viewsampling/'.$dt['id'] ?>" data-bs-toggle="modal" data-bs-target="#modal-large" data-title="View Sampling"><span class="badge <?= $warnaspl1 ?>"><?= $captspl1 ?></span></a></td>
                                <?php }else{ ?>
                                    <td></td>
                                <?php } ?>
                                <?php if($dt['hasil_sampling2'] > 0){ ?>
                                <td class="text-center"><a href="<?= base_url().'opname/viewsampling/'.$dt['id'] ?>" data-bs-toggle="modal" data-bs-target="#modal-large" data-title="View Sampling"><span class="badge <?= $warnaspl2 ?>"><?= $captspl2 ?></span></a></td>
                                <?php }else{ ?>
                                    <td></td>
                                <?php } ?>
                            </tr>
                        <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="13" class="text-center">Cari data Barang / PO</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <div class="d-flex justify-content-between mt-1">
                    <div class="mt-1 font-kecil text-blue">
                        Jumlah Record : <?= rupiah($jumlahrek,0) ?>
                        <input type="text" class="hilang" id="jmlpcs" name="jmlpcs" value="<?= rupiah($jmlsesuai,0) ?>">
                        <input type="text" class="hilang" id="jmlkgs" name="jmlkgs" value="<?= rupiah($jmltaksesuai,0) ?>">
                    </div>
                    <div>
                        <?= $links; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
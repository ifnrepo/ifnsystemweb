<?php
defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Opname extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('getinifn') != true) {
            $url = base_url('Auth');
            redirect($url);
        }
        $this->load->model('dept_model');
        $this->load->model('opname_model','opnamemodel');
        $this->load->model('helper_model', 'helpermodel');
        $this->load->model('userappsmodel','usermodel');
        $this->load->model('barangmodel');

        $this->load->library('Pdf');
        $this->load->library('pagination');
        // $this->load->library('Codeqr');
        include_once APPPATH . '/third_party/phpqrcode/qrlib.php';
    }

    public function index()
    {
        $header['header'] = 'master';
        if($this->session->userdata('periodeopname')==''){
            $this->opnamemodel->isiperiode();
        }
        $data = [
            'dept' => $this->dept_model->getdata(),
            'periode' => $this->opnamemodel->getdataperiode(),
            'detailperiode' => $this->opnamemodel->getdetailperiode(),
            'fungsi' => 'opname',
            'fungsidep' => 'dash',
            'datarekap' => $this->opnamemodel->getdashboard()
        ];
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/opname', $data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function clear()
    {
        $this->session->unset_userdata('periodeopname');
        $url = base_url().'opname';
        redirect($url);
    }

    public function getperiode()
    {
        $this->session->set_userdata('periodeopname',$_POST['tgl']);
        // $this->session->set_userdata('periodeopname',$_POST['tgl']);
        echo 1;
    }
    public function getdata()
    {
        $currdept = $this->session->userdata('currdeptopname');
        $this->session->set_userdata('currdeptopname',$_POST['dept']);
        $this->session->set_userdata('kepemilikanopname',$_POST['milik']);
        $this->session->set_userdata('exdo',$_POST['exdo']);
        $this->session->set_userdata('selurai',$_POST['selurai']);
        $this->session->set_userdata('uraianeh',$_POST['uraneh']);
        $this->session->set_userdata('cari-rekapopname',$_POST['cari']);
        $this->session->set_userdata('perpage-rekapopname',$_POST['perpage']);
        if($_POST['dept']=="" || $currdept != $this->session->userdata('currdeptopname')){
            $this->session->unset_userdata('sublokasi-rekapopname');
        }else{
            if($_POST['sublok']=="all"){
                $this->session->unset_userdata('sublokasi-rekapopname');
            }else{
            $this->session->set_userdata('sublokasi-rekapopname',$_POST['sublok']);
            }
        }
        echo 1;
    }
    public function getdataspl()
    {
        $currdept = $this->session->userdata('currdeptopnamespl');
        $this->session->set_userdata('currdeptopnamespl',$_POST['dept']);
        $this->session->set_userdata('cari-rekapopnamespl',$_POST['cari']);
        $this->session->set_userdata('perpage-rekapopnamespl',$_POST['perpage']);
        $this->session->set_userdata('sublokasi-rekapopnamespl',$_POST['sublok']);
        $this->session->set_userdata('fltsample',$_POST['flt']);
        // if($_POST['dept']=="" || $currdept != $this->session->userdata('currdeptopnamespl')){
        //     $this->session->unset_userdata('sublokasi-rekapopnamespl');
        // }else{
        //     if($_POST['sublok']=="all"){
        //         $this->session->unset_userdata('sublokasi-rekapopnamespl');
        //     }else{
        //     $this->session->set_userdata('sublokasi-rekapopnamespl',$_POST['sublok']);
        //     }
        // }
        echo 1;
    }
    public function clearrekaopname(){
        $this->session->unset_userdata('currdeptopname');
        $this->session->unset_userdata('kepemilikanopname');
        $this->session->unset_userdata('exdo');
        $this->session->unset_userdata('selurai');
        $this->session->unset_userdata('uraianeh');
        $this->session->unset_userdata('cari-rekapopname');
        $this->session->set_userdata('perpage-rekapopname',25);
        $url = base_url().'opname/dataopname';
        redirect($url);
    }
    public function getdatareg()
    {
        $this->session->set_userdata('currdeptreg',$_POST['dept']);
        $this->session->set_userdata('kepemilikanreg',$_POST['milik']);
        $this->session->set_userdata('exdoreg',$_POST['exdo']);
        $this->session->set_userdata('cari-rekapreg',$_POST['cari']);
        $this->session->set_userdata('perpage-rekapreg',$_POST['perpage']);
        echo 1;
    }
    public function clearregbarang(){
        $this->session->unset_userdata('currdeptreg');
        $this->session->unset_userdata('kepemilikanreg');
        $this->session->unset_userdata('exdoreg');
        $this->session->unset_userdata('cari-rekapreg');
        $this->session->set_userdata('perpage-rekapreg',25);
        $url = base_url().'opname/regbarang';
        redirect($url);
    }
    public function inputregbarang(){
        $data['data'] = $this->opnamemodel->getdataperiode();
        $this->load->view('opname/inputregbarang',$data);
    }
    public function addperiode(){
        $data['data'] = $this->opnamemodel->getdataperiode();
        $this->load->view('opname/addperiode',$data);
    }
    public function addpersenstok(){
        $data['data'] = $this->opnamemodel->getdatapersentase();
        $this->load->view('opname/addpersenstok',$data);
    }

    public function simpanperiode()
    {
        $data = [
            'tgl' => tglmysql($_POST['tgl']),
            'keterangan' => $_POST['cttn'],
            'user_add' => $this->session->userdata('id'),
            'tgl_add' => date('Y-m-d H:i:s')
        ];
        $hasil = $this->opnamemodel->simpanperiode($data);
        $this->helpermodel->isilog($this->db->last_query());
        echo $hasil;
    }
    public function hapusperiode($id)
    {
        $hasil = $this->opnamemodel->hapusperiode($id);
        if($hasil){
            $url = base_url().'opname';
            redirect($url);
        }
    }
    public function editperiode()
    {
        $data = [
            'tgl' => tglmysql($_POST['tgl']),
            'keterangan' => $_POST['cttn'],
            'id' => $_POST['id']
        ];
        $hasil = $this->opnamemodel->updateperiode($data);
        echo $hasil;
    }
    public function updatepersenstok(){
        $data = [
            'dept' => $_POST['dept'],
            'verif' => toAngka($_POST['verif']),
            'rilis' => toAngka($_POST['rilis']),
            'sampling' => toAngka($_POST['spl']),
        ];
        $hasil = $this->opnamemodel->updatepersenstok($data);
        echo json_encode($hasil->result());
    }

    public function dataopname()
    {
        $config['base_url'] = base_url().'opname/dataopname/'; // The URL to your controller method
        $config['total_rows'] = $this->opnamemodel->countdata(); // Total records in your table
        $config['per_page'] = $this->session->userdata('perpage-rekapopname')=='' ? 25 : $this->session->userdata('perpage-rekapopname'); // Records per page
        $config['uri_segment'] = 3; // Which URL segment contains the page number
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $header['header'] = 'rekapopname';
        $data = [
            'dept' => $this->dept_model->getdata(),
            'periode' => $this->opnamemodel->getdataperiode(),
            'fungsi' => 'dataopname',
            'datadept' => $this->opnamemodel->getdatadept(),
            'data' => $this->opnamemodel->getdata($config['per_page'],$page),
            'sublok' => $this->opnamemodel->getsublok(),
            'jumlahrek' => $config['total_rows'] 
        ];
        $data['links'] = $this->pagination->create_links();
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/dataopname', $data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function sampling()
    {
        $config['base_url'] = base_url().'opname/sampling/'; // The URL to your controller method
        $config['total_rows'] = $this->opnamemodel->countdataspl(); // Total records in your table
        $config['per_page'] = $this->session->userdata('perpage-rekapopnamespl')=='' ? 25 : $this->session->userdata('perpage-rekapopnamespl'); // Records per page
        $config['uri_segment'] = 3; // Which URL segment contains the page number
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $header['header'] = 'rekapopname';
        $data = [
            'dept' => $this->dept_model->getdata(),
            'periode' => $this->opnamemodel->getdataperiode(),
            'fungsi' => 'dataopnamespl',
            'datadept' => $this->opnamemodel->getdatadept(),
            'data' => $this->opnamemodel->getdataspl($config['per_page'],$page),
            'sublok' => $this->opnamemodel->getsublokspl(),
            'jumlahrek' => $config['total_rows'] 
        ];
        $data['links'] = $this->pagination->create_links();
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/viewsampling', $data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function getdataopname($mode=0){
        $arrayu = [];
        $filter_kategori = $_POST['filt'];
        $filter_exdo = $_POST['exdo'];
        $filter_stok = $_POST['stok'];
        $filter_buyer = $_POST['buyer'];
        $filter_exnet = $_POST['exnet'];
        $filter_aneh = $_POST['dataneh'];
        if($filter_kategori!='all'){
            $arrayu['id_kategori'] = $filter_kategori;
        }
        if($filter_exdo!="all"){
            $arrayu['exdo'] = $filter_exdo;
        }
        if($filter_stok!="all"){
            $arrayu['stok'] = $filter_stok;
        }
        if($filter_buyer!='all'){
            $arrayu['id_buyer'] = $filter_buyer;
        }
        if($filter_exnet!='all'){
            $arrayu['exnet'] = $filter_exnet;
        }
        if($filter_aneh=='true'){
            $arrayu['minus'] = 1;
        }
        echo $this->opnamemodel->getdatabaru($arrayu,$mode);
    }
    public function getdataopnamespl($mode=0){
        $arrayu = [];
        // $filter_kategori = $_POST['filt'];
        // $filter_exdo = $_POST['exdo'];
        // $filter_stok = $_POST['stok'];
        // $filter_buyer = $_POST['buyer'];
        // $filter_exnet = $_POST['exnet'];
        // $filter_aneh = $_POST['dataneh'];
        // if($filter_kategori!='all'){
        //     $arrayu['id_kategori'] = $filter_kategori;
        // }
        // if($filter_exdo!="all"){
        //     $arrayu['exdo'] = $filter_exdo;
        // }
        // if($filter_stok!="all"){
        //     $arrayu['stok'] = $filter_stok;
        // }
        // if($filter_buyer!='all'){
        //     $arrayu['id_buyer'] = $filter_buyer;
        // }
        // if($filter_exnet!='all'){
        //     $arrayu['exnet'] = $filter_exnet;
        // }
        echo $this->opnamemodel->getdatabaruspl($arrayu,$mode);
    }
    public function editrekapopname($isi)
    {   
        $data['data'] = $this->opnamemodel->getdatabyid($isi);
        $this->load->view('opname/editbarangopname', $data);
    }
    public function updatestokopname(){
        $data = [
            'id' => $_POST['id'],
            'po' => $_POST['po'],
            'item' => $_POST['item'],
            'dis' => $_POST['dis'],
            'id_barang' => $_POST['idb'],
            'pcs' => $_POST['pcs'],
            'kgs' => $_POST['kgs'],
            'insno' => $_POST['insno'],
            'nobontr' => $_POST['nobontr'],
            'exnet' => $_POST['exnet'],
            'nobale' => $_POST['nobale'],
            'nomor_bc' => $_POST['nobc'],
            'stok' => $_POST['stok'],
            'satuan' => $_POST['sat']
        ];
        echo $this->opnamemodel->updatestokopname($data);
    }
    public function hapusrekapopname($id){
        $hasil = $this->opnamemodel->hapusrekapopname($id);
        if($hasil){
            $url = base_url().'opname/dataopname';
            redirect($url);
        }
    }
    public function tambahdataopname(){
        // $dept = $this->session->userdata('currdeptopname');
        $header['header'] = 'master';
        $data = [
            'dept' => $this->dept_model->getdata(),
            'periode' => $this->opnamemodel->getdataperiode(),
            'fungsi' => 'opname',
            'datadept' => $this->opnamemodel->getdatadept()
        ];
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();
        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/addopname', $data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function entrydata(){
        $header['header'] = 'entri';
        if($this->session->userdata('rolestokopname')==4){
            $this->session->set_userdata('statusstok',2);
        }
        if($this->session->userdata('rolestokopname')==3){
            $this->session->set_userdata('statusstok',1);
        }
        $data = [
            'dept' => $this->dept_model->getdata(),
            'data' => $this->opnamemodel->getdatastok(),
            'fungsi' => 'opname',
            'datadept' => $this->opnamemodel->getdatadept(),
            'detailperiode' => $this->opnamemodel->getdetailperiode(),
            'rekapsublok' => $this->opnamemodel->getrekapsublok()
        ];
        $this->session->unset_userdata('cari-entri');
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/entryopname',$data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function filterstok(){
        $stat = $_POST['status'];
        $dept = $_POST['dept'];
        if($stat != ''){
            $this->session->set_userdata('statusstok',$stat);
        }else{
            $this->session->unset_userdata('statusstok');
        }
        if($dept != ''){
            $this->session->set_userdata('deptstok',$dept);
        }else{
            $this->session->unset_userdata('deptstok');
        }
        echo 1;
    }
    public function addsublok(){
        $header['header'] = 'entri';
        $data = [
            'dept' => $this->dept_model->getdata(),
            'data' => $this->opnamemodel->getdatasublok(),
            'fungsi' => 'opname',
            'datadept' => $this->opnamemodel->getdatadept()
        ];
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/addsublok',$data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function addsublokclear(){
        $this->session->unset_userdata('deptsublok');
        $url = base_url().'opname/addsublok';
        redirect($url);
    }
    public function getkodelokasi(){
        $dept = $_POST['dept'];
        $query = $this->opnamemodel->getkodelokasi($dept);
        echo $query;
    }
    public function setdeptsublok(){
        $dept = $_POST['dept'];
        $this->session->set_userdata('deptsublok',$dept);
        echo 1;
    }
    public function simpansublok(){
        $data = [
            'kode_lokasi' => $_POST['kode'],
            'nama_lokasi' => $_POST['nama'],
            'dept_id' => $_POST['dept']
        ];
        $query = $this->opnamemodel->simpansublok($data);
        if($query){
            $this->session->set_flashdata('pesanerror','Data tersimpan !');
            $this->session->set_flashdata('errorsimpan',1);
            echo $query;
        }
    }
    public function hapussublok($id){
        $query = $this->opnamemodel->hapussublok($id);
        if($query){
            $url = base_url().'opname/addsublok';
            redirect($url);
        }
    }
    public function editsublok(){
        $data = $_POST['id'];
        $query = $this->opnamemodel->getdatasublokbyid($data);
        echo json_encode($query);
    }
    public function updatesublok(){
        $data = [
            'id' => $_POST['id'],
            'nama_lokasi' => $_POST['nama']
        ];
        $query = $this->opnamemodel->updatesublok($data);
        if($query){
            $this->session->set_flashdata('pesanerror','Data terupdate !');
            $this->session->set_flashdata('errorsimpan',1);
            echo $query;
        }
    }

    public function addstok(){
        $data['lokasi'] = $this->opnamemodel->getlokasi();
        $this->load->view('opname/addstok',$data);
    }
    public function simpanstok(){
        $data = [
            'kode_lokasi' => $_POST['kodelokasi'],
            'periode' => $this->session->userdata('periodeopname'),
            'dept_id' => $this->session->userdata('deptstok'),
        ];
        $query = $this->opnamemodel->simpanstok($data);
        echo $query;
    }
    public function hapusstok($id){
        $query = $this->opnamemodel->hapusstok($id);
        if($query){
            $url = base_url().'opname/entrydata';
            redirect($url);
        }
    }
    public function entristok($page,$id){
        $cekonmachine = $this->opnamemodel->getdatastokbyid($id);
        $isonmachine = trim(strtoupper($cekonmachine['nama_lokasi']))=='ON MACHINE' ? true : false;

        $config['base_url'] = base_url().'opname/entristok/'; // The URL to your controller method
        $config['total_rows'] = $this->opnamemodel->countdatadetailstok($id,$isonmachine); // Total records in your table
        $config['per_page'] = 15; // Records per page
        $config['uri_segment'] = 3; // Which URL segment contains the page number
        $config['suffix'] = '/'.$this->uri->segment(4);
        $config['first_url'] = $config['base_url'] .'0/'. $config['suffix'];
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);

        // $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;
        $header['header'] = 'entri';
        $data = [
            'header' => $this->opnamemodel->getdatastokbyid($id),
            'data' => $this->opnamemodel->getdatadetailstok($id,$config['per_page'],$page),
            'fungsi' => 'opname',
            'datadept' => $this->opnamemodel->getdatadept(),
            'detailperiode' => $this->opnamemodel->getdetailperiode(),
            'jumlahrek' => $this->opnamemodel->countdatadetailstok($id,$isonmachine),
            'databobin' => $this->opnamemodel->getdatabobin()
        ];
        $data['links'] = $this->pagination->create_links();
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();
        if($this->session->userdata('sel-cari')==''){
            $this->session->set_userdata('sel-cari','barang');
        }

        $this->load->view('layouts/opname/header', $header);
        if($isonmachine){
            $this->load->view('opname/entrionmachine',$data);
        }else{
            $this->load->view('opname/entristok',$data);
        }
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function editentristok(){
        $id = $_POST['id'];
        $page = $_POST['page'];
        $kode = $_POST['kode'];
        $query = $this->opnamemodel->getdataentristokbyid($id);
        echo json_encode($query);
    }
    public function cari($kode,$dept,$id){
        if($kode=='caribarang'){
            $query['data'] = $this->opnamemodel->caribarang($dept,$id);
            $this->load->view('opname/pilihbarang',$query);      
        }else if($kode=='cariinsnopo' || $kode=='cariinsnomesin' ){
            if($kode=='cariinsnopo'){
                $query['data'] = $this->opnamemodel->caripo($dept,$id);
            }else{
                $query['data'] = $this->opnamemodel->cariinsnomesin($dept,$id);
            }
            $query['dept'] = $dept;
            $this->load->view('opname/pilihpo',$query);
        }else if($kode=='carispekbarang'){
            $query['data'] = $this->opnamemodel->carispekbarang($dept,$id);
            $this->load->view('opname/pilihspek',$query);
        }else if($kode=='carinomorbale'){
            $query['data'] = $this->opnamemodel->carinomorbale($dept,$id);
            $query['dept'] = $dept;
            $this->load->view('opname/pilihpo',$query);
        }else if($kode=='carinomorbc'){
            $query['data'] = $this->opnamemodel->carinomorbc($dept,$id);
            $query['dept'] = $dept;
            $this->load->view('opname/pilihpo',$query);
        }
    }
    public function carireg($kode){
        $dept = $_POST['dept'];
        $id = $_POST['keyw'];
        if($kode=='caribarang'){
            $query = $this->opnamemodel->caribarangreg($dept,$id);
            $jmlrek = $query->num_rows();
            $html = '';
            $no = 1;
            foreach ($query->result_array() as $que) {
                $html .= '<tr>';
                $html .= '<td class="font-kecil">' . $que['kode'] . '</td>';
                $html .= '<td class="font-kecil">' . $que['nama_barang'] . '</td>';
                $html .= '<td>';
                $html .= '<a href="#" id="pilihbarang" rel1="'.$que['id'].'" rel2="'.$que['nama_barang'].'" rel3="'.$que['kode'].'" rel4="" rel5="" rel6="0" rel7="'.$que['dln'].'" style="padding: 2px 3px !important;" class="btn btn-sm btn-success mr-1" data-message="Hapus IB" data-title="Pilih Data">Pilih</a>';
                $html .= '</td>';
                $html .= '</tr>';
            }
            $hasil = array('jumlah' => $jmlrek,'hasil' => $html);
            echo json_encode($hasil);
        }else if($kode=='caripo' || $kode=='cariinsnomesin' ){
            if($kode=='caripo'){
                $query = $this->opnamemodel->cariporeg($dept,$id);
            }else{
                $query['data'] = $this->opnamemodel->cariinsnomesin($dept,$id);
            }
            // $query['dept'] = $dept;
            $jmlrek = $query->num_rows();
            $html = '';
            $no = 1;
            foreach ($query->result_array() as $que) {
                $html .= '<tr>';
                $html .= '<td class="font-kecil">' . $que['skupo'] . '</td>';
                $html .= '<td class="font-kecil">' . $que['spek'] . '</td>';
                $html .= '<td>';
                $html .= '<a href="#" id="pilihbarang" rel1="0" rel2="'.$que['spek'].'" rel3="'.$que['skupo'].'" rel4="'.$que['po'].'" rel5="'.$que['item'].'" rel6="'.$que['dis'].'" rel7="'.$que['dln'].'" style="padding: 2px 3px !important;" class="btn btn-sm btn-success mr-1" data-message="Hapus IB" data-title="Pilih Data">Pilih</a>';
                $html .= '</td>';
                $html .= '</tr>';
            }
            $hasil = array('jumlah' => $jmlrek,'hasil' => $html);
            echo json_encode($hasil);
        }else if($kode=='carispek'){
            $query = $this->opnamemodel->carispekbarangreg($dept,$id);
            $jmlrek = $query->num_rows();
            $html = '';
            $no = 1;
            foreach ($query->result_array() as $que) {
                $html .= '<tr>';
                $html .= '<td class="font-kecil">' . $que['kode'] . '</td>';
                $html .= '<td class="font-kecil">' . $que['nama_barang'] . '</td>';
                $html .= '<td>';
                $html .= '<a href="#" id="pilihbarang" rel1="'.$que['id'].'" rel2="'.$que['nama_barang'].'" rel3="'.$que['kode'].'" rel4="" rel5="" rel6="0" rel7="'.$que['dln'].'" style="padding: 2px 3px !important;" class="btn btn-sm btn-success mr-1" data-message="Hapus IB" data-title="Pilih Data">Pilih</a>';
                $html .= '</td>';
                $html .= '</tr>';
            }
            $hasil = array('jumlah' => $jmlrek,'hasil' => $html);
            echo json_encode($hasil);
        }else if($kode=='carinomorbale'){
            $query['data'] = $this->opnamemodel->carinomorbale($dept,$id);
            $query['dept'] = $dept;
            $this->load->view('opname/pilihpo',$query);
        }else if($kode=='carinomorbc'){
            $query['data'] = $this->opnamemodel->carinomorbc($dept,$id);
            $query['dept'] = $dept;
            $this->load->view('opname/pilihpo',$query);
        }
    }
    public function cariidbarang(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','barang');
        $query = $this->opnamemodel->cariidbarang($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function cariidbarangreg(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','barang');
        $query = $this->opnamemodel->cariidbarangreg($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function cariinsnopo(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','insnopo');
        $query = $this->opnamemodel->cariinsnopo($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function cariinsnoporeg(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','insnopo');
        $query = $this->opnamemodel->cariinsnoporeg($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function cariinsnomesin(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','insnomesin');
        $query = $this->opnamemodel->cariinsnomesin($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function carispekbarang(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','spekbar');
        $query = $this->opnamemodel->carispekbarang($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function carispekbarangreg(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','spekbar');
        $query = $this->opnamemodel->carispekbarangreg($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function carinomorbale(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','nobale');
        $query = $this->opnamemodel->carinomorbale($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function carinomorbc(){
        $dept = $_POST['dept'];
        $keyw = $_POST['keyw'];
        $this->session->set_userdata('sel-cari','nomorbc');
        $query = $this->opnamemodel->carinomorbc($dept,$keyw);
        $jmlrek = $query->num_rows();
        $hasil = array('jumlah' => $jmlrek,'hasil' => $query->result());
        echo json_encode($hasil);
    }
    public function cariberatpo(){
        $data = $_POST['po'].$_POST['item'].$_POST['dis'];
        $sat = $_POST['sat'];
        $item = $_POST['item'];
        echo $this->opnamemodel->cariberatpo($sat,$data,$item);
    }
    public function simpanentristok(){
        $id = $_POST['id'];
        $data = [
            'tgl' => $this->session->userdata('periodeopname'),
            'id_stokopname' => $_POST['id'],
			'dept_id' => $_POST['dept'],
			'po' => $_POST['po'],
			'item' => $_POST['item'],
			'dis' => $_POST['dis'],
			'id_barang' => $_POST['idb'],
			'insno' => strtoupper($_POST['insno']),
			'nobontr' => strtoupper($_POST['nobontr']),
			'exnet' => $_POST['exnet'],
			'stok' => $_POST['stok'],
			'dln' => $_POST['dln'],
			'nobale' => strtoupper($_POST['nobale']),
			'satuan' => $_POST['satuan'],
			'ket' => $_POST['ket'],
			'pcs' => toAngka($_POST['pcs']),
			'kgs' => toAngka($_POST['kgs']),
			'nomor_bc' => $_POST['nobc'],
			'kodebob' => $_POST['bob'],
            'urut' => $_POST['urut'],
            'urai' => $_POST['urai'],
        ];
        $query = $this->opnamemodel->simpanentristok($data);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil disimpan !');
            $this->session->set_flashdata('errorsimpan',1);
            echo $query;
        }
    }
    public function updateentristok(){
        $data = [
			'po' => $_POST['po'],
			'item' => $_POST['item'],
			'dis' => $_POST['dis'],
			'id_barang' => $_POST['idb'],
			'insno' => strtoupper($_POST['insno']),
			'nobontr' => strtoupper($_POST['nobontr']),
			'exnet' => $_POST['exnet'],
			'stok' => $_POST['stok'],
			'dln' => $_POST['dln'],
			'nobale' => strtoupper($_POST['nobale']),
			'satuan' => $_POST['satuan'],
			'ket' => $_POST['ket'],
			'pcs' => toAngka($_POST['pcs']),
			'kgs' => toAngka($_POST['kgs']),
            'id' => $_POST['id'],
            'urut' => $_POST['urut'],
            'nomor_bc' => $_POST['nobc'],
            'dept_id' => $_POST['dept'],
            'kodebob' => $_POST['bob'],
            'urai' => $_POST['urai'],
        ];
        $query = $this->opnamemodel->updateentristok($data);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil diupdate !');
            $this->session->set_flashdata('errorsimpan',1);
            echo $query;
        }
    }
    public function hapusentristok($page,$kode,$id){
        $query = $this->opnamemodel->hapusentristok($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil dihapus !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function regbarang()
    {
        $config['base_url'] = base_url().'opname/regbarang/'; // The URL to your controller method
        $config['total_rows'] = $this->opnamemodel->countregbarang(); // Total records in your table
        $config['per_page'] = $this->session->userdata('perpage-rekapreg')=='' ? 25 : $this->session->userdata('perpage-rekapreg'); // Records per page
        $config['uri_segment'] = 3; // Which URL segment contains the page number
        $config['attributes'] = array('class' => 'page-link');

        $this->pagination->initialize($config);
        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $header['header'] = 'regbarang';
        $data = [
            'dept' => $this->dept_model->getdata(),
            'periode' => $this->opnamemodel->getdataperiode(),
            'fungsi' => 'regbarang',
            'datadept' => $this->opnamemodel->getdatadept(),
            'data' => $this->opnamemodel->getregbarang($config['per_page'],$page),
            'jumlahrek' => $config['total_rows'] 
        ];
        $data['links'] = $this->pagination->create_links();
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/regbarang', $data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function selesaiinput($page,$kode,$id){
        $query = $this->opnamemodel->selesaiinput($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data input Selesai, Terima kasih !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function batalinput($page,$kode,$id){
        $query = $this->opnamemodel->batalinput($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil dikembalikan agar bisa di Edit !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entrydata';
            redirect($url);
        }
    }
    public function selesaiverifikasi1($page,$kode,$id){
        $query = $this->opnamemodel->selesaiverifikasi($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data Verifikasi Selesai, Terima kasih !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entrydata';
            redirect($url);
        }
    }
    public function batalverifikasi1($page,$kode,$id){
        $query = $this->opnamemodel->batalverifikasi($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil dikembalikan ke status SELESAI, Terima kasih !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entrydata';
            redirect($url);
        }
    }
    public function selesairilis($page,$kode,$id){
        $query = $this->opnamemodel->selesairilis($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data Verifikasi Selesai, Terima kasih !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entrydata';
            redirect($url);
        }
    }
    public function batalrilis($page,$kode,$id){
        $query = $this->opnamemodel->batalrilis($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil dikembalikan ke status Verifikasi Data, Terima kasih !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entrydata';
            redirect($url);
        }
    }
    public function verifentristok(){
        $id = $_POST['id'];
        $page = $_POST['pg'];
        $head = $_POST['hd'];
        $query = $this->opnamemodel->verifentristok($id);
        if($query==0){        
            echo 'error';
        }else{
            echo strtoupper(datauser($query['user_verif'],'username')).' <span class="font-10">'.tglmysql2($query['tgl_verif']).'</span>';
        }
    }
    public function verifentrimesin(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->verifentrimesin($id);
        if($query){        
            echo strtoupper(datauser($query['user_verif'],'username')).' <span class="font-10">'.tglmysql2($query['tgl_verif']).'</span>';
        }
    }
    public function rilisentristok(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->rilisentristok($id);
        if($query==0){
            echo 'error';
        }else{        
            echo strtoupper(datauser($query['user_rilis'],'username')).' <span class="font-10">'.tglmysql2($query['tgl_rilis']).'</span>';
        }
    }
    public function rilisentrimesin(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->rilisentrimesin($id);
        if($query){        
            echo strtoupper(datauser($query['user_rilis'],'username')).' <span class="font-10">'.tglmysql2($query['tgl_rilis']).'</span>';
        }
    }
    public function samplingentristok(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->samplingentristok($id);
        if($query){        
            echo strtoupper('<span class="font-10">'.datauser($query['user_sampling1'],'username')).'</span>';
        }
    }
    public function samplingentristokmsn(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->samplingentristok($id,1);
        if($query){        
            echo strtoupper('<span class="font-10">'.datauser($query['user_sampling1'],'username')).'</span>';
        }
    }
    public function batalkansamplingstok($page,$id){
        $query = $this->opnamemodel->batalkansamplingstok($id);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function batalkansamplingstokmsn($page,$id){
        $query = $this->opnamemodel->batalkansamplingstok($id,1);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function samplingentrikap(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->samplingentrikap($id);
        if($query){        
            echo strtoupper('<span class="font-10">'.datauser($query['user_sampling2'],'username')).'</span><br><span class="font-10">'.tglmysql2($query['tgl_sampling2']).'</span>';
        }
    }
    public function batalkansamplingkap($page,$id){
        $query = $this->opnamemodel->batalkansamplingkap($id);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function samplingentrikapmsn(){
        $id = $_POST['id'];
        $query = $this->opnamemodel->samplingentrikap($id,1);
        if($query){        
            echo strtoupper('<span class="font-10">'.datauser($query['user_sampling2'],'username')).'</span>';
        }
    }
    public function batalkansamplingkapmsn($page,$id){
        $query = $this->opnamemodel->batalkansamplingkap($id,1);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function batalkanverifstok($page,$id){
        $query = $this->opnamemodel->batalkanverifstok($id);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function batalkanverifmesin($page,$id){
        $query = $this->opnamemodel->batalkanverifmesin($id,true);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function batalkanrilisstok($page,$id){
        $query = $this->opnamemodel->batalkanrilisstok($id);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function batalkanrilismesin($page,$id){
        $query = $this->opnamemodel->batalkanrilismesin($id);
        if($query){
            $kode = $query['id_stokopname'];
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function tambahdataonmachine($page,$id){
        $header['header'] = 'entri';
        $data = [
            'header' => $this->opnamemodel->getdatastokbyid($id),
            'fungsi' => 'opname',
            'datadept' => $this->opnamemodel->getdatadept(),
            'detailperiode' => $this->opnamemodel->getdetailperiode(),
            'jumlahrek' => $this->opnamemodel->countdatadetailstok($id),
            'mesin' => $this->opnamemodel->getmesinnetting($id),
            'bobin' => $this->opnamemodel->getdatabobin()
        ];
        $data['links'] = $this->pagination->create_links();
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/addonmachine',$data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function simpandataonmesin(){
        $data = [
            'id_stokopname' => $_POST['id'],
			'machno' => $_POST['mesin'],
			'po' => $_POST['po'], 
			'item' => $_POST['item'],
			'dis' => $_POST['dis'],
			'brg_id' => $_POST['idbarang'], 
			'insno' => $_POST['insno'], 
			'bunko' => toAngka($_POST['bunko']),
			'bunjmlbox' => toAngka($_POST['bunjmlbox']),
			'bunbrtbox' => toAngka($_POST['bunbrtbox']),
			'bunjmlmsn' => toAngka($_POST['bunjmlmsn']),
			'bunbrtmsn' => toAngka($_POST['bunbrtmsn']),
			'jnsbob' => $_POST['jnsbob'],
			'bobko' => toAngka($_POST['bobko']),
			'bobisi' => toAngka($_POST['bobisi']),
			'bobjmlmsn' => toAngka($_POST['bobjmlmsn']),
			'jmbobspl' => toAngka($_POST['jmbobspl']),
			'lot_dari' => toAngka($_POST['lot_dari']),
			'lot_sampai' => toAngka($_POST['lot_sampai']),
			'rpm' => toAngka($_POST['rpm']),
        ];
        $query = $this->opnamemodel->simpandataonmachine($data);
        if($query){
            $this->session->set_flashdata('pesanerror','Data on Machine tersimpan !');
            $this->session->set_flashdata('errorsimpan',1);
            echo $query;
        }
    }
    public function updatedataonmesin(){
        $data = [
            'id' => $_POST['id'],
            'idstok' => $_POST['idstok'],
			'machno' => $_POST['mesin'],
			'po' => $_POST['po'], 
			'item' => $_POST['item'],
			'dis' => $_POST['dis'],
			'brg_id' => $_POST['idbarang'], 
			'insno' => $_POST['insno'], 
			'bunko' => toAngka($_POST['bunko']),
			'bunjmlbox' => toAngka($_POST['bunjmlbox']),
			'bunbrtbox' => toAngka($_POST['bunbrtbox']),
			'bunjmlmsn' => toAngka($_POST['bunjmlmsn']),
			'bunbrtmsn' => toAngka($_POST['bunbrtmsn']),
			'jnsbob' => $_POST['jnsbob'],
			'bobko' => toAngka($_POST['bobko']),
			'bobisi' => toAngka($_POST['bobisi']),
			'bobjmlmsn' => toAngka($_POST['bobjmlmsn']),
			'jmbobspl' => toAngka($_POST['jmbobspl']),
			'lot_dari' => toAngka($_POST['lot_dari']),
			'lot_sampai' => toAngka($_POST['lot_sampai']),
			'rpm' => toAngka($_POST['rpm']),
        ];
        $query = $this->opnamemodel->updatedataonmachine($data);
        if($query){
            $this->session->set_flashdata('pesanerror','Data on Machine terupdate !');
            $this->session->set_flashdata('errorsimpan',1);
            echo $query;
        }
    }
    public function hapusentrionmesin($page,$kode,$id){
        $query = $this->opnamemodel->hapusentrionmesin($id);
        if($query){
            $this->session->set_flashdata('pesanerror','Data berhasil dihapus !');
            $this->session->set_flashdata('errorsimpan',1);
            
            $url = base_url().'opname/entristok/'.$page.'/'.$kode;
            redirect($url);
        }
    }
    public function editentrionmesin($page,$kode,$id){
        $header['header'] = 'entri';
        $data = [
            'header' => $this->opnamemodel->getdatastokbyid($kode),
            'data' => $this->opnamemodel->getdataonmesinbyid($id),
            'fungsi' => 'opname',
            'datadept' => $this->opnamemodel->getdatadept(),
            'detailperiode' => $this->opnamemodel->getdetailperiode(),
            'jumlahrek' => $this->opnamemodel->countdatadetailstok($id),
            'mesin' => $this->opnamemodel->getmesinnetting(),
            'bobin' => $this->opnamemodel->getdatabobin()
        ];
        $data['links'] = $this->pagination->create_links();
        $footer['data'] = $this->helpermodel->getdatafooter()->row_array();

        $this->load->view('layouts/opname/header', $header);
        $this->load->view('opname/editonmachine',$data);
        $this->load->view('layouts/opname/footer', $footer);
    }
    public function getberatbobin(){
        $kode = $_POST['bob'];
        $data = $this->db->get_where('tb_bobbin',['kodebob' => $kode])->row_array();
        echo $data['berat'];
    }
    public function carisublok(){
        $isi = $_POST['cari'];
        $this->session->set_userdata('cari-sublok',$isi);
        echo 1;
    }
    public function carientri(){
        $isi = $_POST['cari'];
        $this->session->set_userdata('cari-entri',$isi);
        echo 1;
    }
    public function updateaktif(){
        $id = $_POST['id'];
        echo $this->opnamemodel->updateaktif($id);
    }
    public function simpanbarangkestokdariopname(){
        $data = [
            'dept_id' => $_POST['dept'],
            'id_barang' => $_POST['idb'],
            'po' => $_POST['po'],
            'item' => $_POST['item'],
            'dis' => $_POST['dis'],
            'dln' => $_POST['dln'],
            'insno' => trim($_POST['insno']),
            'nobontr' => trim($_POST['nobontr']),
            'nobale' => trim($_POST['nobale']),
            'exnet' => $_POST['exnet'],
            'input_so' => 1,
            'periode_so' => $this->session->userdata('periodeopname'),
            'periode' => cekperiodedaritgl($this->session->userdata('periodeopname'))
        ];
        $hasil = $this->opnamemodel->simpanbarangkestokdariopname($data);
        echo $hasil;
    }
    public function hapusreg($id){
        $hasil = $this->opnamemodel->hapusreg($id);
        if($hasil){
            $url = base_url().'opname/regbarang';
            redirect($url);
        }
    }

    public function excel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();    // Buat sebuah variabel untuk menampung pengaturan style dari header tabel    

        $sheet->setCellValue('A1', "DATA DEPARTEMEN"); // Set kolom A1 dengan tulisan "DATA SISWA"    
        $sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1    

        // Buat header tabel nya pada baris ke 3    
        $sheet->setCellValue('A2', "NO"); // Set kolom A3 dengan tulisan "NO"    
        $sheet->setCellValue('B2', "KODE "); // Set kolom B3 dengan tulisan "KODE"    
        $sheet->setCellValue('C2', "NAMA DEPARTEMEN"); // Set kolom C3 dengan tulisan "NAMA SATUAN"      
        $sheet->setCellValue('D2', "KATEGORI");
        $sheet->setCellValue('E2', "OTH");
        // Panggil model Get Data   
        $dept = $this->dept_model->getdata();
        $no = 1;

        // Untuk penomoran tabel, di awal set dengan 1    
        $numrow = 3;

        // Set baris pertama untuk isi tabel adalah baris ke 3    
        foreach ($dept as $data) {
            $oth = cekoth($data['pb'], $data['bbl'], $data['adj']);
            // Lakukan looping pada variabel      
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->setCellValue('B' . $numrow, $data['dept_id']);
            $sheet->setCellValue('C' . $numrow, $data['departemen']);
            $sheet->setCellValue('D' . $numrow, strtoupper($data['nama']));
            $sheet->setCellValue('E' . $numrow, $oth);
            $no++;
            // Tambah 1 setiap kali looping      
            $numrow++; // Tambah 1 setiap kali looping    
        }


        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)    
        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        // Set orientasi kertas jadi LANDSCAPE    
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        // Set judul file excel nya    
        $sheet->setTitle("Data Departemen");

        // Proses file excel    
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="Data Departemen.xlsx"'); // Set nama file excel nya    
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $this->helpermodel->isilog('Download Excel DATA DEPARTEMEN');
    }
    public function toexcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();    // Buat sebuah variabel untuk menampung pengaturan style dari header tabel    

        // $sheet->setCellValue('A1', "INVENTORY " . datadepartemen($this->session->userdata('currdept'),'departemen')); // Set kolom A1 dengan tulisan "DATA SISWA"    
        // $sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1    
        // $sheet->setCellValue('A2', "Periode " . tgl_indo(tglmysql($this->session->userdata('tglawal')))." s/d ".tgl_indo(tglmysql($this->session->userdata('tglakhir')))); // Set kolom A1 dengan tulisan "DATA SISWA"    

        // Buat header tabel nya pada baris ke 3    
        $sheet->setCellValue('A1', "NO"); // Set kolom A3 dengan tulisan "NO"    
        $sheet->setCellValue('B1', "KODE BARANG"); // Set kolom B3 dengan tulisan "KODE"    
        $sheet->setCellValue('C1', "PO"); // Set kolom C3 dengan tulisan "NAMA SATUAN"      
        $sheet->setCellValue('D1', "NO");
        $sheet->setCellValue('E1', "DIS");
        $sheet->setCellValue('F1', "SPEK");
        $sheet->setCellValue('G1', "NOBONTR");
        $sheet->setCellValue('H1', "INSNO");
        $sheet->setCellValue('I1', "SUBLOK");
        $sheet->setCellValue('J1', "EXNET");
        $sheet->setCellValue('K1', "STOK");
        $sheet->setCellValue('L1', "NOBALE");
        $sheet->setCellValue('M1', "DLN");
        $sheet->setCellValue('N1', "PCS");
        $sheet->setCellValue('O1', "KGS");
        $sheet->setCellValue('P1', "BOBBIN");
        // Panggil model Get Data   
        $arrayu = [];
        $inv = $this->opnamemodel->getdata(0,0,1);
        $no = 1;

        // Untuk penomoran tabel, di awal set dengan 1    
        $numrow = 2;

        // Set baris pertama untuk isi tabel adalah baris ke 3    
        foreach ($inv->result_array() as $data) {
            $spekbarang = trim($data['po'])=='' ? $data['nama_barang'] : $data['spek'];
            $grade = $data['stok']==1 ? 'Grd A' : ($data['stok']==2 ? 'Grd B' : '');
            $exnet = $data['exnet']==1 ? 'Y' : '';
            // Lakukan looping pada variabel      
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->setCellValue('B' . $numrow, $data['kode']);
            $sheet->setCellValue('C' . $numrow, $data['po']);
            $sheet->setCellValue('D' . $numrow, $data['item']);
            $sheet->setCellValue('E' . $numrow, $data['dis']);
            $sheet->setCellValue('F' . $numrow, $spekbarang);
            $sheet->setCellValue('G' . $numrow, $data['nobontr']);
            $sheet->setCellValue('H' . $numrow, $data['insno']);
            $sheet->setCellValue('I' . $numrow, $data['kode_lokasi'].'-'.$data['nama_lokasi']);
            $sheet->setCellValue('J' . $numrow, $exnet);
            $sheet->setCellValue('K' . $numrow, $grade);
            $sheet->setCellValue('L' . $numrow, $data['nobale']);
            $sheet->setCellValue('M' . $numrow, $data['dln']);
            $sheet->setCellValue('N' . $numrow, $data['pcs']);
            $sheet->setCellValue('O' . $numrow, $data['kgs']);
            $sheet->setCellValue('P' . $numrow, $data['kodebob']);
            $no++;
            // Tambah 1 setiap kali looping      
            $numrow++; // Tambah 1 setiap kali looping    
        }


        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)    
        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        // Set orientasi kertas jadi LANDSCAPE    
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        // Set judul file excel nya    
        $sheet->setTitle(" DATA OPNAME");

        // Proses file excel    
        $filename = 'DATA OPNAME '.str_replace('.','',datadepartemen($this->session->userdata('currdept'),'departemen'));
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.$filename.'.xlsx"'); // Set nama file excel nya    
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $this->helpermodel->isilog('Download Excel DATA SO');
    }
    public function spltoexcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();    // Buat sebuah variabel untuk menampung pengaturan style dari header tabel    

        // $sheet->setCellValue('A1', "INVENTORY " . datadepartemen($this->session->userdata('currdept'),'departemen')); // Set kolom A1 dengan tulisan "DATA SISWA"    
        // $sheet->getStyle('A1')->getFont()->setBold(true); // Set bold kolom A1    
        // $sheet->setCellValue('A2', "Periode " . tgl_indo(tglmysql($this->session->userdata('tglawal')))." s/d ".tgl_indo(tglmysql($this->session->userdata('tglakhir')))); // Set kolom A1 dengan tulisan "DATA SISWA"    

        // Buat header tabel nya pada baris ke 3    
        $sheet->setCellValue('A1', "NO"); // Set kolom A3 dengan tulisan "NO"    
        $sheet->setCellValue('B1', "KODE BARANG"); // Set kolom B3 dengan tulisan "KODE"    
        $sheet->setCellValue('C1', "PO"); // Set kolom C3 dengan tulisan "NAMA SATUAN"      
        $sheet->setCellValue('D1', "NO");
        $sheet->setCellValue('E1', "DIS");
        $sheet->setCellValue('F1', "SPEK");
        $sheet->setCellValue('G1', "NOBONTR");
        $sheet->setCellValue('H1', "INSNO");
        $sheet->setCellValue('I1', "SUBLOK");
        $sheet->setCellValue('J1', "EXNET");
        $sheet->setCellValue('K1', "STOK");
        $sheet->setCellValue('L1', "NOBALE");
        $sheet->setCellValue('M1', "DLN");
        $sheet->setCellValue('N1', "PCS");
        $sheet->setCellValue('O1', "KGS");
        $sheet->setCellValue('P1', "SESUAI/TIDAK");
        $sheet->setCellValue('Q1', "INPUT OLEH");
        $sheet->setCellValue('R1', "SAMPLING 1");
        $sheet->setCellValue('S1', "KET SAMPLING 1");
        $sheet->setCellValue('T1', "SAMPLING 2");
        $sheet->setCellValue('U1', "KET SAMPLING 2");
        // Panggil model Get Data   
        $arrayu = [];
        $inv = $this->opnamemodel->getdataspl(0,0,1);
        $no = 1;

        // Untuk penomoran tabel, di awal set dengan 1    
        $numrow = 2;

        // Set baris pertama untuk isi tabel adalah baris ke 3    
        foreach ($inv->result_array() as $data) {
            $spekbarang = trim($data['po'])=='' ? $data['nama_barang'] : $data['spek'];
            $grade = $data['stok']==1 ? 'Grd A' : ($data['stok']==2 ? 'Grd B' : '');
            $exnet = $data['exnet']==1 ? 'Y' : '';
            $sesuai = $data['hasil_sampling1']==2 ? 'Tidak Sesuai' : ($data['hasil_sampling2']==2 ? 'Tidak Sesuai' : 'Sesuai');
            // Lakukan looping pada variabel      
            $sheet->setCellValue('A' . $numrow, $no);
            $sheet->setCellValue('B' . $numrow, $data['kode']);
            $sheet->setCellValue('C' . $numrow, $data['po']);
            $sheet->setCellValue('D' . $numrow, $data['item']);
            $sheet->setCellValue('E' . $numrow, $data['dis']);
            $sheet->setCellValue('F' . $numrow, $spekbarang);
            $sheet->setCellValue('G' . $numrow, $data['nobontr']);
            $sheet->setCellValue('H' . $numrow, $data['insno']);
            $sheet->setCellValue('I' . $numrow, $data['kode_lokasi'].'-'.$data['nama_lokasi']);
            $sheet->setCellValue('J' . $numrow, $exnet);
            $sheet->setCellValue('K' . $numrow, $grade);
            $sheet->setCellValue('L' . $numrow, $data['nobale']);
            $sheet->setCellValue('M' . $numrow, $data['dln']);
            $sheet->setCellValue('N' . $numrow, $data['pcs']);
            $sheet->setCellValue('O' . $numrow, $data['kgs']);
            $sheet->setCellValue('P' . $numrow, $sesuai);
            $sheet->setCellValue('Q' . $numrow, datauser($data['user_add']));
            $sheet->setCellValue('R' . $numrow, datauser($data['user_sampling1']));
            $sheet->setCellValue('S' . $numrow, $data['ket_sampling1']);
            $sheet->setCellValue('T' . $numrow, datauser($data['user_sampling2']));
            $sheet->setCellValue('U' . $numrow, $data['ket_sampling2']);
            // $sheet->setCellValue('P' . $numrow, $data['kodebob']);
            $no++;
            // Tambah 1 setiap kali looping      
            $numrow++; // Tambah 1 setiap kali looping    
        }


        // Set height semua kolom menjadi auto (mengikuti height isi dari kolommnya, jadi otomatis)    
        $sheet->getDefaultRowDimension()->setRowHeight(-1);
        // Set orientasi kertas jadi LANDSCAPE    
        $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
        // Set judul file excel nya    
        $sheet->setTitle(" DATA OPNAME");

        // Proses file excel    
        $filename = 'DATA REKAP SAMPLING '.str_replace('.','',datadepartemen($this->session->userdata('currdeptopnamespl'),'departemen'));
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="'.$filename.'.xlsx"'); // Set nama file excel nya    
        header('Cache-Control: max-age=0');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        $this->helpermodel->isilog('Download Excel DATA SAMPLING');
    }
    public function cetakpdf()
    {
        $pdf = new PDF('P', 'mm', 'A4');
        $pdf->AliasNbPages();
        // $pdf->setMargins(5,5,5);
        $pdf->AddFont('Lato', '', 'Lato-Regular.php');
        $pdf->AddFont('Latob', '', 'Lato-Bold.php');
        $pdf->SetFillColor(7, 178, 251);
        $pdf->SetFont('Latob', '', 12);
        // $isi = $this->jualmodel->getrekap();
        $pdf->SetFillColor(205, 205, 205);
        $pdf->AddPage();
        $pdf->Image(base_url() . 'assets/image/logodepanK.png', 155, 5, 55);
        $pdf->Cell(30, 18, 'DATA DEPARTEMEN');
        $pdf->ln(12);
        $pdf->SetFont('Latob', '', 10);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(20, 8, 'KODE', 1, 0, 'C');
        $pdf->Cell(55, 8, 'NAMA DEPARTEMEN', 1, 0, 'C');
        $pdf->Cell(55, 8, 'KATEGORI', 1, 0, 'C');
        $pdf->Cell(55, 8, 'OTHER', 1, 0, 'C');
        $pdf->SetFont('Lato', '', 10);
        $pdf->ln(8);
        $detail = $this->dept_model->getdata();
        $no = 1;
        foreach ($detail as $det) {
            $oth = cekoth($det['pb'], $det['bbl'], $det['adj']);
            $pdf->Cell(10, 6, $no++, 1, 0, 'C');
            $pdf->Cell(20, 6, $det['dept_id'], 1);
            $pdf->Cell(55, 6, $det['departemen'], 1);
            $pdf->Cell(55, 6, strtoupper($det['nama']), 1);
            $pdf->Cell(55, 6, $oth, 1);
            $pdf->ln(6);
        }
        $pdf->SetFont('Lato', '', 8);
        $pdf->ln(10);
        $pdf->Cell(190, 6, 'Tgl Cetak : ' . date('d-m-Y H:i:s') . ' oleh ' . datauser($this->session->userdata('id'), 'name'), 0, 0, 'R');
        $pdf->Output('I', 'Data Departemen.pdf');
        $this->helpermodel->isilog('Download PDF DATA DEPARTEMEN');
    }
    public function viewuraidata($id){
        $data['header'] = $this->opnamemodel->getdataentristokbyid($id);
        $data['detail'] = $this->opnamemodel->getdatauraibyid($id);
        $this->load->view('opname/viewurai',$data);
    }
    public function uraidata(){
        $hasil = $this->opnamemodel->uraidata();
        if ($hasil){
            $url = base_url().'opname/dataopname';
            redirect($url);
        }
    }
    public function hitungonmachine($page,$id){
        $hasil = $this->opnamemodel->hitungonmachine($id);
        if ($hasil){
            $url = base_url().'opname/entristok/'.$page.'/'.$id;
            redirect($url);
        }
    }
    public function addevidence($id,$page=0,$idhead=0){
        $data = [
            'id' => $id,
            'page' => $page,
            'head' => $idhead,
            'msn' => 0,
            'data' => $this->opnamemodel->getentribyid($id)->row_array(),
            'dataerror' => $this->opnamemodel->getdataerror($id),
        ];
        $this->load->view('opname/addevidence',$data);
    }
    public function addevidencemsn($id,$page=0,$idhead=0){
        $data = [
            'id' => $id,
            'page' => $page,
            'head' => $idhead,
            'msn' => 1,
            'data' => $this->opnamemodel->getentribyidmsn($id)->row_array(),
            'dataerror' => $this->opnamemodel->getdataerror($id),
        ];
        $this->load->view('opname/addevidence',$data);
    }
    public function addevidencekap($id,$page=0,$idhead=0){
        $data = [
            'id' => $id,
            'page' => $page,
            'head' => $idhead,
            'msn' => 0,
            'data' => $this->opnamemodel->getentribyid($id)->row_array(),
            'dataerror' => $this->opnamemodel->getdataerror($id),
        ];
        $this->load->view('opname/addevidencekap',$data);
    }
    public function addevidencekapmsn($id,$page=0,$idhead=0){
        $data = [
            'id' => $id,
            'page' => $page,
            'head' => $idhead,
            'msn' => 1,
            'data' => $this->opnamemodel->getentribyidmsn($id)->row_array(),
            'dataerror' => $this->opnamemodel->getdataerror($id),
        ];
        $this->load->view('opname/addevidencekap',$data);
    }
    public function simpansampling($page,$idhead){
        $hasil = $this->opnamemodel->simpansampling();
        if($hasil){
            $url = base_url().'opname/entristok/'.$page.'/'.$idhead;
            redirect($url);
        }
    }
    public function simpansamplingmsn($page,$idhead){
        $hasil = $this->opnamemodel->simpansamplingmsn();
        if($hasil){
            $url = base_url().'opname/entristok/'.$page.'/'.$idhead;
            redirect($url);
        }
    }
    public function simpansamplingkap($page,$idhead){
        $hasil = $this->opnamemodel->simpansamplingkap();
        if($hasil){
            $url = base_url().'opname/entristok/'.$page.'/'.$idhead;
            redirect($url);
        }
    }
    public function simpansamplingkapmsn($page,$idhead){
        $hasil = $this->opnamemodel->simpansamplingkapmsn();
        if($hasil){
            $url = base_url().'opname/entristok/'.$page.'/'.$idhead;
            redirect($url);
        }
    }
    public function upload_photo() {
        // Upload configuration
        $config['upload_path']   = './uploads/photos/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif|heic';
        $config['max_size']      = 4096; // 2MB limit
        $config['encrypt_name']  = TRUE; // Renames file to a random string to prevent overwrites

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('photo')) {
            // Upload failed
            echo json_encode([
                'status'  => false,
                'message' => strip_tags($this->upload->display_errors())
            ]);
        } else {
            // Upload success
            $uploadData = $this->upload->data();
            $fileName   = $uploadData['file_name'];
            $title      = $this->input->post('title', TRUE);

            // Example: Save $title and $fileName to database via your Model
            // $this->Item_model->insert(['title' => $title, 'photo' => $fileName]);

            echo json_encode([
                'status'    => true,
                'file_name' => $fileName
            ]);
        }
    }
    public function viewsampling($id,$page=0,$idhead=0){
        $data = [
            'id' => $id,
            'page' => $page,
            'head' => $idhead,
            'msn' => 1,
            'data' => $this->opnamemodel->getentribyid($id)->row_array(),
            'dataerror' => $this->opnamemodel->getdataerror($id),
        ];
        $this->load->view('opname/looksampling',$data);
    }
}

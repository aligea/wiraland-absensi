<div class="row">
  <div class="col-xs-8">
    <div class="row" >
      
      <div class="col-xs-12">
        <h3>{$data.company}</h3>
        <div class="baris">
        	<span class="kolom1">Kode Karyawan</span> 
          <span class="kolom2">: {$data.kodekaryawan}</span>
        </div>
        <div class="baris">
          <span class="kolom1">Nama</span> 
          <span class="kolom2">: {$data.namakaryawan}</span>
        </div>
        <div class="baris">
          <span class="kolom1">Divisi</span> 
          <span class="kolom2">: {$data.kode_divisi} - {$data.nama_divisi}</span>
        </div>
        <div class="baris">
          <span class="kolom1">Jabatan</span> 
          <span class="kolom2">: {$data.kode_jabatan} - {$data.nama_jabatan}</span>
        </div>
        <div class="baris">
        	<span class="kolom1">Jam kerja</span> 
          <span class="kolom2">: {$data.namashift} [{$data.jam_masuk} - {$data.jam_pulang}]</span>
        </div>

         <h3>LOG ABSENSI</h3>
        <div class="baris">
          <span class="kolom1">Tanggal</span> 
          <span class="kolom2">: {date('d-M-y', strtotime({$data.log_tanggal}))}<!--[tanggal keluar gaji]--></span>
        </div>
        <div class="baris">
          <span class="kolom1">Jenis Log</span> 
          <span class="kolom2">: <span class="label label-{$data.log_tipeClass}">{$data.log_tipe}</span> <span class="label label-{$data.insertbyClass}">{$data.insertby}</span></span>
        </div>
        <div class="baris">
          <span class="kolom1">Jam</span> 
          <span class="kolom2">: {$data.jam}</span>
        </div>
        <div class="baris">
          <span class="kolom1">Status</span> 
          <span class="kolom2">: {if ($data.is_ontime == 1)} <span class="label label-primary">Ontime</span> {else} <span class="label label-danger">Terlambat</span> {/if}</span>
        </div>
      
      </div>
    </div>
  </div>
  <div class="col-xs-4" align="center">
    <div><img src="{fix_url($data.imagekaryawan)}" class="img-responsive img-thumbnail" /> <br /> Pas photo</div>
    <div><img src="{fix_url($data.image)}" class="img-responsive img-thumbnail" /> <br />Foto log absensi</div>
  </div>
</div>
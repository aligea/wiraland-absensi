<div class="item-post" id="">
  <div class="row">
    <div class="col-xs-8">
      <div class="row" >
        <div class="col-xs-3" style="padding-top:20px;"><img src="{$baseurl}/image/resize?h=100&w=100&file={str_replace('[baseurlroot]', $baseurl,$data.header.images)}" class="img-responsive" /></div>
        <div class="col-xs-9">
          <h3>{$data.header.company}</h3>
          <div class="baris"> <span class="kolom1">Nama</span> <span class="kolom2">: {$data.header.nama} / {$data.header.kodekaryawan} </span> </div>
          <div class="baris"> <span class="kolom1">Jam kerja</span> <span class="kolom2">: 
          	{$data.header.namashift} [{date('H:i', strtotime($data.header.jam_masuk))} - {date('H:i', strtotime($data.header.jam_pulang))}]</span> </div>
          <div class="baris"> <span class="kolom1">Upah per hari</span> <span class="kolom2">: 
          	Rp.{number_format($data.header.upah_perhari)}</span> </div>
        </div>
      </div>
    </div>
    <div class="col-xs-4">
      <h3>SLIP GAJI</h3>
      <div class="baris"> <span class="kolom1">Tanggal :</span> <span class="header_tanggal">{date('d-M-y', strtotime($data.header.tanggal))}<!--[tanggal keluar gaji]--></span> </div>
      <div class="baris"> <span class="kolom1">Referensi :</span> <span class="header_kode">{$data.header.kode} <!--[kode penggajian]--></span> </div>
      <div class="baris"> <span class="kolom1">Total :</span> <span class="kolom2">Rp.{number_format($data.detail.total)}</span> </div>
    </div>
  </div>
  <div class="row">
    <div class="col-xs-12">
      <div class="clearfix">
        <hr>
      </div>
      <div class="table-responsive">
        <table class="table table-condensed table-bordered">
          <thead>
            <tr>
              <th>Hari</th>
              <th>Tanggal</th>
              <th>Divisi</th>
              <th>Masuk</th>
              <th>Pulang</th>
              <th>D.L</th>
              <th>U.L</th>
              <th>Status</th>
              <th>Keterangan</th>
              <th>Jumlah</th>
            </tr>
          </thead>
          <tbody>
            {foreach from=$data.detail.info item=detail}
            <tr>
              <td>{namahari_indo($detail.tanggal)}</td>
              <td>{date('d-M-y', strtotime($detail.tanggal))}</td>
              <td>{$detail.divisi}</td>
              <td class="text-right">{$detail.masuk}</td>
              <td class="text-right">{$detail.pulang}</td>
              <td class="text-right">{pembilang_waktu_jam_menit($detail.durasi_lembur)}</td>
              <td class="text-right">{number_format($detail.upah_lembur)}</td>
              <td>{$detail.status}</td>
              <td>{$detail.keterangan}</td>
              <td class="text-right">{number_format($detail.jumlahdata)}</td>
            </tr>
            {/foreach}
          </tbody>
          <tfoot>
            <tr>
              <td colspan="9" class="text-right">Total</td>
              <td class="text-right">Rp. {number_format($data.detail.total)}</td>
            </tr>
          </tfoot>
        </table>
<div style="padding:0;margin:0;font-style:italic;font-size:x-small;">
DL = Durasi Lembut;
UL = Upah Lembur;
</div>
      </div>
    </div>
  </div>
</div>

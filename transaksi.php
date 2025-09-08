<?php
include('tugas1/header2.php');
?>
<main class="app-main">
  <!--begin::App Content Header-->
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6"><h3 class="mb-0">Halaman Transaksi Pembelian</h3></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">Transaksi Pembelian</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content Header-->

  <!--begin::App Content-->
  <div class="app-content">
    <div class="container-fluid">
      <div class="row g-4">
        <div class="col-12">
          <div class="card card-primary card-outline mb-4">
            <div class="card-header"><div class="card-title">Form Transaksi</div></div>
            <form>
              <div class="card-body">
                <div class="row">
                  <!-- Kolom Kiri -->
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label>No. Nota</label>
                      <input type="text" class="form-control" value="0001" readonly>
                    </div>
                    <div class="mb-3">
                      <label>Tanggal Nota</label>
                      <input type="date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="mb-3">
                      <label>Kode Barang</label>
                      <select class="form-select">
                        <option>-- Pilih Barang --</option>
                        <option value="0001">0001 | Kodi</option>
                        <option value="0002">0002 | Dus</option>
                      </select>
                    </div>
                    <div class="mb-3">
                      <label>Nama Barang</label>
                      <input type="text" class="form-control" readonly>
                    </div>
                  </div>

                  <!-- Kolom Kanan (Total) -->
                  <div class="col-md-6 d-flex justify-content-end align-items-start">
                    <h2 class="text-danger">Rp 0,-</h2>
                  </div>
                </div>

                <!-- Input Harga & Jumlah -->
                <div class="row mt-3">
                  <div class="col-md-3">
                    <label>Harga Satuan</label>
                    <input type="number" class="form-control" readonly>
                  </div>
                  <div class="col-md-3">
                    <label>Jumlah Beli</label>
                    <input type="number" class="form-control" placeholder="Masukan Jumlah">
                  </div>
                  <div class="col-md-3">
                    <label>Harga Akhir</label>
                    <input type="number" class="form-control" readonly>
                  </div>
                  <div class="col-md-3 d-flex align-items-end">
                    <button type="button" class="btn btn-info w-100">Tambah</button>
                  </div>
                </div>

                <hr>
                <!-- Tabel Barang -->
                <h6>Daftar Barang</h6>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead class="table-light">
                      <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Harga Akhir</th>
                        <th>Opsi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td colspan="7" class="text-center">Belum ada data</td>
                      </tr>
                    </tbody>
                  </table>
                </div>

                <!-- Supplier & Keterangan -->
                <div class="row">
                  <div class="col-md-6">
                    <label>Supplier</label>
                    <select class="form-select">
                      <option>-- Pilih Supplier --</option>
                      <option>PT Maju Jaya</option>
                      <option>CV Sejahtera</option>
                    </select>
                  </div>
                  <div class="col-md-6">
                    <label>Keterangan</label>
                    <input type="text" class="form-control">
                  </div>
                </div>
              </div>

              <!-- Tombol Simpan -->
              <div class="card-footer text-start">
                <button type="submit" class="btn btn-danger btn-lg w-50">Simpan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!--end::App Content-->
</main>
<?php
include('tugas1/footer2.php');
?>

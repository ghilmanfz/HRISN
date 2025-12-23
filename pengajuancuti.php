<?php 
session_start();
include 'koneksi.php';
if (!isset($_SESSION["pegawai"])){
    echo "<script>alert('Harap Login Terlebih Dahulu');</script>";
    echo "<script> location='login.php'; </script>";
}

If ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $deskripsi = $_POST['deskripsi'];
    $awal = $_POST['date1'];
    $akhir = $_POST['date'];
    $status = 1;

    $lampiran = $_FILES['lampiran']['name'];
    $lokasi = $_FILES['lampiran']['tmp_name'];
    $folder = "foto/" . $lampiran;

    if (move_uploaded_file($lokasi, $folder)) {
        $pegawai_id = $_SESSION['pegawai']['id'];
        $query = "INSERT INTO pengajuancuti (id, judul, deskripsi, lampiran, tanggalawal, tanggalakhir, status)
                  VALUES ('$pegawai_id', '$judul', '$deskripsi', '$lampiran', '$awal', '$akhir', $status)";
        
        if (mysqli_query($koneksi, $query)) {
            echo "<script>alert('Pengajuan cuti berhasil disimpan.');</script>";
            echo "<script>location='index.php';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan saat menyimpan data.');</script>";
        }
    } else {
        echo "<script>alert('Gagal mengupload lampiran.');</script>";
    }
}
?>
<?php include 'header.php' ?>

<style>
.fc-event-image {
    cursor: pointer;
}

/* body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f4f4;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.date-container {
    background-color: #fff;
    padding: 20px 30px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}

input[type="date"] {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

input[type="date"]:focus {
    border-color: #007bff;
    outline: none;
} */
</style>

<div class="container-fluid page-header mb-5 wow fadeIn" data-wow-delay="0.1s">
    <div class="container text-center">
        <h1 class="display-4 text-white animated slideInDown mb-4">Pengajuan Cuti</h1>
    </div>
</div>


<div class="container-fluid d-flex justify-content-center align-items-center bg-primary" style="height: 100vh;">
    <div class="date-container p-4 bg-light rounded shadow" style="min-width: 400px;">
        <div class="row text-center mb-3">
            <div class="col-12">
                <h2>Form Pengajuan Cuti</h2>
            </div>
        </div>


        <form method="post" enctype="multipart/form-data">
            <div class="mb-3 form-group">
                <h5>
                    <label for="nama text-center">Judul</label>
                </h5>
                <input type="text" id="judul" class="form-control" name="judul" placeholder="Masukkan judul cuti"
                    value="<?php if (!empty($_POST['judul'])) echo $_POST['judul'] ?>">
            </div>

            <div class="mb-3 form-group">
                <h5>
                    <label for="deskripsi">Deskripsi</label>
                </h5>
                <input id="deskripsi" class="form-control" name="deskripsi" rows="2"
                    placeholder="Tulis Deskripsi tambahan"
                    value="<?php if (!empty($_POST['deskripsi'])) echo $_POST['deskripsi'] ?>">
            </div>

            <div class="mb-3 form-group">
                <h5>
                    <label for="lampiran">lampiran</label>
                </h5>
                <input id="lampiran" name="lampiran" class="form-control" style="font:bold; color:blue;" type="file"
                    rows="2" value="<?php if(!empty($_POST['lampiran'])) echo $_POST['lampiran'] ?>">
            </div>

            <div class="row mb-3 form-group">
                <div class="col-md-6">
                    <h5>
                        <label for="awal">Awal Cuti</label>
                    </h5>
                    <input type="date" id="awal" class="form-control" name="date1"
                        value="<?php if(!empty($_POST['date1'])) echo $_POST['date1'] ?>">
                </div>
                <div class="col-md-6">
                    <h5>
                        <label for="akhir">Akhir Cuti</label>
                    </h5>
                    <input type="date" id="date" class="form-control" name="date"
                        value="<?php if(!empty($_POST['date'])) echo $_POST['date'] ?>">
                </div>
            </div>

            <div class="row">
                <div class="col text-center">
                    <button class="btn btn-primary w-50 mt-3">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>



<?php include 'footer.php' ?>
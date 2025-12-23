<?php include 'header.php'; ?>

<div class="container-xxl py-5">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-12">
                <div class="section-header text-center">
                    <h1 class="display-5 mb-3">Panduan Absensi Mobile</h1>
                    <p>Instruksi untuk menggunakan absensi di HP/Mobile</p>
                </div>
            </div>
        </div>
        
        <div class="row g-4 mt-3">
            <!-- Langkah 1: Permission -->
            <div class="col-lg-6">
                <div class="card h-100 shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Langkah 1: Izin Browser</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <strong><i class="fas fa-exclamation-triangle"></i> Penting!</strong><br>
                            Browser akan meminta izin untuk:
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"><i class="fas fa-map-marker-alt text-success"></i> <strong>Akses Lokasi (GPS)</strong><br>
                                <small>Klik "Allow" / "Izinkan" saat muncul popup</small>
                            </li>
                            <li class="list-group-item"><i class="fas fa-camera text-primary"></i> <strong>Akses Kamera</strong><br>
                                <small>Klik "Allow" / "Izinkan" untuk kamera</small>
                            </li>
                        </ul>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i> Jika terlewat, refresh halaman dan izinkan kembali
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Langkah 2: GPS -->
            <div class="col-lg-6">
                <div class="card h-100 shadow">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-satellite-dish"></i> Langkah 2: Pastikan GPS Aktif</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong><i class="fas fa-mobile-alt"></i> Pengaturan HP:</strong>
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                <strong>Android:</strong><br>
                                Pengaturan → Lokasi → Nyalakan GPS
                            </li>
                            <li class="list-group-item">
                                <strong>iPhone:</strong><br>
                                Pengaturan → Privacy → Location Services → On
                            </li>
                            <li class="list-group-item">
                                <strong>Akurasi Tinggi:</strong><br>
                                Pilih "High Accuracy" atau "Akurasi Tinggi"
                            </li>
                        </ul>
                        <div class="mt-3">
                            <small class="text-muted">
                                <i class="fas fa-lightbulb"></i> Untuk hasil terbaik, gunakan di area terbuka
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Langkah 3: Absensi -->
            <div class="col-lg-12 mt-4">
                <div class="card shadow">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Langkah 3: Proses Absensi</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-icon bg-primary text-white rounded-circle mx-auto mb-2" style="width:50px;height:50px;line-height:50px;">
                                    <i class="fas fa-mouse-pointer"></i>
                                </div>
                                <h6>Klik Absen</h6>
                                <small>Pilih "Absen Masuk" atau "Absen Pulang"</small>
                            </div>
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-icon bg-success text-white rounded-circle mx-auto mb-2" style="width:50px;height:50px;line-height:50px;">
                                    <i class="fas fa-crosshairs"></i>
                                </div>
                                <h6>Tunggu GPS</h6>
                                <small>Tunggu notifikasi "Lokasi berhasil dideteksi"</small>
                            </div>
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-icon bg-info text-white rounded-circle mx-auto mb-2" style="width:50px;height:50px;line-height:50px;">
                                    <i class="fas fa-camera"></i>
                                </div>
                                <h6>Ambil Foto</h6>
                                <small>Klik "Capture" untuk mengambil foto</small>
                            </div>
                            <div class="col-md-3 text-center mb-3">
                                <div class="step-icon bg-danger text-white rounded-circle mx-auto mb-2" style="width:50px;height:50px;line-height:50px;">
                                    <i class="fas fa-paper-plane"></i>
                                </div>
                                <h6>Submit</h6>
                                <small>Klik "Absen Masuk/Pulang" untuk mengirim</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Troubleshooting -->
            <div class="col-lg-12 mt-4">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="fas fa-exclamation-triangle"></i> Troubleshooting</h5>
                    </div>
                    <div class="card-body">
                        <div class="accordion" id="troubleshootAccordion">
                            
                            <!-- Error Lokasi -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingLocation">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLocation">
                                        <i class="fas fa-map-marker-alt text-danger me-2"></i> "Lokasi tidak terdeteksi"
                                    </button>
                                </h2>
                                <div id="collapseLocation" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        <strong>Solusi:</strong>
                                        <ul>
                                            <li>Pastikan GPS HP aktif</li>
                                            <li>Refresh halaman web</li>
                                            <li>Izinkan akses lokasi saat browser bertanya</li>
                                            <li>Coba di area terbuka (tidak di dalam gedung)</li>
                                            <li>Gunakan WiFi + Data untuk akurasi GPS</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Error Kamera -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingCamera">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCamera">
                                        <i class="fas fa-camera text-warning me-2"></i> "Kamera tidak bisa dibuka"
                                    </button>
                                </h2>
                                <div id="collapseCamera" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        <strong>Solusi:</strong>
                                        <ul>
                                            <li>Tutup aplikasi lain yang menggunakan kamera</li>
                                            <li>Refresh halaman web</li>
                                            <li>Izinkan akses kamera saat browser bertanya</li>
                                            <li>Pastikan browser up-to-date</li>
                                            <li>Coba browser lain (Chrome, Firefox, Safari)</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Error Radius -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingRadius">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRadius">
                                        <i class="fas fa-ban text-info me-2"></i> "Di luar radius kantor"
                                    </button>
                                </h2>
                                <div id="collapseRadius" class="accordion-collapse collapse" data-bs-parent="#troubleshootAccordion">
                                    <div class="accordion-body">
                                        <strong>Solusi:</strong>
                                        <ul>
                                            <li>Pastikan Anda berada dalam radius 100 meter dari kantor</li>
                                            <li>Tunggu GPS mendapat sinyal yang akurat</li>
                                            <li>Cek di halaman "Info Lokasi" untuk melihat jarak Anda</li>
                                            <li>Hubungi admin jika koordinat kantor salah</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Test Tools -->
            <div class="col-lg-12 mt-4">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-tools"></i> Test Tools</h5>
                    </div>
                    <div class="card-body text-center">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <a href="test_mobile.html" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-mobile-alt"></i><br>Test Mobile
                                </a>
                                <small class="d-block mt-2 text-muted">Test kamera & GPS di HP</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="info_lokasi.php" class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-map"></i><br>Info Lokasi
                                </a>
                                <small class="d-block mt-2 text-muted">Cek jarak ke kantor</small>
                            </div>
                            <div class="col-md-4 mb-3">
                                <a href="debug_koordinat.php" class="btn btn-warning btn-lg w-100">
                                    <i class="fas fa-bug"></i><br>Debug
                                </a>
                                <small class="d-block mt-2 text-muted">Debug koordinat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kembali -->
            <div class="col-lg-12 mt-4 text-center">
                <a href="index.php" class="btn btn-secondary btn-lg">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
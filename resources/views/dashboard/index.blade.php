@include('layout.head', ['title' => 'Dashboard'])
@include('layout.header')
@include('layout.sidebar')

<div class="page-body">
    <br>

    <div class="container-fluid">
        <div class="row g-4">
            <!-- Welcome Card -->
            <div class="col-md-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h4 class="card-title mb-2">👋 Selamat Datang, {{ Auth::user()->name }}!</h4>
                        <p class="card-text">
                            Terima kasih telah menggunakan sistem ini. Harap gunakan web ini dengan bijak untuk mendukung kegiatan analisis data yang lebih akurat dan efisien.
                        </p>
                    </div>
                </div>
            </div>

            <!-- What is Apriori -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title">🔍 Apa itu Algoritma Apriori?</h5>
                        <p class="card-text">
                            Apriori adalah algoritma data mining yang digunakan untuk menemukan pola asosiasi antar item dalam sekumpulan data transaksi.
                            Algoritma ini bekerja berdasarkan prinsip bahwa subset dari item yang sering muncul juga harus sering muncul.
                        </p>
                        <ul>
                            <li><strong>Support:</strong> Frekuensi kemunculan kombinasi item.</li>
                            <li><strong>Confidence:</strong> Tingkat kepercayaan dari sebuah pola yang terbentuk.</li>
                            <li><strong>Lift:</strong> Hubungan korelasi antar item.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Tujuan Penggunaan -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="card-title">🎯 Tujuan Penggunaan</h5>
                        <p class="card-text">
                            Sistem ini bertujuan untuk membantu pengguna menganalisis data historis transaksi dan menemukan pola tersembunyi yang dapat digunakan
                            sebagai dasar pengambilan keputusan, seperti:
                        </p>
                        <ul>
                            <li>Rekomendasi barang/material</li>
                            <li>Identifikasi pola pembelian</li>
                            <li>Optimalisasi inventaris</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('layout.footer')

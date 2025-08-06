@include('layout.head', ['title' => 'Analisis Data'])
@include('layout.header')
@include('layout.sidebar')

<div class="page-body pt-4 px-4">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header card-no-border pb-0">
                        <h3 class="mb-2">Data Transaksi</h3>
                    </div>
                    <div class="card-body">
                        <form class="form theme-form raise-form" id="formAnalisis" action="{{ route('analisisData.analisis') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="excelApriori">Import Excel</label>
                                <input class="form-control" id="excelApriori" type="file" name="excelApriori"
                                    accept=".xlsx,.xls">
                                <div class="form-text">
                                    Format file harus Excel dengan kolom: Transaksi_Id, Tanggal, Tujuan, Material,
                                    Nama_Material
                                </div>
                            </div>
                            <div class="text-end">
                                <button class="btn btn-primary btn-air-light me-2" type="submit">Analisa</button>
                                <button class="btn btn-danger btn-air-light" type="reset">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header card-no-border pb-0">
                        <h3>Informasi</h3>
                    </div>
                    <div class="card-body dark-alert">
                        <div class="alert alert-light-primary" role="alert">
                            <p>Algoritma Apriori akan menganalisis pola pemakaian material berdasarkan data transaksi.
                                Hasil analisis berupa frequent itemsets dan association rules akan ditampilkan di bawah.
                            </p>
                        </div>
                        <div class="alert alert-light-secondary" role="alert">
                            <p>Proses analisis mungkin memakan waktu untuk dataset yang besar. Pastikan file Excel
                                sesuai format sebelum mengupload.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div id="loadingMessage" style="display:none; text-align:center; margin-top:20px;">
            <div class="d-flex justify-content-center mb-3">
                <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
            <p class="mb-3 fs-5">⏳ Sedang memproses analisis data... Mohon tunggu sebentar.</p>
            <div class="progress" style="height: 20px;">
                <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                    role="progressbar" style="width: 0%">0%</div>
            </div>
        </div>

    </div>
</div>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('formAnalisis');
        const loadingMessage = document.getElementById('loadingMessage');

        const progressBar = document.getElementById('progressBar');

        form.addEventListener('submit', function () {
            loadingMessage.style.display = 'block';
            form.style.display = 'none';

            // Fake progress animation
            let progress = 0;
            const interval = setInterval(() => {
                if (progress >= 99) {
                    clearInterval(interval);
                    return;
                }
                progress += Math.random() * 2;
                progress = Math.min(progress, 99);
                progressBar.style.width = progress + '%';
                progressBar.innerText = Math.floor(progress) + '%';
            }, 200); // Setiap 200ms naik sedikit
        });
    });
</script>
@include('layout.footer')


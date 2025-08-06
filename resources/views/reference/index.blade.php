@include('layout.head', ['title' => 'Reference'])
@include('layout.header')
@include('layout.sidebar')

<div class="page-body pt-4 px-4">
    <div class="container-fluid">
        <div class="row g-4">
            <!-- Referensi Apriori -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header card-no-border pb-0">
                        <h3 class="mb-2">Referensi Apriori</h3>
                        <p class="text-muted mb-0">Atur parameter untuk perhitungan algoritma</p>
                    </div>
                    <div class="card-body">
                        <form class="form theme-form raise-form" action="{{ route('reference.update') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="support">Support (%)</label>
                                <input class="form-control" id="support" type="number" name="support"
                                    value="{{ $reference->support }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="confidence">Confidence (%)</label>
                                <input class="form-control" id="confidence" type="number" name="confidence"
                                    value="{{ $reference->confidence }}">
                            </div>
                            <div class="text-end">
                                <button class="btn btn-primary btn-air-light me-2" type="submit">Update</button>
                                <button class="btn btn-danger btn-air-light" type="reset">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Referensi Algoritma -->
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header card-no-border pb-0">
                        <h3 class="mb-2">
                            <i class="fi fi-rr-settings me-2 text-primary"></i>
                            Informasi
                        </h3>
                    </div>
                    <div class="card-body">
                        <p class="mb-3">
                            <i class="fa-solid fa-percent text-info me-2"></i>
                            <strong>Support:</strong> Menunjukkan seberapa sering kombinasi item muncul dalam dataset.
                        </p>
                        <p class="mb-3">
                            <i class="fa-solid fa-percent text-info me-2"></i>
                            <strong>Confidence:</strong> Mengukur kekuatan hubungan antar item berdasarkan data historis.
                        </p>
                        <p class="text-muted">
                            <i class="fi fi-rr-info me-2 text-secondary"></i>
                            Nilai-nilai ini digunakan untuk menghasilkan aturan asosiasi dari dataset. Semakin tinggi support dan confidence, semakin kuat relevansi aturan yang ditemukan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>




@include('layout.footer')

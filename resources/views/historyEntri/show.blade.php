@include('layout.head', ['title' => 'History Analisis Data'])
@include('layout.header')
@include('layout.sidebar')

<div class="page-body pt-4 px-4">
    <div class="container-fluid">
        <div class="row g-4">

            <!-- Ringkasan -->
            @if(isset($data['summary']))

            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header card-no-border pb-0">
                        <h3 class="mb-2">History Ringkasan Analisis</h3>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">Total Transaksi: <strong>{{ $data['summary']['total_transactions'] }}</strong></li>
                            <li class="list-group-item">Jumlah Material Unik: <strong>{{ $data['summary']['unique_materials'] }}</strong></li>
                            <li class="list-group-item">Minimum Support: <strong>{{ $data['summary']['min_support'] * 100 }}%</strong></li>
                            <li class="list-group-item">Minimum Confidence: <strong>{{ $data['summary']['min_confidence'] * 100 }}%</strong></li>
                        </ul>
                    </div>
                </div>
            </div>
            @endif
            @if(isset($data['association_rules']) && count($data['association_rules']))
            <div class="col-xl-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Confidence vs Lift</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="liftConfidenceChart"></canvas>
                    </div>
                </div>
            </div>
            @endif

            {{-- @if(isset($data['frequent_itemsets']) && count($data['frequent_itemsets']))
            <div class="col-xl-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Visualisasi Support Itemset</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="supportChart"></canvas>
                    </div>
                </div>
            </div>
            @endif --}}

            @if(isset($data['association_rules']) && count($data['association_rules']))
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Visualisasi Confidence Rule</h4>
                    </div>
                    <div class="card-body">
                        <canvas id="confidenceChart"></canvas>
                    </div>
                </div>
            </div>
            @endif



            <!-- Frequent Itemsets -->
            @if(isset($data['frequent_itemsets']) && count($data['frequent_itemsets']))
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Frequent Itemsets</h4>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Itemset</th>
                                    <th>Support</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['frequent_itemsets'] as $index => $itemset)
                                    <tr>
                                        <td>{{ (int)$index + 1 }}</td>
                                        <td>{{ implode(', ', $itemset['items']) }}</td>
                                        <td>{{ $itemset['support'] * 100 }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Association Rules -->
            @if(isset($data['association_rules']) && count($data['association_rules']))
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Association Rules</h4>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Antecedent</th>
                                    <th>Consequent</th>
                                    <th>Support</th>
                                    <th>Confidence</th>
                                    <th>Lift</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data['association_rules'] as $i => $rule)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ implode(', ', $rule['antecedent']) }}</td>
                                        <td>{{ implode(', ', $rule['consequent']) }}</td>
                                        <td>{{ $rule['support'] * 100 }}%</td>
                                        <td>{{ $rule['confidence'] * 100 }}%</td>
                                        <td>{{ $rule['lift'] }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>

@include('layout.footer')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    @if(isset($data['frequent_itemsets']))
    const supportLabels = {!! json_encode(array_map(fn($item) => implode(', ', $item['items']), $data['frequent_itemsets'])) !!};
    const supportData = {!! json_encode(array_map(fn($item) => $item['support'], $data['frequent_itemsets'])) !!};
    const supportChartEl = document.getElementById('supportChart');

    if (supportChartEl) {
        new Chart(supportChartEl, {
            type: 'bar',
            data: {
                labels: supportLabels,
                datasets: [{
                    label: 'Support',
                    data: supportData,
                    backgroundColor: 'rgba(75, 192, 192, 0.7)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Support dari Frequent Itemsets' }
                }
            }
        });
    } else {
        console.warn("supportChart canvas not found");
    }
    @endif

    @if(isset($data['association_rules']))
    const confidenceLabels = {!! json_encode(array_map(fn($rule) => implode(', ', $rule['antecedent']) . ' → ' . implode(', ', $rule['consequent']), $data['association_rules'])) !!};
    const confidenceData = {!! json_encode(array_map(fn($rule) => $rule['confidence'], $data['association_rules'])) !!};
    const confidenceChartEl = document.getElementById('confidenceChart');
    if (confidenceChartEl) {
        new Chart(confidenceChartEl, {
            type: 'bar',
            data: {
                labels: confidenceLabels,
                datasets: [{
                    label: 'Confidence',
                    data: confidenceData,
                    backgroundColor: 'rgba(255, 159, 64, 0.7)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    title: { display: true, text: 'Confidence dari Association Rules' }
                },
                scales: {
                    x: { ticks: { autoSkip: false, maxRotation: 90, minRotation: 45 } }
                }
            }
        });
    } else {
        console.warn("confidenceChart canvas not found");
    }

    const liftConfidenceData = {!! json_encode(array_map(fn($rule) => [
        'x' => $rule['confidence'],
        'y' => $rule['lift']
    ], $data['association_rules'])) !!};
    const liftConfidenceChartEl = document.getElementById('liftConfidenceChart');
    if (liftConfidenceChartEl) {
        new Chart(liftConfidenceChartEl, {
            type: 'scatter',
            data: {
                datasets: [{
                    label: 'Lift vs Confidence',
                    data: liftConfidenceData,
                    backgroundColor: 'rgba(153, 102, 255, 0.7)'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Scatter Plot: Confidence vs Lift'
                    }
                },
                scales: {
                    x: { title: { display: true, text: 'Confidence' }, min: 0, max: 1 },
                    y: { title: { display: true, text: 'Lift' } }
                }
            }
        });
    } else {
        console.warn("liftConfidenceChart canvas not found");
    }
    @endif
});
</script>


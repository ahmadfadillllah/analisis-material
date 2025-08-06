@include('layout.head', ['title' => 'History Entri'])
@include('layout.header')
@include('layout.sidebar')

<div class="page-body">
    <br>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Card for the Earnings Trend Chart -->
            <div class="col-sm-12">
                            <div class="card">
                                <div class="card-header pb-0 card-no-border">
                                    <h3>History Entri</h3>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="display" id="basic-9">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Code</th>
                                                    <th>Date Report</th>
                                                    <th>Support</th>
                                                    <th>Confidence</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($history as $his)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td><span class="badge rounded-pill badge-light-primary">{{ $his->uuid }}</span></td>
                                                    <td>{{ \Carbon\Carbon::parse($his->created_at)->translatedFormat('d F Y H:i') }}</td>
                                                    <td>{{ $his->support }}%</td>
                                                    <td>{{ $his->confidence }}%</td>
                                                    <td>
                                                        <ul class="action">
                                                            <li class="edit">
                                                                <a href="{{ route('historyEntri.show', $his->uuid) }}"><i data-feather="edit"></i></a>
                                                            </li>
                                                            <li class="delete">
                                                                <a href="#" data-bs-toggle="modal" data-bs-target="#deleteHistory{{ $his->uuid }}"><i data-feather="trash-2"></i></a>
                                                            </li>
                                                        </ul>
                                                    </td>
                                                </tr>
                                                @include('historyEntri.modal.delete')
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
        </div>
    </div>

</div>

@include('layout.footer')

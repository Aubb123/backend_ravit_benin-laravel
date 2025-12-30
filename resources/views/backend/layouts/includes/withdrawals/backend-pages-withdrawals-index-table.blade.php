@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des retraits</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        <a class="btn create-new btn-primary" href="#">
            {{ config('app.name') }}
        </a>
    </div>
</div>
<!--  -->
<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table id="example" class="table table-bordered">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Utilisateur</th>
                    <th>Montant</th>    
                    <th>Statut</th>
                    <th>Source</th>
                    <th>Méthode de paiement</th>
                    <th>Téléphone</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($withdrawals as $withdrawal)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a class="badge bg-label-primary" href="{{ route('backend.users.show', $withdrawal->user->token) }}">
                            {{$withdrawal->user->fullname ?? $withdrawal->user->fullname}}
                        </a>
                    </td>
                    <td>
                        <span class="fw-bold text-danger">
                            - {{ $withdrawal->amount }} FCFA
                        </span>
                    </td>
                    <td>
                        @switch($withdrawal->status)
                            @case('send')
                                <span class="badge bg-info">Envoyé</span>
                                @break
                            @case('accept')
                                <span class="badge bg-success">Accepté</span>
                                @break
                            @case('rejected')
                                <span class="badge bg-danger">Rejeté</span>
                                @break
                            @case('processing_completed')
                                <span class="badge bg-success">Traitement terminé</span>
                                @break
                            @default
                                <span class="badge bg-secondary">{{ucfirst($withdrawal->status)}}</span>
                        @endswitch
                    </td>
                    <td>
                        @if($withdrawal->from == 'pay')
                            <span class="badge bg-info">Compte principal</span>
                        @elseif($withdrawal->from == 'caution')
                            <span class="badge bg-warning">Caution</span>
                        @endif
                    </td>
                    <td>
                        @if($withdrawal->payment_method)
                            <span class="badge bg-label-info">
                                {{$withdrawal->payment_method->name ?? 'N/A'}}
                            </span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($withdrawal->number_phone)
                            <span class="text-primary">{{$withdrawal->number_phone}}</span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($withdrawal->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('backend.withdrawals.show', $withdrawal->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@section('script')
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/jszip.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/pdfmake.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/vfs_fonts.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'backend/datatables/buttons.print.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            $('#example').DataTable({
                dom: 'Bfrtip',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                dom: '<"row"<"col-md-6"B><"col-md-6"f>>' +
                    '<"row"<"col-md-12"tr>>' +
                    '<"row"<"col-md-5"l><"col-md-7"p>>',
                order: [[0, 'desc']], // Trier par date décroissante
                columnDefs: [
                    {
                        targets: [4], // Colonne montant
                        className: 'text-end'
                    },
                    {
                        targets: [-1], // Dernière colonne (actions)
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // Initialiser les tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

    </script>
@endsection()
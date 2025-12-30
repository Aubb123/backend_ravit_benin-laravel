@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des dépôts</h5>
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
                    <th>ID Transaction</th>
                    <th>Statut Transaction</th>
                    <th>Utilisateur</th>
                    <th>Montant</th>    
                    <th>Destination</th>
                    <th>Méthode de paiement</th>
                    <th>Téléphone</th>
                    <th>Date de création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deposits as $deposit)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a href="{{ route('backend.deposits.show', $deposit->token) }}">
                            {{ $deposit->transaction_id }}
                        </a>
                    </td>
                    <td>
                        @switch($deposit->transaction_status)
                            @case('completed')
                            @case('success')
                                <span class="badge bg-success">Réussi</span>
                                @break
                            @case('pending')
                                <span class="badge bg-warning">En attente</span>
                                @break
                            @case('failed')
                            @case('error')
                                <span class="badge bg-danger">Échoué</span>
                                @break
                            @default
                                <span class="badge bg-secondary">{{ucfirst($deposit->transaction_status)}}</span>
                        @endswitch
                    </td>
                    <td>
                        <a class="badge bg-label-primary" href="{{ route('backend.users.show', $deposit->user->token) }}">
                            {{$deposit->user->fullname ?? $deposit->user->name}}
                        </a>
                    </td>
                    <td>
                        <span class="fw-bold text-success">
                            {{ $deposit->amount }} FCFA
                        </span>
                    </td>
                    <td>
                        @if($deposit->destination == 'pay')
                            <span class="badge bg-info">Compte principal</span>
                        @elseif($deposit->destination == 'caution')
                            <span class="badge bg-warning">Caution</span>
                        @endif
                    </td>
                    <td>
                        @if($deposit->payment_method)
                            <span class="badge bg-label-info">
                                {{$deposit->payment_method->name ?? 'N/A'}}
                            </span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($deposit->number_phone)
                            <span class="text-primary">{{$deposit->number_phone}}</span>
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($deposit->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('backend.deposits.show', $deposit->token) }}" class="btn btn-sm btn-warning" title="Voir">
                            <i class="icon-base ri ri-eye-line icon-12px me-1"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<!--  -->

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
                        targets: [3], // Colonne montant
                        className: 'text-end'
                    },
                    {
                        targets: [-1], // Dernière colonne (actions)
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
    </script>
@endsection()
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des transactions</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        <a class="btn create-new btn-primary" href="#">
            {{config('app.name')}}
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
                    <th>Auteur</th>
                    <th>Commande</th>
                    <th>Montant</th> 
                    <th>Méthode paiement</th>
                    <th>État</th>
                    <th>Type</th>
                    <th>Numéro</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $transaction)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><a class="badge bg-label-primary" href="{{ route('backend.users.show', $transaction->user->token) }}">{{$transaction->user->fullname}}</a></td>
                    <td><a class="@if($transaction->order) badge @else badge bg-info @endif" href="{{ route('backend.orders.show', $transaction->order ? $transaction->order->token : 'null') }}">{{$transaction->order ? $transaction->order->token : 'Aucun achat'}}</a></td>
                    <td>{{$transaction->amount}} FCFA</td>
                    <td><a class="badge bg-label-secondary" href="{{ route('backend.payment_methods.show', $transaction->paymentMethod->token) }}">{{$transaction->paymentMethod->name}}</a></td>
                    <td>
                        @if($transaction->etat == false)
                            <span class="badge bg-danger">Échecs</span>
                        @endif
                        @if($transaction->etat == true)
                            <span class="badge bg-success">Succès</span>
                        @endif
                    </td>
                    <td><span class="badge bg-label-info">{{$transaction->transaction_type}}</span></td>
                    <td><span class="text-secondary">{{$transaction->transaction_number ? $transaction->transaction_number : 'Pas de Numéro'}}</span></td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($transaction->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($transaction->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <form method="POST" id="delete-form-{{$transaction->token}}" action="{{ route('backend.transactions.destroy', $transaction->token) }}">
                            @csrf
                            @method('delete')
                            <a href="{{ route('backend.transactions.show', $transaction->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                            <a href="{{ route('backend.transactions.edit', $transaction->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$transaction->token}}', 'Êtes-vous sûr de vouloir supprimer cette transaction ?')">
                                <i class="icon-base ri ri-delete-bin-6-line icon-12px me-1"></i>
                            </button>
                        </form>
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
            });
        });
    </script>
@endsection()
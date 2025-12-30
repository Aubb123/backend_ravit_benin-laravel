@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des commandes</h5>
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
                    <th>Personnalisé ?</th>
                    <th>Montant total</th>
                    <th>Montant payé</th>
                    <th>Statut paiement</th>
                    <th>Statut</th>
                    <th>Date limite</th>
                    <th>Transaction(s)</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><a class="badge bg-label-primary" href="{{ route('backend.users.show', $order->user->token) }}">{{$order->user->fullname}}</a></td>
                    <td><a href="{{ route('backend.orders.show', $order->token) }}">{{$order->token}}</a></td>
                    <td>
                        @if($order->is_customized == false)
                            <span class="badge bg-danger">NON</span>
                        @endif
                        @if($order->is_customized == true)
                            <span class="badge bg-success">OUI</span>
                        @endif
                    </td>
                    <td>{{$order->amount_total}} FCFA</td>
                    <td>{{$order->amount_paid}} FCFA</td>
                    <td>
                        @if($order->payment_status == 'pending')
                            <span class="badge bg-tansparent" style="background-color: #0e2f8b;">En attente</span>
                        @endif
                        @if($order->payment_status == 'in_progress')
                            <span class="badge bg-tansparent" style="background-color: #f9b761ff;">En cours</span>
                        @endif
                        @if($order->payment_status == 'paid')
                            <span class="badge bg-tansparent" style="background-color: #358b0e;">Payé</span>
                        @endif
                        @if($order->payment_status == 'cancelled')
                            <span class="badge bg-tansparent" style="background-color: #8b0e0e;">Annulé</span>
                        @endif
                    </td>
                    <td>
                        @if($order->statut == 'failure')
                            <span class="badge bg-danger">Échecs</span>
                        @endif
                        @if($order->statut == 'success')
                            <span class="badge bg-success">Succès</span>
                        @endif
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($order->due_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td><a href="{{ route('backend.orders.transactions', $order->token) }}" class="badge bg-info">{{$order->transactions ? $order->transactions->count() : 0}} Transaction(s)</a></td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($order->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($order->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('backend.orders.show', $order->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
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
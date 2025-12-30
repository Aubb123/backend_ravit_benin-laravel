@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Confirmation de livraison</h5>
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
                    <th>Code commande</th>
                    <th>Vérification</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveryConfirmations as $deliveryConfirmation)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><a class="badge bg-label-primary" href="{{ route('backend.users.show', $deliveryConfirmation->deliverie->user->token) }}">{{$deliveryConfirmation->deliverie->user->fullname}}</a></td>
                    <td><a class="badge bg-text-primary" href="{{ route('backend.orders.show', $deliveryConfirmation->deliverie->order->token) }}">{{$deliveryConfirmation->deliverie->order->token}}</a></td>
                    <td>{{ $deliveryConfirmation->code_order }}</td>
                    <td>
                        @if($deliveryConfirmation->verification == false)
                            <span class="badge bg-danger"> Échecs</span>
                        @endif
                        @if($deliveryConfirmation->verification == true)
                            <span class="badge bg-success">Succès</span>
                        @endif
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($deliveryConfirmation->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($deliveryConfirmation->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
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
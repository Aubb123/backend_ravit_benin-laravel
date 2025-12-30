@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des livraisons</h5>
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
                    <th>Statut</th>
                    <th>Début livraison</th>
                    <th>Date livraison</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($deliveries as $deliverie)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><a class="badge bg-label-primary" href="{{ route('backend.users.show', $deliverie->user->token) }}">{{$deliverie->user->fullname}}</a></td>
                    <td><a class="badge bg-text-primary" href="{{ route('backend.orders.show', $deliverie->order->token) }}">{{$deliverie->order->token}}</a></td>
                    <td>
                        @if($deliverie->status == 'pending')
                            <span class="badge" style="background-color: #1969da;">En attente</span>
                        @endif
                        @if($deliverie->status == 'in_progress')
                            <span class="badge" style="background-color: #899802;">En cours</span>
                        @endif
                        @if($deliverie->status == 'delivered')
                            <span class="badge" style="background-color: #29da19;">Livré</span>
                        @endif
                        @if($deliverie->status == 'failed')
                            <span class="badge" style="background-color: #FF0000;">Échecs</span>
                        @endif
                    </td>
                    <td>
                        @if($deliverie->delivered_at)
                            {{ mb_convert_case(\Carbon\Carbon::parse($deliverie->started_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}
                        @else

                        @endif
                    </td>
                    <td>
                        @if($deliverie->delivered_at)
                            {{ mb_convert_case(\Carbon\Carbon::parse($deliverie->delivered_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}
                        @else

                        @endif
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($deliverie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($deliverie->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <form method="POST" id="delete-form-{{$deliverie->token}}" action="{{ route('backend.deliveries.destroy', $deliverie->token) }}">
                            @csrf
                            @method('delete')
                            <a href="{{ route('backend.deliveries.show', $deliverie->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                            <a href="{{ route('backend.deliveries.edit', $deliverie->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$deliverie->token}}', 'Êtes-vous sûr de vouloir supprimer ?')">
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
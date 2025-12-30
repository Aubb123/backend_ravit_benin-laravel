@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des annulations de commandes</h5>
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
                    <th>Utilisateur</th>
                    <th>Type d'annulation</th>
                    <th>Commande</th>
                    <th>Livraison</th>
                    <th>Montant remboursé</th>
                    <th>Description</th>
                    <th>Date d'annulation</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderCanceleds as $orderCanceled)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a class="badge bg-label-primary" href="{{ route('backend.users.show', $orderCanceled->user->token) }}">
                            {{$orderCanceled->user->fullname}}
                        </a>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">{{ucfirst($orderCanceled->type)}}</span>
                    </td>
                    <td>
                        @if($orderCanceled->order)
                            <a href="{{ route('backend.orders.show', $orderCanceled->order->token) }}" class="badge bg-primary">
                                {{$orderCanceled->order->token}}
                            </a>
                        @else
                            <span class="badge bg-light text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        @if($orderCanceled->orderDeliverie)
                            <a href="{{ route('backend.orderDeliveries.show', $orderCanceled->orderDeliverie->token) }}" class="badge bg-success">
                                Livraison {{$orderCanceled->orderDeliverie->numero}}
                            </a>
                        @else
                            <span class="badge bg-light text-muted">N/A</span>
                        @endif
                    </td>
                    <td>
                        <strong class="text-danger">{{number_format($orderCanceled->amount, 0, ',', ' ')}} FCFA</strong>
                    </td>
                    <td>
                        <span class="text-truncate d-inline-block" style="max-width: 200px;" title="{{$orderCanceled->description}}">
                            {{Str::limit($orderCanceled->description, 50)}}
                        </span>
                    </td>
                    <td>
                        {{ mb_convert_case(\Carbon\Carbon::parse($orderCanceled->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}
                    </td>
                    <td>
                        <a href="{{ route('backend.orderCanceleds.show', $orderCanceled->id) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row m-4">
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="card-text">Total annulations</p>
                        <div class="d-flex align-items-end mb-2">
                            <h4 class="card-title mb-0 me-2">{{$orderCanceleds->count()}}</h4>
                        </div>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-danger rounded p-2">
                            <i class="ri-close-circle-line ri-22px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="card-text">Montant total remboursé</p>
                        <div class="d-flex align-items-end mb-2">
                            <h4 class="card-title mb-0 me-2">{{number_format($orderCanceleds->sum('amount'), 0, ',', ' ')}} FCFA</h4>
                        </div>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-warning rounded p-2">
                            <i class="ri-refund-2-line ri-22px"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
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
                order: [[0, 'asc']], // Tri par défaut sur la première colonne (plus ancien en premier)
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/French.json'
                }
            });
        });
    </script>
@endsection()
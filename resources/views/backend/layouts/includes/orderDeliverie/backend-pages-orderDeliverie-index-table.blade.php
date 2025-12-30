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
                    <th>Code</th>
                    <th>Commande</th>
                    <th>Livraison N°</th>
                    <th>Statut</th>
                    <th>Type livraison</th>
                    <th>1ère livraison</th>
                    <th>2ème livraison</th>
                    <th>Date choisie</th>
                    <th>Montant</th>
                    <th>Créé le</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orderDeliveries as $orderDelivery)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <span class="badge bg-label-info">{{ $orderDelivery->code }}</span>
                    </td>
                    <td>
                        @if($orderDelivery->order)
                            <a href="{{ route('backend.orders.show', $orderDelivery->order->token ?? $orderDelivery->order->id) }}" 
                            class="text-decoration-none">
                                <span class="badge bg-label-primary">{{ $orderDelivery->order->code ?? $orderDelivery->order->token }}</span>
                            </a>
                        @else
                            <span class="text-muted">Commande supprimée</span>
                        @endif
                    </td>
                    <td>
                        @if($orderDelivery->numero == 1)
                            <span class="badge bg-label-primary">
                                <i class="ri-number-1 me-1"></i>1ère livraison
                            </span>
                        @else
                            <span class="badge bg-label-secondary">
                                <i class="ri-number-2 me-1"></i>2ème livraison
                            </span>
                        @endif
                    </td>
                    <td>
                        @switch($orderDelivery->order_status)
                            @case('pending')
                                <span class="badge bg-warning">
                                    <i class="ri-time-line me-1"></i>En attente
                                </span>
                                @break
                            @case('processing_in_progress')
                                <span class="badge bg-info">
                                    <i class="ri-loader-4-line me-1"></i>Traitement en cours
                                </span>
                                @break
                            @case('processing_completed')
                                <span class="badge bg-primary">
                                    <i class="ri-check-line me-1"></i>Traitement terminé
                                </span>
                                @break
                            @case('delivery_in_progress')
                                <span class="badge bg-secondary">
                                    <i class="ri-truck-line me-1"></i>Livraison en cours
                                </span>
                                @break
                            @case('delivered')
                                <span class="badge bg-success">
                                    <i class="ri-check-double-line me-1"></i>Livré
                                </span>
                                @break
                            @case('cancel')
                                <span class="badge bg-danger">
                                    <i class="ri-close-line me-1"></i>Annulé
                                </span>
                                @break
                            @default
                                <span class="badge bg-light">{{ $orderDelivery->order_status }}</span>
                        @endswitch
                    </td>
                    <td>
                        @if($orderDelivery->delivery_type == 'home')
                            <span class="badge bg-label-success">
                                <i class="ri-home-line me-1"></i>Domicile
                            </span>
                        @else
                            <span class="badge bg-label-warning">
                                <i class="ri-store-line me-1"></i>Retrait
                            </span>
                        @endif
                    </td>
                    <td>
                        <small class="d-block">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDelivery->first_delivery_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, "UTF-8") }}
                        </small>
                    </td>
                    <td>
                        <small class="d-block">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDelivery->second_delivery_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, "UTF-8") }}
                        </small>
                    </td>
                    <td>
                        @if($orderDelivery->delivery_date)
                        <small class="d-block">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDelivery->delivery_date)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, "UTF-8") }}
                        </small>
                        @else
                        <small class="d-block">
                            -
                        </small>
                        @endif
                    </td>
                    <td>
                        @if($orderDelivery->delivery_amount > 0)
                            <span class="fw-bold text-primary">
                                {{ number_format($orderDelivery->delivery_amount, 0, ',', ' ') }} FCFA
                            </span>
                        @else
                            <span class="badge bg-label-success">
                                <i class="ri-gift-line me-1"></i>Gratuit
                            </span>
                        @endif
                    </td>
                    <td>
                        <span class="text-muted">
                            {{ mb_convert_case(\Carbon\Carbon::parse($orderDelivery->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY'), MB_CASE_TITLE, "UTF-8") }}
                        </span>
                        <small class="d-block">
                            {{ \Carbon\Carbon::parse($orderDelivery->created_at)->format('H:i') }}
                        </small>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="ri-more-2-line"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" 
                                href="{{ route('backend.orderDeliveries.show', $orderDelivery->token) }}">
                                    <i class="ri-eye-line me-2"></i>Voir détails
                                </a>
                            </div>
                        </div>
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
                order: [[0, 'asc']], // Tri par défaut sur la première colonne (plus ancien en premier)
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/French.json'
                }
            });
        });
    </script>
@endsection()
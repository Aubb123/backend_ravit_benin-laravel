@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des demandes de financiers</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        {{-- <a class="btn create-new btn-primary" href="{{ route('backend.become_financiers.create') }}">
            Créer
        </a> --}}
    </div>
</div>
<!--  -->
<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table id="example" class="table table-bordered">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Montant proposé</th>
                    <th>Statut</th>
                    <th>Utilisateur</th>
                    <th>Date de demande</th>
                    <th>Dernière modification</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($become_financiers as $financier)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a href="{{ route('backend.become.financiers.show', $financier->token) }}">
                            {{$financier->first_name}} {{$financier->last_name}}
                        </a>
                    </td>
                    <td>{{$financier->email}}</td>
                    <td>{{$financier->phone}}</td>
                    <td>{{number_format($financier->proposed_amount, 2, ',', ' ')}} FCFA</td>
                    <td>
                        @if($financier->status == 'pending')
                            <span class="badge bg-warning">En attente</span>
                        @endif
                        @if($financier->status == 'approved')
                            <span class="badge bg-success">Approuvé</span>
                        @endif
                        @if($financier->status == 'rejected')
                            <span class="badge bg-danger">Rejeté</span>
                        @endif
                    </td>
                    <td>
                        <a class="badge bg-label-primary" href="{{ route('backend.become.financiers.show', $financier->user->token) }}">
                            {{$financier->user->fullname}}
                        </a>
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($financier->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($financier->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('backend.become.financiers.show', $financier->token) }}" class="btn btn-sm btn-warning" title="Voir">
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
            });
        });
    </script>
@endsection()
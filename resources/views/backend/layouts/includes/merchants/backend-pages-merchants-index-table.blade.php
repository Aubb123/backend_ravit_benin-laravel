@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des demandes marchands</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        <!-- Optionnel si tu veux permettre de créer manuellement une demande -->
        {{-- <a class="btn create-new btn-primary" href="{{ route('backend.merchant-applications.create') }}">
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
                    <th>Entreprise</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Date de demande</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($merchantApplications as $application)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a href="{{ route('backend.become.merchant.show', $application->token) }}">
                            {{ $application->first_name }} {{ $application->last_name }}
                        </a>
                    </td>
                    <td>{{ Str::limit($application->business_name, 30) }}</td>
                    <td>{{ $application->email }}</td>
                    <td>{{ $application->phone }}</td>
                    <td>
                        @if($application->status == 'pending')
                            <span class="badge bg-warning">En attente</span>
                        @elseif($application->status == 'approved')
                            <span class="badge bg-success">Approuvée</span>
                        @elseif($application->status == 'rejected')
                            <span class="badge bg-danger">Rejetée</span>
                        @endif
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($application->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <form method="POST" id="delete-form-{{$application->token}}" action="{{ route('backend.merchant.applications.destroy', $application->token) }}">
                            @csrf
                            @method('delete')
                            <a href="{{ route('backend.become.merchant.show', $application->token) }}" class="btn btn-sm btn-warning" title="Voir les détails">
                                <i class="icon-base ri ri-eye-line icon-12px me-1"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$application->token}}', 'Êtes-vous sûr de vouloir supprimer cette demande ?')" title="Supprimer">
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
                order: [[7, 'desc']] // Trier par date de demande décroissante
            });
        });
    </script>
@endsection()
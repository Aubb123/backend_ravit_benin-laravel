@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des revenus</h5>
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
                    <th>Montant</th>
                    <th>Statut</th>
                    <th>Parrain</th>
                    <th>Utilisateur parrainé</th>
                    <th>Commande</th>
                    <th>Date création</th>
                    <th>Dernière modification</th>
                </tr>
            </thead>
            <tbody>
                @foreach($incomes as $income)
                <tr> 
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <span class="fw-bold text-success">{{ number_format($income->earnings, 2, ',', ' ') }} FCFA</span>
                    </td>
                    <td>
                        @if($income->statut)
                            <span class="badge bg-success">Succès</span>
                        @else
                            <span class="badge bg-danger">Annulé</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('backend.users.show', $income->user->parrain->token ?? '#') }}">
                            {{ $income->user->parrain->fullname ?? 'N/A' }}
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('backend.users.show', $income->user->token ?? '#') }}">
                            {{ $income->user->fullname ?? 'N/A' }}
                        </a>
                    </td>
                    <td>
                        <a href="{{ route('backend.orders.show', $income->order->token ?? '#') }}" class="badge bg-info">
                            Commande {{ $income->order->token ?? 'N/A' }}
                        </a>
                    </td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($income->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($income->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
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
                order: [[6, 'desc']], // Trier par date de création décroissante
                columnDefs: [
                    { 
                        targets: [1], // Colonne montant
                        className: 'text-end' 
                    },
                    { 
                        targets: [8], // Colonne actions
                        orderable: false 
                    }
                ]
            });
        });

        // Fonction pour confirmer la suppression
        function confirmDelete(id, message) {
            if (confirm(message)) {
                document.getElementById('delete-form-' + id).submit();
            }
        }

        // Fonction pour confirmer le changement de statut
        function confirmStatus(id, message) {
            if (confirm(message)) {
                // Créer un formulaire pour changer le statut
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ url("backend/incomes") }}/' + id + '/status';
                
                let csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                let methodField = document.createElement('input');
                methodField.type = 'hidden';
                methodField.name = '_method';
                methodField.value = 'PATCH';
                
                form.appendChild(csrfToken);
                form.appendChild(methodField);
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endsection()
@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'community/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'community/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des réponses</h5>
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
                    <th>Contenu</th>
                    <th>État</th>
                    <th>Auteur</th>
                    <th>Commentaire</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($replies as $replie)
                <tr>
                    <th>{{$loop->iteration}}</th>
                    <td><a href="{{ route('community.replies.show', $replie->token) }}">{{Str::limit($replie->content, 30)}}</a></td>
                    <td>
                        @if($replie->etat == false)
                            <span class="badge bg-danger">Réponse masqué</span>
                        @endif
                        @if($replie->etat == true)
                            <span class="badge bg-success">Réponse public</span>
                        @endif
                    </td>
                    <td><a href="{{ route('community.users.show', $replie->user->token) }}">{{$replie->user->fullname}}</a></td>
                    <td><a href="{{ route('community.comments.show', $replie->comment->token) }}">{{Str::limit($replie->comment->content, 30)}}</a></td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($replie->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($replie->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('community.replies.show', $replie->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<!--  -->

@section('script')
    <script src="{{ asset(getEnvFolder() . 'community/datatables/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/jszip.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/pdfmake.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/vfs_fonts.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset(getEnvFolder() . 'community/datatables/buttons.print.min.js') }}"></script>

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
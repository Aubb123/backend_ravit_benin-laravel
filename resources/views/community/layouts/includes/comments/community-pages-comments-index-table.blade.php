@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'community/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'community/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des commentaires</h5>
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
                    <th>Référence</th>
                    <th>État</th>
                    <th>Auteur</th>
                    <th>Réponse(s)</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comments as $comment)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td><a href="{{ route('community.comments.show', $comment->token) }}">{{Str::limit($comment->content, 30)}}</a></td>
                    <td>
                        @if($comment->commentable_type == 'App\Models\Blog')
                            <a href="{{ route('community.blogs.show', $comment->commentable ? $comment->commentable->token : 'null') }}">Blog: {{Str::limit($comment->commentable->title, 20)}}</a>
                        @endif
                    </td>
                    <td>
                        @if($comment->etat == false)
                            <span class="badge bg-danger">Masqué</span>
                        @endif
                        @if($comment->etat == true)
                            <span class="badge bg-success">public</span>
                        @endif
                    </td>
                    <td><a href="{{ route('community.users.show', $comment->user->token) }}">{{$comment->user->fullname}}</a></td>
                    <td><a href="{{ route('community.comments.replies', $comment->token) }}" class="badge bg-primary">{{$comment->replys ? $comment->replys->count() : 0}} Réponses</a></td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($comment->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($comment->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('community.comments.show', $comment->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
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
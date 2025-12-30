@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'community/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'community/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des blogs</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        <a class="btn create-new btn-primary" href="{{ route('community.blogs.create') }}">
            Créer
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
                    <th>Titre</th>
                    <th>Vue(s)</th>
                    <th>Temps</th>
                    <th>État</th>
                    <th>Catégorie</th>
                    <th>Auteur</th>
                    <th>Comment(s)</th>
                    <th>Réponse(s)</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($blogs as $blog)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a href="{{ route('community.blogs.show', $blog->token) }}">
                            <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ asset(getEnvFolder() . $blog->path_img )}}" alt="">
                            {{Str::limit($blog->title, 50)}}
                        </a>
                    </td>
                    <td>{{$blog->views}}</td>
                    <td>{{$blog->time_read}}</td>
                    <td>
                        @if($blog->etat == false)
                            <span class="badge bg-danger">Blog masqué</span>
                        @endif
                        @if($blog->etat == true)
                            <span class="badge bg-success">Blog public</span>
                        @endif
                    </td>
                    <td><a class="badge bg-primary" href="{{ route('community.categories.show', $blog->categorie->token) }}">{{$blog->categorie->name}}</a></td>
                    <td><a class="badge bg-label-primary" href="{{ route('community.users.show', $blog->user->token) }}">{{$blog->user->fullname}}</a></td>
                    <td><a href="{{ route('community.blogs.comments', $blog->token) }}" class="badge bg-info">{{$blog->comments ? $blog->comments->count() : 0}} Comment(s)</a></td>
                    <td><a href="{{ route('community.blogs.replies', $blog->token) }}" class="badge bg-info">{{ $blog->comments->sum(function ($comment) { return $comment->replys->count(); }) }} Réponse(s)</a></td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($blog->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($blog->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <a href="{{ route('community.blogs.show', $blog->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                        <a href="{{ route('community.blogs.edit', $blog->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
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
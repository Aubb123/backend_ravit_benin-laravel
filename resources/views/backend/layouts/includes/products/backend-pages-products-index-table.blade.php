@section('style')
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset(getEnvFolder() . 'backend/datatables/buttons.dataTables.min.css') }}">
@endsection()

<!--  -->
<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des produits</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        <a class="btn create-new btn-primary" href="{{ route('backend.products.create') }}">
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
                    <th>Nom</th>
                    <th>Prix vente</th>
                    <th>Prix achat</th>
                    <th>Packs</th>
                    <th>Produit frais ?</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Fournisseur</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{$loop->iteration}}</td>
                    <td>
                        <a href="{{ route('backend.products.show', $product->token) }}">
                            <img style="width: 40px; height: 40px; border-radius: 100px;" src="{{ asset(getEnvFolder() . get_firstImg($product) )}}" alt="">
                            {{Str::limit($product->name, 30)}}
                        </a>
                    </td>
                    <td>{{$product->sale_price}} FCFA</td>
                    <td>{{$product->purchase_price}} FCFA</td>
                    <td><a class="badge bg-label-primary" href="{{ route('backend.products.packs', $product->token) }}">{{ $product->packs->count() }} Pack(s)</a></td>
                    <td>
                        @if($product->is_perishable == false)
                            <span class="badge" style="background-color: #faa300;">NON</span>
                        @endif
                        @if($product->is_perishable == true)
                            <span class="badge" style="background-color: #00fad0;">OUI</span>
                        @endif
                    </td>
                    <td><a class="badge bg-label-primary" href="{{ route('backend.users.show', $product->user->token) }}">{{$product->user->fullname}}</a></td>
                    <td><a class="badge bg-primary" href="{{ route('backend.categories.show', $product->categorie->token) }}">{{$product->categorie->name}}</a></td>
                    <td><a class="badge bg-label-secondary" href="#">{{$product->suppliers->count()}} Fournisseur(s)</a></td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($product->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($product->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>
                        <form method="POST" id="delete-form-{{$product->token}}" action="{{ route('backend.products.destroy', $product->token) }}">
                            @csrf
                            @method('delete')
                            <a href="{{ route('backend.products.show', $product->token) }}" class="btn btn-sm btn-warning"><i class="icon-base ri ri-eye-line icon-12px me-1"></i></a>
                            <a href="{{ route('backend.products.edit', $product->token) }}" class="btn btn-sm btn-success"><i class="icon-base ri ri-pencil-line icon-12px me-1"></i></a>
                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete('{{$product->token}}', 'Êtes-vous sûr de vouloir supprimer ce produit ?')">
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
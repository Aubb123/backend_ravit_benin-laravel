<div class="card">
    <div class="row card-header">
        <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
            <h5 class="card-title">Prix par fournisseur</h5>
        </div>
        <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
            <a class="btn create-new btn-primary" href="#">
                {{config('app.name')}}
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive text-nowrap">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Prix unitaire</th>
                        <th>Ajouter le</th>
                        <th>Modifier le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($product->suppliers as $item)
                    <tr>
                        <td>{{$loop->iteration}}</td>
                        <td>
                            <a href="{{ route('backend.suppliers.show', $item->token) }}">
                                {{$item->name}}
                            </a>
                        </td>
                        <td>{{ number_format($item->pivot->unit_price, 0, ',', ' ') }} FCFA</td>
                        <td>{{ mb_convert_case(\Carbon\Carbon::parse($item->pivot->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                        <td>{{ mb_convert_case(\Carbon\Carbon::parse($item->pivot->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
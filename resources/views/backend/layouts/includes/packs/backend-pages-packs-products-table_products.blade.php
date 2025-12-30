<div class="row card-header">
    <div class="d-md-flex justify-content-between align-items-center dt-layout-start col-md-auto me-auto">
        <h5 class="card-title">Liste des produits suivie de leurs quantités présent dans le pack</h5>
    </div>
    <div class="d-md-flex justify-content-between align-items-center dt-layout-end col-md-auto mt-0">
        <a class="btn create-new btn-primary" href="#">
            {{config('app.name')}}
        </a>
    </div>
</div>
<div class="card-body">
    <div class="table-responsive text-nowrap">
        <table id="example" class="table table-bordered">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Nom</th>
                    <th>Quantité</th>
                    <th>Prix vente</th>
                    <th>Prix achat</th>
                    <th>Ajouter</th>
                    <th>Modifier</th>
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
                    <td>
                        {{ $product->pivot->qty }}
                    </td>
                    <td>{{ getProductWeightedSalePriceInPack($product) }} FCFA</td>
                    <td>{{ getProductWeightedPurchasePriceInPack($product) }} FCFA</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($product->pivot->created_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                    <td>{{ mb_convert_case(\Carbon\Carbon::parse($product->pivot->updated_at)->locale(app()->getLocale())->isoFormat('D MMMM YYYY - HH:mm:ss'), MB_CASE_TITLE, "UTF-8") }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end"><strong>Total :</strong></td>
                    <td>
                        <strong>
                            {{ $products->sum(fn($product) => getProductWeightedSalePriceInPack($product))  }} FCFA
                        </strong>
                    </td>
                    <td>
                        <strong>
                            {{ $products->sum(fn($product) => getProductWeightedPurchasePriceInPack($product)) }} FCFA
                        </strong>
                    </td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
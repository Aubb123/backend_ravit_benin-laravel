<div class="nav-align-top">
    <ul class="nav nav-pills d-flex flex-wrap gap-2 mb-4">
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.packs.show')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.packs.show', $pack->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Détails
            </a>
        </li>
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.packs.products')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.packs.products', $pack->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Produit(s)
            </a>
        </li>
    </ul>
    <div class="card mb-3">
        <div class="card-body">
            <div class="card academy-content shadow-none border">
                <div class="pt-3">
                    <div class="container">
                        <h5><b>Pack:</b> <a href="{{ route('backend.packs.show', $pack->token) }}" class="text-primary">{{$pack->name}}</a></h5>
                    </div>
                </div>      
            </div>
        </div>
    </div>
</div>
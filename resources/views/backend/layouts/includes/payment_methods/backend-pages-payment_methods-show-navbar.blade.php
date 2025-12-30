<div class="nav-align-top">
    <ul class="nav nav-pills d-flex flex-wrap gap-2 mb-4">
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.payment_methods.show')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.payment_methods.show', $payment_method->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Détails
            </a>
        </li>
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.payment_methods.transactions')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.payment_methods.transactions', $payment_method->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Transaction(s)
            </a>
        </li>
    </ul>
    <div class="card mb-3">
        <div class="card-body">
            <div class="card academy-content shadow-none border">
                <div class="pt-3">
                    <div class="container">
                        <h5><b>Méthode de paiement:</b> <a href="{{ route('backend.payment_methods.show', $payment_method->token) }}" class="text-primary">{{$payment_method->name}}</a></h5>
                    </div>
                </div>      
            </div>
        </div>
    </div>
</div>
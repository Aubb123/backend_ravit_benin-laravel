<div class="nav-align-top">
    <ul class="nav nav-pills d-flex flex-wrap gap-2 mb-4">
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.orders.show')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.orders.show', $order->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Détails
            </a>
        </li>
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.orders.transactions')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.orders.transactions', $order->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Transaction(s)
            </a>
        </li>
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.orders.orderDeliveries')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.orders.orderDeliveries', $order->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Livraison(s)
            </a>
        </li>
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.orders.incomes')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.orders.incomes', $order->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Revenu/commission(s)
            </a>
        </li>
        <li class="nav-item">
            <a class="@if(request()->routeIs('backend.orders.orderCanceleds')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.orders.orderCanceleds', $order->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Annulation(s)
            </a>
        </li>
        {{--<li class="nav-item">
            <a class="@if(request()->routeIs('backend.orders.transactions')) badge bg-primary @else badge bg-label-primary @endif" 
            href="{{ route('backend.orders.transactions', $order->token) }}">
                <i class="icon-base ri ri-link-m icon-sm me-2"></i>Signalement(s)
            </a>
        </li>--}}
    </ul>
    <div class="card mb-3">
        <div class="card-body">
            <div class="card academy-content shadow-none border">
                <div class="pt-3">
                    <div class="container">
                        <h5><b>Commande :</b> <a href="{{ route('backend.orders.show', $order->token) }}" class="text-primary">{{$order->token}}</a></h5>
                    </div>
                </div>      
            </div>
        </div>
    </div>
</div>
@if ($errors->any())
    <div class="m-6 mb-0 alert alert-danger">
        <span><strong>Erreur !</strong> Veuillez remplir correctement tous les champs</span>
    </div><br>
@endif 

@if ($message = Session::get('success'))
    <div class="m-6 mb-0 alert alert-success">
        <span><strong>Succès !</strong> {{ $message }}</span>
    </div><br>
@endif

@if ($message = Session::get('info'))
    <div class="m-6 mb-0 alert alert-info">
        <span><strong>Info !</strong> {{ $message }}</span>
    </div><br>
@endif

@if ($message = Session::get('warning'))
    <div class="m-6 mb-0 alert alert-warning">
        <span><strong>Attention !</strong> {{ $message }}</span>
    </div><br>
@endif

@if ($message = Session::get('danger'))
    <div class="m-6 mb-0 alert alert-danger">
        <span><strong>Erreur !</strong> {{ $message }}</span>
    </div><br>
@endif
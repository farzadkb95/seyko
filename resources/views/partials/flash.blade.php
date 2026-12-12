@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="status">
        {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
        {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="بستن"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger mt-3" role="alert">
        <ul class="mb-0 ps-0 pe-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

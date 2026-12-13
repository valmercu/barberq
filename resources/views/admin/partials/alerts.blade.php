@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center justify-content-between pe-3" role="alert">
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close position-static p-1 ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center justify-content-between pe-3" role="alert">
        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close position-static p-1 ms-3" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
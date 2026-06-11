@if (session('success'))
    <div class="flash alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="flash alert alert-danger">
        {{ session('error') }}
    </div>
@endif
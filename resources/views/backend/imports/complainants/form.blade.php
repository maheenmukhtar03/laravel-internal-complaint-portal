@extends('backend.layouts.app-master')

@section('content')

<div
    class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
    <div class="p-title">
        <h3 class="fw-bold text-white m-0">Import Complainant</h3>
    </div>

</div>
<div class="page-content bg-white p-lg-5 px-2">
    <form action="{{ route('import.complainant') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" required>
        <button type="submit">Import Excel</button>
    </form>
</div>
@endsection

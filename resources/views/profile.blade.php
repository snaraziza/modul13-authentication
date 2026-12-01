@extends('layouts.app')

@section('content')
<div class="container-sm mt-5">
    <h4 class="border-bottom pb-2 mb-4">My Profile</h4>

    <div class="p-4 bg-light rounded-3 border">
        <div class="text-center mb-3">
            <i class="bi-person-circle fs-1"></i>
        </div>
        <div class="row mb-2">
            <div class="col-3 fw-bold">Nama</div>
            <div class="col-9">{{ Auth::user()->name }}</div>
        </div>
        <div class="row">
            <div class="col-3 fw-bold">Email</div>
            <div class="col-9">{{ Auth::user()->email }}</div>
        </div>
    </div>
</div>
@endsection
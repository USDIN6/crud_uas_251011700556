@extends('layouts.admin')

@section('title', 'Edit Produk — Auralis Console')
@section('page-title', 'Edit Produk Audio')

@section('content')
    <x-ui.card padding="p-0">
        <div class="card-header py-3 px-4">
            <div class="section-label mb-1"><b>UPDATE /</b> AU-{{ str_pad((string) $alatMusik->id, 3, '0', STR_PAD_LEFT) }}</div>
            <h2 class="h6 fw-bold mb-0">Form Edit Produk: {{ $alatMusik->nama_alat }}</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.alat-musik.update', $alatMusik) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.alat-musik._form', ['alatMusik' => $alatMusik])
            </form>
        </div>
    </x-ui.card>
@endsection

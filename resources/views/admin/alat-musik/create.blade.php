@extends('layouts.admin')

@section('title', 'Tambah Produk — Auralis Console')
@section('page-title', 'Tambah Produk Audio')

@section('content')
    <x-ui.card padding="p-0">
        <div class="card-header py-3 px-4">
            <div class="section-label mb-1"><b>CREATE /</b> NEW MODEL</div>
            <h2 class="h6 fw-bold mb-0">Form Tambah Produk Audio</h2>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.alat-musik.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('admin.alat-musik._form')
            </form>
        </div>
    </x-ui.card>
@endsection

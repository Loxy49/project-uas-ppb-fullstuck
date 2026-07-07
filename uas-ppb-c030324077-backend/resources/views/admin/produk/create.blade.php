@extends('admin.layout')

@section('title', 'Tambah Produk')

@section('content')
<div class="bg-white rounded-lg shadow p-6 max-w-xl">
    <form method="POST" action="{{ route('admin.produk.store') }}" class="space-y-4">
        @csrf
        @include('admin.produk._form')

        <div class="flex gap-2 pt-2">
            <button class="app-btn-primary">
                Simpan
            </button>
            <a href="{{ route('admin.produk.index') }}"
               class="px-4 py-2 rounded text-sm font-medium border text-slate-600 hover:bg-slate-50">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection

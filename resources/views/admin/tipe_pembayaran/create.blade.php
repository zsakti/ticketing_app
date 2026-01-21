<x-layouts.admin title="Manajemen Tipe Pembayaran">

<h1 class="text-2xl font-bold mb-4">Tambah Tipe Pembayaran</h1>

@if($errors->any())
<div class="bg-red-200 p-3 mb-4 rounded">
    <ul class="list-disc pl-4">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.tipe-pembayaran.store') }}" method="POST" class="max-w-lg">
    @csrf

    <div class="mb-4">
        <label for="nama_tipe_pembayaran" class="block mb-1 font-semibold">
            Nama Tipe Pembayaran
        </label>
        <input 
            type="text" 
            name="nama_tipe_pembayaran" 
            id="nama_tipe_pembayaran"
            class="input input-bordered w-full"
            placeholder="Contoh: Transfer Bank, E-Wallet"
            required
        >
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-success">
            Simpan
        </button>
        <a href="{{ route('admin.tipe-pembayaran.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</form>
</x-layouts.admin>

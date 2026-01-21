<x-layouts.admin title="Manajemen Tipe Pembayaran">

<h1 class="text-2xl font-bold mb-4">Edit Tipe Pembayaran</h1>

@if($errors->any())
<div class="bg-red-200 p-2 mb-2 rounded">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.tipe-pembayaran.update', $tipe->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label for="nama_tipe_pembayaran" class="block mb-1 font-semibold">
            Nama Tipe Pembayaran
        </label>
        <input 
            type="text" 
            name="nama_tipe_pembayaran" 
            id="nama_tipe_pembayaran"
            class="input input-bordered w-full"
            value="{{ $tipe->nama_tipe_pembayaran }}" 
            required
        >
    </div>

    <div class="flex gap-2">
        <button type="submit" class="btn btn-primary">
            Update
        </button>
        <a href="{{ route('admin.tipe-pembayaran.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>
</form>

</x-layouts.admin>

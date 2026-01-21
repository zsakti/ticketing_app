<x-layouts.admin title="Tipe Pembayaran">

@if (session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded mb-3">
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('admin.tipe-pembayaran.create') }}"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    Tambah Tipe Pembayaran
</a>

<table class="w-full border">
    <thead>
        <tr>
            <th class="border p-2">No</th>
            <th class="border p-2">Nama</th>
            <th class="border p-2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tipePembayaran as $item)
            <tr>
                <td class="border p-2">{{ $loop->iteration }}</td>
                <td class="border p-2">{{ $item->nama_tipe_pembayaran }}</td>
                <td class="border p-2">
                    <form action="{{ route('admin.tipe-pembayaran.destroy', $item->id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

</x-layouts.admin>


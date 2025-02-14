@extends('layout.layout_admin.index', ['page' => __('barang'), 'pageSlug' => 'barang'])

@section('content')
        
@if(session('success'))
<div id="notif" style="
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: red;
    color: white;
    padding: 10px;
    border-radius: 5px;
">
    {{ session('success') }}
</div>
<script>
    setTimeout(() => {
        document.getElementById('notif').style.display = 'none';
    }, 3000);
</script>
@endif

            

  <table class="table table-striped table-bordered table-dark">
    <thead class="thead bg-gray-900">
      <tr style="text-align: center">
        <th scope="col">No</th>
        <th scope="col">Nama Barang</th>
        <th scope="col">Kategori</th>
        <th scope="col">Stok</th>
        <th scope="col">Harga Sewa</th>
        <th scope="col">Denda Rusak</th>
        <th scope="col">Denda Hilang</th>
        <th scope="col">Gambar</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody style="justify-content: center">
      @foreach ($data as $item)
  
          <tr style="text-align: center">
              <td>{{ $loop->iteration }}</td>
              <td>{{ $item->nama_barang}}</td>
              <td>{{ $item->kategori->nama_kategori }}</td>
              <td>{{ $item->stok}}</td>
              <td>Rp.{{number_format($item->harga_sewa)}} /24 jam</td>
              <td>Rp.{{number_format($item->denda_rusak)}}</td>
              <td>Rp.{{number_format($item->denda_hilang)}}</td>
              <td><img style="width: 100px;" src="{{asset('storage/barang/'.$item->gambar)}}"></td>
              <td><a href="barang_edit/{{ $item->id }}"
                  class="btn-sm btn-warning text-decoration-none">Edit</a> |
              <form onsubmit="return confirmHapus(event)"
                  action="barang_hapus/{{ $item->id }}" method="post" class="d-inline">
                  @csrf
                  <button type="submit"  class="btn-sm btn-danger" onclick="confirmDelete()">Hapus</button>
              </form>
          </td>
          </tr>
      
      @endforeach
  </tbody>
  </table>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    function confirmHapus(event) {
        event.preventDefault(); // Menghentikan form dari pengiriman langsung

        Swal.fire({
            title: 'Yakin Hapus Data?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Hapus',
            cancelButtonText: 'Batal'
        }).then((willDelete) => {
            if (willDelete.isConfirmed) {
                event.target.submit(); // Melanjutkan pengiriman form
            } else {
                swal('Your imaginary file is safe!');
            }
        });
    }
</script>
            
@endsection
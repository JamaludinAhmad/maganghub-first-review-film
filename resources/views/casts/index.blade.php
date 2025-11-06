@extends("layouts.master")

@section("title", "Cast")

@section("content")
  <a href="{{ route('cast.create') }}" class="btn btn-primary mb-3">
    <i class="fas fa-plus"></i> Tambah Pemain
  </a>
  <table class="table table-striped">
 <thead>
   <tr>
     <th scope="col">No</th>
     <th scope="col">Nama</th>
     <th scope="col">Umur</th>
     <th scope="col">Action</th>
   </tr>
 </thead>
 <tbody>
   @forelse ($casts as $key => $item)
     <tr>
        <td>{{$key + 1}}</td>
        <td>{{$item->nama}}</td>
        <td>{{$item->umur}}</td>
        <td>
          <a href="{{ route('cast.show', $item->id) }}" class="btn btn-info">
             Detail
          </a>
          <a href="{{ route('cast.edit', $item->id) }}" class="btn btn-warning">
            Edit
          </a>
          <form action="{{ route('cast.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pemain ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
          </form>
        </td>
     </tr>
   @endforeach
 </tbody>
</table>
</div>
@endsection
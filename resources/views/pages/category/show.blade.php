
@extends('layouts.master')

@section('content')
    <h1>Daftar Kategori</h1>
    <hr>

    <a href="{{ route('category.create') }}" class="btn btn-primary mb-3">
        Tambah Kategori
    </a>

    @if (session('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            Kategori Kami
        </div>

        <div class="card-body">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $item)
                        <tr>
                            <th>
                                {{ ($kategori->perPage() * ($kategori->currentPage() - 1)) + $loop->iteration }}
                            </th>

                            <td>{{ $item->category_name }}</td>
                            <td>{{ $item->description }}</td>

                            <td>
                                <a href="{{ route('category.edit', $item->id_category) }}"
                                    class="btn btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('category.destroy', $item->id_category) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Data yang anda cari tidak ada
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div>
                {{ $kategori->links('pagination::bootstrap-5') }}

                Halaman : {{ $kategori->currentPage() }} <br>
                Jumlah Data : {{ $kategori->total() }} <br>
                Data Per Halaman : {{ $kategori->perPage() }}
            </div>
        </div>
    </div>
@endsection

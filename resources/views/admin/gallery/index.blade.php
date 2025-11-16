@extends('admin.layouts.app')

@section('title', 'Kelola Galeri')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Galeri</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Daftar Foto</h3>
                        <div class="card-tools">
                            <a href="{{ route('admin.gallery.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Tambah Foto
                            </a>
                        </div>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 10px">#</th>
                                        <th>Gambar</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Tanggal</th>
                                        <th style="width: 150px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($photos as $photo)
                                        <tr>
                                            <td>{{ $loop->iteration + (($photos->currentPage() - 1) * $photos->perPage()) }}</td>
                                            <td>
                                                <img src="{{ asset($photo->image_path) }}" alt="{{ $photo->title }}" class="img-thumbnail" style="max-width: 100px;">
                                            </td>
                                            <td>{{ $photo->title }}</td>
                                           <td>
    @if($photo->category)
        <span class="badge bg-light text-dark border" style="font-weight: normal;">{{ $photo->category->name }}</span>
    @else
        <span class="badge bg-light text-secondary border" style="font-weight: normal;">-</span>
    @endif
</td>
                                            <td>{{ $photo->created_at->format('d M Y') }}</td>
                                            <td>
                                                    <div class="d-flex gap-2">
                                                        <a href="{{ route('admin.gallery.edit', $photo->id) }}" 
                                                        class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1" 
                                                        title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                    <span>Edit</span>
                                                        </a>
                                                        <form action="{{ route('admin.gallery.destroy', $photo->id) }}" 
                                                            method="POST" 
                                                            onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1" 
                                                                    title="Hapus">
                                                                <i class="fas fa-trash-alt"></i>
                                                                <span>Hapus</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data foto.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- /.card-body -->
                    <div class="card-footer clearfix">
                        {{ $photos->links() }}
                    </div>
                </div>
                <!-- /.card -->
            </div>
        </div>
    </div>
@endsection

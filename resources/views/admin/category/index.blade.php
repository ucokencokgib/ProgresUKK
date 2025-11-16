@extends('admin.layouts.app')

@section('title', 'Manajemen Kategori')

@section('content_header')
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Manajemen Kategori</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Kategori</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-5">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Tambah Kategori Baru</h3>
                </div>
                <form action="{{ route('admin.category.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        @if(session('status'))
                            <div class="alert alert-success">{{ session('status') }}</div>
                        @endif
                        
                        <div class="form-group">
                            <label for="name">Nama Kategori</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" placeholder="Masukkan nama kategori" required>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-md-7">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Daftar Kategori</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Nama Kategori</th>
                                <th style="width: 200px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categories as $cat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
<td>
    <form action="{{ route('admin.category.update', $cat) }}" method="POST" class="form-inline">
        @csrf @method('PUT')
        <div class="input-group input-group-sm">
            <input type="text" name="name" class="form-control form-control-sm" value="{{ $cat->name }}" required>
            <div class="input-group-append">
                <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-1" title="Simpan">
                    <i class="fas fa-save"></i>
                    <span>Simpan</span>
                </button>
            </div>
        </div>
    </form>
</td>
<td class="text-right">
    <form action="{{ route('admin.category.destroy', $cat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
        @csrf @method('DELETE')
        <button type="submit" class="btn btn-outline-danger btn-sm d-flex align-items-center gap-1" title="Hapus">
            <i class="fas fa-trash"></i>
            <span>Hapus</span>
        </button>
    </form>
</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                                        Belum ada data kategori
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
      </div>
    </div>
    <div class="mt-3">{{ $categories->links() }}</div>
  </div>
</div>
@endsection

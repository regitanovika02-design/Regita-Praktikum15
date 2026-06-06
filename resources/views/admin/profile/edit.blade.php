@extends('admin.layouts.app') {{-- Sesuaikan dengan nama file layout utama SB Admin 2 milikmu --}}

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Profil Penulis</h1>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-user-cog"></i> Kelola Profil Saya</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Nama Penulis / Editor</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Alamat Email (Username)</label>
                    <input type="email" class="form-control" value="{{ $user->email }}" disabled>
                    <small class="text-danger">* Email login tidak dapat diganti.</small>
                </div>

                <div class="form-group mb-3">
                    <label class="font-weight-bold text-dark">Nomor Telepon/HP</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $user->profile->phone ?? '') }}" placeholder="Contoh: 08123456789">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group mb-4">
                    <label class="font-weight-bold text-dark">Biografi Ringkas</label>
                    <textarea name="bio" class="form-control @error('bio') is-invalid @enderror" rows="4" placeholder="Tulis biografi singkat Anda sebagai penulis...">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
                    @error('bio')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
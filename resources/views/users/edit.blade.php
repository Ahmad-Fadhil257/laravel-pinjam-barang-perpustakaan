@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Edit Siswa</h5>
        </div>

        <div class="card-body">
          <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- NAMA --}}
            <div class="mb-3">
              <label class="form-label">Nama Lengkap</label>
              <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name', $user->name) }}"
                required>
              @error('name')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            {{-- EMAIL --}}
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email', $user->email) }}"
                required>
              @error('email')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            {{-- PASSWORD --}}
            <div class="mb-3">
              <label class="form-label">Password (Kosongkan jika tidak ingin mengubah)</label>
              <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password baru">
              @error('password')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            {{-- KONFIRMASI PASSWORD --}}
            <div class="mb-3">
              <label class="form-label">Konfirmasi Password</label>
              <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Konfirmasi password baru">
            </div>

            {{-- KELAS --}}
            <div class="mb-3">
              <label class="form-label">Kelas</label>
              <select name="kelas" class="form-control" required>
                <option value="">-- Pilih Kelas --</option>
                @foreach($kelas as $k)
                  <option value="{{ $k }}" {{ old('kelas', $user->kelas) == $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
              </select>
              @error('kelas')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            {{-- JENIS KELAMIN --}}
            <div class="mb-3">
              <label class="form-label">Jenis Kelamin</label>
              <select name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="L" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
              </select>
              @error('jenis_kelamin')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('users.index') }}" class="btn btn-secondary">
                Kembali
              </a>

              <button type="submit" class="btn btn-primary">
                Update
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>

</div>

@endsection

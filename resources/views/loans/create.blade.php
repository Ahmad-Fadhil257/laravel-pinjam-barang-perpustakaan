@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="row justify-content-center">
    <div class="col-md-8">

      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Form Peminjaman</h5>
        </div>

        <div class="card-body">
          <form action="{{ route('loans.store') }}" method="POST">
            @csrf

            {{-- SISWA --}}
            <div class="mb-3">
              <label class="form-label">Pilih Siswa</label>
              <select name="user_id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>
                @foreach($users as $user)
                  <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                    {{ $user->name }} ({{ $user->kelas }})
                  </option>
                @endforeach
              </select>
              @error('user_id')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            {{-- BUKU --}}
            <div class="mb-3">
              <label class="form-label">Pilih Buku (Maksimal 5)</label>
              <select name="items[]" class="form-control" multiple required>
                @foreach($items as $item)
                  <option value="{{ $item->id }}" {{ in_array($item->id, old('items', [])) ? 'selected' : '' }}>
                    {{ $item->name }} (Stok: {{ $item->stock }})
                  </option>
                @endforeach
              </select>
              <small class="text-muted">Tekan Ctrl untuk memilih lebih dari satu buku</small>
              @error('items')
                <div class="text-danger text-sm">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('loans.index') }}" class="btn btn-secondary">
                Kembali
              </a>

              <button type="submit" class="btn btn-primary">
                Simpan
              </button>
            </div>

          </form>
        </div>
      </div>

    </div>
  </div>

</div>

@endsection

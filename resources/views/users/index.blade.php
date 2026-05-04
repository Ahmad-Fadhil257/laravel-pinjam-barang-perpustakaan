@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Siswa</h4>
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm">
      Tambah Siswa
    </a>
  </div>

  <!-- Filter Form -->
  <div class="row mb-3">
    <div class="col-md-6">
      <form action="{{ route('users.index') }}" method="GET" class="d-flex">
        <select name="kelas" class="form-select me-2">
          <option value="">Semua Kelas</option>
          @foreach($kelas as $k)
            <option value="{{ $k }}" {{ request('kelas') == $k ? 'selected' : '' }}>{{ $k }}</option>
          @endforeach
        </select>
        <button type="submit" class="btn btn-outline-primary">Filter</button>
        @if(request('kelas'))
          <a href="{{ route('users.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
        @endif
      </form>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-body px-0 pt-0 pb-2">
          <div class="table-responsive p-0">

            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Email</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kelas</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jenis Kelamin</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                </tr>
              </thead>

              <tbody>
                @forelse ($users as $user)
                <tr>
                  {{-- NO --}}
                  <td>
                    <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                  </td>

                  {{-- NAMA --}}
                  <td>
                    <h6 class="mb-0 text-sm">{{ $user->name }}</h6>
                  </td>

                  {{-- EMAIL --}}
                  <td class="align-middle text-center">
                    <span class="text-xs font-weight-bold">
                      {{ $user->email }}
                    </span>
                  </td>

                  {{-- KELAS --}}
                  <td class="align-middle text-center">
                    <span class="badge badge-sm bg-gradient-info">
                      {{ $user->kelas }}
                    </span>
                  </td>

                  {{-- JENIS KELAMIN --}}
                  <td class="align-middle text-center">
                    <span class="text-xs font-weight-bold">
                      {{ $user->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </span>
                  </td>

                  {{-- AKSI --}}
                  <td class="align-middle text-center">
                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-info btn-sm">
                      Detail
                    </a>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">
                      Edit
                    </a>

                    <form action="{{ route('users.destroy', $user->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus siswa ini?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm">
                        Hapus
                      </button>
                    </form>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center text-secondary">
                    Tidak ada data siswa
                  </td>
                </tr>
                @endforelse
              </tbody>

            </table>

          </div>
        </div>
      </div>

      <!-- Pagination -->
      <div class="d-flex justify-content-center">
        {{ $users->appends(request()->query())->links() }}
      </div>
    </div>
  </div>

</div>

@endsection

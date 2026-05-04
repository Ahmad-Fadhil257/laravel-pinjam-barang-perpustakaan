@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Buku</h4>
    <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
      Tambah Buku
    </a>
  </div>

  <!-- Search Form -->
  <div class="row mb-3">
    <div class="col-md-6">
      <form action="{{ route('items.index') }}" method="GET" class="d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari buku..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-outline-primary">Cari</button>
        @if(request('search'))
          <a href="{{ route('items.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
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
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Buku</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stok</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Ketersediaan</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                </tr>
              </thead>

              <tbody>
                @forelse ($items as $item)
                <tr>

                  {{-- NO --}}
                  <td>
                    <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                  </td>

                  {{-- NAMA --}}
                  <td>
                    <h6 class="mb-0 text-sm">{{ $item->name }}</h6>
                  </td>

                  {{-- STOCK --}}
                  <td class="align-middle text-center">
                    <span class="badge badge-sm bg-gradient-info">
                      {{ $item->stock }}
                    </span>
                  </td>

                  {{-- KETERSEDIAAN --}}
                  <td class="align-middle text-center">
                    @if($item->stock > 0)
                      <span class="badge badge-sm bg-gradient-success">
                        Tersedia
                      </span>
                    @else
                      <span class="badge badge-sm bg-gradient-danger">
                        Tidak Tersedia
                      </span>
                    @endif
                  </td>

                  {{-- AKSI --}}
                  <td class="align-middle text-center">
                    <a href="{{ route('items.show', $item->id) }}"
                       class="btn btn-info btn-sm">
                      Detail
                    </a>
                    <a href="{{ route('items.edit', $item->id) }}"
                       class="btn btn-warning btn-sm">
                      Edit
                    </a>

                    <form action="{{ route('items.destroy', $item->id) }}"
                          method="POST"
                          class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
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
                  <td colspan="5" class="text-center text-secondary">
                    Tidak ada data buku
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
        {{ $items->appends(request()->query())->links() }}
      </div>
    </div>
  </div>

</div>

@endsection

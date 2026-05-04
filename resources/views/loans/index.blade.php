@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Peminjaman</h4>
    <a href="{{ route('loans.create') }}" class="btn btn-primary btn-sm">
      Tambah Peminjaman
    </a>
  </div>

  <!-- Filter Form -->
  <div class="row mb-3">
    <div class="col-md-6">
      <form action="{{ route('loans.index') }}" method="GET" class="d-flex">
        <select name="status" class="form-select me-2">
          <option value="">Semua Status</option>
          <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
          <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
        </select>
        <button type="submit" class="btn btn-outline-primary">Filter</button>
        @if(request('status'))
          <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary ms-2">Reset</a>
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
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Siswa</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Buku</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tgl Pinjam</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jatuh Tempo</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                  <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                </tr>
              </thead>

              <tbody>
                @forelse ($loans as $loan)
                <tr>
                  {{-- NO --}}
                  <td>
                    <h6 class="mb-0 text-sm">{{ $loop->iteration }}</h6>
                  </td>

                  {{-- SISWA --}}
                  <td>
                    <h6 class="mb-0 text-sm">{{ $loan->user->name }}</h6>
                    <p class="text-xs text-secondary mb-0">{{ $loan->user->kelas }}</p>
                  </td>

                  {{-- BUKU --}}
                  <td>
                    @foreach($loan->loanDetails as $detail)
                      <span class="badge bg-gradient-info mb-1">{{ $detail->item->name }}</span>
                    @endforeach
                  </td>

                  {{-- TGL PINJAM --}}
                  <td class="align-middle text-center">
                    <span class="text-xs font-weight-bold">
                      {{ $loan->loan_date }}
                    </span>
                  </td>

                  {{-- JATUH TEMPO --}}
                  <td class="align-middle text-center">
                    <span class="text-xs font-weight-bold">
                      {{ $loan->due_date }}
                    </span>
                  </td>

                  {{-- STATUS --}}
                  <td class="align-middle text-center text-sm">
                    @if($loan->status === 'pending')
                      <span class="badge badge-sm bg-gradient-warning">
                        Pending
                      </span>
                    @elseif($loan->status === 'returned')
                      <span class="badge badge-sm bg-gradient-success">
                        Returned
                      </span>
                    @elseif($loan->status === 'overdue')
                      <span class="badge badge-sm bg-gradient-danger">
                        Overdue
                      </span>
                    @endif
                  </td>

                  {{-- AKSI --}}
                  <td class="align-middle text-center">
                    <a href="{{ route('loans.show', $loan->id) }}" class="btn btn-info btn-sm">
                      Detail
                    </a>
                    @if($loan->status === 'pending' || $loan->status === 'overdue')
                      <form action="{{ route('loans.return', $loan->id) }}"
                            method="POST"
                            class="d-inline"
                            onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                          Kembalikan
                        </button>
                      </form>
                    @endif
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="7" class="text-center text-secondary">
                    Tidak ada data peminjaman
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
        {{ $loans->appends(request()->query())->links() }}
      </div>
    </div>
  </div>

</div>

@endsection

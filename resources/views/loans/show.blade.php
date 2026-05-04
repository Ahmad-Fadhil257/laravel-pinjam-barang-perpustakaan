@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detail Peminjaman</h4>
    <a href="{{ route('loans.index') }}" class="btn btn-secondary btn-sm">
      Kembali
    </a>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Informasi Peminjaman</h5>
        </div>
        <div class="card-body">
          <table class="table table-borderless">
            <tr>
              <th width="30%">ID Peminjaman</th>
              <td>{{ $loan->id }}</td>
            </tr>
            <tr>
              <th>Siswa</th>
              <td>{{ $loan->user->name }} ({{ $loan->user->kelas }})</td>
            </tr>
            <tr>
              <th>Tanggal Pinjam</th>
              <td>{{ $loan->loan_date }}</td>
            </tr>
            <tr>
              <th>Jatuh Tempo</th>
              <td>{{ $loan->due_date }}</td>
            </tr>
            <tr>
              <th>Tanggal Kembali</th>
              <td>{{ $loan->return_date ?? '-' }}</td>
            </tr>
            <tr>
              <th>Status</th>
              <td>
                @if($loan->status === 'pending')
                  <span class="badge bg-gradient-warning">Pending</span>
                @elseif($loan->status === 'returned')
                  <span class="badge bg-gradient-success">Returned</span>
                @elseif($loan->status === 'overdue')
                  <span class="badge bg-gradient-danger">Overdue</span>
                @endif
              </td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Buku yang Dipinjam</h5>
        </div>
        <div class="card-body">
          @if($loan->loanDetails->count() > 0)
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Nama Buku</th>
                    <th>Stok Tersisa</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($loan->loanDetails as $detail)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $detail->item->name }}</td>
                      <td>
                        <span class="badge bg-gradient-info">{{ $detail->item->stock }}</span>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted">Tidak ada buku yang dipinjam.</p>
          @endif
        </div>
      </div>
    </div>
  </div>

  @if($loan->status === 'pending' || $loan->status === 'overdue')
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <form action="{{ route('loans.return', $loan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin mengembalikan buku ini?')">
              @csrf
              <button type="submit" class="btn btn-success">
                Kembalikan Buku
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  @endif

</div>

@endsection

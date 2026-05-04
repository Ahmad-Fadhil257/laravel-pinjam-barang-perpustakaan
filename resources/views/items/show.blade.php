@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detail Buku</h4>
    <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
      Kembali
    </a>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Informasi Buku</h5>
        </div>
        <div class="card-body">
          <table class="table table-borderless">
            <tr>
              <th width="30%">ID</th>
              <td>{{ $item->id }}</td>
            </tr>
            <tr>
              <th>Nama Buku</th>
              <td>{{ $item->name }}</td>
            </tr>
            <tr>
              <th>Stok</th>
              <td>
                <span class="badge bg-gradient-info">{{ $item->stock }}</span>
              </td>
            </tr>
            <tr>
              <th>Ketersediaan</th>
              <td>
                @if($item->stock > 0)
                  <span class="badge bg-gradient-success">Tersedia</span>
                @else
                  <span class="badge bg-gradient-danger">Tidak Tersedia</span>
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
          <h5 class="mb-0">Riwayat Peminjaman</h5>
        </div>
        <div class="card-body">
          @if($item->loanDetails->count() > 0)
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID Pinjam</th>
                    <th>Siswa</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($item->loanDetails as $detail)
                    <tr>
                      <td>{{ $detail->loan->id }}</td>
                      <td>{{ $detail->loan->user->name }}</td>
                      <td>{{ $detail->loan->loan_date }}</td>
                      <td>
                        @if($detail->loan->status === 'pending')
                          <span class="badge bg-warning">Pending</span>
                        @elseif($detail->loan->status === 'returned')
                          <span class="badge bg-success">Returned</span>
                        @elseif($detail->loan->status === 'overdue')
                          <span class="badge bg-danger">Overdue</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted">Belum ada riwayat peminjaman untuk buku ini.</p>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>

@endsection

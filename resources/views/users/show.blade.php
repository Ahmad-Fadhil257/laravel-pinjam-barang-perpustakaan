@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Detail Siswa</h4>
    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm">
      Kembali
    </a>
  </div>

  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Informasi Siswa</h5>
        </div>
        <div class="card-body">
          <table class="table table-borderless">
            <tr>
              <th width="30%">ID</th>
              <td>{{ $user->id }}</td>
            </tr>
            <tr>
              <th>Nama</th>
              <td>{{ $user->name }}</td>
            </tr>
            <tr>
              <th>Email</th>
              <td>{{ $user->email }}</td>
            </tr>
            <tr>
              <th>Kelas</th>
              <td>
                <span class="badge bg-gradient-info">{{ $user->kelas }}</span>
              </td>
            </tr>
            <tr>
              <th>Jenis Kelamin</th>
              <td>{{ $user->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
            </tr>
            <tr>
              <th>Role</th>
              <td>
                <span class="badge bg-gradient-success">{{ $user->role }}</span>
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
          @if($user->loans->count() > 0)
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>ID</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($user->loans as $loan)
                    <tr>
                      <td>{{ $loan->id }}</td>
                      <td>{{ $loan->loan_date }}</td>
                      <td>{{ $loan->due_date }}</td>
                      <td>
                        @if($loan->status === 'pending')
                          <span class="badge bg-warning">Pending</span>
                        @elseif($loan->status === 'returned')
                          <span class="badge bg-success">Returned</span>
                        @elseif($loan->status === 'overdue')
                          <span class="badge bg-danger">Overdue</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @else
            <p class="text-muted">Belum ada riwayat peminjaman.</p>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>

@endsection

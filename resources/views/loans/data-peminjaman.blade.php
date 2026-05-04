@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Peminjaman</h4>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header">
          <h5 class="mb-0">Daftar Peminjaman Saya</h5>
        </div>
        <div class="card-body">
          @if($loans->count() > 0)
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>ID Peminjaman</th>
                    <th>Buku yang Dipinjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($loans as $loan)
                    <tr>
                      <td>{{ $loop->iteration }}</td>
                      <td>{{ $loan->id }}</td>
                      <td>
                        @if($loan->loanDetails->count() > 0)
                          <ul class=" list-unstyled mb-0">
                            @foreach($loan->loanDetails as $detail)
                             <li class="badge bg-gradient-info mb-1">{{ $detail->item->name }}</li>
                            @endforeach
                          </ul>
                        @else
                          <span class="text-muted">-</span>
                        @endif
                      </td>
                      <td>{{ $loan->loan_date }}</td>
                      <td>{{ $loan->due_date }}</td>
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
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
              {{ $loans->links() }}
            </div>
          @else
            <p class="text-muted text-center">Anda belum memiliki data peminjaman.</p>
          @endif
        </div>
      </div>
    </div>
  </div>

</div>

@endsection


@extends('layout')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Dashboard Perpustakaan</h1>

    <div class="row">
        <!-- Total Buku -->
        <div class="col-md-3 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Buku</h5>
                    <h2 class="card-text">{{ $totalBooks }}</h2>
                </div>
            </div>
        </div>

        <!-- Total Siswa -->
        <div class="col-md-3 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Siswa</h5>
                    <h2 class="card-text">{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="col-md-3 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">Peminjaman Aktif</h5>
                    <h2 class="card-text">{{ $activeLoans }}</h2>
                </div>
            </div>
        </div>

        <!-- Peminjaman Terlambat -->
        <div class="col-md-3 mb-4">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Terlambat</h5>
                    <h2 class="card-text">{{ $overdueLoans }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Peminjaman Terbaru</h5>
                </div>
                <div class="card-body">
                    @if($recentLoans->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Siswa</th>
                                        <th>Tanggal Pinjam</th>
                                        <th>Jatuh Tempo</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentLoans as $loan)
                                        <tr>
                                            <td>{{ $loan->id }}</td>
                                            <td>{{ $loan->user->name }}</td>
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
                        <p class="text-muted">Belum ada peminjaman.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

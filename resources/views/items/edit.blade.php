@extends('layout')

@section('content')

<div class="container-fluid py-4">

  <div class="row justify-content-center">
    <div class="col-md-6">

      <div class="card">
        <div class="card-header">
          <h5 class="mb-0">Edit Item</h5>
        </div>

        <div class="card-body">
          <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- NAMA ITEM --}}
            <div class="mb-3">
              <label class="form-label">Nama Item</label>
              <input
                type="text"
                name="name"
                class="form-control"
                value="{{ $item->name }}"
                required>
            </div>

            {{-- STOCK --}}
            <div class="mb-3">
              <label class="form-label">Stock</label>
              <input
                type="number"
                name="stock"
                class="form-control"
                value="{{ $item->stock }}"
                min="0"
                required>
            </div>

            <div class="d-flex justify-content-between">
              <a href="{{ route('items.index') }}" class="btn btn-secondary">
                Kembali
              </a>

              <button type="submit" class="btn btn-warning">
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

@extends('layouts.app')

@section('content')
    <div class="card shadow-sm">
        <div class="card-body">

            <h4 class="fw-bold mb-4">Tambah Project</h4>

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Project</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" name="start_date" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" name="end_date" class="form-control" required>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Planning</option>
                            <option value="2">Progress</option>
                            <option value="3">Done</option>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button class="btn btn-primary px-4">Simpan</button>
                        <a href="{{ route('projects.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </div>

            </form>

        </div>
    </div>
@endsection

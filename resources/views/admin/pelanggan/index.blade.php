@extends('layouts.admin.app')

@section('content')
    <div class="py-4">
        <h1 class="h4">Data Pelanggan</h1>
        <p>Daftar seluruh data pelanggan.</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('pelanggan.create') }}" class="btn btn-success text-white">
            Tambah Pelanggan
        </a>

        <form method="GET" action="{{ route('pelanggan.index') }}" class="mt-3 mb-3">
            <div class="row">
                <div class="col-md-3">
                    <select name="gender" class="form-select" onchange="this.form.submit()">

                        <option value="" {{ request('gender') == '' ? 'selected' : '' }}>
                            All
                        </option>

                        <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>
                            Male
                        </option>

                        <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>
                            Female
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" id="exampleInputIconRight"
                            value="{{ request('search') }}" placeholder="Search" aria-label="Search">

                        <button type="submit" class="input-group-text" id="basic-addon2">
                            <svg class="icon icon-xxs" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                        @if (request('search'))
                            <a href="{{ request()->fullUrlWithQuery(['search' => null]) }}"
                                class="btn btn-outline-secondary">
                                Clear
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>

        <div class="card border-0 shadow">
            <div class="card-body table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Birthday</th>
                            <th>Gender</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($dataPelanggan as $item)
                            <tr>
                                <td>
                                    {{ ($dataPelanggan->currentPage() - 1) * $dataPelanggan->perPage() + $loop->iteration }}
                                </td>
                                <td>{{ $item->first_name }}</td>
                                <td>{{ $item->last_name }}</td>
                                <td>{{ $item->birthday }}</td>
                                <td>{{ $item->gender }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->phone }}</td>

                                <td>
                                    <a href="{{ route('pelanggan.edit', $item->pelanggan_id) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('pelanggan.destroy', $item->pelanggan_id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">
                                    Belum ada data pelanggan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">
                    {{ $dataPelanggan->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
@endsection
```

@extends('admin.layouts.app')
@section('title', 'Kelola Program - Admin SIDB')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h2 fw-bold mb-0">Program</h1>
        <div class="d-flex gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('admin.reports.programs') }}" target="_blank" rel="noopener">Lihat Laporan PDF</a>
            <a class="btn btn-primary" href="{{ route('admin.programs.create') }}">Tambah Program</a>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th>Program</th><th>Kategori</th><th>Jenjang</th><th>Durasi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($programs as $program)
                        <tr>
                            <td>{{ $program->nama_program }}</td>
                            <td>{{ $program->kategori }}</td>
                            <td>{{ $program->jenjang }}</td>
                            <td>{{ $program->durasi }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.programs.edit', $program) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.programs.destroy', $program) }}" onsubmit="return confirm('Hapus program ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4" colspan="5">Belum ada data program.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($programs->hasPages())
            <div class="card-body">{{ $programs->links() }}</div>
        @endif
    </div>
@endsection

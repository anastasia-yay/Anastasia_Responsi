@extends('layouts.main')

@section('title', 'Data Titik Kejadian Bencana')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">
            <i class="bi bi-geo-alt text-danger me-2"></i>
            Data Titik Kejadian Bencana
        </h4>
        <small class="text-muted">Kelola data titik kejadian bencana yang diinput secara spasial</small>
    </div>
    <a href="{{ route('disaster-points.create') }}" class="btn btn-danger">
        <i class="bi bi-plus-circle me-1"></i> Tambah Data
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Nama Kejadian</th>
                        <th>Jenis Bencana</th>
                        <th>Provinsi</th>
                        <th>Tanggal</th>
                        <th>Korban</th>
                        <th>Kerugian (Juta)</th>
                        <th>Foto</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($disasters as $item)
                    <tr>
                        <td class="ps-3">{{ $loop->iteration + ($disasters->currentPage() - 1) * $disasters->perPage() }}</td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama_kejadian }}</div>
                            <small class="text-muted">{{ Str::limit($item->deskripsi, 50) }}</small>
                        </td>
                        <td>
                            @php
                                $warna = App\Models\DisasterPoint::$warna[$item->jenis_bencana] ?? '#888';
                            @endphp
                            <span class="badge rounded-pill"
                                  style="background:{{ $warna }}">
                                {{ str_replace('_', ' ', $item->jenis_bencana) }}
                            </span>
                        </td>
                        <td>{{ $item->province->nama_provinsi ?? '-' }}</td>
                        <td>{{ $item->tanggal_kejadian?->format('d/m/Y') }}</td>
                        <td>{{ number_format($item->jumlah_korban) }}</td>
                        <td>Rp {{ number_format($item->kerugian_juta) }}jt</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}"
                                     width="50" height="40"
                                     class="rounded object-fit-cover"
                                     style="object-fit:cover">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('disaster-points.edit', $item->id) }}"
                               class="btn btn-sm btn-warning me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('disaster-points.destroy', $item->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                            Belum ada data kejadian bencana
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($disasters->hasPages())
    <div class="card-footer bg-white border-0">
        {{ $disasters->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection

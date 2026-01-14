@extends('adminlte::page')

@section('title', 'Jabatan Karyawan')

@section('content_header')
    <h1 class="m-0 text-dark">Jabatan Karyawan</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><strong>Riwayat Jabatan Karyawan</strong></h2>
                    <a href="{{ route('jabatan-karyawan.create') }}" class="btn btn-primary btn-md float-right">
                        Tambah Jabatan Karyawan
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="tableJabatanKaryawan" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>NO.</th>
                                    <th>NAMA KARYAWAN</th>
                                    <th>JABATAN</th>
                                    <th>TANGGAL MULAI</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $no = 1;
                                @endphp
                                @foreach ($jabatanKaryawan as $row)
                                    <tr>
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $row->karyawan->nama_lengkap ?? '-' }}</td>
                                        <td>{{ $row->jabatan->nama_jabatan ?? '-' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($row->tanggal_mulai)->format('d-m-Y') }}</td>
                                        <td class="text-center">
                                            <form action="{{ route('jabatan-karyawan.destroy', $row->id) }}" method="post"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                @method('DELETE')
                                                @csrf
                                                <a href="{{ route('jabatan-karyawan.edit', $row->id) }}"
                                                    class="btn btn-sm btn-warning">EDIT</a>
                                                <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@stop

@push('js')
<script>
    $(document).ready(function() {
        $('#tableJabatanKaryawan').DataTable({
            responsive: true,
            lengthChange: true,
            autoWidth: false,
            pageLength: 10,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });
</script>
@endpush


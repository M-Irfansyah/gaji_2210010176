<!DOCTYPE html>
<html lang="en">

<head>
    <title>Laporan Data Jabatan</title>
    <style>
        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
        background-color: #dddddd;
        }
    </style>
</head>

<body>
    <h2 style="text-align: center">Laporan Data Jabatan</h2>
    <hr>
    <table>
        <tr>
            <th>NO.</th>
            <th>NAMA JABATAN</th>
            <th>GAJI POKOK</th>
            <th>TUNJANGAN</th>
            <th>UANG MAKAN</th>
        </tr>
        @php
        $no = 1;
        @endphp
        @foreach ($jabatan as $jb)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $jb->nama_jabatan }}</td>
            <td>{{ $jb->gapok_jabatan }}</td>
            <td>{{ $jb->tunjangan_jabatan }}</td>
            <td>{{ $jb->uang_makan_perhari }}</td>
        </tr>
        @endforeach
    </table>
</body>

</html>

#############################################
jabatan/chart.blade.php
#############################################

@extends('adminlte::page')

@section('title', 'Data Jabatan')
@section('plugins.Chartjs', true)

@section('content_header')
<h1 class="m-0 text-dark">Grafik Pendapatan Per Jabatan</h1>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-header">
                <h2 class="card-title"><strong>Grafik Pendapatan Perjabatan</strong></h2>

            </div>
            <div class="card-body">
                <div style="width: 800px;margin: 0px auto;">
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@push('js')
<script type="text/javascript">
    $(document).ready(function () {
        $.ajax({
            type: "GET",
            url: "{{ route('get.grafik.jabatan') }}",
            success: function (response) {
                var labels = response.data.map(function (e) {
                    return e.nama_jabatan
                })

                var data = response.data.map(function (e) {
                    return e.gapok_jabatan
                })

                var ctx = $('#myChart');
                var config = {
                    type: 'bar',
                    data: {
                        labels: labels, datasets: [{
                            label: 'Besaran Gaji',
                            data: data,
                            backgroundColor: 'rgba(75, 192, 192, 1)',

                        }]
                    }
                };
                var chart = new Chart(ctx, config);
            },
            error: function (xhr) {
                console.log(xhr.responseJSON);
            }
        });
    });
    </script>
@endpush

#############################################
JabatanController.php/grafikJabatan
#############################################

public function grafikJabatan()
{
    return view('masterdata.jabatan.chart');
}

public function getGrafik()
{
    $jabatan = Jabatan::select('nama_jabatan', 'gapok_jabatan')->get();
    return response()->json([
        'data' => $jabatan
    ]);
}

public function exportExcel()
{
    $jabatan = Jabatan::all();

    return view('masterdata.jabatan._excel', compact('jabatan'));
}

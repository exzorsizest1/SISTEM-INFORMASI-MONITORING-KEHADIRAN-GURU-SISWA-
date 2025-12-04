@if($absensi->count() > 0)
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Status</th>
            <th>Tanggal</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        @foreach($absensi as $index => $abs)
        <tr>
            <td>{{ $index+1 }}</td>
            <td>{{ $abs->user->name }}</td>
            <td>{{ $abs->user->email }}</td>
            <td>
                @if($abs->status == 'hadir')
                <span class="badge badge-success">Hadir</span>
                @elseif($abs->status == 'izin')
                <span class="badge badge-warning">Izin</span>
                @else
                <span class="badge badge-danger">Alpha</span>
                @endif
            </td>
            <td>{{ \Carbon\Carbon::parse($abs->tanggal)->format('d M Y') }}</td>
            <td>{{ $abs->waktu }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div style="margin-top:20px;">
    <a href="{{ route('laporan.kehadiran.export','excel') }}" class="btn btn-success">
        Export Excel
    </a>
    <a href="{{ route('laporan.kehadiran.export','pdf') }}" class="btn btn-danger">
        Export PDF
    </a>
</div>

@endif

<table>
    <thead>
        <tr>
            <th>Nama</th>
            <th>Bank</th>
            <th>Gaji per Hari</th>
            <th>Jumlah Hadir</th>
            <th>Total Gaji</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td>{{ $user->bank_name }}</td>
                <td>{{ $user->salary_per_day }}</td>
                <td>{{ $user->presensi->count() }}</td>
                <td>{{ $user->gaji_total }}</td> {{-- pakai accessor --}}
            </tr>
        @endforeach
    </tbody>
</table>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 8px; border: 1px solid #000; }
    </style>
</head>
<body>
    <h2>Slip Gaji</h2>
    <p>Nama: {{ $penggajian->karyawan->nama }}</p>
    <p>Jabatan: {{ $penggajian->karyawan->jabatan }}</p>
    <p>Tanggal Gajian: {{ $penggajian->tanggal_gajian }}</p>

    <table>
        <tr>
            <th>Gaji Pokok</th>
            <th>Tunjangan</th>
            <th>Potongan</th>
            <th>Total Gaji</th>
        </tr>
        <tr>
            <td>Rp {{ number_format($penggajian->karyawan->gaji_pokok, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($penggajian->karyawan->tunjangan, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($penggajian->potongan, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($penggajian->total_gaji, 0, ',', '.') }}</td>
        </tr>
    </table>
</body>
</html>

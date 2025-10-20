<h2>Daftar Ras Hewan</h2>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama Ras</th><th>Jenis Hewan</th></tr>
@foreach($ras as $r)
<tr>
<td>{{ $r->idras_hewan }}</td>
<td>{{ $r->nama_ras }}</td>
<td>{{ $r->jenisHewan->nama_jenis_hewan ?? '-' }}</td>
</tr>
@endforeach
</table>

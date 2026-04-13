<h3>Tanggapi Laporan</h3>

<p><b>Deskripsi:</b> {{ $laporan->deskripsi }}</p>

<form action="{{ route('admin.laporan.feedback', $laporan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <textarea name="tanggapan" placeholder="Isi tanggapan...">
{{ $laporan->tanggapan }}
    </textarea>

    <br><br>

    <select name="status">
    <option value="pending">Pending</option>
    <option value="diproses">Diproses</option> <!-- HARUS INI -->
    <option value="selesai">Selesai</option>
    <option value="ditolak">Ditolak</option>
</select>

    <br><br>

    <button type="submit">Kirim</button>
</form>
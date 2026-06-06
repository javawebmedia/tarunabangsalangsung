<form action="{{ url('admin/pintu-parkir/proses-edit') }}" method="post" accept-charset="utf-8">
	@csrf

<input type="hidden" name="id_user" value="{{ $pintuParkir->id_user }}">
	        
<div class="row mb-3">
	<label class="col-md-3">Nama</label>
	<div class="col-md-9">
		<input type="text" name="nama_pintu_parkir" class="form-control" placeholder="Nama" value="{{ old('nama_pintu_parkir',$pintuParkir->nama_pintu_parkir) }}">
	</div>
</div>

<div class="row mb-3">
	<label class="col-md-3">Email</label>
	<div class="col-md-9">
		<input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email',$pintuParkir->email) }}">
	</div>
</div>

<div class="row mb-3">
	<label class="col-md-3">Keluarname</label>
	<div class="col-md-9">
		<input type="text" name="username" class="form-control" placeholder="Keluarname" value="{{ old('username',$pintuParkir->username) }}">
	</div>
</div>

<div class="row mb-3">
	<label class="col-md-3">Password</label>
	<div class="col-md-9">
		<input type="password" name="password" class="form-control" placeholder="Password" value="{{ old('password') }}" required>
		<small class="text-danger">Ketik minimal 6 dan maksimal 32 karakter atau biarkan kosong jika tidak ingin mengganti password.</small>
	</div>
</div>

<div class="row mb-3">
	<label class="col-md-3">Level</label>
	<div class="col-md-9">
		<select name="jenis_pintu_parkir" class="form-control">
			<option value="Masuk">Masuk</option>
			<option value="Keluar" {{ old('jenis_pintu_parkir', $pintuParkir->jenis_pintu_parkir) == 'Keluar' ? 'selected' : '' }}>Keluar</option>
		</select>
	</div>
</div>

 <div class="row mb-3">
	<label class="col-md-3"></label>
	<div class="col-md-9">
		<a href="{{ url('admin/pintu-parkir') }}" class="btn btn-secondary">Kembali</a>
		<button type="submit" name="submit" value="tambah" class="btn btn-primary">Simpan Data</button>
	</div>
</div>
</form>
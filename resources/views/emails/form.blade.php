<!DOCTYPE html>
<html>
<head>
    <title>Kirim Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white text-center">
            <h4>Kirim Email</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('mail.send') }}">
                @csrf
                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="name" class="form-control" placeholder="Nama" required>
                </div>
                <div class="mb-3">
                    <label>Email Tujuan</label>
                    <input type="email" name="email" class="form-control" placeholder="Email Tujuan" required>
                </div>
                <div class="mb-3">
                    <label>Subjek</label>
                    <input type="text" name="subject" class="form-control" placeholder="Subjek" required>
                </div>
                <div class="mb-3">
                    <label>Body Deskripsi</label>
                    <textarea name="body" class="form-control" rows="5" placeholder="Isi pesan..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100">Kirim Email</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>

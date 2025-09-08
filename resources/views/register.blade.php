<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Register - Ayako</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box}
    body{font-family:'Poppins',system-ui,Segoe UI,Roboto,Helvetica,Arial,sans-serif;margin:0;background:#f5f6f7;min-height:100vh;display:flex;align-items:center;justify-content:center}
    .shell{width:min(1050px,90vw);background:#ededed;border-radius:14px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.06)}
    .grid{display:grid;grid-template-columns:1.2fr 1fr;gap:28px}
    .left{border-radius:12px;min-height:380px;background:#bdbdbd;background-size:cover;background-position:center;border:2px solid #d6d6d6;position:relative}
    .brand{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#222}
    .brand h1{margin:0;font-weight:700;letter-spacing:2px}
    .brand p{margin-top:6px;font-size:.9rem;letter-spacing:1px}
    .panel{background:#f3f3f3;border-radius:12px;padding:18px 22px}
    h3{text-align:center;margin:6px 0 16px 0}
    form{display:flex;flex-direction:column;gap:10px}
    input{width:100%;padding:10px 12px;border:1px solid #cfd1d4;border-radius:8px;background:#fff;outline:none}
    input:focus{border-color:#4b5563;box-shadow:0 0 0 3px rgba(75,85,99,.15)}
    .btn{padding:10px 14px;border:none;border-radius:10px;background:#222;color:#fff;font-weight:500;cursor:pointer}
    .muted{font-size:.85rem;text-align:center;margin-top:8px}
    .errors{background:#ffecec;color:#b00020;border:1px solid #ffb3b3;padding:10px;border-radius:8px;margin-bottom:8px}
    .success{background:#eaffea;color:#1b5e20;border:1px solid #b9e6b9;padding:10px;border-radius:8px;margin-bottom:8px}
    @media (max-width:860px){.grid{grid-template-columns:1fr}.left{min-height:260px}}
  </style>
</head>
<body>
  <div class="shell">
    <div class="grid">
      <!-- KIRI: foto + teks brand -->
<!-- KIRI: foto brand -->
<div class="left" style="background-image:url('{{ asset('images/ayako.png') }}');">
</div>


      <!-- KANAN: form -->
      <div class="panel">
        <h3>Form Registrasi</h3>

        @if(session('success')) <div class="success">{{ session('success') }}</div> @endif

        @if ($errors->any())
          <div class="errors">
            <ul style="margin:0;padding-left:18px;">
              @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
          </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
          @csrf
          <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" required>
          <input type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email" required>
          <input type="password" name="password" placeholder="Masukkan Password" required>
          <input type="password" name="password_confirmation" placeholder="Ulangi Password" required>
          <button type="submit" class="btn">Daftar</button>
        </form>

        <p class="muted">Sudah punya akun? <a href="/login">Login sekarang</a></p>
      </div>
    </div>
  </div>
</body>
</html>

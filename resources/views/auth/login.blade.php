<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="icon" type="image/png" href="{{ asset('images/Kuwel.png?v=1') }}">
<link rel="shortcut icon" href="{{ asset('images/Kuwel.png') }}" type="image/png">
<style>
:root{
  --primary:#22C55E;
}
.auth{
  display:flex;height:100vh;
  align-items:center;justify-content:center;
  background:var(--bg);
}
.box{
  width:760px;background:var(--card);
  border-radius:20px;display:flex;overflow:hidden;
  box-shadow:0 10px 30px rgba(0,0,0,0.3);
}
.left{flex:1;padding:40px}
.right{
  flex:1;background:var(--primary);
  color:white;display:flex;
  flex-direction:column;align-items:center;justify-content:center;
}
.left h2{
  margin-top:0;color:var(--text);
}
input{
  width:100%;padding:12px;margin-bottom:16px;
  border-radius:8px;border:1px solid #444;
  background:#2a3a47;color:var(--text);
}
input::placeholder{
  color:var(--muted);
}
button{
  width:100%;padding:12px;
  background:var(--primary);color:white;
  border:none;border-radius:8px;cursor:pointer;
  font-weight:600;
}
button:hover{
  opacity:0.9;
}
.right p{
  text-align:center;
}
.right b{
  font-size:24px;
}
.links{
  margin-top:16px;
  text-align:center;
  color:var(--muted);
}
.links a{
  color:var(--primary);
  text-decoration:none;
}
.error{
  color:#ef4444;
  margin-top:16px;
}
</style>
</head>
<body>
<div class="auth">
  <div class="box">
    <div class="left">
      <h2>Login</h2>
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
        @if($errors->any())
          <div style="color:#ef4444;margin-top:16px;">
            {{ $errors->first() }}
          </div>
        @endif

        <div class="links">
          Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
        </div>
      </form>
    </div>
    <div class="right">
      <p>Selamat datang di<br><b>Kuwel Teknikal</b></p>
    </div>
  </div>
</div>
</body>
</html>

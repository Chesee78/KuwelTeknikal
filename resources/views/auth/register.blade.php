<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>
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
.password-group{
  position:relative;
  margin-bottom:16px;
}
.password-group input{
  margin-bottom:0;
}
.toggle-password{
  position:absolute;
  right:12px;
  top:12px;
  cursor:pointer;
  color:var(--muted);
  user-select:none;
}
.success{
  color:#22C55E;
  margin-top:16px;
}
</style>
</head>
<body>
<div class="auth">
  <div class="box">
    <div class="left">
      <h2>Register</h2>
      <form method="POST" action="{{ route('register') }}">
        @csrf
        <input type="text" name="name" placeholder="Nama Lengkap" required value="{{ old('name') }}">
        <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
        <div class="password-group">
          <input type="password" id="password" name="password" placeholder="Password" required>
          <span class="toggle-password" onclick="togglePassword('password')">👁️</span>
        </div>
        <div class="password-group">
          <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi Password" required>
          <span class="toggle-password" onclick="togglePassword('password_confirmation')">👁️</span>
        </div>
        <button type="submit">Register</button>
        
        @if($errors->any())
          <div class="error">
            @foreach($errors->all() as $error)
              {{ $error }}<br>
            @endforeach
          </div>
        @endif

        <div class="links">
          Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>
      </form>
    </div>
    <div class="right">
      <p>Bergabunglah dengan<br><b>Kuwel Teknikal</b></p>
    </div>
  </div>
</div>

<script>
function togglePassword(fieldId) {
  const field = document.getElementById(fieldId);
  if (field.type === 'password') {
    field.type = 'text';
  } else {
    field.type = 'password';
  }
}
</script>
</body>
</html>

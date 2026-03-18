@extends('layouts.app')

@section('title', 'Login')

@section('content')
<style>
  * {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: 'Inter', sans-serif;
  }

  html, body {
    height: 100%;
    background-color: #ffffffff;
  }

  .login-container {
    display: flex;
    height: 100vh;
    width: 100%;
  }

  /* =============================================
     LEFT IMAGE AREA
  ==============================================*/
  .left-image {
    flex: 1.6;
    background-color: #ffffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
  }

  .left-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.85);
  }

  /* =============================================
     RIGHT FORM AREA
  ==============================================*/
  .right-form {
    flex: 1;
    background-color: #d4d4d4ff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2.5rem;
  }

  .form-wrapper {
    width: 100%;
    max-width: 360px;
    background: #ffffff;
    padding: 2rem;
    border-radius: 14px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.07);
    border: 1px solid #f0f0f0;
  }

  .form-wrapper h2 {
    font-size: 1.8rem;
    margin-bottom: 1.7rem;
    text-align: center;
    color: #1e1e1e;
    font-weight: 700;
  }

  form {
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
  }

  label {
    font-size: 0.9rem;
    color: #555;
    font-weight: 600;
  }

  input {
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #dcdcdc;
    font-size: 0.95rem;
    transition: 0.25s;
  }

  input:focus {
    border-color: #00a8e8;
    box-shadow: 0 0 8px rgba(0,168,232,0.25);
    outline: none;
  }

  .login-btn {
    background-color: #00a8e8;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.25s, transform 0.2s;
  }

  .login-btn:hover {
    background-color: #008dc1;
    transform: translateY(-2px);
  }

  .forgot {
    font-size: 0.85rem;
    color: #008dc1;
    text-align: right;
    text-decoration: none;
    margin-top: -0.5rem;
    transition: 0.25s;
  }

  .forgot:hover {
    color: #005f86;
    text-decoration: underline;
  }

  .divider {
    text-align: center;
    margin: 1rem 0;
    position: relative;
    font-size: 0.85rem;
    color: #aaa;
  }

  .divider::before,
  .divider::after {
    content: '';
    height: 1px;
    width: 40%;
    background-color: #ddd;
    position: absolute;
    top: 50%;
  }

  .divider::before { left: 0; }
  .divider::after { right: 0; }

  .facebook-btn {
    background-color: #f3f3f3;
    color: #00a8e8;
    padding: 12px;
    border-radius: 8px;
    text-align: center;
    text-decoration: none;
    font-weight: bold;
    transition: 0.25s;
  }

  .facebook-btn:hover {
    background-color: #e7e7e7;
  }

  .error-message {
    background-color: #ffecec;
    color: #cf2b2b;
    padding: 12px;
    border-left: 5px solid #e60000;
    border-radius: 6px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
  }

  @media (max-width: 900px) {
    .left-image { display: none; }

    .right-form {
      flex: none;
      width: 100%;
      padding: 1.5rem;
    }
  }
</style>

<div class="login-container">
  <div class="left-image">
    <img src="{{ asset('assets/home.jpg') }}" alt="Login Image">
  </div>

  <div class="right-form">
    <div class="form-wrapper">

      <h2>Welcome Back</h2>

      @if(session('error'))
        <div class="error-message">{{ session('error') }}</div>
      @endif

      <form method="POST" action="{{ route('login.process') }}">
        @csrf

        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" required value="{{ old('username') }}">

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <a href="#" class="forgot">Lupa Password?</a>

        <button type="submit" class="login-btn">Login</button>

        <div class="divider">OR</div>

        <a href="{{ route('register') }}" class="facebook-btn">Belum punya akun?</a>
      </form>

    </div>
  </div>

</div>
@endsection
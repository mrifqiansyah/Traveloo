@extends('layouts.app')

@section('title', 'Register')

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
    background-color: #f7f9fc;
  }

  .login-container {
    display: flex;
    height: 100vh;
    width: 100%;
  }

  /* =============================================
     LEFT IMAGE
  ==============================================*/
  .left-image {
    flex: 1.6;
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
     RIGHT FORM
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

  label {
    font-size: 0.9rem;
    font-weight: 600;
    color: #444;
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

  form {
    display: flex;
    flex-direction: column;
    gap: 1.1rem;
  }

  .register-btn {
    background-color: #00a8e8;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 0.5rem;
    font-size: 1rem;
    transition: 0.3s;
  }

  .register-btn:hover {
    background-color: #008dc1;
    transform: translateY(-2px);
  }

  .forgot {
    font-size: 0.85rem;
    color: #008dc1;
    text-align: center;
    text-decoration: none;
    transition: 0.25s;
    margin-top: 0.5rem;
  }

  .forgot:hover {
    text-decoration: underline;
  }

  .error-message,
  .success-message {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 1rem;
    font-size: 0.9rem;
  }

  .error-message {
    background-color: #ffecec;
    color: #cf2b2b;
    border-left: 5px solid #e60000;
  }

  .success-message {
    background-color: #e0ffea;
    color: #1e7d35;
    border-left: 5px solid #00b54d;
  }

  @media (max-width: 900px) {
    .left-image {
      display: none;
    }

    .right-form {
      width: 100%;
      padding: 1.5rem;
    }

    .form-wrapper {
      max-width: 100%;
    }
  }
</style>

<div class="login-container">
  <div class="left-image">
    <img src="{{ asset('assets/home.jpg') }}" alt="Register Image">
  </div>

  <div class="right-form">
    <div class="form-wrapper">

      <h2>Create Account</h2>

      {{-- SUCCESS / ERROR MESSAGE --}}
      @if(session('success'))
        <div class="success-message">{{ session('success') }}</div>
      @elseif(session('error'))
        <div class="error-message">{{ session('error') }}</div>
      @endif

      {{-- FORM REGISTER --}}
      <form method="POST" action="{{ route('register.process') }}">
        @csrf

        <label for="email">Email</label>
        <input type="email" name="email" id="email"
               placeholder="Masukkan email"
               value="{{ old('email') }}" required>
        @error('email')
          <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="username">Username</label>
        <input type="text" name="username" id="username"
               placeholder="Masukkan username"
               value="{{ old('username') }}" required>
        @error('username')
          <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="password">Password</label>
        <input type="password" name="password" id="password"
               placeholder="Masukkan password" required>
        @error('password')
          <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               placeholder="Ulangi password" required>

        <button type="submit" class="register-btn">Daftar</button>

        <a href="{{ route('login') }}" class="forgot">
          Sudah punya akun? Login sekarang
        </a>
      </form>

    </div>
  </div>
</div>

@endsection
@extends('layouts/master')
@section('title','Login Page')
@section('content')
<div class="login-form" style="background-color: #fff; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    @error('terms')
    <div class="invalid-feedback">
        <p class="text-danger">{{$message}}</p>
    </div>
    @enderror
    <form action="{{route('login')}}" method="post">
        @csrf
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="color: #333; font-weight: bold;">Email Address</label>
            <input class="au-input au-input--full" type="email" name="email" placeholder="Email" style="border: 1px solid #000; border-radius: 10px; padding: 12px; width: 100%; font-size: 16px; color: #333;">
        </div>
        <div class="form-group" style="margin-bottom: 20px;">
            <label style="color: #333; font-weight: bold;">Password</label>
            <input class="au-input au-input--full" type="password" name="password" placeholder="Password" style="border: 1px solid #000; border-radius: 10px; padding: 12px; width: 100%; font-size: 16px; color: #333;">
        </div>

        <button class="au-btn au-btn--block au-btn--blue m-b-20" type="submit" style="background-color: #000; border: none; color: white; padding: 14px 20px; border-radius: 10px; font-size: 18px; font-weight: bold;">
            Sign In
        </button>
    </form>
    <div class="register-link" style="margin-top: 20px; text-align: center;">
        <p style="color: #666;">
            Don't have an account? 
            <a href="{{route('auth#registerPage')}}" style="color: #000; font-weight: bold;">Sign Up Here</a>
        </p>
    </div>
</div>
@endsection

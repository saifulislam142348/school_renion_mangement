@extends('layouts.app')

@section('content')
<section style="height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, var(--primary), var(--primary-light));">
    <div class="glass-card animate-fade" style="width: 100%; max-width: 450px; padding: 3rem; background: rgba(255, 255, 255, 0.9);">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="color: var(--primary);">এডমিন লগইন</h2>
            <p style="color: var(--gray);">সিস্টেম ম্যানেজ করতে লগইন করুন</p>
        </div>

        @if($errors->any())
            <div style="background: rgba(239, 68, 68, 0.1); color: var(--error); padding: 1rem; border-radius: 10px; margin-bottom: 2rem; border-left: 4px solid var(--error);">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>ইউজারনেম</label>
                <div style="position: relative;">
                    <i class="fas fa-user" style="position: absolute; left: 1rem; top: 1.1rem; color: var(--gray);"></i>
                    <input type="text" name="username" class="form-control" required style="padding-left: 2.5rem;" placeholder="selim">
                </div>
            </div>

            <div class="form-group">
                <label>পাসওয়ার্ড</label>
                <div style="position: relative;">
                    <i class="fas fa-lock" style="position: absolute; left: 1rem; top: 1.1rem; color: var(--gray);"></i>
                    <input type="password" name="password" class="form-control" required style="padding-left: 2.5rem;" placeholder="••••••••">
                </div>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: flex; align-items: center; cursor: pointer;">
                    <input type="checkbox" name="remember" style="margin-right: 0.5rem; width: 18px; height: 18px;">
                    মনে রাখুন
                </label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">লগইন করুন</button>
        </form>

        <div style="text-align: center; margin-top: 2rem;">
            <a href="{{ route('home') }}" style="color: var(--gray); text-decoration: none;"><i class="fas fa-arrow-left"></i> হোম পেজে ফিরে যান</a>
        </div>
    </div>
</section>
@endsection

@section('styles')
<style>
    nav { display: none; }
    footer { display: none; }
</style>
@endsection

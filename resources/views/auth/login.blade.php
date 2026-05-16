@extends('layouts.app')

@section('content')
<div class="flex items-center justify-center min-h-[80vh]">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-100">
            
            <div class="bg-gradient-to-br from-blue-600 via-blue-700 to-purple-700 p-8 text-center">
                <h4 class="text-3xl font-bold text-white mb-1">Welcome Back!</h4>
                <p class="text-blue-100 text-sm">Silakan login untuk mengelola konten.</p>
            </div>

            <div class="p-8">
                <form action="{{ route('login') }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <input type="email" name="email" 
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none @error('email') border-red-500 @enderror" 
                            value="{{ old('email') }}" required autofocus placeholder="admin@afbenesia.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                        <input type="password" name="password" 
                            class="w-full px-4 py-3 rounded-lg border border-slate-300 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all outline-none" 
                            required placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                        Masuk Dashboard
                    </button>
                </form>
            </div>
        </div>
        <p class="text-center text-slate-400 text-sm mt-6">Powered by Humanized AI Logic</p>
    </div>
</div>
@endsection
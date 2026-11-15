@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-3xl p-8 border border-sage-200 shadow-sm my-10">
    <h2 class="text-2xl font-bold text-sage-800 mb-6">Register for LokalAlt</h2>

    @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 text-red-700 p-4 rounded-xl text-sm space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number (for SMS Alerts)</label>
            <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="09123456789" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Government ID Number (Encrypted)</label>
            <input type="text" name="text_government_id_number" value="{{ old('text_government_id_number') }}" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full px-4 py-2.5 rounded-xl border border-gray-300 focus:ring-2 focus:ring-sage-600 focus:border-transparent outline-none transition text-sm">
        </div>

        <button type="submit" class="w-full bg-sage-600 hover:bg-sage-700 text-white font-medium py-3 rounded-xl shadow-sm transition">
            Register Account
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Already have an account? <a href="{{ route('login') }}" class="text-sage-700 hover:text-sage-800 font-semibold underline">Login here</a>
    </p>
</div>
@endsection
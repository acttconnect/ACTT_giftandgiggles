@extends('layouts.frontend')
@section('title', 'My Profile')

@section('content')
@include('components.frontend.breadcrumb', ['page_name' => 'My
profile '])
<section class="bg-[#f4f4f4] py-12 min-h-screen">
    <div class="max-w-6xl mx-auto px-4">

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
            
            <div class="lg:col-span-1 space-y-4">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="h-20 bg-gradient-to-r from-orange-400 to-rose-500"></div>
                    
                    <div class="p-6 -mt-12 text-center">
                        <div class="w-20 h-20 bg-white border-4 border-white rounded-full mx-auto shadow-md flex items-center justify-center text-2xl font-black text-orange-600 overflow-hidden">
                            @if(auth()->user()->image)
                                <img src="{{ asset('storage/'.auth()->user()->image) }}" class="w-full h-full object-cover">
                            @else
                                {{ substr(auth()->user()->name, 0, 1) }}
                            @endif
                        </div>
                        <h3 class="mt-4 text-lg font-bold text-gray-900 leading-tight">{{ auth()->user()->name }}</h3>
                        <p class="text-[11px] text-gray-400 font-medium uppercase tracking-wider mb-4">{{ auth()->user()->email }}</p>
                        
                        <div class="pt-4 border-t border-gray-100 flex flex-col gap-2">
                            <a href="{{ route('frontend.orders') }}" class="flex items-center justify-between px-3 py-2 rounded-lg hover:bg-gray-50 text-sm font-bold text-gray-700 transition-all">
                                <span>My Orders</span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-300"></i>
                            </a>
                            <a href="#" class="flex items-center justify-between px-3 py-2 rounded-lg bg-orange-50 text-orange-600 text-sm font-bold transition-all">
                                <span>Settings</span>
                                <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('become.vendor') }}" class="block bg-black rounded-2xl p-6 text-white relative overflow-hidden group">
                    <div class="relative z-10">
                        <p class="text-[10px] font-bold text-orange-400 uppercase mb-1">Earn with us</p>
                        <h4 class="font-bold text-md leading-tight">Become a Vendor Today</h4>
                        <div class="mt-4 inline-flex items-center gap-2 text-xs font-bold border-b border-white/30 pb-1 group-hover:border-white transition-all">
                            Get Started <i class="fa-solid fa-arrow-right"></i>
                        </div>
                    </div>
                    <i class="fa-solid fa-store absolute -right-4 -bottom-4 text-6xl text-white/10 rotate-12 transition-transform group-hover:scale-110"></i>
                </a>
            </div>

            <div class="lg:col-span-3 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8">
                    <div class="flex items-center justify-between mb-8">
                        <h2 class="text-xl font-bold text-gray-900">Personal Information</h2>
                        <span class="text-[11px] font-bold text-gray-400 uppercase italic">Member since {{ auth()->user()->created_at->format('M Y') }}</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-widest ml-1">Full Name</label>
                            <div class="relative">
                                <input type="text" value="{{ auth()->user()->name }}" readonly
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-5 py-3.5 text-sm font-bold text-gray-800 focus:ring-0">
                                <i class="fa-solid fa-lock absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 text-xs"></i>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-bold text-gray-500 uppercase tracking-widest ml-1">Email Address</label>
                            <div class="relative">
                                <input type="email" value="{{ auth()->user()->email }}" readonly
                                    class="w-full bg-gray-50 border border-gray-200 rounded-xl px-5 py-3.5 text-sm font-bold text-gray-800 focus:ring-0">
                                <i class="fa-solid fa-envelope absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 p-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-orange-500 shadow-sm">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-bold text-gray-900">Account Security</h4>
                                <p class="text-xs text-gray-500">Your information is encrypted and protected.</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex flex-wrap items-center gap-4 border-t border-gray-100 pt-8">
                        <button type="button" class="bg-black text-white px-10 py-3.5 rounded-full font-bold text-xs uppercase tracking-widest hover:bg-gray-800 transition-all active:scale-95 shadow-lg">
                            Edit Profile
                        </button>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-rose-50 text-rose-600 px-10 py-3.5 rounded-full font-bold text-xs uppercase tracking-widest hover:bg-rose-600 hover:text-white transition-all active:scale-95">
                                <i class="fa-solid fa-power-off mr-2"></i> Sign Out
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>
@endsection
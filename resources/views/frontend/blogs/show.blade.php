@extends('layouts.frontend')

@section('title', $blog->meta_title ?? $blog->title)
@section('meta_description', $blog->meta_description ?? Str::limit(strip_tags($blog->short_description),150))

@section('content')

<section class="bg-[#f9fafb] py-12">
    <div class="max-w-7xl mx-auto px-4">

        <nav class="flex mb-8 text-[10px] font-black uppercase tracking-[0.2em] italic">
            <a href="{{ route('home') }}" class="text-gray-400 hover:text-rose-500 transition-colors">Home</a>
            <span class="mx-3 text-gray-300">/</span>
            <a href="{{ route('frontend.blogs') }}" class="text-gray-400 hover:text-rose-500 transition-colors">Blogs</a>
            <span class="mx-3 text-gray-300">/</span>
            <span class="text-rose-500">{{ Str::limit($blog->title, 30) }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">

            <div class="lg:col-span-8">
                <article class="bg-white rounded-[3rem] shadow-sm overflow-hidden border border-gray-100">

                    <div class="relative h-[450px] overflow-hidden">
                        <img
                            src="{{ asset('/'.$blog->image) }}"
                            alt="{{ $blog->title }}"
                            class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>

                    <div class="p-8 md:p-12">

                        <div class="flex items-center gap-4 mb-6">
                            <span class="bg-rose-50 text-rose-500 text-[9px] font-black px-4 py-2 rounded-xl uppercase tracking-widest italic">
                                {{ $blog->category->name ?? 'Premium Guide' }}
                            </span>
                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic">
                                Published {{ $blog->created_at->format('M d, Y') }}
                            </span>
                        </div>

                        <h1 class="text-3xl md:text-5xl font-black italic text-gray-900 mb-8 leading-[1.1] tracking-tighter uppercase">
                            {{ $blog->title }}
                        </h1>

                        @if($blog->short_description)
                            <div class="relative mb-10 p-8 bg-gray-50 rounded-[2rem] border-l-8 border-rose-500">
                                <p class="text-gray-700 text-lg md:text-xl font-medium italic leading-relaxed">
                                    "{{ $blog->short_description }}"
                                </p>
                                <i class="fas fa-quote-right absolute bottom-4 right-6 text-gray-200 text-4xl"></i>
                            </div>
                        @endif

                        <div class="prose prose-lg max-w-none prose-img:rounded-[2rem] prose-headings:font-black prose-headings:italic prose-headings:uppercase prose-headings:tracking-tighter prose-a:text-rose-500 prose-blockquote:border-rose-500 font-medium text-gray-600 leading-loose">
                            {!! $blog->content !!}
                        </div>

                        <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-widest italic text-gray-400">Share Story:</span>
                            <div class="flex gap-4">
                                <a href="#" class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-rose-500 hover:text-white transition-all"><i class="fab fa-facebook-f text-sm"></i></a>
                                <a href="#" class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-rose-500 hover:text-white transition-all"><i class="fab fa-twitter text-sm"></i></a>
                                <a href="#" class="w-10 h-10 rounded-xl bg-gray-50 flex items-center justify-center text-gray-400 hover:bg-rose-500 hover:text-white transition-all"><i class="fab fa-whatsapp text-sm"></i></a>
                            </div>
                        </div>

                    </div>
                </article>
            </div>

            <aside class="lg:col-span-4 space-y-10">

                <div class="bg-white rounded-[2.5rem] shadow-sm p-8 border border-gray-100 sticky top-24">
                    <h3 class="font-black italic text-xl mb-8 text-gray-900 uppercase tracking-tighter flex items-center gap-3">
                        <span class="w-2 h-8 bg-rose-500 rounded-full"></span>
                        Latest Stories
                    </h3>

                    <div class="space-y-6">
                        @foreach(
                            \App\Models\Blog::where('id','!=',$blog->id)
                            ->latest()
                            ->take(4)
                            ->get() as $item
                        )
                            <a href="{{ route('frontend.blogs.show', $item->slug ?? $item->id) }}"
                               class="flex gap-4 group items-center">

                                <div class="w-20 h-20 shrink-0 overflow-hidden rounded-2xl bg-gray-100">
                                    <img
                                        src="{{ asset('storage/'.$item->image) }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        onerror="this.src='https://placehold.co/100x100?text=Blog'">
                                </div>

                                <div class="flex-1">
                                    <h4 class="text-sm font-black italic leading-tight text-gray-800 group-hover:text-rose-500 transition-colors uppercase tracking-tight">
                                        {{ Str::limit($item->title, 45) }}
                                    </h4>
                                    <p class="text-[9px] font-bold text-gray-300 uppercase mt-2 tracking-widest">
                                        {{ $item->created_at->format('M d, Y') }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-12 bg-gray-900 rounded-[2rem] p-8 text-center relative overflow-hidden group">
                        <div class="absolute inset-0 bg-rose-500 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                        <div class="relative z-10">
                            <h3 class="text-white text-lg font-black italic uppercase mb-2 tracking-tighter">Stay Updated</h3>
                            <p class="text-gray-400 group-hover:text-white/80 text-[10px] mb-6 font-bold uppercase italic tracking-widest">Read latest blogs & offers</p>
                            <a href="{{ route('frontend.blogs') }}"
                               class="inline-block bg-white text-gray-900 px-6 py-3 rounded-xl font-black text-[9px] uppercase tracking-widest italic shadow-xl">
                                View All Blogs
                            </a>
                        </div>
                    </div>
                </div>

            </aside>

        </div>
    </div>
</section>

@endsection
@extends('layouts.frontend')

@section('title', 'Blogs & Articles')

@section('content')
@include('components.frontend.breadcrumb', ['page_name' => 'All Blogs'])
<section class="bg-[#f9fafb] py-16">
    <div class="max-w-7xl mx-auto px-4">

        <div class="mb-12">
            <h1 class="text-4xl font-black italic text-gray-900 uppercase tracking-tighter">
                Stories & Guides 
            </h1>
            <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.3em] mt-2 italic">
                Latest news, gifting guides & updates from our experts
            </p>
        </div>

        <div id="blogGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">

            @forelse($blogs as $index => $blog)
                <article
                    class="blog-card bg-white rounded-[2.5rem] overflow-hidden border border-gray-100 shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 group {{ $index >= 9 ? 'hidden-item' : '' }}">

                    {{-- Image Section --}}
                    <a href="{{ route('frontend.blogs.show', $blog->slug ?? $blog->id) }}" class="block overflow-hidden relative aspect-[16/10]">
                        <img
                            src="{{ asset('/'.$blog->image) }}"
                            alt="{{ $blog->title }}"
                            class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                            onerror="this.src='https://placehold.co/600x400?text=Premium+Blog'">
                        
                        {{-- Category Badge --}}
                        <span class="absolute top-6 left-6 bg-white/90 backdrop-blur-sm text-gray-900 text-[9px] font-black px-4 py-2 rounded-xl uppercase tracking-widest italic shadow-sm border border-white/20">
                            {{ $blog->category->name ?? 'Premium' }}
                        </span>
                    </a>

                    <div class="p-8">
                        {{-- Meta Info --}}
                        <div class="flex items-center gap-3 text-[10px] font-black text-rose-400 uppercase italic tracking-widest mb-4">
                            <span>{{ $blog->created_at->format('M d, Y') }}</span>
                            <span class="w-1 h-1 bg-gray-200 rounded-full"></span>
                            <span>By {{ $blog->user->name ?? 'Admin' }}</span>
                        </div>

                        {{-- Title --}}
                        <h2 class="font-black text-2xl leading-tight mb-4 text-gray-900 italic group-hover:text-rose-500 transition-colors">
                            <a href="{{ route('frontend.blogs.show', $blog->slug ?? $blog->id) }}">
                                {{ Str::limit($blog->title, 50) }}
                            </a>
                        </h2>

                        {{-- Description --}}
                        <p class="text-sm text-gray-500 mb-6 line-clamp-2 leading-relaxed italic font-medium">
                            {{ $blog->short_description ?? Str::limit(strip_tags($blog->content), 90) }}
                        </p>

                        {{-- Footer Link --}}
                        <div class="pt-6 border-t border-gray-50">
                            <a href="{{ route('frontend.blogs.show', $blog->slug ?? $blog->id) }}"
                               class="inline-flex items-center gap-3 text-[10px] font-black text-gray-900 uppercase tracking-[0.2em] italic hover:text-rose-500 transition-all">
                                Continue Reading
                                <i class="fas fa-arrow-right text-[8px] group-hover:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-gray-100">
                    <div class="text-5xl mb-6">✍️</div>
                    <p class="text-gray-400 font-black italic uppercase tracking-widest text-xs">
                        The ink hasn't dried yet. Check back soon!
                    </p>
                </div>
            @endforelse

        </div>

        @if($blogs->count() > 9)
        <div id="loadMoreContainer" class="mt-16 flex justify-center">
             <button id="loadMoreBtn" class="bg-gray-900 text-white px-12 py-4 rounded-2xl font-black text-[10px] uppercase tracking-[0.3em] italic hover:bg-rose-500 transition-all shadow-xl">
                Load More Stories
            </button>
        </div>
        @else
        <div class="mt-16 flex justify-center">
            {{ $blogs->appends(request()->query())->links() }}
        </div>
        @endif

    </div>
</section>

<style>
    /* Global matching styles */
    .hidden-item { display: none !important; }
    
    .blog-card {
        animation: fadeIn 0.8s ease forwards;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const loadMoreBtn = document.getElementById('loadMoreBtn');
    const blogGrid = document.getElementById('blogGrid');
    
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function() {
            const hiddenItems = blogGrid.querySelectorAll('.hidden-item');
            
            // Show next 6 blogs
            for (let i = 0; i < 6 && i < hiddenItems.length; i++) {
                hiddenItems[i].classList.remove('hidden-item');
            }

            // Hide button if no more items
            if (blogGrid.querySelectorAll('.hidden-item').length === 0) {
                document.getElementById('loadMoreContainer').style.display = 'none';
            }
        });
    }
});
</script>

@endsection
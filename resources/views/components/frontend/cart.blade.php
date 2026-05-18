@php
    $cart = session('cart', []);
    $totalQty = collect($cart)->sum('qty');
    $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['qty']);
@endphp

<div id="cartOverlay" class="fixed inset-0 bg-black/60 z-[60] backdrop-blur-sm hidden transition-opacity duration-300"></div>

<div id="cartSidebar" class="fixed top-0 right-0 h-full w-full sm:w-[450px] bg-white shadow-2xl z-[70] transform translate-x-full transition-transform duration-500 ease-in-out flex flex-col">

    <div class="p-6 border-b flex justify-between items-center bg-gray-50">
        <div>
            <h2 class="text-xl font-black italic uppercase tracking-tighter text-gray-900">Your Gift Box</h2>
            <p class="text-[10px] font-bold text-[#31A7F2] uppercase tracking-widest italic">{{ $totalQty }} Items Added</p>
        </div>
        <button id="closeCart" class="h-10 w-10 flex items-center justify-center rounded-full hover:bg-rose-50 hover:text-rose-500 transition-all text-gray-400">
            <i class="fas fa-times text-xl"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-6 custom-scrollbar">
        @if(count($cart))
            @foreach($cart as $id => $item)
                <div class="group flex gap-5 p-4 rounded-[2rem] border border-gray-50 hover:border-blue-50 hover:bg-blue-50/30 transition-all relative">
                    
                    <div class="w-24 h-24 bg-gray-50 rounded-2xl p-2 flex-shrink-0 group-hover:scale-105 transition-transform">
                        <img src="{{ asset('storage/'.$item['image']) }}" class="w-full h-full object-contain mix-blend-multiply">
                    </div>

                    <div class="flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-bold text-gray-800 text-sm italic leading-tight mb-1">
                                {{ $item['name'] }}
                            </h4>
                            <p class="text-[#2F058C] font-black text-lg">₹{{ number_format($item['price']) }}</p>
                        </div>

                        <div class="flex items-center justify-between mt-3">
                            <div class="flex items-center bg-white rounded-xl border border-gray-200 p-1 shadow-sm">
                                <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500 {{ $item['qty'] <= 1 ? 'opacity-30 pointer-events-none' : '' }}">
                                        <i class="fas fa-minus text-[10px]"></i>
                                    </button>
                                </form>

                                <span class="w-10 text-center font-black text-sm text-gray-800">{{ $item['qty'] }}</span>

                                <form action="{{ route('cart.update') }}" method="POST" class="inline">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $id }}">
                                    <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 text-gray-500">
                                        <i class="fas fa-plus text-[10px]"></i>
                                    </button>
                                </form>
                            </div>

                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="text-rose-400 hover:text-rose-600 p-2 transition-colors">
                                    <i class="far fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="h-full flex flex-col items-center justify-center text-center space-y-4">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center">
                    <i class="fas fa-shopping-basket text-4xl text-gray-200"></i>
                </div>
                <div>
                    <p class="text-gray-900 font-black italic uppercase tracking-tighter">Your box is empty!</p>
                    <p class="text-xs text-gray-400 font-bold mt-1">Add some giggles to your cart.</p>
                </div>
            </div>
        @endif
    </div>

    <div class="p-8 border-t bg-gray-50 rounded-t-[3rem] shadow-[0_-10px_40px_rgba(0,0,0,0.03)]">
        <div class="flex justify-between items-end mb-6">
            <div>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] italic">Total Payable</p>
                <p class="text-xs text-gray-400 italic">Incl. all premium packaging</p>
            </div>
            <span class="text-3xl font-black text-gray-900 italic tracking-tighter">₹{{ number_format($subtotal) }}</span>
        </div>

        <div class="space-y-3">
            <a href="{{ route('checkout') }}" class="block w-full bg-[#2F058C] hover:bg-gray-900 text-white py-5 rounded-2xl text-center font-black italic uppercase tracking-[0.2em] text-xs transition-all shadow-xl shadow-indigo-100">
                Secure Checkout <i class="fas fa-arrow-right ml-2"></i>
            </a>

            <button id="continueShopping" class="w-full bg-white border-2 border-gray-100 text-gray-400 py-4 rounded-2xl text-center font-black italic uppercase tracking-[0.2em] text-[10px] hover:text-[#31A7F2] hover:border-[#31A7F2] transition-all">
                Add More Gifts
            </button>
        </div>
    </div>
</div>
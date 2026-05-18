
<footer class="bg-slate-900 text-gray-300 mt-12">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('assets/frontend/images/logo1.png') }}" alt="Gifts & Giggles" class="h-12 w-auto brightness-0 invert">
                    </a>
                <p class="text-sm leading-relaxed text-gray-400 italic">
                    Gifts & Giggles: Your premium destination for hand-picked gifts that bring smiles. Celebrating every moment with love.
                </p>
            </div>
            
            <div>
                <h4 class="font-bold text-white mb-6 uppercase tracking-widest text-xs italic">Company</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-rose-500 transition-colors">Home</a></li>
                    <li><a href="{{ route('shop') }}" class="hover:text-rose-500 transition-colors">Our Shop</a></li>
                    <li><a href="{{ route('frontend.blogs') }}" class="hover:text-rose-500 transition-colors">Latest Blogs</a></li>
                    <li><a href="#" class="hover:text-rose-500 transition-colors">Careers</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-white mb-6 uppercase tracking-widest text-xs italic">Support</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('frontend.contact') }}" class="hover:text-rose-500 transition-colors">Contact Us</a></li>
                    <li><a href="#" class="hover:text-rose-500 transition-colors">Help Center</a></li>
                    <li><a href="#" class="hover:text-rose-500 transition-colors">Privacy Policy</a></li>
                    <li><a href="#" class="hover:text-rose-500 transition-colors">Terms & Conditions</a></li>
                </ul>
            </div>
            
            <div>
                <h4 class="font-bold text-white mb-6 uppercase tracking-widest text-xs italic">Connect With Us</h4>
                <div class="flex space-x-4 mb-6">
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all duration-300">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-800 rounded-xl flex items-center justify-center hover:bg-rose-500 hover:text-white transition-all duration-300">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-500">Secure Payments</p>
                <div class="flex gap-2 mt-2 opacity-50">
                    <i class="fab fa-cc-visa text-2xl"></i>
                    <i class="fab fa-cc-mastercard text-2xl"></i>
                    <i class="fab fa-cc-paypal text-2xl"></i>
                </div>
            </div>
        </div>
        
        <div class="border-t border-slate-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] font-bold uppercase tracking-widest text-gray-500">
           <p>&copy; {{ date('Y') }} Designed by Act T Connect Pvt Ltd. All rights reserved.</p>

           
        </div>
    </div>
</footer>
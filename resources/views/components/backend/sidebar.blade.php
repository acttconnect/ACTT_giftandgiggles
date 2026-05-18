<style>
    .logout-btn {
    background-color: #ef4444;  
    color: white;               
    padding: 4px 8px;          
    border: none;              
    border-radius: 4px;        
    font-size: 0.75rem;         
    cursor: pointer;           
    transition: background 0.3s ease; 
}

.logout-btn:hover {
    background-color: #d63636;  
}
</style>
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

<div id="sidebar" class="fixed lg:static inset-y-0 left-0 z-50 hidden lg:flex transition-all duration-300">
    <div id="sidebarInner" class="flex flex-col w-64 bg-gradient-to-b from-indigo-900 to-purple-900 shadow-xl h-full transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        
        <div class="flex items-center justify-between h-16 px-4 bg-indigo-800">
            <div class="flex items-center">
                <i class="fas fa-store text-white text-xl mr-2"></i>
                <span class="text-white font-bold">{{ auth()->user()->role === 'admin' ? 'Admin Panel' : 'Vendor Panel' }}</span>
            </div>
            <button id="closeSidebarBtn" class="lg:hidden text-white text-2xl hover:text-red-400">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto sidebar-scroll">
            
            <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                <i class="fas fa-tachometer-alt w-6"></i>
                <span class="ml-3">Dashboard</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('vendors') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('vendors*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                    <i class="fas fa-users w-6"></i>
                    <span class="ml-3">Vendors</span>
                </a>

                <a href="{{ route('users') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('users*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                    <i class="fas fa-user-friends w-6"></i>
                    <span class="ml-3">Customers</span>
                </a>
 
                <a href="{{ route('categories') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('categories*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                    <i class="fas fa-layer-group w-6"></i>
                    <span class="ml-3">Categories</span>
                </a>

                <a href="{{ route('admin.notifications.create') }}" 
                    class="flex items-center px-4 py-3 rounded-lg 
                    {{ request()->routeIs('admin.notifications.*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} 
                    hover:bg-indigo-700 transition">

                        <i class="fas fa-bell w-6"></i>
                        <span class="ml-3">Send Notification</span>
                    </a>
                 @endif

            
            <a href="{{ route('products.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('products*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                <i class="fas fa-box w-6"></i>
                <span class="ml-3">Products</span>
            </a>

            <a href="{{ route('orders') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('orders*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                <i class="fas fa-shopping-cart w-6"></i>
                <span class="ml-3">Orders</span>
            </a>

            <a href="{{ route('reports.product.sales') }}"
            class="flex items-center px-4 py-3 rounded-lg 
            {{ request()->routeIs('reports.product.sales') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} 
            hover:bg-indigo-700 transition">

                <i class="fas fa-chart-line w-6"></i>
                <span class="ml-3">Product Sales Report</span>
            </a>
              <!--<a href="{{ route('blogs') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('blogs*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">-->
              <!--      <i class="fas fa-blog w-6"></i>-->
              <!--      <span class="ml-3">Blogs</span>-->
              <!--  </a>-->

             
                <a href="{{ route('reviews.index') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('reviews*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                    <i class="fas fa-star w-6"></i>
                    <span class="ml-3">Product Reviews</span>
                </a>
            

            @if(auth()->user()->role === 'admin')
              

                <a href="{{ route('contact') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('contact*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                    <i class="fas fa-envelope w-6"></i>
                    <span class="ml-3">Contacts</span>
                </a>
                
                <!--<a href="{{ route('payments') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('payments*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">-->
                <!--    <i class="fas fa-credit-card w-6"></i>-->
                <!--    <span class="ml-3">Payments</span>-->
                <!--</a>-->
            @endif  
                    <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-3 rounded-lg {{ request()->routeIs('profile*') ? 'bg-indigo-700 text-white' : 'text-indigo-200' }} hover:bg-indigo-700 transition">
                <i class="fas fa-user-circle w-6"></i>
                <span class="ml-3">My Profile</span>
            </a>
        </nav>

        <div class="px-6 py-4 border-t border-indigo-800">
            <p class="text-white font-semibold truncate">{{ auth()->user()->name }}</p>
            <p class="text-indigo-300 text-sm truncate">{{ auth()->user()->email }}</p>
            <form action="{{ route('logout') }}" method="POST" class="mt-2">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </div>
</div>
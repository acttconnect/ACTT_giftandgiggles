<style>
    .nav-wrapper {
  position: relative;
  display: inline-block;
}

.categories-btn {
  display: flex;
  align-items: center;
  gap: 6px;
  font-weight: 600;
  color: #555;
  text-decoration: none;
  padding: 20px 14px;
}

.categories-btn:hover {
  color: #000;
}

/* Mega Menu */
.mega-menu {
  position: absolute;
  top: 100%;
  left: -100px;

  width: 1000px;
  background: #fff;
  box-shadow: 0 10px 30px rgba(0,0,0,0.12);
  border-radius: 8px;
  display: none;
  overflow: hidden;
  z-index: 999;
  margin-top:0px;
}

/* Show on hover */
.nav-wrapper:hover .mega-menu {
  display: flex;
}

/* Left */
.mega-left {
  width: 240px;
  border-right: 1px solid #eee;
  background: #fafafa;
}

.mega-left ul {
  list-style: none;
  margin: 0;
  padding: 10px 0;
}

.mega-left li {
  padding: 10px 16px;
  font-size: 14px;
  cursor: pointer;
  color: #333;
}

.mega-left li:hover {
  background: #fff;
  font-weight: 600;
}

/* Right */
.mega-right {
  flex: 1;
  padding: 20px;
}

.mega-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 20px;
}

.mega-item {
  text-align: center;
  font-size: 13px;
  color: #333;
  cursor: pointer;
}

.mega-item img {
  width: 180px;
  height: 150px;
  border-radius: 10%;
  object-fit: cover;
  margin-bottom: 8px;
  border: 1px solid #eee;
}

.mega-item:hover span {
  text-decoration: underline;
}

/**/

.mega-grid {
  display: none;
  grid-template-columns: repeat(3, 1fr); /* ya jo layout chahiye */
  gap: 15px;
}

.mega-grid.show {
  display: grid;
}

.mega-left li {
  cursor: pointer;
  padding: 10px 12px;
}

.mega-left li.active {
  background: #000;
  color: #fff;
}

</style>


<header class="w-full">
   <div class="lg:block hidden text-white text-xs">
    <div class="bg-black">
        <!-- <div class="max-w-7xl mx-auto flex items-center justify-between px-4 py-3">
            
        <!--    <div class="flex items-center">-->
        <!--        <div class="flex items-center gap-3 px-6 text-green-400 border-r border-gray-700 h-8">-->
        <!--            <i class="fa-solid fa-truck"></i>-->
        <!--            <div class="flex flex-col leading-none">-->
        <!--                <span class="font-semibold">Free shipping</span>-->
        <!--                <span class="text-white text-[10px]">On your first order</span>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->

        <!--    <div class="flex items-center h-8">-->
        <!--         <div onclick="window.dispatchEvent(new CustomEvent('open-shipping-modal'))" -->
        <!--             class="flex items-center gap-3 px-6 text-[#FFF7A7] cursor-pointer hover:opacity-80 transition-opacity border-r border-gray-700 h-full">-->
        <!--            <i class="fa-solid fa-ticket"></i>-->
        <!--            <div class="flex flex-col leading-none">-->
        <!--                <span class="font-semibold uppercase text-[11px]">CASH5 off</span>-->
        <!--                <span class="text-white text-[10px]">On orders over CA$100</span>-->
        <!--            </div>-->
        <!--        </div>-->

        <!--    </div>-->
        <!--       <div onclick="window.dispatchEvent(new CustomEvent('open-delivery-modal'))" -->
        <!--             class="flex items-center gap-3 px-6 text-[#FFF7A7] cursor-pointer hover:opacity-80 transition-opacity h-full">-->
        <!--            <i class="fa-solid fa-shield"></i>-->
        <!--            <div class="flex flex-col leading-none">-->
        <!--                <span class="font-semibold uppercase text-[11px]">Delivery guarantee</span>-->
        <!--                <span class="text-white text-[10px]">Refund for any issues</span>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--</div> -->
    </div>
</div>
    </div>

    <div class=" text-white hidden lg:flex" style="background: linear-gradient(135deg, #f5f7fa, #ffffff);
">
        <div class="max-w-7xl mx-auto flex items-center gap-2  py-1 w-full">
            <a href="{{ route('home') }}" class="w-40 h-50 rounded-lg p-2 flex items-center justify-center">
                <img src="{{ asset('/assets/frontend/images/logo1.png') }}" alt="Logo">
            </a>
            <nav class="flex items-center gap-4 font-semibold text-sm">
             <a href="{{ route('shop') }}" class="flex items-center gap-1 text-gray-600 hover:text-black font-semibold">
    Shop All
</a>

<!-- categories -->

            </nav>
<div class="max-w-7xl mx-auto px-1 py-3">
    <div class="flex items-center justify-between gap-5">
        <!-- RIGHT SEARCH FORM -->
        <form action="{{ route('product.search') }}" method="GET" class="relative w-[230px] flex-shrink-0">
            <input type="text" name="query" value="{{ request('query') }}"
                placeholder="Search for gifts."
                class="w-full rounded-full px-5 py-2.5 text-black text-sm outline-none shadow-inner border">

            <button type="submit"
                class="absolute right-1 top-1/2 -translate-y-1/2 bg-black text-white px-5 py-1.5 rounded-full hover:bg-gray-800 transition-colors">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>
<!-- LEFT PROMO BANNER (SMALL, TRANSPARENT, PREMIUM LOOK) -->
<div class="flex items-center gap-2 border border-gray-300 text-gray-800
            rounded-full px-3 py-1.5 bg-transparent shadow-sm">

    <span class="  text-gray-500 text-xs font-semibold whitespace-nowrap">
        Start Selling to Millions on  Gifts and Giggles
    </span>

    <a href="{{ route('admin.login') }}"
       class="bg-red-500 hover:bg-orange-600 transition
              text-white text-xs font-semibold
              px-3 py-1 rounded-full">
        Join Now →
    </a>
</div>
    </div>
</div>



       <div class="hidden lg:flex items-center gap-6 text-sm font-semibold text-gray-500">

    <!-- USER HOVER DROPDOWN (ONLY THIS PART CHANGED) -->
    <div class="relative group cursor-pointer">

        <div class="flex items-center gap-2">

   @auth
<div class="flex items-center gap-3">

    <!-- User + Orders -->
    <div class="flex items-center gap-2">
        <i class="fa-solid fa-user text-lg"></i>

        <div class="flex flex-col leading-none">
            
            <span class="text-sm font-semibold">
                 <a href="{{ route('user.dashboard') }}" class="hover:text-gray-900 transition">
                    {{ explode(' ', auth()->user()->name)[0] }}
                </a>
            </span>

           
            <span>
                <a href="{{ route('frontend.orders') }}" 
                   class="text-xs text-gray-500 hover:text-gray-900 transition">
                    Orders
                </a>
            </span>
        </div>
    </div>

    
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="text-gray-500 hover:text-red-500 transition text-lg"
            title="Logout"
            style="background: transparent; border: none; cursor: pointer;">
            <i class="fa-solid fa-power-off"></i>
        </button>
    </form>

</div>
@else
<a href="javascript:void(0)" id="openLoginPopup" class="flex items-center gap-2">
    <i class="fa-solid fa-user text-lg"></i>
    <div class="flex flex-col leading-none">
        <span class="text-sm font-semibold hover:text-gray-900 transition">
            Hello, Sign in
        </span>
    </div>
</a>
@endauth

</div>
       

<!-- SIGN IN POPUP -->
<!--SING IN POPUP CODE REMOVE -->
    
    <div id="loginPopup"
class="hidden absolute left-1/2 -translate-x-[calc(50%+200px)] top-full mt-2 w-[760px] bg-white rounded-xl shadow-2xl border
transition-all duration-200 z-50">
        

<div class="relative p-4 border-b text-center font-semibold text-lg">
<a href="{{route('login')}}" id="openLoginPopup" class="flex items-center gap-1 text-gray-500 hover:text-black font-semibold">
  <i class="fa-solid fa-user"></i>
  <span>Sign in / Register</span>
</a>

  <button id="openExitConfirm"
    class="absolute right-3 top-3 text-gray-500 hover:text-black text-xl leading-none">
    &times;
  </button>
</div>

<div id="exitOverlay"
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-[999] hidden">

  <div class="bg-white w-[420px] rounded-xl shadow-2xl p-6 relative text-center">

    
    <button id="closeExitConfirm"
      class="absolute right-3 top-3 text-gray-400 hover:text-black text-xl">
      &times;
    </button>

    <h3 class="text-lg font-semibold mb-4">
      Enjoy these special offers after signing in! Are you sure you want to leave now?
    </h3>

    <div class="flex justify-center gap-10 my-6 text-sm">
      <div class="flex flex-col items-center gap-1">
        🚚
        <span class="font-semibold">Free shipping</span>
        <span class="text-xs text-gray-500">Special for you</span>
      </div>
      <div class="flex flex-col items-center gap-1">
        ↩️
        <span class="font-semibold">Free returns</span>
        <span class="text-xs text-gray-500">Up to 90 days</span>
      </div>
    </div>

    <div class="flex gap-4 justify-center mt-6">
      <button id="leaveBtn"
        class="px-6 py-2 rounded-full border border-gray-300 hover:bg-gray-100">
        Leave
      </button>
      <button id="continueBtn"
        class="px-6 py-2 rounded-full bg-orange-500 text-white hover:bg-orange-600">
        Continue
      </button>
    </div>

  </div>
</div>


  
  <div class="text-center text-green-600 text-sm py-2">
    🔒 All data is safeguarded
  </div>

  <div class="grid grid-cols-4 gap-2 bg-green-50 text-green-700 text-xs p-3">
    <div class="flex items-center gap-2 justify-center">💲 Price adjustment<br><span class="text-[10px]">Within 30 days</span></div>
    <div class="flex items-center gap-2 justify-center">🚚 Free shipping<br><span class="text-[10px]">Special for you</span></div>
    <div class="flex items-center gap-2 justify-center">↩️ Free returns<br><span class="text-[10px]">Up to 90 days</span></div>
    <div class="flex items-center gap-2 justify-center">✅ Delivery guarantee<br><span class="text-[10px]">Refund for any issue</span></div>
  </div>

  <div class="grid grid-cols-2 gap-6 p-6">

    <form action="{{ route('user.login.submit') }}" method="POST" autocomplete="off">
    @csrf
    
    <label class="block text-sm mb-1">Email</label>
    
    <input type="email" name="email" autocomplete="off"
    value="{{ old('email') }}"
    class="w-full border rounded-md p-2 mb-1 focus:outline-none focus:ring-1 focus:ring-orange-500">
    
    
    <label class="block text-sm mb-1">Password</label>
    
    <input type="password" name="password" autocomplete="new-password"
    class="w-full border rounded-md p-2 mb-1 focus:outline-none focus:ring-1 focus:ring-orange-500">
    
    
    @if(session('login_error'))
    <p class="text-red-500 text-xs mb-2">{{ session('login_error') }}</p>
    @endif
    
    
    <button type="submit"
    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2 rounded-full font-semibold mt-2">
    Continue
    </button>

    <div class="text-left mt-2">
    <a href="{{ route('user.password.forgot') }}" 
       class="text-xs text-gray-500 hover:text-gray-600">
        Forgot Password
    </a>
</div>
    
    </form>

   

   
    <!-- <div class="space-y-3">
      <button class="w-full border rounded-full py-2 flex items-center justify-center gap-2">
        <a href="/auth/google"
class="w-full border rounded-full py-2 flex items-center justify-center gap-2">
<img src="https://www.svgrepo.com/show/475656/google-color.svg" class="w-5">
Continue with Google
</a>
      </button>

      
      <a href="{{ url('login/facebook') }}">
    <button class="w-full border rounded-full py-2 flex items-center justify-center gap-2">
        <i class="fa-brands fa-facebook text-blue-600 text-lg"></i> Continue with Facebook
    </button>
      </a>
      
    </div> -->

  </div>

 
  <div class="text-center text-xs text-gray-500 pb-4">
    By continuing, you agree to our
    <a href="#" class="text-blue-600">Terms of Use</a> and
    <a href="#" class="text-blue-600">Privacy Policy</a>.
  </div>

</div>



    </div>

    <!-- SUPPORT (UNCHANGED) -->
    <a href="{{ route('frontend.contact') }}" class="flex items-center gap-1 hover:opacity-80">
        <i class="fa-solid fa-headset text-lg"></i>
        <span>Support</span>
    </a>

    <!-- CART (UNCHANGED) -->
    <a href="{{ route('cart.index') }}" class="relative group flex items-center gap-1">
        <i class="fa-solid fa-cart-shopping text-xl"></i>
    
        @php
            $cartCount = count(session('cart', []));
        @endphp
    
        @if($cartCount > 0)
        <span
            class="absolute -top-2 -right-2 min-w-[18px] h-[18px]
                   bg-red-600 text-white text-[10px] font-extrabold
                   flex items-center justify-center
                   rounded-full border-2 border-white
                   shadow-md"
        >
            {{ $cartCount > 9 ? '9+' : $cartCount }}
        </span>
        @endif
    
        <span class="ml-1 text-sm font-semibold">
            Cart
        </span>
    </a>

    <!-- //////////////// NOTIFICATION ///////////////////////// -->

    <div class="relative">
      <button type="button" id="userNotificationBtn" class="relative">
        <i class="fa-solid fa-bell text-xl text-gray-600"></i>

        @if($unreadCount > 0)
        <span id="userNotifCount"
              class="absolute -top-2 -right-2 bg-red-500 text-white text-[10px] px-1.5 rounded-full">
            {{ $unreadCount }}
        </span>
        @endif
    </button>

    <!-- DROPDOWN -->
    <div id="userNotificationDropdown"
         class="hidden absolute right-0 mt-2 w-80 bg-white shadow-lg rounded-xl border z-50">

        <div class="p-3 border-b font-bold">Notifications</div>

        <div class="max-h-80 overflow-y-auto">

            @forelse($notifications as $notif)
                <div class="p-3 border-b flex gap-2 cursor-pointer
                    {{ $notif->is_read ? 'opacity-60' : 'bg-gray-100' }}"
                    onclick="markUserRead(event, {{ $notif->id }})">

                    {{-- GREEN DOT --}}
                    @if(!$notif->is_read)
                        <span class="notif-dot mt-1 w-2 h-2 bg-green-500 rounded-full"></span>
                    @endif

                    <div>
                        <p class="text-sm font-semibold">
                            {{ $notif->notification->title }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $notif->notification->message }}
                        </p>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-gray-400">No notifications</div>
            @endforelse

        </div>
    </div>
</div>

</div>


        </div>

    </div>


        </div>
    </div>

    <div class="lg:hidden w-full bg-white border-b sticky top-0 z-50">
        <div class="flex items-center justify-between px-4 py-3">
            <a href="{{ route('home') }}" class="w-24">
                <img src="{{ asset('/assets/frontend/images/logo1.png') }}" alt="Logo">
            </a>
            
            <div class="flex-1 mx-4 relative">
                <form action="{{ route('product.search') }}" method="GET">
                    <input type="text" name="query" placeholder="Search" class="w-full bg-gray-100 rounded-full pl-9 pr-3 py-1.5 text-xs outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-[10px]"></i>
                </form>
            </div>

            <div class="flex items-center gap-4 text-gray-700">
                <a href="{{ route('cart.index') }}" class="relative">
                    <i class="fa-solid fa-cart-shopping text-lg"></i>
                    <span class="absolute -top-2 -right-2 bg-orange-600 text-white text-[8px] px-1 rounded-full">{{ count(session('cart', [])) }}</span>
                </a>
                <button onclick="toggleMobileMenu()">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
            </div>
        </div>
        
       <div class="flex gap-6 px-4 py-2 text-[12px] font-bold overflow-x-auto whitespace-nowrap scrollbar-hide border-t border-gray-50 flex-nowrap items-center">
    <a href="{{ route('shop') }}" 
       class="{{ !request('category') ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-500' }}">
       All
    </a>
    @foreach($categories->take(10) as $cat)
        <a href="{{ route('shop', ['category' => $cat->id]) }}" 
           class="flex-shrink-0 {{ request('category') == $cat->id ? 'text-primary border-b-2 border-primary pb-1' : 'text-gray-500' }}">
           {{ $cat->name }}
        </a>
    @endforeach
</div>
    </div>

 <div id="mobile-sidebar" class="fixed inset-0 z-[100] invisible transition-all duration-300">
    <div id="sidebar-overlay" class="absolute inset-0 bg-black/50 backdrop-blur-sm opacity-0 transition-opacity duration-300" onclick="toggleMobileMenu()"></div>
    
    <div id="sidebar-content" class="absolute left-0 top-0 h-full w-[280px] bg-white shadow-2xl -translate-x-full transition-transform duration-300 flex flex-col">
        
        <div class="bg-purple-700 p-6 text-white">
            <div class="flex items-center justify-between mb-4">
                <i class="fa-solid fa-circle-user text-4xl"></i>
                <button onclick="toggleMobileMenu()" class="text-white/80 hover:text-white">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>
            <p class="font-bold text-lg leading-tight">
                Hello, {{ Auth::check() ? explode(' ', Auth::user()->name)[0] : 'Sign in' }}
            </p>
            @guest
                <a href="{{ route('login') }}" class="text-[11px] underline opacity-80 mt-1 block">Login to your account</a>
            @endguest
        </div>

        <div class="flex-1 overflow-y-auto py-4">
            <div class="px-6">
                <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest mb-3">Account Settings</h3>
                <ul class="space-y-4 text-sm font-bold text-gray-700">
                    <li><a href="{{ route('frontend.orders') }}" class="flex items-center gap-3"><i class="fa-solid fa-box w-5 text-gray-400"></i> My Orders</a></li>
                    <li><a href="{{ route('frontend.profile') }}" class="flex items-center gap-3"><i class="fa-solid fa-user-gear w-5 text-gray-400"></i> Profile</a></li>
                    <li><a href="{{ route('frontend.contact') }}" class="flex items-center gap-3"><i class="fa-solid fa-headset w-5 text-gray-400"></i> Support</a></li>
                </ul>
            </div>
        </div>

        <div class="p-4 border-t bg-gray-50">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-red-50 text-red-600 font-black py-3 rounded-xl flex items-center justify-center gap-2">
                        <i class="fa-solid fa-power-off"></i> Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="w-full bg-blue-400 hover:bg-purple-700 text-white font-black py-3 rounded-xl flex items-center justify-center">
                    Sign In
                </a>
            @endauth
        </div>
    </div>
</div>
</header>
<script>
  const leftItems = document.querySelectorAll('.mega-left li');
  const grids = document.querySelectorAll('.mega-grid');

  leftItems.forEach(item => {
    item.addEventListener('mouseenter', () => {
      const target = item.getAttribute('data-cat');

      // remove active from all
      leftItems.forEach(li => li.classList.remove('active'));
      grids.forEach(grid => grid.classList.remove('show'));

      // add active to hovered
      item.classList.add('active');

      // show matching grid
      const targetGrid = document.getElementById(target);
      if (targetGrid) {
        targetGrid.classList.add('show');
      }
    });
  });
</script>


<script>
  const openExitBtn = document.getElementById('openExitConfirm');
const exitOverlay = document.getElementById('exitOverlay');
const closeExitBtn = document.getElementById('closeExitConfirm');
const leaveBtn = document.getElementById('leaveBtn');
const continueBtn = document.getElementById('continueBtn');
const loginPopup = document.getElementById('loginPopup');

if (openExitBtn) {
    openExitBtn.addEventListener('click', () => {
        exitOverlay.classList.remove('hidden');
    });
}

if (closeExitBtn) {
    closeExitBtn.addEventListener('click', () => {
        exitOverlay.classList.add('hidden');
    });
}

if (continueBtn) {
    continueBtn.addEventListener('click', () => {
        exitOverlay.classList.add('hidden');
    });
}

if (leaveBtn) {
    leaveBtn.addEventListener('click', () => {
        exitOverlay.classList.add('hidden');

        if (loginPopup) {
            loginPopup.classList.add('hidden');
        }
    });
}

  ///////// Notification /////////////////

 document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('userNotificationBtn');
    const dropdown = document.getElementById('userNotificationDropdown');

    if (btn && dropdown) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('hidden');
        });
    }

    document.addEventListener('click', function (e) {
        if (btn && dropdown && !btn.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.classList.add('hidden');
        }
    });

});

function markUserRead(e, id) {

    e.preventDefault();
    e.stopPropagation();

    fetch(`notification/read/${id}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {

            let item = e.currentTarget;

            item.classList.remove('bg-gray-100');
            item.classList.add('opacity-60');

            let dot = item.querySelector('.notif-dot');
            if (dot) dot.remove();

            let countEl = document.getElementById('userNotifCount');
            if (countEl) {
                let count = parseInt(countEl.innerText);
                if (count > 0) countEl.innerText = count - 1;
            }
        }
    });
}

document.getElementById('openLoginPopup').addEventListener('click', function () {
    document.getElementById('loginPopup').classList.remove('hidden');
});

document.getElementById('openExitConfirm').addEventListener('click', function () {
    document.getElementById('exitOverlay').classList.remove('hidden');
});

document.getElementById('closeExitConfirm').addEventListener('click', function () {
    document.getElementById('exitOverlay').classList.add('hidden');
});

document.getElementById('leaveBtn').addEventListener('click', function () {
    document.getElementById('exitOverlay').classList.add('hidden');
});

document.getElementById('continueBtn').addEventListener('click', function () {
    document.getElementById('exitOverlay').classList.add('hidden');
});

</script>




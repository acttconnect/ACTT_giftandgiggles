@extends('layouts.frontend')
@section('title','Contact Us')

@section('content')
<section class="bg-[#f4f4f4] py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4">



        <div class="flex items-center gap-2 mb-8 px-2">
            <h1 class="text-2xl font-bold text-gray-900">Support Center</h1>
            <div class="flex items-center gap-1 text-green-600 text-xs font-bold ml-4">
                <i class="fa-solid fa-shield-halved"></i>
                <span>All data will be encrypted</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm p-8 border border-gray-200">
                <h2 class="text-lg font-bold text-gray-900 mb-6">Send us a message</h2>

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">
                                Full Name<span class="text-red-500">*</span>
                            </label>

                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                class="w-full bg-white border border-gray-300 rounded-md px-4 py-3 text-sm focus:border-black focus:ring-0 transition-all placeholder:text-gray-300">

                            
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-gray-700">
                                Email Address<span class="text-red-500">*</span>
                            </label>

                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="example@mail.com"
                                class="w-full bg-white border border-gray-300 rounded-md px-4 py-3 text-sm focus:border-black focus:ring-0 transition-all placeholder:text-gray-300">

                            
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Subject / Purpose<span class="text-red-500">*</span></label>
                        <div class="relative">
                            <select name="subject"
                                class="w-full bg-white border border-gray-300 rounded-md px-4 py-3 text-sm focus:border-black focus:ring-0 appearance-none cursor-pointer">

                                <option value="">Select a subject</option>
                                <option value="Order Support">Order Support & Tracking</option>
                                <option value="Vendor Application">Become a Vendor</option>
                                <option value="Product Inquiry">Product Inquiry</option>
                                <option value="General">General Feedback</option>

                            </select>

                          
                            <i class="fa-solid fa-chevron-down absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-bold text-gray-700">Message<span class="text-red-500">*</span></label>
                        <textarea name="message" rows="4"
                            placeholder="How can we help you today?"
                            class="w-full bg-white border border-gray-300 rounded-md px-4 py-3 text-sm focus:border-black focus:ring-0 transition-all placeholder:text-gray-300">{{ old('message') }}</textarea>

                       
                    </div>

                    <div class="pt-4">
                        <button type="submit" class="w-full md:w-64 bg-blue-400 hover:bg-purple-700 text-white py-3.5 rounded-full font-bold text-md shadow-md transition-all active:scale-95">
                            Submit message
                        </button>
                    </div>
                </form>
            </div>

            <div class="lg:col-span-4 space-y-6">

                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-200">
                    <h3 class="font-bold text-gray-900 mb-4">Official Contact</h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-envelope text-gray-400 mt-1"></i>
                            <div class="text-sm">
                                <p class="text-gray-500">Email Support</p>
                                <p class="font-bold">support@giftgiggles.com</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-phone text-gray-400 mt-1"></i>
                            <div class="text-sm">
                                <p class="text-gray-500">Call Us</p>
                                <p class="font-bold">+91 98765 43210</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="space-y-4 px-2">
                    <div class="flex items-center gap-2 text-green-600 font-bold text-sm">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Giggles protects your information</span>
                    </div>
                    <ul class="text-[12px] text-gray-600 space-y-2 pl-6 list-disc">
                        <li>We follow PCI DSS standards when handling data.</li>
                        <li>Your information is secure and uncompromised.</li>
                        <li>All data is safeguarded with 256-bit encryption.</li>
                        <li>We never sell your contact information.</li>
                    </ul>

                    <div class="flex flex-wrap gap-2 pt-2 grayscale opacity-70">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5e/Visa_Inc._logo.svg/2560px-Visa_Inc._logo.svg.png" class="h-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/2/2a/Mastercard-logo.svg/1280px-Mastercard-logo.svg.png" class="h-4">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b5/PayPal.svg/1200px-PayPal.svg.png" class="h-4">
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection
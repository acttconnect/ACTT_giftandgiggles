@extends('layouts.dashboard')

@section('title', 'Reports & Analytics')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Reports & Analytics</h1>
    <p class="text-gray-600">View detailed reports and analytics</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold mb-4">Sales Overview</h2>
        <div class="h-64 bg-gray-100 rounded flex items-center justify-center">
            <p class="text-gray-500">Sales Chart would appear here</p>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-bold mb-4">Top Selling Products</h2>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-200 rounded mr-3"></div>
                    <div>
                        <p class="font-medium">Smartphone X</p>
                        <p class="text-sm text-gray-500">Electronics</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold">₹12,45,000</p>
                    <p class="text-sm text-green-600">+15.2%</p>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-200 rounded mr-3"></div>
                    <div>
                        <p class="font-medium">Wireless Headphones</p>
                        <p class="text-sm text-gray-500">Electronics</p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="font-bold">₹8,76,500</p>
                    <p class="text-sm text-green-600">+8.7%</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow p-6 mt-6">
    <h2 class="text-xl font-bold mb-4">Export Reports</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="border rounded-lg p-4 text-center hover:bg-gray-50">
            <i class="fas fa-file-excel text-green-500 text-3xl mb-3"></i>
            <h3 class="font-bold mb-2">Sales Report</h3>
            <p class="text-gray-600 text-sm mb-3">Monthly sales data</p>
            <button class="bg-green-600 text-white px-4 py-2 rounded-lg w-full">Download Excel</button>
        </div>
        <div class="border rounded-lg p-4 text-center hover:bg-gray-50">
            <i class="fas fa-file-pdf text-red-500 text-3xl mb-3"></i>
            <h3 class="font-bold mb-2">Vendor Report</h3>
            <p class="text-gray-600 text-sm mb-3">Vendor performance</p>
            <button class="bg-red-600 text-white px-4 py-2 rounded-lg w-full">Download PDF</button>
        </div>
        <div class="border rounded-lg p-4 text-center hover:bg-gray-50">
            <i class="fas fa-chart-bar text-blue-500 text-3xl mb-3"></i>
            <h3 class="font-bold mb-2">User Analytics</h3>
            <p class="text-gray-600 text-sm mb-3">User engagement data</p>
            <button class="bg-blue-600 text-white px-4 py-2 rounded-lg w-full">Download CSV</button>
        </div>
    </div>
</div>
@endsection
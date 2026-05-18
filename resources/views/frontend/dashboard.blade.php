<!-- resources/views/frontend/dashboard.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, Helvetica, sans-serif;
    background:#f1f5f9;
    color:#1e293b;
}

.wrapper{
    display:flex;
    min-height:100vh;
}

/* Sidebar */
.sidebar{
    width:280px;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    color:#fff;
    padding:25px;
}

.logo{
    font-size:28px;
    font-weight:700;
    margin-bottom:25px;
    text-align:center;
}

.user-card{
    background:rgba(255,255,255,0.08);
    padding:18px;
    border-radius:18px;
    text-align:center;
    margin-bottom:25px;
}

.user-img{
    width:70px;
    height:70px;
    border-radius:50%;
    background:#2563eb;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    margin:auto;
    margin-bottom:12px;
}

.menu a{
    display:flex;
    align-items:center;
    gap:12px;
    text-decoration:none;
    color:#fff;
    padding:14px 16px;
    border-radius:14px;
    margin-bottom:10px;
    transition:0.3s;
    background:rgba(255,255,255,0.05);
}

.menu a:hover,
.menu a.active{
    background:#2563eb;
}

/* Main */
.main{
    flex:1;
    padding:30px;
}

.topbar{
    background:#fff;
    border-radius:18px;
    padding:20px 25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.06);
    margin-bottom:25px;
}

.topbar h2{
    font-size:26px;
    margin-bottom:6px;
}

.topbar p{
    color:#64748b;
}



/* Cards */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:18px;
    margin-bottom:25px;
}

.stat{
    background:#fff;
    padding:22px;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.card{
    background:#fff;
    border-radius:18px;
    padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,0.05);
}

.card h2{
    margin-bottom:18px;
}

.table-wrap{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#f8fafc;
    padding:14px;
    text-align:left;
}

table td{
    padding:14px;
    border-bottom:1px solid #e2e8f0;
}

.badge{
    padding:7px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.pending{background:#fef3c7;color:#92400e;}
.processing{background:#dbeafe;color:#1d4ed8;}
.delivered{background:#dcfce7;color:#166534;}

.row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
    margin-bottom:16px;
}

.input{
    width:100%;
    padding:13px 14px;
    border:1px solid #cbd5e1;
    border-radius:12px;
    outline:none;
}

.input:focus{
    border-color:#2563eb;
}

.btn{
    border:none;
    background:#2563eb;
    color:#fff;
    padding:13px 20px;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
}

.btn:hover{
    background:#1d4ed8;
}

.logout-btn{
    width:100%;
    margin-top:8px;
    background:#ef4444;
}

.logout-btn:hover{
    background:#dc2626;
}

.tab{
    display:none;
}

.tab.active{
    display:block;
}

@media(max-width:992px){

.wrapper{
    flex-direction:column;
}

.sidebar{
    width:100%;
}

.row{
    grid-template-columns:1fr;
}

.main{
    padding:18px;
}

}

/* Profile Design */
.profile-header{
display:flex;
align-items:center;
gap:18px;
margin-bottom:25px;
padding-bottom:20px;
border-bottom:1px solid #e2e8f0;
}

.profile-avatar{
width:75px;
height:75px;
border-radius:50%;
background:linear-gradient(135deg,#2563eb,#1d4ed8);
color:#fff;
font-size:30px;
font-weight:700;
display:flex;
align-items:center;
justify-content:center;
}

.profile-info h3{
margin:0;
font-size:24px;
color:#0f172a;
}

.profile-info p{
margin:6px 0;
color:#64748b;
}

.status-badge{
display:inline-block;
padding:6px 14px;
border-radius:30px;
font-size:12px;
font-weight:600;
background:#dcfce7;
color:#166534;
}

.profile-grid{
display:grid;
grid-template-columns:repeat(2,1fr);
gap:16px;
}

.info-box{
background:#f8fafc;
padding:18px;
border-radius:14px;
border:1px solid #e2e8f0;
}

.info-box label{
display:block;
font-size:13px;
font-weight:600;
color:#64748b;
margin-bottom:8px;
text-transform:uppercase;
letter-spacing:.5px;
}

.info-box p{
font-size:16px;
font-weight:600;
color:#0f172a;
margin:0;
word-break:break-word;
}

.full-width{
grid-column:1 / -1;
}

@media(max-width:768px){

.profile-grid{
grid-template-columns:1fr;
}

.profile-header{
flex-direction:column;
text-align:center;
}

}

/* Dashboard Design */
.dashboard-head{
margin-bottom:22px;
}

.dashboard-head h2{
font-size:28px;
margin-bottom:6px;
color:#0f172a;
}

.dashboard-head p{
color:#64748b;
font-size:15px;
}

.stats-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
gap:18px;
margin-bottom:25px;
}

.stat-card{
background:#fff;
padding:22px;
border-radius:18px;
display:flex;
align-items:center;
gap:16px;
box-shadow:0 10px 25px rgba(0,0,0,.05);
transition:.3s;
}

.stat-card:hover{
transform:translateY(-4px);
}

.icon-box{
width:58px;
height:58px;
border-radius:16px;
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
color:#fff;
}

.total .icon-box{
background:linear-gradient(135deg,#2563eb,#1d4ed8);
}

.delivered .icon-box{
background:linear-gradient(135deg,#16a34a,#15803d);
}

.pending .icon-box{
background:linear-gradient(135deg,#f59e0b,#d97706);
}

.spend .icon-box{
background:linear-gradient(135deg,#9333ea,#7e22ce);
}

.stat-card h3{
font-size:28px;
margin:0 0 5px;
color:#0f172a;
}

.stat-card p{
margin:0;
color:#64748b;
font-size:14px;
}

.recent-order-card{
padding:0;
overflow:hidden;
}

.card-top{
display:flex;
justify-content:space-between;
align-items:center;
padding:22px 24px;
border-bottom:1px solid #e2e8f0;
}

.card-top h2{
margin:0;
font-size:22px;
}

.view-btn{
text-decoration:none;
background:#2563eb;
color:#fff;
padding:10px 16px;
border-radius:10px;
font-size:14px;
font-weight:600;
}

.view-btn:hover{
background:#1d4ed8;
}

.modern-table{
width:100%;
border-collapse:collapse;
}

.modern-table th{
background:#f8fafc;
padding:14px;
font-size:13px;
text-transform:uppercase;
letter-spacing:.4px;
color:#64748b;
}

.modern-table td{
padding:16px 14px;
border-bottom:1px solid #f1f5f9;
font-size:14px;
font-weight:500;
}

.modern-table tr:hover{
background:#f8fafc;
}

@media(max-width:768px){

.card-top{
flex-direction:column;
gap:12px;
align-items:flex-start;
}

.dashboard-head h2{
font-size:24px;
}

}

.address-card{
    padding:28px;
}

.saved-box{
    border:1px solid #e5e7eb;
    padding:18px;
    border-radius:16px;
    margin-bottom:14px;
    background:#f8fafc;
    transition:0.3s;
}

.saved-box:hover{
    border-color:#2563eb;
    transform:translateY(-2px);
}

.saved-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:10px;
}

.saved-top h4{
    margin:0;
    font-size:18px;
    color:#111827;
}

.saved-top span{
    font-size:13px;
    color:#6b7280;
}

.saved-box p{
    margin:7px 0;
    color:#374151;
    font-size:14px;
}

.saved-box i{
    width:18px;
    color:#2563eb;
}

.empty-box{
    padding:20px;
    text-align:center;
    border:1px dashed #cbd5e1;
    border-radius:14px;
    color:#64748b;
    background:#f8fafc;
}
</style>
</head>
<body>

<div class="wrapper">

<!-- Sidebar -->
<aside class="sidebar">

<div class="logo">My Account</div>

<div class="user-card">
<div class="user-img">
<i class="fa fa-user"></i>
</div>

<h3>{{ $user->name }}</h3>
<p>{{ $user->email }}</p>
</div>

<div class="menu">

<a href="javascript:void(0)" data-tab="dashboard"
onclick="showTab('dashboard',this)" class="active">
<i class="fa fa-chart-line"></i> Dashboard
</a>

<a href="javascript:void(0)" data-tab="profile"
onclick="showTab('profile',this)">
<i class="fa fa-user"></i> My Profile
</a>

<a href="{{ route('frontend.orders') }}">
<i class="fa fa-box"></i> My Orders
</a>

<a href="javascript:void(0)" data-tab="address"
onclick="showTab('address',this)">
<i class="fa fa-location-dot"></i> Address
</a>

<a href="javascript:void(0)" data-tab="password"
onclick="showTab('password',this)">
<i class="fa fa-lock"></i> Password
</a>

<form method="POST" action="{{ route('logout') }}">
@csrf
<button class="btn logout-btn">
<i class="fa fa-sign-out-alt"></i> Logout
</button>
</form>

</div>

</aside>

<!-- Main -->
<main class="main">

<div class="topbar">
<h4>Welcome Back, {{ $user->name }}</h4>
<p>Manage your profile, orders and settings.</p>
</div>

<!-- Dashboard -->
<section id="dashboard" class="tab active">

<div class="dashboard-head">
<h2>Dashboard Overview</h2>
<p>Track your recent activity and order summary</p>
</div>

<div class="grid stats-grid">

<div class="stat-card total">
<div class="icon-box">
<i class="fa fa-shopping-bag"></i>
</div>
<div>
<h3>{{ $orders->count() }}</h3>
<p>Total Orders</p>
</div>
</div>

<div class="stat-card delivered">
<div class="icon-box">
<i class="fa fa-check-circle"></i>
</div>
<div>
<h3>{{ $orders->where('status','delivered')->count() }}</h3>
<p>Delivered Orders</p>
</div>
</div>

<div class="stat-card pending">
<div class="icon-box">
<i class="fa fa-clock"></i>
</div>
<div>
<h3>{{ $orders->where('status','pending')->count() }}</h3>
<p>Pending Orders</p>
</div>
</div>


</div>

<div class="card recent-order-card">

<div class="card-top">
<h2>Recent Orders</h2>
<a href="{{ route('frontend.orders') }}" class="view-btn">View All</a>
</div>

<div class="table-wrap">
<table class="modern-table">

<tr>
<th>Order ID</th>
<th>Status</th>
<th>Total</th>
<th>Date</th>
</tr>

@forelse($orders->take(5) as $o)
<tr>
<td>#{{ $o->id }}</td>

<td>
<span class="badge {{ strtolower($o->status) }}">
{{ ucfirst($o->status) }}
</span>
</td>

<td>₹{{ number_format($o->total,2) }}</td>

<td>{{ $o->created_at->format('d M Y') }}</td>
</tr>
@empty
<tr>
<td colspan="4" style="text-align:center;">No Orders Found</td>
</tr>
@endforelse

</table>
</div>

</div>

</section>

<!-- Profile -->
<!-- Profile -->
<section id="profile" class="tab">

<div class="card">
<h2>My Profile</h2>

<div class="profile-header">

<div class="profile-avatar">
{{ strtoupper(substr($user->name,0,1)) }}
</div>

<div class="profile-info">
<h3>{{ $user->name }}</h3>
<p>{{ $user->email }}</p>
<span class="status-badge">{{ ucfirst($user->status) }}</span>
</div>

</div>

<div class="profile-grid">

<div class="info-box">
<label>ID</label>
<p>#{{ $user->id }}</p>
</div>

<div class="info-box">
<label>Full Name</label>
<p>{{ $user->name ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>Email Address</label>
<p>{{ $user->email ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>Phone Number</label>
<p>{{ $user->phone ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>Country</label>
<p>{{ $user->country ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>State</label>
<p>{{ $user->state ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>District</label>
<p>{{ $user->district ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>City</label>
<p>{{ $user->city ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>Pincode</label>
<p>{{ $user->pincode ?? 'N/A' }}</p>
</div>

<div class="info-box">
<label>Role</label>
<p>{{ ucfirst($user->role) }}</p>
</div>

<div class="info-box">
<label>Member Since</label>
<p>{{ $user->created_at->format('d M Y') }}</p>
</div>

<div class="info-box">
<label>Last Updated</label>
<p>{{ $user->updated_at->format('d M Y h:i A') }}</p>
</div>

<div class="info-box full-width">
<label>Complete Address</label>
<p>{{ $user->address ?? 'N/A' }}</p>
</div>

</div>

</div>

</section>

<!-- Address Form -->
<!-- Address -->
<section id="address" class="tab">

<div class="card address-card">

<style>
/* Address Section Modern Design */
.address-card{
    padding:30px;
    border-radius:22px;
    background:#ffffff;
    box-shadow:0 12px 30px rgba(0,0,0,0.06);
}

.section-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
    padding-bottom:18px;
    border-bottom:1px solid #eef2f7;
}

.section-head h2{
    margin:0;
    font-size:28px;
    color:#111827;
    font-weight:700;
}

.section-head p{
    margin:6px 0 0;
    color:#6b7280;
    font-size:14px;
}

.address-icon{
    width:58px;
    height:58px;
    border-radius:16px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:24px;
}

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
    margin-bottom:18px;
}

.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    font-size:14px;
    font-weight:700;
    margin-bottom:10px;
    color:#111827;
}

.input-wrap{
    position:relative;
}

.input-wrap i{
    position:absolute;
    top:50%;
    left:16px;
    transform:translateY(-50%);
    color:#6b7280;
    font-size:15px;
}

.input-wrap textarea + i{
    top:22px;
    transform:none;
}

.modern-input{
    width:100%;
    border:1px solid #d1d5db;
    border-radius:14px;
    padding:14px 16px 14px 45px;
    font-size:15px;
    outline:none;
    transition:0.3s;
    background:#fff;
}

.modern-input:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,.10);
}

.modern-textarea{
    min-height:120px;
    resize:none;
    padding-top:16px;
}

.text-danger{
    display:block;
    margin-top:7px;
    color:#dc2626;
    font-size:13px;
    font-weight:600;
}

.save-btn{
    border:none;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;
    padding:14px 24px;
    border-radius:14px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:0.3s;
    margin-top:8px;
}

.save-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 18px rgba(37,99,235,.18);
}

.saved-box{
    border:1px solid #e5e7eb;
    background:#f8fafc;
    padding:18px;
    border-radius:16px;
    margin-bottom:14px;
}

.saved-top{
    display:flex;
    justify-content:space-between;
    margin-bottom:10px;
    gap:10px;
}

.saved-top h4{
    margin:0;
    font-size:18px;
    color:#111827;
}

.saved-top span{
    font-size:13px;
    color:#6b7280;
}

.saved-box p{
    margin:8px 0;
    font-size:14px;
    color:#374151;
}

.saved-box i{
    color:#2563eb;
    width:18px;
}

.empty-box{
    padding:18px;
    border:1px dashed #cbd5e1;
    border-radius:14px;
    text-align:center;
    color:#6b7280;
}

@media(max-width:768px){
    .form-grid{
        grid-template-columns:1fr;
    }

    .section-head{
        flex-direction:column;
        align-items:flex-start;
        gap:15px;
    }
}
</style>

<!-- Heading -->
<div class="section-head">
    <div>
        <h2>My Address</h2>
        <p>Add multiple shipping addresses</p>
    </div>

    <div class="address-icon">
        <i class="fa fa-location-dot"></i>
    </div>
</div>

<!-- Form -->
<form method="POST" action="{{ route('user.address.store') }}">
@csrf

<div class="form-grid">

    <div class="form-group">
        <label>Full Name *</label>
        <div class="input-wrap">
            <i class="fa fa-user"></i>
            <input type="text" name="full_name"
                   value="{{ old('full_name') }}"
                   class="modern-input"
                   placeholder="Enter full name">
        </div>
        @error('full_name')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="form-group">
        <label>Phone Number *</label>
        <div class="input-wrap">
            <i class="fa fa-phone"></i>
            <input type="text" name="phone"
                   value="{{ old('phone') }}"
                   class="modern-input"
                   placeholder="Enter phone number">
        </div>
        @error('phone')
        <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div class="form-group">
    <label>Complete Address *</label>
    <div class="input-wrap">
        <i class="fa fa-home address-icon"></i>
        <textarea name="address"
                  class="modern-input modern-textarea"
                  placeholder="House no, area, city, state">{{ old('address') }}</textarea>
    </div>
    @error('address')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="save-btn">
    <i class="fa fa-plus"></i> Save Address
</button>

</form>

</div>

<!-- Saved Address List -->
<!-- Saved Address List -->
<div class="card mt-4 saved-address-card">

<style>
  .address-icon {
   position: absolute !important;
    top: 21% !important;
    left: 0px !important;
    transform: translateY(-50%) !important;
    color: #6b7280 !important;
    font-size: 15px !important;
    background: none !important;
}
.saved-address-card{
    margin-top:25px;
    padding:28px;
    border-radius:22px;
    background:#ffffff;
    box-shadow:0 12px 30px rgba(0,0,0,0.06);
}

.saved-list{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:18px;
}

.saved-box{
    position:relative;
    border:1px solid #e5e7eb;
    background:linear-gradient(135deg,#ffffff,#f8fafc);
    padding:22px;
    border-radius:18px;
    transition:0.3s ease;
    overflow:hidden;
}

.saved-box::before{
    content:'';
    position:absolute;
    top:0;
    left:0;
    width:5px;
    height:100%;
    background:linear-gradient(180deg,#2563eb,#1d4ed8);
}

.saved-box:hover{
    transform:translateY(-4px);
    box-shadow:0 14px 28px rgba(0,0,0,0.08);
    border-color:#bfdbfe;
}

.saved-top{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:12px;
    margin-bottom:18px;
}

.user-name{
    display:flex;
    align-items:center;
    gap:12px;
}

.avatar-sm{
    width:44px;
    height:44px;
    border-radius:50%;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;
    font-weight:700;
    font-size:16px;
    display:flex;
    align-items:center;
    justify-content:center;
}

.saved-top h4{
    margin:0;
    font-size:18px;
    color:#111827;
}

.saved-date{
    font-size:12px;
    color:#6b7280;
    background:#eef2ff;
    padding:7px 10px;
    border-radius:30px;
    white-space:nowrap;
}

.info-line{
    display:flex;
    align-items:flex-start;
    gap:10px;
    margin-bottom:12px;
    color:#374151;
    font-size:14px;
    line-height:1.6;
}

.info-line i{
    width:18px;
    margin-top:3px;
    color:#2563eb;
}

.empty-box{
    text-align:center;
    padding:28px;
    border:2px dashed #d1d5db;
    border-radius:18px;
    color:#6b7280;
    background:#f8fafc;
}

.empty-box i{
    font-size:28px;
    margin-bottom:12px;
    color:#94a3b8;
}

@media(max-width:768px){
    .saved-list{
        grid-template-columns:1fr;
    }

    .saved-top{
        flex-direction:column;
        align-items:flex-start;
    }
}
</style>

<div class="section-head">
    <div>
        <h2>Saved Addresses</h2>
        <p>Your submitted addresses list</p>
    </div>
</div>

@forelse($addresses as $item)

<div class="saved-list">

<div class="saved-box">

    <div class="saved-top">

        <div class="user-name">
            <div class="avatar-sm">
                {{ strtoupper(substr($item->full_name,0,1)) }}
            </div>

            <div>
                <h4>{{ $item->full_name }}</h4>
            </div>
        </div>

        <span class="saved-date">
            {{ $item->created_at->format('d M Y') }}
        </span>

    </div>

    <div class="info-line">
        <i class="fa fa-phone"></i>
        <span>{{ $item->phone }}</span>
    </div>

    <div class="info-line">
        <i class="fa fa-location-dot"></i>
        <span>{{ $item->address }}</span>
    </div>

</div>

</div>

@empty

<div class="empty-box">
    <i class="fa fa-location-dot"></i>
    <p>No address found.</p>
</div>

@endforelse

</div>

</section>

<!-- Password -->
<!-- Password -->
<section id="password" class="tab">

<style>
/* Password Section */
.password-card{
    padding:30px;
    border-radius:22px;
    background:#fff;
    box-shadow:0 12px 30px rgba(0,0,0,0.06);
}

.password-head{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:28px;
    padding-bottom:18px;
    border-bottom:1px solid #eef2f7;
}

.password-head h2{
    margin:0;
    font-size:28px;
    color:#111827;
    font-weight:700;
}

.password-head p{
    margin:6px 0 0;
    color:#6b7280;
    font-size:14px;
}

.password-icon{
    width:58px;
    height:58px;
    border-radius:16px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    display:flex;
    align-items:center;
    justify-content:center;
    color:#fff;
    font-size:22px;
}

.pass-group{
    margin-bottom:18px;
}

.pass-group label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
    font-weight:700;
    color:#111827;
}

.pass-wrap{
    position:relative;
}

.pass-wrap i{
    position:absolute;
    top:50%;
    left:16px;
    transform:translateY(-50%);
    color:#6b7280;
    font-size:15px;
}

.pass-input{
    width:100%;
    border:1px solid #d1d5db;
    border-radius:14px;
    padding:14px 16px 14px 45px;
    font-size:15px;
    outline:none;
    transition:.3s;
}

.pass-input:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 4px rgba(37,99,235,.10);
}

.text-danger{
    display:block;
    margin-top:7px;
    color:#dc2626;
    font-size:13px;
    font-weight:600;
}

.update-btn{
    border:none;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:#fff;
    padding:14px 24px;
    border-radius:14px;
    font-size:15px;
    font-weight:700;
    cursor:pointer;
    transition:.3s;
    margin-top:8px;
}

.update-btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 18px rgba(37,99,235,.18);
}

.security-note{
    margin-top:18px;
    background:#f8fafc;
    border:1px solid #e5e7eb;
    padding:14px;
    border-radius:14px;
    font-size:13px;
    color:#6b7280;
}

@media(max-width:768px){
.password-head{
    flex-direction:column;
    align-items:flex-start;
    gap:15px;
}
}
</style>

<div class="card password-card">

<div class="password-head">
    <div>
        <h2>Change Password</h2>
        <p>Keep your account secure with a strong password</p>
    </div>

    <div class="password-icon">
        <i class="fa fa-lock"></i>
    </div>
</div>

<form method="POST" action="{{ route('user.password.update') }}">
@csrf

<input type="hidden" name="tab" value="password">

<div class="pass-group">
    <label>Current Password *</label>
    <div class="pass-wrap">
        <i class="fa fa-key"></i>
        <input type="password"
               name="current_password"
               class="pass-input"
               placeholder="Enter current password">
    </div>

    @error('current_password')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="pass-group">
    <label>New Password *</label>
    <div class="pass-wrap">
        <i class="fa fa-lock"></i>
        <input type="password"
               name="new_password"
               class="pass-input"
               placeholder="Enter new password">
    </div>

    @error('new_password')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="pass-group">
    <label>Confirm Password *</label>
    <div class="pass-wrap">
        <i class="fa fa-shield"></i>
        <input type="password"
               name="confirm_password"
               class="pass-input"
               placeholder="Confirm new password">
    </div>

    @error('confirm_password')
    <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<button type="submit" class="update-btn">
    <i class="fa fa-save"></i> Update Password
</button>

<div class="security-note">
    Use at least 6 characters with letters and numbers for better security.
</div>

</form>
</div>

</section>

</main>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
function showTab(id, el = null)
{
    localStorage.setItem('activeDashboardTab', id);

    document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
    });

    let currentTab = document.getElementById(id);
    if(currentTab){
        currentTab.classList.add('active');
    }

    document.querySelectorAll('.menu a').forEach(link => {
        link.classList.remove('active');
    });

    if(el){
        el.classList.add('active');
    }else{
        let autoLink = document.querySelector('.menu a[data-tab="'+id+'"]');
        if(autoLink){
            autoLink.classList.add('active');
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {

    let savedTab = 'dashboard';

    @if($errors->has('full_name') || $errors->has('phone') || $errors->has('address'))
        savedTab = 'address';
    @endif

    @if(
        $errors->has('current_password') ||
        $errors->has('new_password') ||
        $errors->has('confirm_password') ||
        session('password_error') ||
        session('password_success')
    )
        savedTab = 'password';
    @endif

    let localTab = localStorage.getItem('activeDashboardTab');

    if(localTab && savedTab === 'dashboard'){
        savedTab = localTab;
    }

    showTab(savedTab);
});
</script>

@if(session('success'))
<script>
toastr.success("{{ session('success') }}");
</script>
@endif

@if(session('error'))
<script>
toastr.error("{{ session('error') }}");
</script>
@endif

</body>
</html>
@extends('layouts.frontend')

@section('title', 'Shop Details')

@section('content')


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Poppins;}
body{background:#f7f7f7;}

.wrapper{display:flex;padding:20px 40px;}

.filters{width:250px;}

.filter-title{font-weight:600;margin-bottom:10px;font-size:14px;}
.filter-box label{display:block;font-size:13px;margin-bottom:8px;cursor:pointer;}
.filter-box input{margin-right:8px;}

.content{flex:1;margin-left:20px;}

.top{display:flex;justify-content:space-between;margin-bottom:15px;}
.sort{padding:8px;border:1px solid #ddd;border-radius:6px;}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:18px;
}

.card{
    background:#fff;
    border:1px solid #eee;
    border-radius:8px;
    padding:10px;
}
.card img{
    width:100%;
    height:160px;
    object-fit:contain;
}
.title{font-size:13px;margin:6px 0;}
.price{font-weight:600;}
.old{text-decoration:line-through;color:#888;font-size:12px;}
.off{color:green;font-size:12px;}
.rating{
    background:#038d3c;
    color:#fff;
    font-size:12px;
    padding:2px 6px;
    border-radius:4px;
    display:inline-block;
    margin-top:5px;
}

@media(max-width:1000px){
    .grid{grid-template-columns:repeat(2,1fr);}
}



.filters{
    width:260px;
    font-family:Poppins;
}

/* SORT BOX */
.sort-box{
    border:1px solid #e5e5e5;
    border-radius:6px;
    padding:14px;
    margin-bottom:15px;
    display:flex;
    justify-content:space-between;
    font-size:14px;
    background:#fff;
    cursor:pointer;
}

/* FILTER CONTAINER */
.filter-wrapper{
    border:1px solid #e5e5e5;
    border-radius:6px;
    background:#fff;
    padding:15px;
}

/* HEADER */
.filter-header{
    font-weight:600;
    font-size:14px;
    letter-spacing:.5px;
}
.product-count{
    font-size:12px;
    color:#777;
    margin-top:4px;
}

.divider{
    height:1px;
    background:#e5e5e5;
    margin:12px 0;
}

/* SECTION */
.filter-box{
    margin-bottom:15px;
}

.filter-title{
    font-weight:500;
    font-size:14px;
    margin-bottom:10px;
}

/* CHECKBOX */
.filter-box label{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:13px;
    color:#333;
    margin-bottom:10px;
    cursor:pointer;
}

.filter-box input{
    width:16px;
    height:16px;
    accent-color:#ff3f6c; /* Myntra pink */
}

/* WRAPPER */
.filter-wrapper{
    width:260px;
    border:1px solid #eee;
    padding:15px;
    background:#fff;
}

/* HEADER */
.filter-header{
    font-weight:600;
    font-size:18px;
}

.product-count{
    font-size:13px;
    color:#888;
    margin-bottom:10px;
}

/* DIVIDER */
.divider{
    height:1px;
    background:#eee;
    margin:10px 0;
}

/* BOX */
.filter-box{
    margin-bottom:10px;
}

/* TITLE */
.filter-title{
    display:flex;
    justify-content:space-between;
    cursor:pointer;
    font-weight:500;
    padding:8px 0;
}

.filter-title span{
    font-weight:600;
}

/* CONTENT (HIDDEN DEFAULT) */
.filter-content{
    max-height:0;
    overflow:hidden;
    transition:0.3s ease;
}

/* ACTIVE */
.filter-box.active .filter-content{
    max-height:200px;
}

.filter-box.active .filter-title span{
    content:"-";
}

/* LABEL */
.filter-content label{
    display:block;
    font-size:14px;
    padding:5px 0;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="wrapper">


<div class="filters">

    <!-- SORT -->


<div class="filter-wrapper">

    <div class="filter-header">FILTERS</div>
    <div class="product-count">927 Products</div>

    <div class="divider"></div>

    <!-- CATEGORY -->
    <div class="filter-box">
        <div class="filter-title">
            Category <span>+</span>
        </div>
        <div class="filter-content">
            <label><input type="checkbox" class="cat" value="blush"> Blush</label>
            <label><input type="checkbox" class="cat" value="compact"> Compact</label>
            <label><input type="checkbox" class="cat" value="concealer"> Concealer</label>
            <label><input type="checkbox"> Eye Makeup Combo</label>
            <label><input type="checkbox"> Eye Shadow</label>
            <label><input type="checkbox"> Eyebrow Colors</label>
        </div>
    </div>

    <div class="divider"></div>

    <!-- COLOR -->
    <div class="filter-box">
        <div class="filter-title">
            Color <span>+</span>
        </div>
        <div class="filter-content">
            <label><input type="checkbox" class="color" value="black"> Black</label>
            <label><input type="checkbox" class="color" value="pink"> Pink</label>
            <label><input type="checkbox" class="color" value="brown"> Brown</label>
        </div>
    </div>

    <div class="divider"></div>

    <!-- PRICE -->
    <div class="filter-box">
        <div class="filter-title">
            Price <span>+</span>
        </div>
        <div class="filter-content">
            <label><input type="checkbox" class="price" value="0-200"> ₹0 - ₹200</label>
            <label><input type="checkbox" class="price" value="200-400"> ₹200 - ₹400</label>
            <label><input type="checkbox" class="price" value="400-1000"> ₹400+</label>
        </div>
    </div>

</div>

</div>

    <!-- CONTENT -->
    <div class="content">

        <div class="top">
            <h3>All Products</h3>
            <select id="sort" class="sort">
                <option value="">Sort</option>
                <option value="low">Price Low to High</option>
                <option value="high">Price High to Low</option>
            </select>
        </div>

        <div class="grid" id="grid"></div>

    </div>

</div>
<script>
const productImage = "{{ asset('assets/frontend/images/01/1.jpg') }}";

const products = [
{title:"Blush Pink Kit",price:199,old:299,category:"blush",color:"pink",rating:4.2},
{title:"Compact Powder",price:299,old:399,category:"compact",color:"brown",rating:4.4},
{title:"Concealer Cream",price:150,old:200,category:"concealer",color:"black",rating:4.1},
{title:"Blush Nude",price:350,old:450,category:"blush",color:"brown",rating:4.5},
{title:"Compact White",price:220,old:300,category:"compact",color:"black",rating:4.3},
{title:"Concealer Pro",price:420,old:520,category:"concealer",color:"pink",rating:4.6}
];

const grid = document.getElementById("grid");

function render(data){
    grid.innerHTML="";
    data.forEach(p=>{
        grid.innerHTML+=`
        <div class="card">
            <img src="${productImage}">
            <div class="title">${p.title}</div>
            <div class="price">₹${p.price}
                <span class="old">₹${p.old}</span>
                <span class="off">${Math.round((1-p.price/p.old)*100)}% off</span>
            </div>
            <div class="rating">${p.rating} ★</div>
        </div>
        `;
    });
}

render(products);

// FILTER FUNCTION
function filterProducts(){

    let cat = [...document.querySelectorAll(".cat:checked")].map(e=>e.value);
    let color = [...document.querySelectorAll(".color:checked")].map(e=>e.value);
    let price = [...document.querySelectorAll(".price:checked")].map(e=>e.value);

    let filtered = products.filter(p=>{

        let catMatch = cat.length ? cat.includes(p.category) : true;
        let colorMatch = color.length ? color.includes(p.color) : true;

        let priceMatch = true;
        if(price.length){
            priceMatch = price.some(r=>{
                let [min,max] = r.split("-");
                return p.price >= min && (max ? p.price <= max : true);
            });
        }

        return catMatch && colorMatch && priceMatch;
    });

    // SORT
    let sort = document.getElementById("sort").value;
    if(sort==="low") filtered.sort((a,b)=>a.price-b.price);
    if(sort==="high") filtered.sort((a,b)=>b.price-a.price);

    render(filtered);
}

// EVENTS
document.querySelectorAll("input").forEach(el=>{
    el.addEventListener("change",filterProducts);
});

document.getElementById("sort").addEventListener("change",filterProducts);



</script>
<script>
document.querySelectorAll(".filter-title").forEach(title => {
    title.addEventListener("click", () => {
        const box = title.parentElement;

        // Close others (optional)
        document.querySelectorAll(".filter-box").forEach(item => {
            if(item !== box){
                item.classList.remove("active");
            }
        });

        // Toggle current
        box.classList.toggle("active");

        // Change + to -
        let icon = title.querySelector("span");
        if(box.classList.contains("active")){
            icon.innerText = "-";
        } else {
            icon.innerText = "+";
        }
    });
});
</script>



@endsection
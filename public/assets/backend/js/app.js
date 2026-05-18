document.addEventListener('DOMContentLoaded', () => {
    // --- 1. CORE UI (SIDEBAR & TABS) ---
    const sidebar = document.getElementById('sidebar');
    const sidebarInner = document.getElementById('sidebarInner');
    const menuBtn = document.getElementById('mobile-menu-button');
    const closeBtn = document.getElementById('closeSidebarBtn');
    const overlay = document.getElementById('sidebarOverlay');

    const openSidebar = () => {
        sidebar?.classList.remove('hidden');
        overlay?.classList.remove('hidden');
        setTimeout(() => sidebarInner?.classList.remove('-translate-x-full'), 10);
    };

    const closeSidebar = () => {
        sidebarInner?.classList.add('-translate-x-full');
        setTimeout(() => {
            sidebar?.classList.add('hidden');
            overlay?.classList.add('hidden');
        }, 300);
    };

    menuBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // --- 2. SEARCH & FILTERS ---
    const commonSearchInput = document.getElementById('commonTableSearch');
    commonSearchInput?.addEventListener('keyup', function () {
        const searchText = this.value.toLowerCase();
        const rows = document.querySelectorAll('table tbody tr');
        rows.forEach(row => {
            console.log("true");
            row.style.display = row.innerText.toLowerCase().includes(searchText) ? "" : "none";
        });
    });

    // Toast Auto-hide
    const toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-x-10');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }
});

/**
 * --- GLOBAL MODAL CONTROLLER ---
 
 */
function closeModals() {
    
    document.querySelectorAll('[id$="Modal"]').forEach(m => m.classList.add('hidden'));

    const specifics = ['simpleModal', 'userViewModal', 'viewOrderModal', 'statusModal'];
    specifics.forEach(id => document.getElementById(id)?.classList.add('hidden'));
}

// Aliases for compatibility with your existing code
const closeBlogModals = closeModals;
const closeOrderModals = closeModals;
const closeAllVendorModals = closeModals;
const closeModal = closeModals;
const closeUserModal = closeModals;
const closeEditUserModal = closeModals;

/**
 * --- BLOG FUNCTIONS ---
 */
function openAddBlog() {
    closeModals();
    document.getElementById('addBlogModal')?.classList.remove('hidden');
}

function openViewBlog(blog) {
    document.getElementById('viewTitle').innerText = blog.title;
    document.getElementById('viewContent').innerHTML = blog.content;
    document.getElementById('viewBlogModal').classList.remove('hidden');
}

function openEditBlog(blog) {
    closeModals();
    const form = document.getElementById('editBlogForm');
    if (form) {
        form.action = `/blogs/${blog.id}`;
        document.getElementById('edit_title').value = blog.title;
        document.getElementById('edit_short').value = blog.short_description ?? '';
        document.getElementById('edit_content').value = blog.content;
        document.getElementById('edit_status').value = blog.status;
        document.getElementById('edit_image_preview').src = blog.image ? `/${blog.image}` : 'https://via.placeholder.com/400x300';
    }
    document.getElementById('editBlogModal').classList.remove('hidden');
}

/**
 * --- CATEGORY FUNCTIONS ---
 */
function openCreateCategory() {
    closeModals();
    document.getElementById('createCategoryModal').classList.remove('hidden');
}

function editCategory(id, name) {
    closeModals();
    const form = document.getElementById('editCategoryForm');
    form.action = `/dashboard/categories/${id}`;
    document.getElementById('editCategoryName').value = name;
    document.getElementById('editCategoryModal').classList.remove('hidden');
}

function openSubCreate(parentId) {
    closeModals();
    document.getElementById('subParentId').value = parentId;
    document.getElementById('createSubModal').classList.remove('hidden');
}  
function editSubCategory(id, name) {
    closeModals();
    const form = document.getElementById('editSubForm');
    if (form) {
        form.action = `/dashboard/categories/${id}`;
        document.getElementById('editSubName').value = name;
        document.getElementById('editSubModal').classList.remove('hidden');
    } else {
        console.error("Form 'editSubForm' nahi mila!");
    }
}

function viewCategory(name, image) {
    closeModals();

    document.getElementById('viewCategoryName').innerText = name;

    const img = document.getElementById('viewCategoryImage');

    if (image && image !== '') {
        img.src = image;
        img.classList.remove('hidden');
    } else {
        img.classList.add('hidden');
    }

    document.getElementById('viewCategoryModal').classList.remove('hidden');
}

/**
 * --- CONTACT / MESSAGE FUNCTIONS ---
 */
function showDetails(msg) {
    document.getElementById('m-subject').innerText = msg.subject;
    document.getElementById('m-name').innerText = "From: " + msg.name;
    document.getElementById('m-text').innerText = msg.message;
    document.getElementById('m-reply').href = "mailto:" + msg.email + "?subject=Re: " + msg.subject;

    const form = document.getElementById('readForm');
    if (form) form.action = "/dashboard/contact/" + msg.id + "/read";

    const btn = document.getElementById('readBtn');
    msg.is_read == 1 ? btn?.classList.add('hidden') : btn?.classList.remove('hidden');

    document.getElementById('simpleModal').classList.remove('hidden');
}

/**
 * --- ORDER FUNCTIONS ---
 */
function viewOrderDetails(order) {

    const container = document.getElementById('orderItemsContainer');
    if (!container) return;
    container.innerHTML = '';

    const currentUserId = Number(window.authUserId);
    const userRole = window.authUserRole;

    // 🔹 FILTER ITEMS (vendor wise)
    const itemsToShow = order.items.filter(item => {
        if (userRole === 'admin') return true;

        const productVendorId = item.product 
            ? (item.product.vendor_id || item.product.user_id) 
            : null;

        return item.product && Number(productVendorId) === currentUserId;
    });

    // ===============================
    // 🔥 ORDER + CUSTOMER INFO (CARD STYLE)
    // ===============================

    let orderDetailsHTML = `
    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 p-5 rounded-xl shadow-sm text-sm space-y-3">

        <div class="flex justify-between items-center">
            <h2 class="font-bold text-gray-800 text-lg">Order #ORD-${order.id}</h2>
            <span class="px-3 py-1 text-xs rounded-full bg-indigo-100 text-indigo-700 font-semibold">
                ${order.status}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <p class="text-gray-500">Customer</p>
                <p class="font-semibold">${order.name || 'N/A'}</p>
            </div>

            <div>
                <p class="text-gray-500">Phone</p>
                <p class="font-semibold">${order.phone || 'N/A'}</p>
            </div>

            <div>
                <p class="text-gray-500">Payment</p>
                <p class="font-semibold">${order.payment_method || 'N/A'}</p>
            </div>

            <div>
                <p class="text-gray-500">Date</p>
                <p class="font-semibold">
    ${
        order.created_at 
        ? new Date(order.created_at).toLocaleDateString('en-IN', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        })
        : ''
    }
</p>
            </div>
        </div>

        <div>
            <p class="text-gray-500">Delivery Address</p>
            <p class="font-medium text-gray-700 leading-snug">
                ${order.address || 'Not available'}
            </p>
        </div>

    </div>
    `;

    container.innerHTML += orderDetailsHTML;

    // ===============================
    // 🔥 ITEMS SECTION
    // ===============================

    container.innerHTML += `
        <div class="mt-5">
            <h3 class="font-semibold text-gray-700 mb-3">Order Items</h3>
        </div>
    `;

  if (itemsToShow.length === 0) {
    container.innerHTML += `
        <p class="text-center text-gray-500 p-4">
            No items for your store in this order.
        </p>`;
} else {

    let subtotal = 0;

    itemsToShow.forEach(item => {
        const product = item.product;
        const vendor = product?.vendor;

        const name = product ? product.name : 'Unknown Product';
        const vendorName = vendor ? vendor.business_name : 'N/A';
        const img = product?.image 
            ? `/${product.image}` 
            : 'https://via.placeholder.com/60';

        let total = parseFloat(item.price); 
        subtotal += total;

        container.innerHTML += `
            <div class="flex gap-4 items-center bg-white border rounded-lg p-3 mb-3 shadow-sm hover:shadow-md transition">

                <img src="${img}" 
                     class="w-14 h-14 rounded object-cover border"
                     onerror="this.src='https://via.placeholder.com/60'">

                <div class="flex-1">
                    <p class="font-semibold text-gray-800">${name}</p>

                    <p class="text-xs text-gray-500">
                        Vendor: ${vendorName}
                    </p>

                    <p class="text-xs text-gray-500">
                        Qty: ${item.quantity} × ₹${item.price}
                    </p>
                </div>

                <p class="font-bold text-indigo-600 text-sm">
                    ₹${total.toFixed(2)}
                </p>
            </div>
        `;
    });

    // ===============================
    // 🔥 PRICE BREAKDOWN (CLEAR VIEW)
    // ===============================

    // GST % product se nikal lo
    let gstPercent = order.items[0]?.product?.gst_percentage ?? 0;

    // ✅ FIX: convert to number
    let gstAmount = parseFloat(order.gst_amount) || 0;

   
    let shipping = parseFloat(order.shipping) || 0;
    let finalTotal = parseFloat(order.total) || 0;

    

    container.innerHTML += `
        <div class="bg-gray-50 p-4 rounded-xl mt-4 border">

            <h3 class="font-semibold text-gray-700 mb-3">Price Details</h3>

            <div class="space-y-2 text-sm">

                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>₹${subtotal.toFixed(2)}</span>
                </div>

                <div class="flex justify-between">
                    <span>GST (${gstPercent}%)</span>
                    <span>₹${gstAmount.toFixed(2)}</span>
                </div>

                <div class="flex justify-between">
                    <span>Shipping</span>
                    <span>₹${shipping.toFixed(2)}</span>
                </div>

                <div class="border-t pt-2 flex justify-between font-bold text-lg text-gray-800">
                    <span>Total</span>
                    <span>₹${finalTotal.toFixed(2)}</span>
                </div>

            </div>
        </div>
    `;
}

    // SHOW MODAL
    document.getElementById('viewOrderModal').classList.remove('hidden');
}

function openStatusModal(order) {
    document.getElementById('statusForm').action = `/dashboard/orders/${order.id}/status`;
    document.getElementById('order_status').value = order.status ?? 'pending';
    document.getElementById('statusModal').classList.remove('hidden');
}

/**
 * --- PRODUCT FUNCTIONS ---
 */
// Main Image Preview (tumhara existing)
function previewImg(event, id) {
    const img = document.getElementById(id);
    if (img && event.target.files[0]) {
        img.src = URL.createObjectURL(event.target.files[0]);
        img.classList.remove('hidden');
    }
}

// Multiple Images Preview
function previewMultipleImgs(event, containerId) {
    const container = document.getElementById(containerId);
    container.innerHTML = ''; // reset previous previews

    const files = event.target.files;
    if (!files) return;

    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'h-20 w-20 object-cover rounded border';
            container.appendChild(img);
        }
        reader.readAsDataURL(file);
    });
}

function filterSubCategories(type, selectedSubId = null) {
    const catId = document.getElementById(`${type}_category_id`)?.value;
    const subSelect = document.getElementById(`${type}_sub_category_id`);
    if (!subSelect || typeof categoriesData === 'undefined') return;

    subSelect.innerHTML = '<option value="">Select Sub Category</option>';
    const cat = categoriesData.find(c => c.id == catId);
    if (cat?.children) {
        cat.children.forEach(sub => {
            const opt = new Option(sub.name, sub.id);
            if (sub.id == selectedSubId) opt.selected = true;
            subSelect.add(opt);
        });
    }
}

//     closeModals();
//     const modal = document.getElementById('createProductModal');
//     if (modal) {
//         modal.classList.remove('hidden');
//     } else {
//         console.error("Modal 'createProductModal' nahi mila!");
//     }
// }





// Full JS for Create Product Modal

function openCreateProduct() {
    closeModals();

    const modal = document.getElementById('createProductModal');
    if (!modal) return console.error("Modal 'createProductModal' nahi mila!");

    const categoryInput = document.getElementById('create_category_id');
    const categoryNameInput = document.getElementById('create_category_name');
    const subCatSelect = document.getElementById('create_sub_category_id');

    document.getElementById('size_wrapper').innerHTML = '';
    document.getElementById('color_wrapper').innerHTML = '';
    sizeIndex = 0;
    colorIndex = 0;
    

    // Reset subcategory dropdown
    if (subCatSelect) subCatSelect.innerHTML = '<option value="">Select Sub Category</option>';

    if (!currentUser || !categoriesData) {
        console.error('Current user or categoriesData not found');
        return;
    }

    if (currentUser.type === 'vendor') {
        // Try to find category by ID first, fallback to name
       
            const vendorCategory = categoriesData.find(cat => cat.name === currentUser.vendorCategoryName);

        console.log('Vendor category object:', vendorCategory);

        if (vendorCategory) {
            // Set hidden category ID and display name
            if (categoryInput) categoryInput.value = vendorCategory.id;
            if (categoryNameInput) categoryNameInput.value = vendorCategory.name;

            // Load subcategories automatically
            if (vendorCategory.children && vendorCategory.children.length > 0) {
                subCatSelect.innerHTML = '<option value="">Select Sub Category</option>';
                vendorCategory.children.forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.id;
                    option.textContent = sub.name;
                    subCatSelect.appendChild(option);
                });
            }
        } else {
            console.warn('Vendor category not found in categoriesData');
        }
    } 
    else if (currentUser.type === 'admin') {
        // Admin: no preselected category
        if (categoryInput) categoryInput.value = '';
        if (subCatSelect) subCatSelect.innerHTML = '<option value="">Select Sub Category</option>';

        // Listen for category change to load subcategories dynamically
        if (categoryInput) {
            categoryInput.addEventListener('change', function () {
                loadCreateSubCategories(this.value);
            });
        }
    }

    modal.classList.remove('hidden');
}

// Load subcategories dynamically (for admin)
function loadCreateSubCategories(categoryId) {
    const subCatSelect = document.getElementById('create_sub_category_id');
    if (!subCatSelect) return;

    // Reset
    subCatSelect.innerHTML = '<option value="">Select Sub Category</option>';
    if (!categoryId) return;

    const category = categoriesData.find(cat => cat.id == categoryId);
    if (category && category.children && category.children.length > 0) {
        category.children.forEach(sub => {
            const option = document.createElement('option');
            option.value = sub.id;
            option.textContent = sub.name;
            subCatSelect.appendChild(option);
        });
    }
}

function viewProduct(p) {
    console.log("PRODUCT DATA:", p);
console.log("MAIN IMAGE:", p.image);
console.log("SUB IMAGES:", p.product_images);
    document.getElementById('view_name').innerText = p.name;
    document.getElementById('view_price').innerText = p.actual_price ?? 'N/A';
    document.getElementById('view_discount').innerText = p.discount ?? 0;
    document.getElementById('view_final_price').innerText = p.price ?? 'N/A';
    document.getElementById('view_stock').innerText = p.stock ?? 0;
    document.getElementById('view_desc').innerText = p.description || 'N/A';
    document.getElementById('view_shipping').innerText = p.shipping_days ?? 'N/A';
    document.getElementById('view_delivery').innerText = p.delivery_days ?? 'N/A';

    // Main Image
   document.getElementById('view_image').src = p.image
    ? (p.image.startsWith('http') 
        ? p.image 
        : '/' + p.image.replace(/^\/+/, '')
      )
    : 'https://via.placeholder.com/300x300?text=No+Image';

    // Status
    const st = document.getElementById('view_status');
    st.className = `px-3 py-1 rounded-full text-xs font-bold ${
        p.status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
    }`;
    st.innerText = p.status.toUpperCase();

    // GST
    document.getElementById('view_gst').innerText = p.gst_percentage ? p.gst_percentage + '%' : 'N/A';

    // Sub Images
    const subImagesDiv = document.getElementById('view_sub_images');
    subImagesDiv.innerHTML = '';
   if (p.product_images && p.product_images.length > 0) {
    p.product_images.forEach(img => {
        subImagesDiv.innerHTML += `<img src="/${img.image}" class="h-20 w-20 object-cover rounded border m-1">`;
    });
}
    
    else {
        subImagesDiv.innerHTML = `<div class="text-gray-500 text-sm">No Sub Images</div>`;
    }

    // Variants (Size & Color)
    const variantsDiv = document.getElementById('view_variants');
    variantsDiv.innerHTML = '';
    if (p.productvariants && p.productvariants.length > 0){
        p.productvariants .forEach(v => {
           variantsDiv.innerHTML += `
    <div class="flex gap-1 items-center px-2 py-1 border rounded">
        <span class="text-sm font-medium">${v.size ?? 'N/A'}</span>
        <span class="w-6 h-6 rounded-full border" style="background:${v.color ?? '#fff'};" title="${v.color ?? 'N/A'}"></span>
    </div>
`;
        });
    } else {
        variantsDiv.innerHTML = `<div class="text-gray-500 text-sm">No Size / Color variants</div>`;
    }

    document.getElementById('viewModal').classList.remove('hidden');
}


function editProduct(p) {
    
    console.log('product :',p);
    closeModals();

    // Set form action
    document.getElementById('editForm').action = `/dashboard/products/${p.id}`;

    // ------------------- BASIC FIELDS -------------------
    document.getElementById('edit_name').value = p.name;
    document.getElementById('edit_discount').value = p.discount;
    document.getElementById('edit_actual_price').value = p.actual_price;
    document.getElementById('edit_price').value = p.price;
    document.getElementById('edit_stock').value = p.stock;
    document.getElementById('edit_desc').value = p.description || '';
    document.getElementById('edit_shipping_days').value = p.shipping_days ?? '';
    document.getElementById('edit_delivery_days').value = p.delivery_days ?? '';

    // ------------------- CATEGORY & SUBCATEGORY -------------------
    const colorHexMap = {
    "AliceBlue": "#f0f8ff",
    "AntiqueWhite": "#faebd7",
    "Aqua": "#00ffff",
    "Aquamarine": "#7fffd4",
    "Azure": "#f0ffff",
    "Beige": "#f5f5dc",
    "Bisque": "#ffe4c4",
    "Black": "#000000",
    "BlanchedAlmond": "#ffebcd",
    "Blue": "#0000ff",
    "BlueViolet": "#8a2be2",
    "Brown": "#a52a2a",
    "BurlyWood": "#deb887",
    "CadetBlue": "#5f9ea0",
    "Chartreuse": "#7fff00",
    "Chocolate": "#d2691e",
    "Coral": "#ff7f50",
    "CornflowerBlue": "#6495ed",
    "Cornsilk": "#fff8dc",
    "Crimson": "#dc143c",
    "Cyan": "#00ffff",
    "DarkBlue": "#00008b",
    "DarkCyan": "#008b8b",
    "DarkGoldenRod": "#b8860b",
    "DarkGray": "#a9a9a9",
    "DarkGreen": "#006400",
    "DarkKhaki": "#bdb76b",
    "DarkMagenta": "#8b008b",
    "DarkOliveGreen": "#556b2f",
    "DarkOrange": "#ff8c00",
    "DarkOrchid": "#9932cc",
    "DarkRed": "#8b0000",
    "DarkSalmon": "#e9967a",
    "DarkSeaGreen": "#8fbc8f",
    "DarkSlateBlue": "#483d8b",
    "DarkSlateGray": "#2f4f4f",
    "DarkTurquoise": "#00ced1",
    "DarkViolet": "#9400d3",
    "DeepPink": "#ff1493",
    "DeepSkyBlue": "#00bfff",
    "DimGray": "#696969",
    "DodgerBlue": "#1e90ff",
    "FireBrick": "#b22222",
    "FloralWhite": "#fffaf0",
    "ForestGreen": "#228b22",
    "Fuchsia": "#ff00ff",
    "Gainsboro": "#dcdcdc",
    "GhostWhite": "#f8f8ff",
    "Gold": "#ffd700",
    "GoldenRod": "#daa520",
    "Gray": "#808080",
    "Green": "#008000",
    "GreenYellow": "#adff2f",
    "HoneyDew": "#f0fff0",
    "HotPink": "#ff69b4",
    "IndianRed": "#cd5c5c",
    "Indigo": "#4b0082",
    "Ivory": "#fffff0",
    "Khaki": "#f0e68c",
    "Lavender": "#e6e6fa",
    "LavenderBlush": "#fff0f5",
    "LawnGreen": "#7cfc00",
    "LemonChiffon": "#fffacd",
    "LightBlue": "#add8e6",
    "LightCoral": "#f08080",
    "LightCyan": "#e0ffff",
    "LightGoldenRodYellow": "#fafad2",
    "LightGray": "#d3d3d3",
    "LightGreen": "#90ee90",
    "LightPink": "#ffb6c1",
    "LightSalmon": "#ffa07a",
    "LightSeaGreen": "#20b2aa",
    "LightSkyBlue": "#87cefa",
    "LightSlateGray": "#778899",
    "LightSteelBlue": "#b0c4de",
    "LightYellow": "#ffffe0",
    "Lime": "#00ff00",
    "LimeGreen": "#32cd32",
    "Linen": "#faf0e6",
    "Magenta": "#ff00ff",
    "Maroon": "#800000",
    "MediumAquaMarine": "#66cdaa",
    "MediumBlue": "#0000cd",
    "MediumOrchid": "#ba55d3",
    "MediumPurple": "#9370db",
    "MediumSeaGreen": "#3cb371",
    "MediumSlateBlue": "#7b68ee",
    "MediumSpringGreen": "#00fa9a",
    "MediumTurquoise": "#48d1cc",
    "MediumVioletRed": "#c71585",
    "MidnightBlue": "#191970",
    "MintCream": "#f5fffa",
    "MistyRose": "#ffe4e1",
    "Moccasin": "#ffe4b5",
    "NavajoWhite": "#ffdead",
    "Navy": "#000080",
    "OldLace": "#fdf5e6",
    "Olive": "#808000",
    "OliveDrab": "#6b8e23",
    "Orange": "#ffa500",
    "OrangeRed": "#ff4500",
    "Orchid": "#da70d6",
    "PaleGoldenRod": "#eee8aa",
    "PaleGreen": "#98fb98",
    "PaleTurquoise": "#afeeee",
    "PaleVioletRed": "#db7093",
    "PapayaWhip": "#ffefd5",
    "PeachPuff": "#ffdab9",
    "Peru": "#cd853f",
    "Pink": "#ffc0cb",
    "Plum": "#dda0dd",
    "PowderBlue": "#b0e0e6",
    "Purple": "#800080",
    "RebeccaPurple": "#663399",
    "Red": "#ff0000",
    "RosyBrown": "#bc8f8f",
    "RoyalBlue": "#4169e1",
    "SaddleBrown": "#8b4513",
    "Salmon": "#fa8072",
    "SandyBrown": "#f4a460",
    "SeaGreen": "#2e8b57",
    "SeaShell": "#fff5ee",
    "Sienna": "#a0522d",
    "Silver": "#c0c0c0",
    "SkyBlue": "#87ceeb",
    "SlateBlue": "#6a5acd",
    "SlateGray": "#708090",
    "Snow": "#fffafa",
    "SpringGreen": "#00ff7f",
    "SteelBlue": "#4682b4",
    "Tan": "#d2b48c",
    "Teal": "#008080",
    "Thistle": "#d8bfd8",
    "Tomato": "#ff6347",
    "Turquoise": "#40e0d0",
    "Violet": "#ee82ee",
    "Wheat": "#f5deb3",
    "White": "#ffffff",
    "WhiteSmoke": "#f5f5f5",
    "Yellow": "#ffff00",
    "YellowGreen": "#9acd32"
};


    const categoryInput = document.getElementById('edit_category_id');
    const categoryNameInput = document.getElementById('edit_category_name');
    const subCatSelect = document.getElementById('edit_sub_category_id');
    subCatSelect.innerHTML = '<option value="">Select Sub Category</option>';

    if (currentUser.type === 'vendor') {
        const vendorCategory = categoriesData.find(cat => cat.name === currentUser.vendorCategoryName);
        if (vendorCategory) {
            categoryInput.value = vendorCategory.id;
            categoryNameInput.value = vendorCategory.name;
            loadEditSubCategories(vendorCategory.id, p.sub_cat_id);
        }
    } else {
      const categorySelect = document.getElementById('edit_category_name');

    categorySelect.innerHTML = '';

    categoriesData.forEach(cat => {
        const option = document.createElement('option');
        option.value = cat.id;
        option.textContent = cat.name;

        if (cat.id == p.category_id) option.selected = true;

        categorySelect.appendChild(option);
    });

        categoryInput.value = p.category_id;

        categoryNameInput.addEventListener('change', function () {
            categoryInput.value = this.value;
            loadEditSubCategories(this.value);
        });

        loadEditSubCategories(p.category_id, p.sub_cat_id);
    }

    // ------------------- GST -------------------
    const gstSelect = document.getElementById('edit_gst_percentage');
    if (gstSelect) {
    gstSelect.value = parseFloat(p.gst_percentage).toFixed(2);
}

    // ------------------- MAIN IMAGE -------------------
    const mainImagePreview = document.getElementById('edit_image_preview');
    if (mainImagePreview) {
        if (p.image) {
            mainImagePreview.src = '/' + p.image;
            mainImagePreview.classList.remove('hidden');
        } else {
            mainImagePreview.src = '';
            mainImagePreview.classList.add('hidden');
        }
    }

    // ------------------- SUB IMAGES -------------------
    const subImagesDiv = document.getElementById('edit_sub_images');
    subImagesDiv.innerHTML = '';
    if (p.product_images && p.product_images.length > 0) {
        p.product_images.forEach(img => {   
            const imgEl = document.createElement('img');
            imgEl.src = img.image.startsWith('http') 
    ? img.image 
    : '/' + img.image;
            imgEl.className = 'h-20 w-20 object-cover rounded border m-1';
            subImagesDiv.appendChild(imgEl);
        });
    }
   
    ///
    // ------------------- VARIANTS (SIZE & COLOR) -------------------
const sizeWrapper = document.getElementById('size_wrapper_edit');
const colorWrapper = document.getElementById('color_wrapper_edit');

sizeWrapper.innerHTML = '';
colorWrapper.innerHTML = '';

if (p.productvariants && p.productvariants.length > 0) {

    let sizes = new Set();
    let colors = new Set();

     p.productvariants.forEach(v => {

        if (v.size) sizes.add(v.size);
        if (v.color) colors.add(v.color);

    });
  

    // ================= SIZE =================
    sizes.forEach(size => {
        const div = document.createElement('div');
        div.className = "flex gap-2 mb-2 items-center";

        div.innerHTML = `
            <input name="sizes[]" value="${size}"
                   class="border p-2 w-full rounded">
            <button type="button" class="text-red-500">✕</button>
        `;

        div.querySelector('button').onclick = () => div.remove();
        sizeWrapper.appendChild(div);
       
    });

    // ================= COLOR =================
    colors.forEach(color => {

        const hex = colorHexMap[color] || "#000000";

        const div = document.createElement('div');
        div.className = "flex gap-2 mb-2 items-center";

        div.innerHTML = `
            <input type="color" value="${hex}" class="w-12 h-10 border rounded">
            <input name="colors[][name]" value="${color}" class="border p-2 w-full rounded">
            <button type="button" class="text-red-500">✕</button>
        `;

        div.querySelector('button').onclick = () => div.remove();
        colorWrapper.appendChild(div);
    });
}

    // ------------------- SHOW MODAL -------------------
    document.getElementById('editProductModal').classList.remove('hidden');
}

const actualInput = document.getElementById('edit_actual_price');
const discountInput = document.getElementById('edit_discount');
const finalInput = document.getElementById('edit_price');

function calculateFinalPrice() {
    let actual = parseFloat(actualInput.value) || 0;
    let discount = parseFloat(discountInput.value) || 0;

    let final = actual - (actual * discount / 100);
    finalInput.value = final.toFixed(2);
}

actualInput.addEventListener('input', calculateFinalPrice);
discountInput.addEventListener('input', calculateFinalPrice);

// ADD SIZE FIELD (EDIT)
function addSizeFieldEdit() {
    const wrapper = document.getElementById('size_wrapper_edit');

    const div = document.createElement('div');
    div.className = "flex gap-2 mb-2 items-center";

    div.innerHTML = `
        <input name="sizes[]" placeholder="Enter size"
               class="border p-2 w-full rounded">
        <button type="button" class="text-red-500">✕</button>
    `;

    div.querySelector('button').onclick = () => div.remove();

    wrapper.appendChild(div);
}


// ADD COLOR FIELD (EDIT)
function addColorFieldEdit() {
    const wrapper = document.getElementById('color_wrapper_edit');

    const div = document.createElement('div');
    div.className = "flex gap-2 mb-2 items-center";

    div.innerHTML = `
        <input type="color" class="w-12 h-10 border rounded">
        <input name="colors[][name]" placeholder="Color name"
               class="border p-2 w-full rounded">
        <button type="button" class="text-red-500">✕</button>
    `;

    div.querySelector('button').onclick = () => div.remove();

    wrapper.appendChild(div);
}

function loadEditSubCategories(categoryId, selectedSubId = null) {
    const subSelect = document.getElementById('edit_sub_category_id');
    subSelect.innerHTML = '<option value="">Select Sub Category</option>';

    if (!categoryId) return;

    const cat = categoriesData.find(c => c.id == categoryId);
    if (cat && cat.children && cat.children.length > 0) {
        cat.children.forEach(sub => {
            const option = document.createElement('option');
            option.value = sub.id;
            option.textContent = sub.name;

            if (selectedSubId && sub.id == selectedSubId) {
                option.selected = true;
            }

            subSelect.appendChild(option);
        });
    }
}

/* TOGGLE */
function toggleSizeSection() {
    const section = document.getElementById('size_section');
    section.classList.toggle('hidden');
}

function toggleColorSection() {
    const section = document.getElementById('color_section');
    section.classList.toggle('hidden');
}

/* ADD SIZE */
let sizeIndex = 0;

function addSizeField() {
    const wrapper = document.getElementById('size_wrapper');
    const unit = document.getElementById('size_unit').value;

    if (!unit) {
        alert('Please select size type first');
        return;
    }

    const div = document.createElement('div');
    div.className = "flex gap-2 mb-2 items-center";

    div.innerHTML = `
        <input name="sizes[]" placeholder="Enter Size"
            class="border p-2 w-full rounded">

        <button type="button" class="text-red-500 text-lg">✕</button>
    `;

    // remove button
    div.querySelector('button').onclick = () => div.remove();

    wrapper.appendChild(div); 
}

/* ADD COLOR */
let colorIndex = 0;

function addColorField() {
    const wrapper = document.getElementById('color_wrapper');

    const div = document.createElement('div');
    div.className = "flex gap-2 mb-2 items-center";

    div.innerHTML = `
        <input type="color" name="colors[][code]" class="w-12 h-10 border rounded">

        <input name="colors[][name]" placeholder="Color Name"
            class="border p-2 w-full rounded">

        <button type="button" class="text-red-500 text-lg">✕</button>
    `;

    div.querySelector('button').onclick = () => div.remove();

    wrapper.appendChild(div); // ✅ IMPORTANT
}



/**
 * --- USER FUNCTIONS ---
 */
function openUserModal(name, email, status, phone, country, state, district, city, pincode, address) {
    
    document.getElementById('modalUserName').innerText = name;
    document.getElementById('modalUserEmail').innerText = email;

    // phone
    document.getElementById('modalUserPhone').innerText = phone ?? '-';

    // full location
    document.getElementById('modalUserLocation').innerText =
        `${city ?? '-'}, ${district ?? '-'}, ${state ?? '-'}, ${country ?? '-'} - ${pincode ?? '-'}`;

    // address
    document.getElementById('modalUserAddress').innerText = address ?? '-';

    // status
    const st = document.getElementById('modalUserStatus');
    st.innerText = status;
    st.className = `px-2 py-1 rounded text-xs font-bold ${
        status === 'active'
        ? 'bg-green-100 text-green-700'
        : 'bg-red-100 text-red-700'
    }`;

    document.getElementById('userViewModal').classList.remove('hidden');
}

function openEditUserModal(id, name, email) {
    const form = document.getElementById('editUserForm');
    form.action = `/dashboard/users/${id}`;
    document.getElementById('editUserName').value = name;
    document.getElementById('editUserEmail').value = email;
    document.getElementById('editUserModal').classList.remove('hidden');
}

/**
 * --- VENDOR FUNCTIONS ---
 */
function openViewVendorModal(
    id, name, email, phone, status, gst, gstPercent,
    business, type, city, state, district, pincode, address,
    shipping, delivery
) {
    // Basic Details fill
    document.getElementById('vName').innerText = name;
    document.getElementById('vEmail').innerText = email;
    document.getElementById('vPhone').innerText = phone;
    document.getElementById('vStatus').innerText = status;
    document.getElementById('vBusiness').innerText = business;
    document.getElementById('vType').innerText = type;
    document.getElementById('vLocation').innerText = `${city}, ${state} - ${pincode}`;
    document.getElementById('vAddress').innerText = address;
    document.getElementById('vGst').innerText = gst;
    // document.getElementById('vGstPercent').innerText = gstPercent;
    // document.getElementById('vShipping').innerText = shipping;
    // document.getElementById('vDelivery').innerText = delivery;

    // Clear old data
    document.getElementById('vendorProducts').innerHTML = '';
    document.getElementById('vendorOrders').innerHTML = '';

    // 🔥 FETCH API
    fetch(`/dashboard/vendor-details/${id}`)
        .then(res => res.json())
        .then(data => {

            // =====================
            // PRODUCTS
            // =====================
         let productHTML = '';

data.products.forEach(product => {
    productHTML += `
        <tr>
            <td class="p-2">
                <div class="flex items-center gap-2">
                    <img src="/${product.image}" class="w-10 h-10 rounded object-cover"/>
                    <div>
                        <div class="font-semibold">${product.name}</div>
                        <div class="text-gray-400 text-[10px]">
                            MRP: ₹${product.mrp ?? product.actual_price ?? '-'} | 
                            Actual: ₹${product.actual_price ?? '-'}
                        </div>
                    </div>
                </div>
            </td>

            <td class="p-2 text-xs">
                Price: ₹${product.price}<br>
                Discount: ${product.discount ?? 0}%<br>
                GST: ${product.gst_percentage ?? 0}%
            </td>

            <td class="p-2 text-xs">
                Stock: ${product.stock ?? '-'}<br>
            </td>
        </tr>
    `;
});

document.getElementById('vendorProducts').innerHTML = productHTML;

            // =====================
            // ORDERS
            // =====================
           let orderHTML = '';

data.orders.forEach(item => {

    let order = item.order;
    let product = item.product;

    orderHTML += `
        <tr>
            <td class="p-2 text-xs">
                <b>#${order.id}</b><br>
                ${order.name}<br>
                ${order.phone}
            </td>

            <td class="p-2">
                <div class="flex items-center gap-2">
                    <img src="/${product?.image}" class="w-10 h-10 rounded"/>
                    <div>
                        <div>${product?.name}</div>
                        <div class="text-[10px] text-gray-400">
                            Size: ${item.size ?? '-'} | 
                            Color: ${item.color ?? '-'}
                        </div>
                    </div>
                </div>
            </td>

            <td class="p-2 text-xs">
                Qty: ${item.quantity}<br>
                Price: ₹${item.price}
            </td>

            <td class="p-2 text-xs">
                Total: ₹${order.total}<br>
                GST: ₹${order.gst_amount ?? 0}
            </td>

            <td class="p-2 text-xs">
                ${order.payment_method}<br>
                ${order.payment_status}
            </td>

            <td class="p-2 text-xs">
                ${order.status}
            </td>
        </tr>
    `;
});

document.getElementById('vendorOrders').innerHTML = orderHTML;

        })
        .catch(err => console.error("ERROR:", err));

    // Open Modal
    document.getElementById('viewVendorModal').classList.remove('hidden');
}

function openVendorTab(tabId, btn) {

    // Hide all tabs
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));

    // Show selected tab
    document.getElementById(tabId).classList.remove('hidden');

    // Reset all buttons
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('bg-white', 'shadow', 'text-indigo-600');
        b.classList.add('text-gray-600');
    });

    // Active button style
    btn.classList.add('bg-white', 'shadow-md', 'text-indigo-600', 'font-semibold');
}

function openEditVendorModal(id, name, email, phone, business, type, status) {
    const form = document.getElementById('editVendorForm');
    form.action = `/dashboard/vendors/${id}`;

    document.getElementById('editName').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editBusiness').value = business || '';
    document.getElementById('editType').value = type || '';
    document.getElementById('editVendorModal').classList.remove('hidden');
}

function openAddVendorModal() {
    closeModals();
    const modal = document.getElementById('addVendorModal');
    if (modal) {
        modal.classList.remove('hidden');
    } else {
        console.error("Modal 'addVendorModal' not exist!");
    }
}

document.addEventListener('DOMContentLoaded', function () {

    const input   = document.getElementById('globalSearch');
    const results = document.getElementById('search-results');
    let timer = null;

    input.addEventListener('keyup', function () {
        const q = this.value.trim();

        clearTimeout(timer);

        if (q.length < 2) {
            results.classList.add('hidden');
            results.innerHTML = '';
            return;
        }

        timer = setTimeout(() => {
            fetch(`{{ route('global.search') }}?q=${encodeURIComponent(q)}`)
                .then(res => res.json())
                .then(data => {
                    renderResults(data);
                });
        }, 300);
    });

    function renderResults(data) {
        let html = '';

        if (data.products.length) {
            html += section('Products');
            data.products.forEach(p => {
                html += item(p.name, `₹${p.price}`, `/products/${p.id}`);
            });
        }

        if (data.categories.length) {
            html += section('Categories');
            data.categories.forEach(c => {
                html += item(c.name, '', `/categories/${c.id}`);
            });
        }

        if (data.users.length) {
            html += section('Users');
            data.users.forEach(u => {
                html += item(u.name, u.email, `/users/${u.id}`);
            });
        }

        if (data.vendors.length) {
            html += section('Vendors');
            data.vendors.forEach(v => {
                html += item(v.name, v.email, `/vendors/${v.id}`);
            });
        }

        if (!html) {
            html = `<div class="p-4 text-sm text-gray-500">No results found</div>`;
        }

        results.innerHTML = html;
        results.classList.remove('hidden');
    }

    function section(title) {
        return `<div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase bg-gray-50">${title}</div>`;
    }

    function item(title, sub, link) {
        return `
            <a href="${link}" class="block px-4 py-3 hover:bg-indigo-50">
                <div class="text-sm font-medium text-gray-700">${title}</div>
                ${sub ? `<div class="text-xs text-gray-500">${sub}</div>` : ''}
            </a>
        `;
    }

    document.addEventListener('click', function (e) {
        if (!input.contains(e.target) && !results.contains(e.target)) {
            results.classList.add('hidden');
        }
    });

});


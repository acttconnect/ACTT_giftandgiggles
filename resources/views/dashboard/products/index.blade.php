@extends('layouts.dashboard')
@section('title','Products')

@section('content')
<div class="bg-white rounded-xl shadow p-6">
   <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-gray-800">Product Management</h1>
    </div>

    <div class="flex flex-col sm:flex-row items-center gap-3 w-full sm:w-auto">
        <!-- <div class="relative w-full sm:w-64">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" id="commonTableSearch" placeholder="Search this table..." 
                   class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
        </div> -->

        <button onclick="openCreateProduct()" 
                class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm flex items-center justify-center gap-2 shadow-sm">
            <i class="fas fa-plus text-xs"></i> Add Product
        </button>
    </div>
</div>

    <div class="overflow-x-auto ">
        <table class="w-full text-sm border-collapse" id="producttbl">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                <th class="p-3 text-left">Image</th>
                <th class="p-3 text-left">Name</th>
                @if(Auth::guard('vendor')->check() == false)
            <th class="p-3 text-left">Vendor</th>
            <th class="p-3 text-left">Location</th>
        @endif
                <th class="p-3 text-left">Category</th>
                <th class="p-3 text-left">Actual Price</th>
                <th class="p-3 text-left">Discount</th>
                <th class="p-3 text-left">Final Price</th>
                <th class="p-3 text-left">Stock</th>
                <th class="p-3 text-center">Action</th>
            </tr>
            </thead>
            <tbody>
            @foreach($products as $product)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">
                         @if($product->image)
                        
                            
                            <img src="{{ asset($product->image) }}"
         class="w-12 h-12 object-cover rounded-lg border">
                            @else
                                <div class="w-12 h-12 flex items-center justify-center bg-gray-100 text-gray-500 text-xs">
                                    No Image
                                </div>
                            @endif
                            
                            
                    </td>
                    <td class="p-3 font-medium">{{ $product->name }}</td>
                @if(Auth::guard('vendor')->check() == false)
                    <td class="p-3">
                        {{ $product->vendor->name ?? 'N/A' }}
                    </td>

                    <td class="p-3">
                        {{ $product->vendor->city ?? '' }},
                        {{ $product->vendor->state ?? '' }}
                    </td>
                @endif
                <td class="p-3">
                    {{ $product->category->name ?? 'N/A' }}
                </td>
                    {{-- Actual Price with strikethrough --}}
                  {{-- Actual Price (Strikethrough) --}}
                    <td class="p-3 text-gray-500 line-through">₹{{ $product->actual_price }}</td>

                    {{-- Discount badge --}}
                    <td class="p-3">
                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">
                            {{ $product->discount }}% OFF
                        </span>
                    </td>

                    {{-- Final Price (DB se) --}}
                    <td class="p-3 font-bold text-green-600">
                        ₹{{ $product->price }}
                    </td>
                    <td class="p-3">{{ $product->stock }}</td>
                  {{-- ACTION COLUMN replace only this part --}}

<td class="p-3 text-center">
    <div class="flex justify-center gap-2 flex-wrap text-xs">

        {{-- Status Toggle Button --}}
        <form method="POST" action="{{ route('products.toggleStatus',$product->id) }}">
            @csrf
            @method('PUT')

            @if($product->status == 'active')
                <button type="submit"
                    class="px-3 py-1 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 font-semibold">
                    Enabled
                </button>
            @else
                <button type="submit"
                    class="px-3 py-1 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 font-semibold">
                    Disabled
                </button>
            @endif
        </form>

        <button onclick='viewProduct(@json($product))'
            class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded-lg">
            View
        </button>

        <button onclick='editProduct(@json($product))'
            class="px-2 py-1 bg-yellow-100 text-yellow-700 rounded-lg">
            Edit
        </button>

        <form method="POST" action="{{ route('products.destroy',$product) }}">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete?')"
                class="px-2 py-1 bg-red-100 text-red-700 rounded-lg">
                Delete
            </button>
        </form>

    </div>
</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
</div>

{{-- VIEW MODAL --}}
<div id="viewModal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl max-h-[90vh] rounded-2xl shadow-2xl overflow-hidden flex flex-col">
        <div class="flex justify-between items-center px-6 py-4 border-b">
            <h2 class="font-semibold">Product Details</h2>
            <button onclick="closeModals()" class="text-2xl">&times;</button>
        </div>
        <div class="p-6 overflow-y-auto space-y-4">
            <img id="view_image" class="max-h-64 mx-auto rounded-lg shadow" src="">
            <div class="grid grid-cols-2 gap-4">
                <div><p class="text-gray-500">Name</p><p id="view_name" class="font-bold"></p></div>
                <div><p class="text-gray-500">Actual Price</p><p class="font-bold line-through text-gray-500">₹<span id="view_price"></span></p></div>
                <div><p class="text-gray-500">Discount</p><p class="font-bold text-red-600"><span id="view_discount"></span>%</p></div>
                <div><p class="text-gray-500">Final Price</p><p class="font-bold text-green-600">₹<span id="view_final_price"></span></p></div>
                <div><p class="text-gray-500">Stock</p><p id="view_stock" class="font-bold"></p></div>
                <div><p class="text-gray-500">Shipping Days</p><p id="view_shipping"></p></div>
                <div><p class="text-gray-500">Delivery Days</p><p id="view_delivery"></p></div>
              

            <div>
                <p class="text-gray-500">GST</p>
                <p id="view_gst"></p>
            </div>
                <div><p class="text-gray-500">Status</p><span id="view_status" class="px-3 py-1 rounded-full text-xs"></span></div>
                
            </div>
            <div><p class="text-gray-500">Description</p><div id="view_desc" class="p-3 bg-gray-50 rounded-lg"></div></div>
            <div>
                <p class="text-gray-500">Sub Images</p>
                <div id="view_sub_images" class="flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div>
    <p class="text-gray-500">Variants (Size / Color)</p>
    <div id="view_variants" class="flex flex-wrap gap-2 mt-2"></div>
</div>
        </div>
    </div>
</div>

{{-- CREATE MODAL --}}
<div id="createProductModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-lg rounded-xl flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b font-semibold">Add New Product</div>
        <form id="createProductForm" method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="p-6 overflow-y-auto space-y-3">
            @csrf
            <input name="name" class="w-full border rounded-lg p-2" placeholder="Product Name" required>
            
            <div class="grid grid-cols-2 gap-3">
                <input name="price" type="number" step="0.01" class="border rounded-lg p-2" placeholder="Actual Price (₹)" required>
                <input name="discount" type="number" step="0.1" class="border rounded-lg p-2" placeholder="Discount (%)" required>
            </div>

            <input name="stock" type="number" class="border rounded-lg p-2 w-full" placeholder="Stock" required>
            
            <div class="grid grid-cols-2 gap-3">
            <input name="shipping_days" type="number" class="border rounded-lg p-2" placeholder="Shipping Days">
            <input name="delivery_days" type="number" class="border rounded-lg p-2" placeholder="Delivery Days">
        </div>

            <!-- SIZE OPTION -->
        <div class="border p-3 rounded-lg">
            <label class="flex items-center gap-2">
                <input type="checkbox" id="enable_size" onchange="toggleSizeSection()">
                <span class="font-medium">Add Size</span>
            </label>

            <div id="size_section" class="mt-3 hidden">
                <!-- UNIT SELECT -->
                <select id="size_unit" class="w-full border rounded-lg p-2 mb-2">
                    <option value="">Select Size Type</option>
                    <option value="clothing">Clothing (S, M, L, XL)</option>
                    <option value="footwear">Footwear (6,7,8,9)</option>
                    <option value="furniture">Furniture (Length/Width)</option>
                </select>

                <!-- SIZE INPUTS -->
                <div id="size_wrapper"></div>

                <button type="button" onclick="addSizeField()" class="mt-2 text-sm text-indigo-600">
                    + Add Size
                </button>
            </div>
        </div>

        <!-- COLOR OPTION -->
        <div class="border p-3 rounded-lg">
            <label class="flex items-center gap-2">
                <input type="checkbox" id="enable_color" onchange="toggleColorSection()">
                <span class="font-medium">Add Color</span>
            </label>

            <div id="color_section" class="mt-3 hidden">
                <div id="color_wrapper"></div>

                <button type="button" onclick="addColorField()" class="mt-2 text-sm text-indigo-600">
                    + Add Color
                </button>
            </div>
        </div>

        @if(Auth::guard('vendor')->check())
<div>
    <label class="text-sm">GST (%)</label>
    <select name="gst_percentage" class="w-full border rounded-lg p-2">
        <option value="">Select GST</option>
        <option value="0">0%</option>
        <option value="5">5%</option>
        <option value="12">12%</option>
        <option value="18">18%</option>
        <option value="28">28%</option>
    </select>
</div>
@endif
            
            <!-- <input name="variants[0][size]" placeholder="Size">
            <input name="variants[0][color]" placeholder="Color">
            <input name="variants[0][price]" placeholder="Price">
            <input name="variants[0][stock]" placeholder="Stock"> -->

            {{-- CATEGORY --}}
            @if(Auth::guard('vendor')->check())
                {{-- Vendor: show only their category, disabled --}}
                <input type="text"
                    id="create_category_name"
                    class="w-full border rounded-lg p-2 bg-gray-100"
                    value="{{ $vendor->category }}"
                    disabled>
                <input type="hidden" name="category_id" id="create_category_id" value="{{ $vendor->category_id }}">
            @else
                {{-- Admin: show all categories --}}
                <select name="category_id" id="create_category_id" class="w-full border rounded-lg p-2">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            @endif

{{-- SUB CATEGORY --}}
<select name="sub_cat_id" id="create_sub_category_id" class="w-full border rounded-lg p-2">
    <option value="">Select Sub Category</option>
</select>

            <select name="status" class="w-full border rounded-lg p-2">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>

            <textarea name="description" rows="2" class="w-full border rounded-lg p-2" placeholder="Description"></textarea>
            <!-- Main Image -->
            <label>Main Image</label>
            <input type="file" name="image" accept="image/*" onchange="previewImg(event, 'create_image_preview')" class="w-full border rounded-lg p-2">
            <img id="create_image_preview" class="h-32 mx-auto hidden rounded border mt-2">

            <!-- Multiple Sub Images -->
            <label class="mt-4">Sub Images</label>
            <input type="file" name="images[]" accept="image/*" multiple onchange="previewMultipleImgs(event, 'sub_images_preview')" class="w-full border rounded-lg p-2">

            <div id="sub_images_preview" class="flex flex-wrap gap-2 mt-2"></div>
            
            


        </form>
        <div class="px-6 py-4 border-t flex justify-end gap-2">
            <button onclick="closeModals()" class="px-4 py-2 border rounded-lg">Cancel</button>
            <button onclick="document.getElementById('createProductForm').submit()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Save</button>
        </div>
    </div>
</div>

{{-- EDIT MODAL --}}
<div id="editProductModal" class="hidden fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
    <div class="bg-white w-full max-w-lg rounded-xl flex flex-col max-h-[90vh]">
        <div class="px-6 py-4 border-b font-semibold">Edit Product</div>
        
       <form id="editForm" method="POST" enctype="multipart/form-data" 
      class="p-6 overflow-y-auto space-y-5 text-sm">

    @csrf @method('PUT')

    <!-- PRODUCT NAME -->
    <div>
        <label class="block text-gray-600 mb-1">Product Name</label>
        <input id="edit_name" name="name"
               class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"
               required>
    </div>
    
    <!-- PRICE & DISCOUNT -->
    <div class="grid grid-cols-2 gap-4">

      <div>
            <label class="block text-gray-600 mb-1">Actual Price</label>
            <input id="edit_actual_price" name="actual_price" type="number" step="0.01"
                   class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                   required>
        </div>

          <div>
            <label class="block text-gray-600 mb-1">Discount (%)</label>
            <input id="edit_discount" name="discount" type="number" step="0.1"
                   class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                   required>
        </div>
      
    </div>

     <div>
            <label class="block text-gray-600 mb-1">Final Price</label>
            <input id="edit_price" name="price" type="number"
                   class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"
                   required>
        </div>
    
    <!-- STOCK -->
    <div>
        <label class="block text-gray-600 mb-1">Stock</label>
        <input id="edit_stock" name="stock" type="number"
               class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"
               required>
    </div>

    <!-- SHIPPING -->
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-gray-600 mb-1">Shipping Days</label>
            <input id="edit_shipping_days" name="shipping_days" type="number"
                   class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none">
        </div>

        <div>
            <label class="block text-gray-600 mb-1">Delivery Days</label>
            <input id="edit_delivery_days" name="delivery_days" type="number"
                   class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none">
        </div>
    </div>

    <!-- GST -->
    @if(Auth::guard('vendor')->check())
    <div>
        <label class="block text-gray-600 mb-1">GST (%)</label>
        <select name="gst_percentage" id="edit_gst_percentage"
                class="w-full border rounded-lg p-2 bg-white focus:ring-2 focus:ring-indigo-400 outline-none">
            <option value="">Select GST</option>
            <option value="0.00">0%</option>
            <option value="5.00">5%</option>
            <option value="12.00">12%</option>
            <option value="18.00">18%</option>
            <option value="28.00">28%</option>
        </select>
    </div>
    @endif

    <!-- CATEGORY -->
    <div>
        <label class="block text-gray-600 mb-1">Category</label>

        @if(Auth::guard('vendor')->check())
        <input type="text"
               class="w-full border rounded-lg p-2 bg-gray-100"
               id="edit_category_name" disabled>
        <input type="hidden" name="category_id" id="edit_category_id">
        @else
        <select id="edit_category_name"
                class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"></select>
        <input type="hidden" name="category_id" id="edit_category_id">
        @endif
    </div>

    <!-- SUB CATEGORY -->
    <div>
        <label class="block text-gray-600 mb-1">Sub Category</label>
        <select name="sub_cat_id" id="edit_sub_category_id"
                class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none">
            <option value="">Select Sub Category</option>
        </select>
    </div>

    <!-- STATUS -->
    <div>
        <label class="block text-gray-600 mb-1">Status</label>
        <select name="status" id="edit_status"
                class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none">
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
        </select>
    </div>

    <!-- DESCRIPTION -->
    <div>
        <label class="block text-gray-600 mb-1">Description</label>
        <textarea id="edit_desc" name="description" rows="3"
                  class="w-full border rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 outline-none"></textarea>
    </div>

    <!-- MAIN IMAGE -->
    <div>
        <label class="block text-gray-600 mb-1">Main Image</label>
        <div class="flex flex-col items-center gap-2">
            <img id="edit_image_preview"
                 class="h-32 rounded border hidden object-cover">
            <input type="file" name="image" accept="image/*"
                   onchange="previewImg(event, 'edit_image_preview')"
                   class="w-full border rounded-lg p-2 bg-white">
        </div>
    </div>

    <!-- SUB IMAGES -->
    <div>
        <label class="block text-gray-600 mb-1">Sub Images</label>

        <!-- EXISTING IMAGES SHOW -->
        <div id="edit_sub_images" class="flex flex-wrap gap-2 p-2 border rounded-lg bg-gray-50"></div>

        <!-- NEW IMAGE UPLOAD -->
        <input type="file" name="images[]" multiple
            class="w-full border rounded-lg p-2 mt-2 bg-white"
            onchange="previewMultipleImgs(event, 'edit_sub_images_preview')">

        <!-- PREVIEW -->
        <div id="edit_sub_images_preview" class="flex flex-wrap gap-2 mt-2"></div>
    </div>

    <!-- VARIANTS -->
    <div class="border rounded-xl p-4 bg-gray-50">
        <p class="text-gray-600 font-semibold mb-3">Variants (Size / Color)</p>

        <!-- SIZE -->
        <div class="mb-3">
            <label class="block text-gray-600 mb-1">Size</label>
            <div id="size_wrapper_edit" class="space-y-2"></div>

            <!-- ADD BUTTON -->
            <button type="button" onclick="addSizeFieldEdit()" 
                    class="mt-2 text-sm text-indigo-600">
                + Add Size
            </button>
        </div>

        <!-- COLOR -->
        <div>
            <label class="block text-gray-600 mb-1">Color</label>
            <div id="color_wrapper_edit" class="space-y-2"></div>

            <!-- ADD BUTTON -->
            <button type="button" onclick="addColorFieldEdit()" 
                    class="mt-2 text-sm text-indigo-600">
                + Add Color
            </button>
        </div>
    </div>

</form>

        <!-- BUTTONS -->
        <div class="px-6 py-4 border-t flex justify-end gap-2">
            <button onclick="closeModals()" class="px-4 py-2 border rounded-lg">Cancel</button>
            <button onclick="document.getElementById('editForm').submit()" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">Update</button>
        </div>
    </div>
</div>

<script>
    const categoriesData = @json($categories);

    const currentUser = {
        type: "{{ Auth::guard('vendor')->check() ? 'vendor' : 'admin' }}",
        vendorCategoryId: "{{ Auth::guard('vendor')->check() ? $vendor->category_id : '' }}",
        vendorCategoryName: "{{ Auth::guard('vendor')->check() ? $vendor->category : '' }}"
    };
</script>
@endsection
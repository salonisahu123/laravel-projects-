@extends('layouts.master')

@section('title')
   Business
@endsection

@section('css')
    <link href="{{ URL::asset('build/libs/quill/quill.core.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.bubble.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />
    
    <link href="{{ URL::asset('build/libs/quill/quill.snow.css') }}" rel="stylesheet" type="text/css" />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Edit Business Details
        @endslot
    @endcomponent



    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Business Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="live-preview">
                        <form action="{{ route('shop.update', $shop->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-3">
                                   <div class="col-lg-4">
    <div class="form-floating">
        <select class="form-select @error('category_id') is-invalid @enderror" id="categorySelect" name="category_id">
            <option value="">Choose category...</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $shop->category_id == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>
            @endforeach
        </select>
        <label for="categorySelect">Category</label>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    
    
</div>
<div id="extra-fields" style="display: none;">
    <div class="row">
        <!-- Government Name -->
        <div class="col-lg-4">
            <div class="form-floating">
                <input type="text" id="department_name" name="department_name" class="form-control @error('department_name') is-invalid @enderror" value="{{ old('department_name', $shop->department_name) }}">
                <label for="government_name">Department Name</label>
                @error('department_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Office Name -->
        <div class="col-lg-4">
            <div class="form-floating">
                <input type="text" id="office_name" name="office_name" class="form-control @error('office_name') is-invalid @enderror" value="{{ old('office_name', $shop->office_name) }}">
                <label for="office_name">Office Name</label>
                @error('office_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Officer Name -->
        <div class="col-lg-4">
            <div class="form-floating">
                <input type="text" id="officer_name" name="officer_name" class="form-control @error('officer_name') is-invalid @enderror" value="{{ old('officer_name', $shop->officer_name) }}">
                <label for="officer_name">Officer Name/Employee Name</label>
                @error('officer_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>


<div class="col-lg-4">
    <div class="form-floating">
        <select class="js-example-basic-single @error('subcategory_id') is-invalid @enderror" id="subcategorySelect" name="subcategory_id">
            <option value="">Choose Subcategory...</option>
        </select>
        @error('subcategory_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
                                <!-- Shop Owner Dropdown -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="js-example-basic-single @error('shop_owner_id') is-invalid @enderror" id="shopOwnerSelect" name="shop_owner_id">
                                            <option value="">Choose Business Owner...</option>
                                            @foreach($owner as $own)
                                                <option value="{{ $own->id }}" {{ $shop->shop_owner_id == $own->id ? 'selected' : '' }}>{{ $own->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('shop_owner_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Shop Name -->
                                <div class="col-lg-4" id="shopField">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('shop_name') is-invalid @enderror" id="shopNameInput" name="shop_name" placeholder="Enter shop name" value="{{ old('shop_name', $shop->shop_name) }}">
                                        <label for="shopNameInput" id="shopLabel">Business Name</label>
                                        @error('shop_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Shop Number -->
                                <div class="col-lg-4" id="shopNoField">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('shop_no') is-invalid @enderror" id="shopNoInput" name="shop_no" placeholder="Enter shop number" value="{{ old('shop_no', $shop->shop_no) }}">
                                        <label for="shopNoInput" id="shopNolabel">Business Number</label>
                                        @error('shop_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Area -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('area') is-invalid @enderror" id="areaInput" name="area" placeholder="Enter area name" value="{{ old('area', $shop->area) }}">
                                        <label for="areaInput">Area</label>
                                        @error('area')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- City -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="cityInput" name="city" placeholder="Enter city name" value="{{ old('city', $shop->city) }}">
                                        <label for="cityInput">City</label>
                                        @error('city')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- State Dropdown -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                      <select class="js-example-basic-single @error('state') is-invalid @enderror"  id="inputState" name="state"  >
                        <option value="{{$shop->state}}" selected>{{$shop->state}}</option>
                        <option value="Andra Pradesh">Andra Pradesh</option>
                        <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                        <option value="Assam">Assam</option>
                        <option value="Bihar">Bihar</option>
                        <option value="Chhattisgarh">Chhattisgarh</option>
                        <option value="Goa">Goa</option>
                        <option value="Gujarat">Gujarat</option>
                        <option value="Haryana">Haryana</option>
                        <option value="Himachal Pradesh">Himachal Pradesh</option>
                        <option value="Jammu and Kashmir">Jammu and Kashmir</option>
                        <option value="Jharkhand">Jharkhand</option>
                        <option value="Karnataka">Karnataka</option>
                        <option value="Kerala">Kerala</option>
                        <option value="Madya Pradesh">Madya Pradesh</option>
                        <option value="Maharashtra">Maharashtra</option>
                        <option value="Manipur">Manipur</option>
                        <option value="Meghalaya">Meghalaya</option>
                        <option value="Mizoram">Mizoram</option>
                        <option value="Nagaland">Nagaland</option>
                        <option value="Orissa">Orissa</option>
                        <option value="Punjab">Punjab</option>
                        <option value="Rajasthan">Rajasthan</option>
                        <option value="Sikkim">Sikkim</option>
                        <option value="Tamil Nadu">Tamil Nadu</option>
                        <option value="Telangana">Telangana</option>
                        <option value="Tripura">Tripura</option>
                        <option value="Uttaranchal">Uttaranchal</option>
                        <option value="Uttar Pradesh">Uttar Pradesh</option>
                        <option value="West Bengal">West Bengal</option>
                        <option disabled style="background-color:#aaa; color:#fff">UNION Territories</option>
                        <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
                        <option value="Chandigarh">Chandigarh</option>
                        <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
                        <option value="Daman and Diu">Daman and Diu</option>
                        <option value="Delhi">Delhi</option>
                        <option value="Lakshadeep">Lakshadeep</option>
                        <option value="Pondicherry">Pondicherry</option>
                      </select>
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- District Dropdown -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="js-example-basic-single @error('district') is-invalid @enderror" id="inputDistrict" name="district" >
                                         <option value="{{$shop->district}}" selected>{{$shop->district}}</option>
                                            <!-- Populate district options dynamically if required -->
                                        </select>
                                        @error('district')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Country Dropdown -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('country') is-invalid @enderror" id="countrySelect" name="country">
                                            <option value="india" {{ $shop->country == 'india' ? 'selected' : '' }}>India</option>
                                        </select>
                                        <label for="countrySelect">Country</label>
                                        @error('country')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Category Dropdown -->
                                <!--<div class="col-lg-4">-->
                                <!--    <div class="form-floating">-->
                                <!--        <select class="form-select @error('category_id') is-invalid @enderror" id="categorySelect" name="category_id">-->
                                <!--            <option value="">Choose category...</option>-->
                                <!--            @foreach($categories as $category)-->
                                <!--                <option value="{{ $category->id }}" {{ $shop->category_id == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>-->
                                <!--            @endforeach-->
                                <!--        </select>-->
                                <!--        <label for="categorySelect">Category</label>-->
                                <!--        @error('category_id')-->
                                <!--            <div class="invalid-feedback">{{ $message }}</div>-->
                                <!--        @enderror-->
                                <!--    </div>-->
                                <!--</div>-->
                            


                                <!-- Zip Code -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('zipcode') is-invalid @enderror" id="zipcodeInput" name="zipcode" placeholder="Enter zip code" value="{{ old('zipcode', $shop->zipcode) }}">
                                        <label for="zipcodeInput">Zip Code</label>
                                        @error('zipcode')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Shop Image -->
                                <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="file" class="form-control @error('shop_image') is-invalid @enderror" id="shopImageInput" name="shop_image" onchange="previewShopImage(event)">
                                    </div>
                                    <div class="mt-2">
                                        @if($shop->shop_image)
                                            <img src="{{ asset($shop->shop_image) }}" id="shopImagePreview" alt="Shop Image" class="img-thumbnail" style="width: 100px; height: 100px;">
                                        @else
                                            <img id="shopImagePreview" src="#" alt="Business Image" class="img-thumbnail d-none" style="width: 100px; height: 100px;">
                                        @endif
                                        @error('shop_image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                
                                 <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('email') is-invalid @enderror" id="shopemail" name="email" placeholder="Enter Email" value="{{ old('email', $shop->email) }}">
                                        <label for="shopemail">Email</label>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                 <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="number" class="form-control @error('mobile_no') is-invalid @enderror" id="shopmobile_no" name="mobile_no" placeholder="Enter number" value="{{ old('mobile_no', $shop->mobile_no) }}">
                                        <label for="shopmobile_no" id="contactNolabel"> Mobile Number</label>
                                        @error('mobile_no')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                 <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('website_link') is-invalid @enderror" id="shopwebsite_link" name="website_link" placeholder="Enter website link " value="{{ old('website_link', $shop->website_link) }}">
                                        <label for="shopNameInput">Website Link</label>
                                        @error('website_link')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                 <div class="col-lg-4">
                                    <div class="form-floating">
                                        <input type="text" class="form-control @error('google_map_link') is-invalid @enderror" id="shopgoogle_map_link" name="google_map_link" placeholder="Enter google map link" value="{{ old('google_map_link', $shop->google_map_link) }}">
                                        <label for="shopgoogle_map_link">Google Map link</label>
                                        @error('google_map_link')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>






                                <!-- Description -->
<div class="col-lg-12">
    <label for="descriptionTextarea">Description</label>
    <textarea id="descriptionTextarea" name="description" class="form-control">
        {!! old('description', $shop->description) !!}
    </textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<!-- Services -->
<div class="col-lg-12" style="display:none">
    <label for="servicesTextarea">Service</label>
    <textarea id="servicesTextarea" name="services" class="form-control">
        {!! old('services', $shop->services) !!}
    </textarea>
    @error('services')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>



 <div class="col-lg-12">
    <label>Catalogue Images</label>
    <div id="otherImagesContainer">
        <!-- Existing images will be populated here dynamically -->
    </div>
    <!--<div class="text-end">-->
    <!--    <button type="button" class="btn btn-success" id="addImageFieldBtn"><i class="fa fa-plus"></i> Add More</button>-->
    <!--</div>-->
</div>






                                <!-- Buttons -->
                                <div class="col-lg-12 text-end">
                                    <button type="button" class="btn btn-secondary" onclick="window.location.href='{{ route('shop.index') }}'">Back</button>
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/@ckeditor/ckeditor5-build-classic/build/ckeditor.js') }}"></script>
    <!-- <script src="{{ URL::asset('build/libs/quill/quill.min.js') }}"></script> -->
    <script src="{{ URL::asset('build/js/pages/form-editor.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script>

<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js" integrity="sha384-smHYKdLADwkXOn1EmN1qk/HfnUcbVRZyYmZ4qpPea6sjB/pTJ0euyQp0Mk8ck+5T" crossorigin="anonymous"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote.min.js"></script>
    
    .18/summernote.min.js"></script>
    
<!--select2 cdn-->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>
    
    
    <script>
//         document.addEventListener('DOMContentLoaded', function () {
//     const categorySelect = document.getElementById('categorySelect');
//     const extraFields = document.getElementById('extra-fields');

//     function toggleExtraFields() {
//         if (categorySelect.value === '6') { // Replace '6' with the category ID triggering extra fields
//             extraFields.style.display = 'block';
//         } else {
//             extraFields.style.display = 'none';
//         }
//     }

//     categorySelect.addEventListener('change', toggleExtraFields);
//     toggleExtraFields(); // Call once to set initial visibility
// });

    </script>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    // Get the category dropdown and the extra fields container
    const categorySelect = document.getElementById('categorySelect');
    const extraFields = document.getElementById('extra-fields');
    const shopNoField = document.getElementById('shopNoField');
    const shopNolabel = document.getElementById('shopNolabel');
    const contactNolabel = document.getElementById('contactNolabel');
    const shopField = document.getElementById('shopField');
    const shopLabel = document.getElementById('shopLabel');

    // Get pre-selected category ID from the backend
    const selectedCategoryId = "{{ $shop->category_id }}";

    // Function to handle category change
    function handleCategoryChange() {
        const categoryId = categorySelect.value;

        if (categoryId === '6') {
            extraFields.style.display = 'block';
            shopNoField.style.display = 'none'; 
            shopField.style.display = 'none';
        } else if (categoryId === '7') {
            extraFields.style.display = 'none'; 
            shopNoField.style.display = 'block'; 
            shopField.style.display = 'block';
            shopLabel.textContent = 'Shop Name';
            contactNolabel.textContent = 'Contact Number';
        } else if (categoryId === '8') {
            extraFields.style.display = 'none';
            shopNoField.style.display = 'block'; 
            shopField.style.display = 'block';
            shopLabel.textContent = 'Spot Name';
            contactNolabel.textContent = 'Contact Number';
        } else {
            extraFields.style.display = 'none';
        }
    }

    // Attach event listener for category change
    categorySelect.addEventListener('change', handleCategoryChange);

    // Set selected category if it exists (for edit page)
    if (selectedCategoryId) {
        categorySelect.value = selectedCategoryId;
    }

    // Trigger category change on page load for pre-selected values
    handleCategoryChange();
});
</script>

    
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
    // Get the category and subcategory select elements
    const categorySelect = document.getElementById('categorySelect');
    const subcategorySelect = document.getElementById('subcategorySelect');
    const selectedSubcategoryId = '{{ old('subcategory_id', $shop->subcategory_id) }}'; // Get selected subcategory id from backend or old input

    // Event listener for category change
    categorySelect.addEventListener('change', function () {
        const categoryId = categorySelect.value;

        // Clear existing subcategory options
        subcategorySelect.innerHTML = '<option value="">Choose Subcategory...</option>';

        // If no category is selected, return
        if (!categoryId) {
            return;
        }

        // Make an AJAX request to fetch subcategories based on the selected category
        fetch(`/api/subcategories-by-cat/${categoryId}`)
            .then(response => response.json())
            .then(data => {
                if (data.length > 0) {
                    // Loop through the subcategories and append to the subcategory select
                    data.forEach(subcategory => {
                        const option = document.createElement('option');
                        option.value = subcategory.id;
                        option.textContent = subcategory.subcategory_name;

                        // If the subcategory is the selected one (for editing), set it as selected
                        if (subcategory.id == selectedSubcategoryId) {
                            option.selected = true;
                        }

                        subcategorySelect.appendChild(option);
                    });
                } else {
                    // If no subcategories, add a placeholder
                    const option = document.createElement('option');
                    option.value = "";
                    option.textContent = "No subcategories available";
                    subcategorySelect.appendChild(option);
                }
            })
            .catch(error => {
                console.error('Error fetching subcategories:', error);
            });
    });

    // Trigger category change event on page load to load subcategories if already selected category is set
    if (categorySelect.value) {
        categorySelect.dispatchEvent(new Event('change'));
    }
});

    </script>
    <script>
// document.addEventListener('DOMContentLoaded', function () {
//     const otherImagesContainer = document.getElementById('otherImagesContainer');
//     const addImageFieldBtn = document.getElementById('addImageFieldBtn');

//     // Laravel Backend: Fetch existing catalogue images
//     const shopImages = {
//         @for ($i = 0; $i < 5; $i++)
//             "catlog_{{ $i }}": "{{ $shop->{'catlog_' . $i} ? asset($shop->{'catlog_' . $i}) : '' }}",
//         @endfor
//     };

//     let imageIndex = Object.keys(shopImages).filter(key => shopImages[key]).length; // Count only non-empty values

//     // Function to add new image field
//     function addNewImageField(index, imageUrl = '') {
//         if (index > 4) return; // Allow max 5 fields

//         const newField = document.createElement('div');
//         newField.classList.add('row', 'align-items-center', 'mb-3');

//         newField.innerHTML = `
//             <div class="col-lg-10">
//                 <div class="form-floating">
//                     <input type="file" class="form-control other-image-input" name="catlog_${index}">
//                     <label>Upload Image</label>
//                 </div>
//                 <div class="mt-2">
//                     <img class="img-thumbnail other-image-preview ${imageUrl ? '' : 'd-none'}" 
//                          style="width: 100px; height: 100px;" 
//                          src="${imageUrl}" 
//                          alt="Other Image Preview">
//                 </div>
//             </div>
//             <div class="col-lg-2">
//                 <button type="button" class="btn btn-danger remove-image-btn" data-index="${index}">-</button>
//             </div>
//         `;

//         otherImagesContainer.appendChild(newField);
//     }

//     // Ensure all 5 fields exist (populate existing images, leave empty for null)
//     for (let i = 0; i < 5; i++) {
//         addNewImageField(i, shopImages[`catlog_${i}`] || '');
//     }

//     // Add new image field dynamically
//     addImageFieldBtn.addEventListener('click', function () {
//         if (imageIndex < 5) {
//             addNewImageField(imageIndex);
//             imageIndex++;
//         } else {
//             alert("You can only upload up to 5 catalogue images.");
//         }
//     });

//     // Remove image field
//     otherImagesContainer.addEventListener('click', function (e) {
//         if (e.target.classList.contains('remove-image-btn')) {
//             const row = e.target.closest('.row');
//             row.querySelector('.other-image-input').value = ''; // Clear file input
//             row.querySelector('.other-image-preview').src = '';
//             row.querySelector('.other-image-preview').classList.add('d-none');
//         }
//     });

//     // Preview image when selected
//     otherImagesContainer.addEventListener('change', function (e) {
//         if (e.target.classList.contains('other-image-input')) {
//             const input = e.target;
//             const preview = input.closest('.col-lg-10').querySelector('.other-image-preview');

//             if (input.files && input.files[0]) {
//                 const reader = new FileReader();
//                 reader.onload = function (event) {
//                     preview.src = event.target.result;
//                     preview.classList.remove('d-none');
//                 };
//                 reader.readAsDataURL(input.files[0]);
//             } else {
//                 preview.src = '';
//                 preview.classList.add('d-none');
//             }
//         }
//     });
// });
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const otherImagesContainer = document.getElementById('otherImagesContainer');
    const addImageFieldBtn = document.getElementById('addImageFieldBtn');

    // Laravel Backend: Fetch existing catalogue images
    const shopImages = {
        @for ($i = 0; $i < 5; $i++)
            "catlog_{{ $i }}": "{{ $shop->{'catlog_' . $i} ? asset($shop->{'catlog_' . $i}) : '' }}",
        @endfor
    };

    let imageIndex = Object.keys(shopImages).filter(key => shopImages[key]).length; // Count only non-empty values

    // Function to add new image field
    function addNewImageField(index, imageUrl = '') {
        if (index > 4) return; // Allow max 5 fields

        const newField = document.createElement('div');
        newField.classList.add('row', 'align-items-center', 'mb-3');

        newField.innerHTML = `
            <div class="col-lg-10">
                <div class="form-floating">
                    <input type="file" class="form-control other-image-input" name="catlog_${index}">
                    <label>Upload Image</label>
                </div>
                <input type="hidden" name="existing_catlog_${index}" value="${imageUrl}">
                <div class="mt-2">
                    <img class="img-thumbnail other-image-preview ${imageUrl ? '' : 'd-none'}" 
                         style="width: 100px; height: 100px;" 
                         src="${imageUrl}" 
                         alt="Other Image Preview">
                </div>
            </div>
            <div class="col-lg-2">
                 <button type="button" class="btn btn-danger remove-image-btn" data-index="${index}">-</button>
            </div>
        `;

        otherImagesContainer.appendChild(newField);
    }

    // Ensure all 5 fields exist (populate existing images, leave empty for null)
    for (let i = 0; i < 5; i++) {
        addNewImageField(i, shopImages[`catlog_${i}`] || '');
    }

    // Add new image field dynamically
    addImageFieldBtn.addEventListener('click', function () {
        if (imageIndex < 5) {
            addNewImageField(imageIndex);
            imageIndex++;
        } else {
            alert("You can only upload up to 5 catalogue images.");
        }
    });

    // Remove image field
    otherImagesContainer.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-image-btn')) {
            const row = e.target.closest('.row');
            row.querySelector('.other-image-input').value = ''; // Clear file input
            row.querySelector('.other-image-preview').src = '';
            row.querySelector('.other-image-preview').classList.add('d-none');
            row.querySelector('input[type="hidden"]').value = ''; // Clear hidden field
        }
    });

    // Preview image when selected
    otherImagesContainer.addEventListener('change', function (e) {
        if (e.target.classList.contains('other-image-input')) {
            const input = e.target;
            const preview = input.closest('.col-lg-10').querySelector('.other-image-preview');
            const hiddenInput = input.closest('.col-lg-10').querySelector('input[type="hidden"]');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    preview.src = event.target.result;
                    preview.classList.remove('d-none');
                    hiddenInput.value = ''; // Clear hidden input as a new file is uploaded
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = hiddenInput.value; // Restore old image if input is cleared
                if (!hiddenInput.value) {
                    preview.classList.add('d-none');
                }
            }
        }
    });
});
</script>

    <script>



//     document.addEventListener('DOMContentLoaded', function () {
//         const otherImagesContainer = document.getElementById('otherImagesContainer');
//         const addImageFieldBtn = document.getElementById('addImageFieldBtn');
//         let imageIndex = @json(count($shop_others)); // Start index from the count of existing images

//         // Add new image field
//         addImageFieldBtn.addEventListener('click', function () {
//             const newField = document.createElement('div');
//             newField.classList.add('row', 'align-items-center', 'mb-3');
            
//             newField.innerHTML = `
//                 <div class="col-lg-10">
//                     <div class="form-floating">
//                         <input type="file" class="form-control other-image-input" name="other_images[${imageIndex}]" placeholder="Upload Image">
//                     </div>
//                     <div class="mt-2">
//                         <img class="img-thumbnail other-image-preview d-none" style="width: 100px; height: 100px;" alt="Other Image Preview">
//                     </div>
//                 </div>
//                 <div class="col-lg-2">
//                     <button type="button" class="btn btn-danger remove-image-btn" data-index="${imageIndex}">-</button>
//                 </div>
//             `;
            
//             // Increment the index for the next input
//             imageIndex++;

//             otherImagesContainer.appendChild(newField);
//         });

//         // Remove image field
//         otherImagesContainer.addEventListener('click', function (e) {
//             if (e.target.classList.contains('remove-image-btn')) {
//                 const imageId = e.target.getAttribute('data-image-id');
//                 const index = e.target.getAttribute('data-index');
//                 if (imageId) {
//                     // API call to delete the image
//                     deleteImage(imageId);
//                 }

//                 // Remove the field from the form
//                 e.target.closest('.row').remove();
//             }
//         });

//         // Preview image for "Other Images"
//         otherImagesContainer.addEventListener('change', function (e) {
//             if (e.target.classList.contains('other-image-input')) {
//                 const input = e.target;
//                 const preview = input.closest('.col-lg-10').querySelector('.other-image-preview');

//                 if (input.files && input.files[0]) {
//                     const reader = new FileReader();
//                     reader.onload = function (event) {
//                         preview.src = event.target.result;
//                         preview.classList.remove('d-none');
//                     };
//                     reader.readAsDataURL(input.files[0]);
//                 } else {
//                     preview.src = '';
//                     preview.classList.add('d-none');
//                 }
//             }
//         });
        
//         function deleteImage(imageId) {
//             fetch(`https://etiop.acttconnect.com/shopotherimages/${imageId}`, {
//     method: 'DELETE',
//     headers: {
//         'Content-Type': 'application/json',
//         'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
//     },
// })
// .then(response => response.json())
// .then(data => {
//     if (data.success) {
//         alert('Image deleted successfully');
//     } else {
//         alert('Failed to delete image');
//     }
// })
// .catch(error => console.error('Error deleting image:', error));

// }

//     });
</script>
   <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 300, // Set editor height
                toolbar: [
                    // Customize the toolbar
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['table', ['table']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview', 'help']]
                ]
            });
        });
    </script>


<script>
 function previewShopImage(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('shopImagePreview');
                output.src = reader.result;
                output.classList.remove('d-none');
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
    <script>
        var AndraPradesh = ["Anantapur","Chittoor","East Godavari","Guntur","Kadapa","Krishna","Kurnool","Prakasam","Nellore","Srikakulam","Visakhapatnam","Vizianagaram","West Godavari"];
var ArunachalPradesh = ["Anjaw","Changlang","Dibang Valley","East Kameng","East Siang","Kra Daadi","Kurung Kumey","Lohit","Longding","Lower Dibang Valley","Lower Subansiri","Namsai","Papum Pare","Siang","Tawang","Tirap","Upper Siang","Upper Subansiri","West Kameng","West Siang","Itanagar"];
var Assam = ["Baksa","Barpeta","Biswanath","Bongaigaon","Cachar","Charaideo","Chirang","Darrang","Dhemaji","Dhubri","Dibrugarh","Goalpara","Golaghat","Hailakandi","Hojai","Jorhat","Kamrup Metropolitan","Kamrup (Rural)","Karbi Anglong","Karimganj","Kokrajhar","Lakhimpur","Majuli","Morigaon","Nagaon","Nalbari","Dima Hasao","Sivasagar","Sonitpur","South Salmara Mankachar","Tinsukia","Udalguri","West Karbi Anglong"];
var Bihar = ["Araria","Arwal","Aurangabad","Banka","Begusarai","Bhagalpur","Bhojpur","Buxar","Darbhanga","East Champaran","Gaya","Gopalganj","Jamui","Jehanabad","Kaimur","Katihar","Khagaria","Kishanganj","Lakhisarai","Madhepura","Madhubani","Munger","Muzaffarpur","Nalanda","Nawada","Patna","Purnia","Rohtas","Saharsa","Samastipur","Saran","Sheikhpura","Sheohar","Sitamarhi","Siwan","Supaul","Vaishali","West Champaran"];
var Chhattisgarh = ["Balod","Baloda Bazar","Balrampur","Bastar","Bemetara","Bijapur","Bilaspur","Dantewada","Dhamtari","Durg","Gariaband","Janjgir Champa","Jashpur","Kabirdham","Kanker","Kondagaon","Korba","Koriya","Mahasamund","Mungeli","Narayanpur","Raigarh","Raipur","Rajnandgaon","Sukma","Surajpur","Surguja"];
var Goa = ["North Goa","South Goa"];
var Gujarat = ["Ahmedabad","Amreli","Anand","Aravalli","Banaskantha","Bharuch","Bhavnagar","Botad","Chhota Udaipur","Dahod","Dang","Devbhoomi Dwarka","Gandhinagar","Gir Somnath","Jamnagar","Junagadh","Kheda","Kutch","Mahisagar","Mehsana","Morbi","Narmada","Navsari","Panchmahal","Patan","Porbandar","Rajkot","Sabarkantha","Surat","Surendranagar","Tapi","Vadodara","Valsad"];
var Haryana = ["Ambala","Bhiwani","Charkhi Dadri","Faridabad","Fatehabad","Gurugram","Hisar","Jhajjar","Jind","Kaithal","Karnal","Kurukshetra","Mahendragarh","Mewat","Palwal","Panchkula","Panipat","Rewari","Rohtak","Sirsa","Sonipat","Yamunanagar"];
var HimachalPradesh = ["Bilaspur","Chamba","Hamirpur","Kangra","Kinnaur","Kullu","Lahaul Spiti","Mandi","Shimla","Sirmaur","Solan","Una"];
var JammuKashmir = ["Anantnag","Bandipora","Baramulla","Budgam","Doda","Ganderbal","Jammu","Kargil","Kathua","Kishtwar","Kulgam","Kupwara","Leh","Poonch","Pulwama","Rajouri","Ramban","Reasi","Samba","Shopian","Srinagar","Udhampur"];
var Jharkhand = ["Bokaro","Chatra","Deoghar","Dhanbad","Dumka","East Singhbhum","Garhwa","Giridih","Godda","Gumla","Hazaribagh","Jamtara","Khunti","Koderma","Latehar","Lohardaga","Pakur","Palamu","Ramgarh","Ranchi","Sahebganj","Seraikela Kharsawan","Simdega","West Singhbhum"];
var Karnataka = ["Bagalkot","Bangalore Rural","Bangalore Urban","Belgaum","Bellary","Bidar","Vijayapura","Chamarajanagar","Chikkaballapur","Chikkamagaluru","Chitradurga","Dakshina Kannada","Davanagere","Dharwad","Gadag","Gulbarga","Hassan","Haveri","Kodagu","Kolar","Koppal","Mandya","Mysore","Raichur","Ramanagara","Shimoga","Tumkur","Udupi","Uttara Kannada","Yadgir"];
var Kerala = ["Alappuzha","Ernakulam","Idukki","Kannur","Kasaragod","Kollam","Kottayam","Kozhikode","Malappuram","Palakkad","Pathanamthitta","Thiruvananthapuram","Thrissur","Wayanad"];
var MadhyaPradesh = ["Agar Malwa","Alirajpur","Anuppur","Ashoknagar","Balaghat","Barwani","Betul","Bhind","Bhopal","Burhanpur","Chhatarpur","Chhindwara","Damoh","Datia","Dewas","Dhar","Dindori","Guna","Gwalior","Harda","Hoshangabad","Indore","Jabalpur","Jhabua","Katni","Khandwa","Khargone","Mandla","Mandsaur","Morena","Narsinghpur","Neemuch","Panna","Raisen","Rajgarh","Ratlam","Rewa","Sagar","Satna",
"Sehore","Seoni","Shahdol","Shajapur","Sheopur","Shivpuri","Sidhi","Singrauli","Tikamgarh","Ujjain","Umaria","Vidisha"];
var Maharashtra = ["Ahmednagar","Akola","Amravati","Aurangabad","Beed","Bhandara","Buldhana","Chandrapur","Dhule","Gadchiroli","Gondia","Hingoli","Jalgaon","Jalna","Kolhapur","Latur","Mumbai City","Mumbai Suburban","Nagpur","Nanded","Nandurbar","Nashik","Osmanabad","Palghar","Parbhani","Pune","Raigad","Ratnagiri","Sangli","Satara","Sindhudurg","Solapur","Thane","Wardha","Washim","Yavatmal"];
var Manipur = ["Bishnupur","Chandel","Churachandpur","Imphal East","Imphal West","Jiribam","Kakching","Kamjong","Kangpokpi","Noney","Pherzawl","Senapati","Tamenglong","Tengnoupal","Thoubal","Ukhrul"];
var Meghalaya = ["East Garo Hills","East Jaintia Hills","East Khasi Hills","North Garo Hills","Ri Bhoi","South Garo Hills","South West Garo Hills","South West Khasi Hills","West Garo Hills","West Jaintia Hills","West Khasi Hills"];
var Mizoram = ["Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip","Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip"];
var Nagaland = ["Dimapur","Kiphire","Kohima","Longleng","Mokokchung","Mon","Peren","Phek","Tuensang","Wokha","Zunheboto"];
var Odisha = ["Angul","Balangir","Balasore","Bargarh","Bhadrak","Boudh","Cuttack","Debagarh","Dhenkanal","Gajapati","Ganjam","Jagatsinghpur","Jajpur","Jharsuguda","Kalahandi","Kandhamal","Kendrapara","Kendujhar","Khordha","Koraput","Malkangiri","Mayurbhanj","Nabarangpur","Nayagarh","Nuapada","Puri","Rayagada","Sambalpur","Subarnapur","Sundergarh"];
var Punjab = ["Amritsar","Barnala","Bathinda","Faridkot","Fatehgarh Sahib","Fazilka","Firozpur","Gurdaspur","Hoshiarpur","Jalandhar","Kapurthala","Ludhiana","Mansa","Moga","Mohali","Muktsar","Pathankot","Patiala","Rupnagar","Sangrur","Shaheed Bhagat Singh Nagar","Tarn Taran"];
var Rajasthan = ["Ajmer","Alwar","Banswara","Baran","Barmer","Bharatpur","Bhilwara","Bikaner","Bundi","Chittorgarh","Churu","Dausa","Dholpur","Dungarpur","Ganganagar","Hanumangarh","Jaipur","Jaisalmer","Jalore","Jhalawar","Jhunjhunu","Jodhpur","Karauli","Kota","Nagaur","Pali","Pratapgarh","Rajsamand","Sawai Madhopur","Sikar","Sirohi","Tonk","Udaipur"];
var Sikkim = ["East Sikkim","North Sikkim","South Sikkim","West Sikkim"];
var TamilNadu = ["Ariyalur","Chennai","Coimbatore","Cuddalore","Dharmapuri","Dindigul","Erode","Kanchipuram","Kanyakumari","Karur","Krishnagiri","Madurai","Nagapattinam","Namakkal","Nilgiris","Perambalur","Pudukkottai","Ramanathapuram","Salem","Sivaganga","Thanjavur","Theni","Thoothukudi","Tiruchirappalli","Tirunelveli","Tiruppur","Tiruvallur","Tiruvannamalai","Tiruvarur","Vellore","Viluppuram","Virudhunagar"];
var Telangana = ["Adilabad","Bhadradri Kothagudem","Hyderabad","Jagtial","Jangaon","Jayashankar","Jogulamba","Kamareddy","Karimnagar","Khammam","Komaram Bheem","Mahabubabad","Mahbubnagar","Mancherial","Medak","Medchal","Nagarkurnool","Nalgonda","Nirmal","Nizamabad","Peddapalli","Rajanna Sircilla","Ranga Reddy","Sangareddy","Siddipet","Suryapet","Vikarabad","Wanaparthy","Warangal Rural","Warangal Urban","Yadadri Bhuvanagiri"];
var Tripura = ["Dhalai","Gomati","Khowai","North Tripura","Sepahijala","South Tripura","Unakoti","West Tripura"];
var UttarPradesh = ["Agra","Aligarh","Allahabad","Ambedkar Nagar","Amethi","Amroha","Auraiya","Azamgarh","Baghpat","Bahraich","Ballia","Balrampur","Banda","Barabanki","Bareilly","Basti","Bhadohi","Bijnor","Budaun","Bulandshahr","Chandauli","Chitrakoot","Deoria","Etah","Etawah","Faizabad","Farrukhabad","Fatehpur","Firozabad","Gautam Buddha Nagar","Ghaziabad","Ghazipur","Gonda","Gorakhpur","Hamirpur","Hapur","Hardoi","Hathras","Jalaun","Jaunpur","Jhansi","Kannauj","Kanpur Dehat","Kanpur Nagar","Kasganj","Kaushambi","Kheri","Kushinagar","Lalitpur","Lucknow","Maharajganj","Mahoba","Mainpuri","Mathura","Mau","Meerut","Mirzapur","Moradabad","Muzaffarnagar","Pilibhit","Pratapgarh","Raebareli","Rampur","Saharanpur","Sambhal","Sant Kabir Nagar","Shahjahanpur","Shamli","Shravasti","Siddharthnagar","Sitapur","Sonbhadra","Sultanpur","Unnao","Varanasi"];
var Uttarakhand  = ["Almora","Bageshwar","Chamoli","Champawat","Dehradun","Haridwar","Nainital","Pauri","Pithoragarh","Rudraprayag","Tehri","Udham Singh Nagar","Uttarkashi"];
var WestBengal = ["Alipurduar","Bankura","Birbhum","Cooch Behar","Dakshin Dinajpur","Darjeeling","Hooghly","Howrah","Jalpaiguri","Jhargram","Kalimpong","Kolkata","Malda","Murshidabad","Nadia","North 24 Parganas","Paschim Bardhaman","Paschim Medinipur","Purba Bardhaman","Purba Medinipur","Purulia","South 24 Parganas","Uttar Dinajpur"];
var AndamanNicobar = ["Nicobar","North Middle Andaman","South Andaman"];
var Chandigarh = ["Chandigarh"];
var DadraHaveli = ["Dadra Nagar Haveli"];
var DamanDiu = ["Daman","Diu"];
var Delhi = ["Central Delhi","East Delhi","New Delhi","North Delhi","North East Delhi","North West Delhi","Shahdara","South Delhi","South East Delhi","South West Delhi","West Delhi"];
var Lakshadweep = ["Lakshadweep"];
var Puducherry = ["Karaikal","Mahe","Puducherry","Yanam"];


$("#inputState").change(function(){
  var StateSelected = $(this).val();
  var optionsList;
  var htmlString = "";

  switch (StateSelected) {
    case "Andra Pradesh":
        optionsList = AndraPradesh;
        break;
    case "Arunachal Pradesh":
        optionsList = ArunachalPradesh;
        break;
    case "Assam":
        optionsList = Assam;
        break;
    case "Bihar":
        optionsList = Bihar;
        break;
    case "Chhattisgarh":
        optionsList = Chhattisgarh;
        break;
    case "Goa":
        optionsList = Goa;
        break;
    case  "Gujarat":
        optionsList = Gujarat;
        break;
    case "Haryana":
        optionsList = Haryana;
        break;
    case "Himachal Pradesh":
        optionsList = HimachalPradesh;
        break;
    case "Jammu and Kashmir":
        optionsList = JammuKashmir;
        break;
    case "Jharkhand":
        optionsList = Jharkhand;
        break;
    case  "Karnataka":
        optionsList = Karnataka;
        break;
    case "Kerala":
        optionsList = Kerala;
        break;
    case  "Madya Pradesh":
        optionsList = MadhyaPradesh;
        break;
    case "Maharashtra":
        optionsList = Maharashtra;
        break;
    case  "Manipur":
        optionsList = Manipur;
        break;
    case "Meghalaya":
        optionsList = Meghalaya ;
        break;
    case  "Mizoram":
        optionsList = Mizoram;
        break;
    case "Nagaland":
        optionsList = Nagaland;
        break;
    case  "Orissa":
        optionsList = Orissa;
        break;
    case "Punjab":
        optionsList = Punjab;
        break;
    case  "Rajasthan":
        optionsList = Rajasthan;
        break;
    case "Sikkim":
        optionsList = Sikkim;
        break;
    case  "Tamil Nadu":
        optionsList = TamilNadu;
        break;
    case  "Telangana":
        optionsList = Telangana;
        break;
    case "Tripura":
        optionsList = Tripura ;
        break;
    case  "Uttaranchal":
        optionsList = Uttaranchal;
        break;
    case  "Uttar Pradesh":
        optionsList = UttarPradesh;
        break;
    case "West Bengal":
        optionsList = WestBengal;
        break;
    case  "Andaman and Nicobar Islands":
        optionsList = AndamanNicobar;
        break;
    case "Chandigarh":
        optionsList = Chandigarh;
        break;
    case  "Dadar and Nagar Haveli":
        optionsList = DadraHaveli;
        break;
    case "Daman and Diu":
        optionsList = DamanDiu;
        break;
    case  "Delhi":
        optionsList = Delhi;
        break;
    case "Lakshadeep":
        optionsList = Lakshadeep ;
        break;
    case  "Pondicherry":
        optionsList = Pondicherry;
        break;
}


  for(var i = 0; i < optionsList.length; i++){
    htmlString = htmlString+"<option value='"+ optionsList[i] +"'>"+ optionsList[i] +"</option>";
  }
  $("#inputDistrict").html(htmlString);

});
        </script>
@endsection
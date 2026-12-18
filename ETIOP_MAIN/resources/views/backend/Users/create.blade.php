@extends('layouts.master')

@section('title')
@lang('translation.form-layouts')
@endsection

@section('content')
@component('components.breadcrumb')
@slot('li_1')
Forms
@endslot
@slot('title')
Add User Details
@endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">User Details</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="live-preview">
                    <form action="{{ route('userall.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="is_admin" value="user">
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="firstnamefloatingInput" name="name" placeholder="Enter your first name"
                                        value="{{ old('name') }}">
                                    <label for="firstnamefloatingInput">First Name</label>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                        id="lastnamefloatingInput" name="last_name" placeholder="Enter your last name"
                                        value="{{ old('last_name') }}">
                                    <label for="lastnamefloatingInput">Last Name</label>
                                    @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                        id="emailfloatingInput" name="email" placeholder="Enter your email"
                                        value="{{ old('email') }}">
                                    <label for="emailfloatingInput">Email Address</label>
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('mobile_number') is-invalid @enderror"
                                        id="cityfloatingInput" name="mobile_number"
                                        placeholder="Enter your mobile number" value="{{ old('mobile_number') }}">
                                    <label for="cityfloatingInput">Mobile Number</label>
                                    @error('mobile_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>



                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <select class="form-select @error('gender') is-invalid @enderror" id="genderSelect"
                                        name="gender">
                                        <option value="">Choose...</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male
                                        </option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female
                                        </option>
                                        <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other
                                        </option>
                                    </select>
                                    <label for="genderSelect">Gender</label>
                                    @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                              <!--<div class="col-lg-4">-->
                              <!--      <div class="form-floating">-->
                              <!--          <select class="form-select @error('category_id') is-invalid @enderror" id="categorySelect" name="category_id">-->
                              <!--              <option value="">Choose category...</option>-->
                              <!--              @foreach($categories as $category)-->
                              <!--                  <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>-->
                              <!--              @endforeach-->
                              <!--          </select>-->
                              <!--          <label for="categorySelect">Category</label>-->
                              <!--          @error('category_id')-->
                              <!--              <div class="invalid-feedback">{{ $message }}</div>-->
                              <!--          @enderror-->
                              <!--      </div>-->
                              <!--  </div>-->
                            <!--<div class="col-lg-4">-->
                            <!--    <div class="form-floating">-->
                            <!--        <input type="date" class="form-control @error('dob') is-invalid @enderror"-->
                            <!--            id="dobInput" name="dob" placeholder="Date of birth" value="{{ old('dob') }}">-->
                            <!--        <label for="dobInput">Date of Birth</label>-->
                            <!--        @error('dob')-->
                            <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                            <!--        @enderror-->
                            <!--    </div>-->
                            <!--</div>-->
                            <!--<div class="col-lg-4">-->
                            <!--    <div class="form-floating">-->
                            <!--        <input type="text" class="form-control @error('addhar') is-invalid @enderror"-->
                            <!--            id="aadharInput" name="addhar" placeholder="Aadhar Card Number"-->
                            <!--            value="{{ old('addhar') }}">-->
                            <!--        <label for="aadharInput">Aadhar Card Number</label>-->
                            <!--        @error('addhar')-->
                            <!--        <div class="invalid-feedback">{{ $message }}</div>-->
                            <!--        @enderror-->
                            <!--    </div>-->
                            <!--</div>-->

                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('address') is-invalid @enderror"
                                        id="addressInput" name="address" placeholder="Address"
                                        value="{{ old('address') }}">
                                    <label for="addressInput">Address</label>
                                    @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                      <!--        <div class="col-lg-4">-->
                      <!--              <div class="form-floating">-->
                      <!--                <select class="form-select @error('state') is-invalid @enderror"  id="inputState" name="state">-->
                      <!--  <option value="SelectState">Select State</option>-->
                      <!--  <option value="Andra Pradesh">Andra Pradesh</option>-->
                      <!--  <option value="Arunachal Pradesh">Arunachal Pradesh</option>-->
                      <!--  <option value="Assam">Assam</option>-->
                      <!--  <option value="Bihar">Bihar</option>-->
                      <!--  <option value="Chhattisgarh">Chhattisgarh</option>-->
                      <!--  <option value="Goa">Goa</option>-->
                      <!--  <option value="Gujarat">Gujarat</option>-->
                      <!--  <option value="Haryana">Haryana</option>-->
                      <!--  <option value="Himachal Pradesh">Himachal Pradesh</option>-->
                      <!--  <option value="Jammu and Kashmir">Jammu and Kashmir</option>-->
                      <!--  <option value="Jharkhand">Jharkhand</option>-->
                      <!--  <option value="Karnataka">Karnataka</option>-->
                      <!--  <option value="Kerala">Kerala</option>-->
                      <!--  <option value="Madya Pradesh">Madya Pradesh</option>-->
                      <!--  <option value="Maharashtra">Maharashtra</option>-->
                      <!--  <option value="Manipur">Manipur</option>-->
                      <!--  <option value="Meghalaya">Meghalaya</option>-->
                      <!--  <option value="Mizoram">Mizoram</option>-->
                      <!--  <option value="Nagaland">Nagaland</option>-->
                      <!--  <option value="Orissa">Orissa</option>-->
                      <!--  <option value="Punjab">Punjab</option>-->
                      <!--  <option value="Rajasthan">Rajasthan</option>-->
                      <!--  <option value="Sikkim">Sikkim</option>-->
                      <!--  <option value="Tamil Nadu">Tamil Nadu</option>-->
                      <!--  <option value="Telangana">Telangana</option>-->
                      <!--  <option value="Tripura">Tripura</option>-->
                      <!--  <option value="Uttaranchal">Uttaranchal</option>-->
                      <!--  <option value="Uttar Pradesh">Uttar Pradesh</option>-->
                      <!--  <option value="West Bengal">West Bengal</option>-->
                      <!--  <option disabled style="background-color:#aaa; color:#fff">UNION Territories</option>-->
                      <!--  <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>-->
                      <!--  <option value="Chandigarh">Chandigarh</option>-->
                      <!--  <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>-->
                      <!--  <option value="Daman and Diu">Daman and Diu</option>-->
                      <!--  <option value="Delhi">Delhi</option>-->
                      <!--  <option value="Lakshadeep">Lakshadeep</option>-->
                      <!--  <option value="Pondicherry">Pondicherry</option>-->
                      <!--</select>-->
                      <!--                  <label for="stateSelect">State</label>-->
                      <!--                  @error('state')-->
                      <!--                      <div class="invalid-feedback">{{ $message }}</div>-->
                      <!--                  @enderror-->
                      <!--              </div>-->
                      <!--          </div>-->
<div class="col-lg-4">
                                    <div class="form-floating">
                                      <select class="form-select @error('state') is-invalid @enderror"  id="inputState" name="state">
                        <option value="">Select State</option>
                        <option value="AndraPradesh" {{ (old('state') == "AndraPradesh" ) ? 'selected' : '' }} >Andra Pradesh</option>
                        <option value="ArunachalPradesh" {{ (old('state') == "ArunachalPradesh" ) ? 'selected' : '' }}>Arunachal Pradesh</option>
                        <option value="Assam" {{ (old('state') == "Assam" ) ? 'selected' : '' }}>Assam</option>
                        <option value="Bihar" {{ (old('state') == "Bihar" ) ? 'selected' : '' }}>Bihar</option>
                        <option value="Chhattisgarh" {{ (old('state') == "Chhattisgarh" ) ? 'selected' : '' }}>Chhattisgarh</option>
                        <option value="Goa" {{ (old('state') == "Goa" ) ? 'selected' : '' }}>Goa</option>
                        <option value="Gujarat" {{ (old('state') == "Gujarat" ) ? 'selected' : '' }}>Gujarat</option>
                        <option value="Haryana" {{ (old('state') == "Haryana" ) ? 'selected' : '' }}>Haryana</option>
                        <option value="HimachalPradesh" {{ (old('state') == "HimachalPradesh" ) ? 'selected' : '' }}>Himachal Pradesh</option>
                        <option value="JammuKashmir" {{ (old('state') == "JammuKashmir" ) ? 'selected' : '' }}>Jammu and Kashmir</option>
                        <option value="Jharkhand" {{ (old('state') == "Jharkhand" ) ? 'selected' : '' }}>Jharkhand</option>
                        <option value="Karnataka" {{ (old('state') == "Karnataka" ) ? 'selected' : '' }}>Karnataka</option>
                        <option value="Kerala" {{ (old('state') == "Kerala" ) ? 'selected' : '' }}>Kerala</option>
                        <option value="MadhyaPradesh" {{ (old('state') == "MadhyaPradesh" ) ? 'selected' : '' }}>Madya Pradesh</option>
                        <option value="Maharashtra" {{ (old('state') == "Maharashtra" ) ? 'selected' : '' }}>Maharashtra</option>
                        <option value="Manipur" {{ (old('state') == "Manipur" ) ? 'selected' : '' }}>Manipur</option>
                        <option value="Meghalaya" {{ (old('state') == "Meghalaya" ) ? 'selected' : '' }}>Meghalaya</option>
                        <option value="Mizoram" {{ (old('state') == "Mizoram" ) ? 'selected' : '' }}>Mizoram</option>
                        <option value="Nagaland" {{ (old('state') == "Nagaland" ) ? 'selected' : '' }}>Nagaland</option>
                        <option value="Orissa" {{ (old('state') == "Orissa" ) ? 'selected' : '' }}>Orissa</option>
                        <option value="Punjab" {{ (old('state') == "Punjab" ) ? 'selected' : '' }}>Punjab</option>
                        <option value="Rajasthan" {{ (old('state') == "Rajasthan" ) ? 'selected' : '' }}>Rajasthan</option>
                        <option value="Sikkim" {{ (old('state') == "Sikkim" ) ? 'selected' : '' }}>Sikkim</option>
                        <option value="TamilNadu" {{ (old('state') == "Tamil Nadu" ) ? 'selected' : '' }}>Tamil Nadu</option>
                        <option value="Telangana" {{ (old('state') == "Telangana" ) ? 'selected' : '' }}>Telangana</option>
                        <option value="Tripura" {{ (old('state') == "Tripura" ) ? 'selected' : '' }}>Tripura</option>
                        <option value="Uttaranchal" {{ (old('state') == "Uttaranchal" ) ? 'selected' : '' }}>Uttaranchal</option>
                        <option value="UttarPradesh" {{ (old('state') == "Uttar Pradesh" ) ? 'selected' : '' }}>Uttar Pradesh</option>
                        <option value="WestBengal" {{ (old('state') == "WestBengal" ) ? 'selected' : '' }}>West Bengal</option>
                        <option disabled style="background-color:#aaa; color:#fff">UNION Territories</option>
                        <option value="AndamanNicobar" {{ (old('state') == "AndamanNicobar" ) ? 'selected' : '' }}>Andaman and Nicobar Islands</option>
                        <option value="Chandigarh" {{ (old('state') == "Chandigarh" ) ? 'selected' : '' }}>Chandigarh</option>
                        <option value="DadraHaveli" {{ (old('state') == "DadraHaveli" ) ? 'selected' : '' }}>Dadar and Nagar Haveli</option>
                        <option value="DamanDiu" {{ (old('state') == "DamanDiu" ) ? 'selected' : '' }}>Daman and Diu</option>
                        <option value="Delhi" {{ (old('state') == "Delhi" ) ? 'selected' : '' }}>Delhi</option>
                        <option value="Lakshadweep" {{ (old('state') == "Lakshadweep" ) ? 'selected' : '' }}>Lakshadeep</option>
                        <option value="Pondicherry" {{ (old('state') == "Pondicherry" ) ? 'selected' : '' }}>Pondicherry</option>
                      </select>
                                        <label for="stateSelect">State</label>
                                        @error('state')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                  <!-- State Dropdown -->
                                  
                                 <div class="col-lg-4">
                                 <div class="form-floating">
                                 <select class="form-control @error('district') is-invalid @enderror" id="inputDistrict" name="district">
                                 <option value="">-- select one -- </option>
                                 </select>

                                 <label for="districtInput">District</label>
                                        @error('district')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            <div class="col-lg-4">
                                <div class="form-floating">
                                    <input type="file" class="form-control @error('avatar') is-invalid @enderror"
                                        id="profileImageInput" name="avatar" placeholder="Profile Image"
                                        onchange="previewProfileImage(event)">
                                          <label for="profileImageInput">profile pic</label>
                                </div>
                                <div class="mt-2">
                                    <img id="profileImagePreview" src="#" alt="Profile Image"
                                        class="img-thumbnail d-none" style="width: 100px; height: 100px;">
                                    @error('avatar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                          <div class="col-lg-4">
    <div class="form-floating position-relative">
        <input type="password" class="form-control @error('password') is-invalid @enderror" id="passwordInput" name="password" placeholder="Enter your password" >
        <label for="passwordInput">Password</label>
        <button type="button" class="btn btn-outline-secondary position-absolute end-0 top-50 translate-middle-y" id="togglePassword" style="right: 10px;">
            <i class="fa fa-eye" id="eyeIcon"></i>
        </button>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="col-lg-4">
    <div class="form-floating position-relative">
        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="confirmPasswordInput" name="password_confirmation" placeholder="Confirm password" >
        <label for="confirmPasswordInput">Confirwm Password</label>
        <button type="button" class="btn btn-outline-secondary position-absolute end-0 top-50 translate-middle-y" id="toggleConfirmPassword" style="right: 10px;">
            <i class="fa fa-eye" id="eyeIcon"></i>
        </button>
        @error('password_confirmation')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<!-- Include FontAwesome CDN in your head tag for the eye icon -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function () {
        var passwordInput = document.getElementById('passwordInput');
        var eyeIcon = document.getElementById('eyeIcon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    });

    document.getElementById('toggleConfirmPassword').addEventListener('click', function () {
        var confirmPasswordInput = document.getElementById('confirmPasswordInput');
        var eyeIconConfirm = document.getElementById('eyeIcon');
        if (confirmPasswordInput.type === 'password') {
            confirmPasswordInput.type = 'text';
            eyeIconConfirm.classList.remove('fa-eye');
            eyeIconConfirm.classList.add('fa-eye-slash');
        } else {
            confirmPasswordInput.type = 'password';
            eyeIconConfirm.classList.remove('fa-eye-slash');
            eyeIconConfirm.classList.add('fa-eye');
        }
    });
</script>

</div>


                            <div class="col-lg-12">
                                <div class="text-end">
                                    <button type="button" class="btn btn-secondary"
                                        onclick="window.location.href='{{ route('userall.index') }}'">Back</button>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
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
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>

<script>
function previewProfileImage(event) {
    var reader = new FileReader();
    reader.onload = function() {
        var output = document.getElementById('profileImagePreview');
        output.src = reader.result;
        output.classList.remove('d-none');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
<script>
var districts = {
"AndraPradesh" :["Anantapur","Chittoor","East Godavari","Guntur","Kadapa","Krishna","Kurnool","Prakasam","Nellore","Srikakulam","Visakhapatnam","Vizianagaram","West Godavari"],
"ArunachalPradesh" :["Anjaw","Changlang","Dibang Valley","East Kameng","East Siang","Kra Daadi","Kurung Kumey","Lohit","Longding","Lower Dibang Valley","Lower Subansiri","Namsai","Papum Pare","Siang","Tawang","Tirap","Upper Siang","Upper Subansiri","West Kameng","West Siang","Itanagar"],
"Assam" : ["Baksa","Barpeta","Biswanath","Bongaigaon","Cachar","Charaideo","Chirang","Darrang","Dhemaji","Dhubri","Dibrugarh","Goalpara","Golaghat","Hailakandi","Hojai","Jorhat","Kamrup Metropolitan","Kamrup (Rural)","Karbi Anglong","Karimganj","Kokrajhar","Lakhimpur","Majuli","Morigaon","Nagaon","Nalbari","Dima Hasao","Sivasagar","Sonitpur","South Salmara Mankachar","Tinsukia","Udalguri","West Karbi Anglong"],
"Bihar" : ["Araria","Arwal","Aurangabad","Banka","Begusarai","Bhagalpur","Bhojpur","Buxar","Darbhanga","East Champaran","Gaya","Gopalganj","Jamui","Jehanabad","Kaimur","Katihar","Khagaria","Kishanganj","Lakhisarai","Madhepura","Madhubani","Munger","Muzaffarpur","Nalanda","Nawada","Patna","Purnia","Rohtas","Saharsa","Samastipur","Saran","Sheikhpura","Sheohar","Sitamarhi","Siwan","Supaul","Vaishali","West Champaran"],
"Chhattisgarh" : ["Balod","Baloda Bazar","Balrampur","Bastar","Bemetara","Bijapur","Bilaspur","Dantewada","Dhamtari","Durg","Gariaband","Janjgir Champa","Jashpur","Kabirdham","Kanker","Kondagaon","Korba","Koriya","Mahasamund","Mungeli","Narayanpur","Raigarh","Raipur","Rajnandgaon","Sukma","Surajpur","Surguja"],
"Goa" : ["North Goa","South Goa"],
"Gujarat" : ["Ahmedabad","Amreli","Anand","Aravalli","Banaskantha","Bharuch","Bhavnagar","Botad","Chhota Udaipur","Dahod","Dang","Devbhoomi Dwarka","Gandhinagar","Gir Somnath","Jamnagar","Junagadh","Kheda","Kutch","Mahisagar","Mehsana","Morbi","Narmada","Navsari","Panchmahal","Patan","Porbandar","Rajkot","Sabarkantha","Surat","Surendranagar","Tapi","Vadodara","Valsad"],
"Haryana" : ["Ambala","Bhiwani","Charkhi Dadri","Faridabad","Fatehabad","Gurugram","Hisar","Jhajjar","Jind","Kaithal","Karnal","Kurukshetra","Mahendragarh","Mewat","Palwal","Panchkula","Panipat","Rewari","Rohtak","Sirsa","Sonipat","Yamunanagar"],
"HimachalPradesh" : ["Bilaspur","Chamba","Hamirpur","Kangra","Kinnaur","Kullu","Lahaul Spiti","Mandi","Shimla","Sirmaur","Solan","Una"],
"JammuKashmir" : ["Anantnag","Bandipora","Baramulla","Budgam","Doda","Ganderbal","Jammu","Kargil","Kathua","Kishtwar","Kulgam","Kupwara","Leh","Poonch","Pulwama","Rajouri","Ramban","Reasi","Samba","Shopian","Srinagar","Udhampur"],
"Jharkhand" : ["Bokaro","Chatra","Deoghar","Dhanbad","Dumka","East Singhbhum","Garhwa","Giridih","Godda","Gumla","Hazaribagh","Jamtara","Khunti","Koderma","Latehar","Lohardaga","Pakur","Palamu","Ramgarh","Ranchi","Sahebganj","Seraikela Kharsawan","Simdega","West Singhbhum"],
"Karnataka" : ["Bagalkot","Bangalore Rural","Bangalore Urban","Belgaum","Bellary","Bidar","Vijayapura","Chamarajanagar","Chikkaballapur","Chikkamagaluru","Chitradurga","Dakshina Kannada","Davanagere","Dharwad","Gadag","Gulbarga","Hassan","Haveri","Kodagu","Kolar","Koppal","Mandya","Mysore","Raichur","Ramanagara","Shimoga","Tumkur","Udupi","Uttara Kannada","Yadgir"],
"Kerala" : ["Alappuzha","Ernakulam","Idukki","Kannur","Kasaragod","Kollam","Kottayam","Kozhikode","Malappuram","Palakkad","Pathanamthitta","Thiruvananthapuram","Thrissur","Wayanad"],
"MadhyaPradesh" : ["Agar Malwa","Alirajpur","Anuppur","Ashoknagar","Balaghat","Barwani","Betul","Bhind","Bhopal","Burhanpur","Chhatarpur","Chhindwara","Damoh","Datia","Dewas","Dhar","Dindori","Guna","Gwalior","Harda","Hoshangabad","Indore","Jabalpur","Jhabua","Katni","Khandwa","Khargone","Mandla","Mandsaur","Morena","Narsinghpur","Neemuch","Panna","Raisen","Rajgarh","Ratlam","Rewa","Sagar","Satna",
     "Sehore","Seoni","Shahdol","Shajapur","Sheopur","Shivpuri","Sidhi","Singrauli","Tikamgarh","Ujjain","Umaria","Vidisha"],
"Maharashtra" : ["Ahmednagar","Akola","Amravati","Aurangabad","Beed","Bhandara","Buldhana","Chandrapur","Dhule","Gadchiroli","Gondia","Hingoli","Jalgaon","Jalna","Kolhapur","Latur","Mumbai City","Mumbai Suburban","Nagpur","Nanded","Nandurbar","Nashik","Osmanabad","Palghar","Parbhani","Pune","Raigad","Ratnagiri","Sangli","Satara","Sindhudurg","Solapur","Thane","Wardha","Washim","Yavatmal"],
"Manipur" : ["Bishnupur","Chandel","Churachandpur","Imphal East","Imphal West","Jiribam","Kakching","Kamjong","Kangpokpi","Noney","Pherzawl","Senapati","Tamenglong","Tengnoupal","Thoubal","Ukhrul"],
"Meghalaya" : ["East Garo Hills","East Jaintia Hills","East Khasi Hills","North Garo Hills","Ri Bhoi","South Garo Hills","South West Garo Hills","South West Khasi Hills","West Garo Hills","West Jaintia Hills","West Khasi Hills"],
"Mizoram" : ["Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip","Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip"],
"Nagaland" : ["Dimapur","Kiphire","Kohima","Longleng","Mokokchung","Mon","Peren","Phek","Tuensang","Wokha","Zunheboto"],
"Odisha" :  ["Angul","Balangir","Balasore","Bargarh","Bhadrak","Boudh","Cuttack","Debagarh","Dhenkanal","Gajapati","Ganjam","Jagatsinghpur","Jajpur","Jharsuguda","Kalahandi","Kandhamal","Kendrapara","Kendujhar","Khordha","Koraput","Malkangiri","Mayurbhanj","Nabarangpur","Nayagarh","Nuapada","Puri","Rayagada","Sambalpur","Subarnapur","Sundergarh"],
"Punjab" : ["Amritsar","Barnala","Bathinda","Faridkot","Fatehgarh Sahib","Fazilka","Firozpur","Gurdaspur","Hoshiarpur","Jalandhar","Kapurthala","Ludhiana","Mansa","Moga","Mohali","Muktsar","Pathankot","Patiala","Rupnagar","Sangrur","Shaheed Bhagat Singh Nagar","Tarn Taran"],
"Rajasthan" : ["Ajmer","Alwar","Banswara","Baran","Barmer","Bharatpur","Bhilwara","Bikaner","Bundi","Chittorgarh","Churu","Dausa","Dholpur","Dungarpur","Ganganagar","Hanumangarh","Jaipur","Jaisalmer","Jalore","Jhalawar","Jhunjhunu","Jodhpur","Karauli","Kota","Nagaur","Pali","Pratapgarh","Rajsamand","Sawai Madhopur","Sikar","Sirohi","Tonk","Udaipur"],
"Sikkim" : ["East Sikkim","North Sikkim","South Sikkim","West Sikkim"],
"TamilNadu" : ["Ariyalur","Chennai","Coimbatore","Cuddalore","Dharmapuri","Dindigul","Erode","Kanchipuram","Kanyakumari","Karur","Krishnagiri","Madurai","Nagapattinam","Namakkal","Nilgiris","Perambalur","Pudukkottai","Ramanathapuram","Salem","Sivaganga","Thanjavur","Theni","Thoothukudi","Tiruchirappalli","Tirunelveli","Tiruppur","Tiruvallur","Tiruvannamalai","Tiruvarur","Vellore","Viluppuram","Virudhunagar"],
"Telangana" : ["Adilabad","Bhadradri Kothagudem","Hyderabad","Jagtial","Jangaon","Jayashankar","Jogulamba","Kamareddy","Karimnagar","Khammam","Komaram Bheem","Mahabubabad","Mahbubnagar","Mancherial","Medak","Medchal","Nagarkurnool","Nalgonda","Nirmal","Nizamabad","Peddapalli","Rajanna Sircilla","Ranga Reddy","Sangareddy","Siddipet","Suryapet","Vikarabad","Wanaparthy","Warangal Rural","Warangal Urban","Yadadri Bhuvanagiri"],
"Tripura" : ["Dhalai","Gomati","Khowai","North Tripura","Sepahijala","South Tripura","Unakoti","West Tripura"],
"UttarPradesh"  : ["Agra","Aligarh","Allahabad","Ambedkar Nagar","Amethi","Amroha","Auraiya","Azamgarh","Baghpat","Bahraich","Ballia","Balrampur","Banda","Barabanki","Bareilly","Basti","Bhadohi","Bijnor","Budaun","Bulandshahr","Chandauli","Chitrakoot","Deoria","Etah","Etawah","Faizabad","Farrukhabad","Fatehpur","Firozabad","Gautam Buddha Nagar","Ghaziabad","Ghazipur","Gonda","Gorakhpur","Hamirpur","Hapur","Hardoi","Hathras","Jalaun","Jaunpur","Jhansi","Kannauj","Kanpur Dehat","Kanpur Nagar","Kasganj","Kaushambi","Kheri","Kushinagar","Lalitpur","Lucknow","Maharajganj","Mahoba","Mainpuri","Mathura","Mau","Meerut","Mirzapur","Moradabad","Muzaffarnagar","Pilibhit","Pratapgarh","Raebareli","Rampur","Saharanpur","Sambhal","Sant Kabir Nagar","Shahjahanpur","Shamli","Shravasti","Siddharthnagar","Sitapur","Sonbhadra","Sultanpur","Unnao","Varanasi"],
"Uttarakhand"  : ["Almora","Bageshwar","Chamoli","Champawat","Dehradun","Haridwar","Nainital","Pauri","Pithoragarh","Rudraprayag","Tehri","Udham Singh Nagar","Uttarkashi"],
"WestBengal" : ["Alipurduar","Bankura","Birbhum","Cooch Behar","Dakshin Dinajpur","Darjeeling","Hooghly","Howrah","Jalpaiguri","Jhargram","Kalimpong","Kolkata","Malda","Murshidabad","Nadia","North 24 Parganas","Paschim Bardhaman","Paschim Medinipur","Purba Bardhaman","Purba Medinipur","Purulia","South 24 Parganas","Uttar Dinajpur"],
"AndamanNicobar" : ["Nicobar","North Middle Andaman","South Andaman"],
"Chandigarh" : ["Chandigarh"],
"DadraHaveli" : ["Dadra Nagar Haveli"],
"DamanDiu" : ["Daman","Diu"],
"Delhi" : ["Central Delhi","East Delhi","New Delhi","North Delhi","North East Delhi","North West Delhi","Shahdara","South Delhi","South East Delhi","South West Delhi","West Delhi"],
"Lakshadweep" : ["Lakshadweep"],
"Puducherry" : ["Karaikal","Mahe","Puducherry","Yanam"],

}
      


document.addEventListener("DOMContentLoaded", function() {
        var stateSelect = document.getElementById("inputState");
        var districtSelect = document.getElementById("inputDistrict");

        function populateDistricts(selectedState, selectedDistrict = null) {
            districtSelect.innerHTML = '<option value="">-- select one --</option>';
            if (selectedState in districts) {
                districts[selectedState].forEach(function(district) {
                    var option = new Option(district, district);
                    if (selectedDistrict && district === selectedDistrict) {
                        option.selected = true;
                    }
                    districtSelect.add(option);
                });
            }
        }

        // Load districts on page load (for old values)
        var selectedState = stateSelect.value;
        var selectedDistrict = "{{ old('district', isset($user) ? $user->district : '') }}";
        if (selectedState) {
            populateDistricts(selectedState, selectedDistrict);
        }

        // Update districts when state changes
        stateSelect.addEventListener("change", function() {
            populateDistricts(this.value);
        });
    });
        </script>
 <script>
//         var AndraPradesh = ["Anantapur","Chittoor","East Godavari","Guntur","Kadapa","Krishna","Kurnool","Prakasam","Nellore","Srikakulam","Visakhapatnam","Vizianagaram","West Godavari"];
// var ArunachalPradesh = ["Anjaw","Changlang","Dibang Valley","East Kameng","East Siang","Kra Daadi","Kurung Kumey","Lohit","Longding","Lower Dibang Valley","Lower Subansiri","Namsai","Papum Pare","Siang","Tawang","Tirap","Upper Siang","Upper Subansiri","West Kameng","West Siang","Itanagar"];
// var Assam = ["Baksa","Barpeta","Biswanath","Bongaigaon","Cachar","Charaideo","Chirang","Darrang","Dhemaji","Dhubri","Dibrugarh","Goalpara","Golaghat","Hailakandi","Hojai","Jorhat","Kamrup Metropolitan","Kamrup (Rural)","Karbi Anglong","Karimganj","Kokrajhar","Lakhimpur","Majuli","Morigaon","Nagaon","Nalbari","Dima Hasao","Sivasagar","Sonitpur","South Salmara Mankachar","Tinsukia","Udalguri","West Karbi Anglong"];
// var Bihar = ["Araria","Arwal","Aurangabad","Banka","Begusarai","Bhagalpur","Bhojpur","Buxar","Darbhanga","East Champaran","Gaya","Gopalganj","Jamui","Jehanabad","Kaimur","Katihar","Khagaria","Kishanganj","Lakhisarai","Madhepura","Madhubani","Munger","Muzaffarpur","Nalanda","Nawada","Patna","Purnia","Rohtas","Saharsa","Samastipur","Saran","Sheikhpura","Sheohar","Sitamarhi","Siwan","Supaul","Vaishali","West Champaran"];
// var Chhattisgarh = ["Balod","Baloda Bazar","Balrampur","Bastar","Bemetara","Bijapur","Bilaspur","Dantewada","Dhamtari","Durg","Gariaband","Janjgir Champa","Jashpur","Kabirdham","Kanker","Kondagaon","Korba","Koriya","Mahasamund","Mungeli","Narayanpur","Raigarh","Raipur","Rajnandgaon","Sukma","Surajpur","Surguja"];
// var Goa = ["North Goa","South Goa"];
// var Gujarat = ["Ahmedabad","Amreli","Anand","Aravalli","Banaskantha","Bharuch","Bhavnagar","Botad","Chhota Udaipur","Dahod","Dang","Devbhoomi Dwarka","Gandhinagar","Gir Somnath","Jamnagar","Junagadh","Kheda","Kutch","Mahisagar","Mehsana","Morbi","Narmada","Navsari","Panchmahal","Patan","Porbandar","Rajkot","Sabarkantha","Surat","Surendranagar","Tapi","Vadodara","Valsad"];
// var Haryana = ["Ambala","Bhiwani","Charkhi Dadri","Faridabad","Fatehabad","Gurugram","Hisar","Jhajjar","Jind","Kaithal","Karnal","Kurukshetra","Mahendragarh","Mewat","Palwal","Panchkula","Panipat","Rewari","Rohtak","Sirsa","Sonipat","Yamunanagar"];
// var HimachalPradesh = ["Bilaspur","Chamba","Hamirpur","Kangra","Kinnaur","Kullu","Lahaul Spiti","Mandi","Shimla","Sirmaur","Solan","Una"];
// var JammuKashmir = ["Anantnag","Bandipora","Baramulla","Budgam","Doda","Ganderbal","Jammu","Kargil","Kathua","Kishtwar","Kulgam","Kupwara","Leh","Poonch","Pulwama","Rajouri","Ramban","Reasi","Samba","Shopian","Srinagar","Udhampur"];
// var Jharkhand = ["Bokaro","Chatra","Deoghar","Dhanbad","Dumka","East Singhbhum","Garhwa","Giridih","Godda","Gumla","Hazaribagh","Jamtara","Khunti","Koderma","Latehar","Lohardaga","Pakur","Palamu","Ramgarh","Ranchi","Sahebganj","Seraikela Kharsawan","Simdega","West Singhbhum"];
// var Karnataka = ["Bagalkot","Bangalore Rural","Bangalore Urban","Belgaum","Bellary","Bidar","Vijayapura","Chamarajanagar","Chikkaballapur","Chikkamagaluru","Chitradurga","Dakshina Kannada","Davanagere","Dharwad","Gadag","Gulbarga","Hassan","Haveri","Kodagu","Kolar","Koppal","Mandya","Mysore","Raichur","Ramanagara","Shimoga","Tumkur","Udupi","Uttara Kannada","Yadgir"];
// var Kerala = ["Alappuzha","Ernakulam","Idukki","Kannur","Kasaragod","Kollam","Kottayam","Kozhikode","Malappuram","Palakkad","Pathanamthitta","Thiruvananthapuram","Thrissur","Wayanad"];
// var MadhyaPradesh = ["Agar Malwa","Alirajpur","Anuppur","Ashoknagar","Balaghat","Barwani","Betul","Bhind","Bhopal","Burhanpur","Chhatarpur","Chhindwara","Damoh","Datia","Dewas","Dhar","Dindori","Guna","Gwalior","Harda","Hoshangabad","Indore","Jabalpur","Jhabua","Katni","Khandwa","Khargone","Mandla","Mandsaur","Morena","Narsinghpur","Neemuch","Panna","Raisen","Rajgarh","Ratlam","Rewa","Sagar","Satna",
// "Sehore","Seoni","Shahdol","Shajapur","Sheopur","Shivpuri","Sidhi","Singrauli","Tikamgarh","Ujjain","Umaria","Vidisha"];
// var Maharashtra = ["Ahmednagar","Akola","Amravati","Aurangabad","Beed","Bhandara","Buldhana","Chandrapur","Dhule","Gadchiroli","Gondia","Hingoli","Jalgaon","Jalna","Kolhapur","Latur","Mumbai City","Mumbai Suburban","Nagpur","Nanded","Nandurbar","Nashik","Osmanabad","Palghar","Parbhani","Pune","Raigad","Ratnagiri","Sangli","Satara","Sindhudurg","Solapur","Thane","Wardha","Washim","Yavatmal"];
// var Manipur = ["Bishnupur","Chandel","Churachandpur","Imphal East","Imphal West","Jiribam","Kakching","Kamjong","Kangpokpi","Noney","Pherzawl","Senapati","Tamenglong","Tengnoupal","Thoubal","Ukhrul"];
// var Meghalaya = ["East Garo Hills","East Jaintia Hills","East Khasi Hills","North Garo Hills","Ri Bhoi","South Garo Hills","South West Garo Hills","South West Khasi Hills","West Garo Hills","West Jaintia Hills","West Khasi Hills"];
// var Mizoram = ["Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip","Aizawl","Champhai","Kolasib","Lawngtlai","Lunglei","Mamit","Saiha","Serchhip"];
// var Nagaland = ["Dimapur","Kiphire","Kohima","Longleng","Mokokchung","Mon","Peren","Phek","Tuensang","Wokha","Zunheboto"];
// var Odisha = ["Angul","Balangir","Balasore","Bargarh","Bhadrak","Boudh","Cuttack","Debagarh","Dhenkanal","Gajapati","Ganjam","Jagatsinghpur","Jajpur","Jharsuguda","Kalahandi","Kandhamal","Kendrapara","Kendujhar","Khordha","Koraput","Malkangiri","Mayurbhanj","Nabarangpur","Nayagarh","Nuapada","Puri","Rayagada","Sambalpur","Subarnapur","Sundergarh"];
// var Punjab = ["Amritsar","Barnala","Bathinda","Faridkot","Fatehgarh Sahib","Fazilka","Firozpur","Gurdaspur","Hoshiarpur","Jalandhar","Kapurthala","Ludhiana","Mansa","Moga","Mohali","Muktsar","Pathankot","Patiala","Rupnagar","Sangrur","Shaheed Bhagat Singh Nagar","Tarn Taran"];
// var Rajasthan = ["Ajmer","Alwar","Banswara","Baran","Barmer","Bharatpur","Bhilwara","Bikaner","Bundi","Chittorgarh","Churu","Dausa","Dholpur","Dungarpur","Ganganagar","Hanumangarh","Jaipur","Jaisalmer","Jalore","Jhalawar","Jhunjhunu","Jodhpur","Karauli","Kota","Nagaur","Pali","Pratapgarh","Rajsamand","Sawai Madhopur","Sikar","Sirohi","Tonk","Udaipur"];
// var Sikkim = ["East Sikkim","North Sikkim","South Sikkim","West Sikkim"];
// var TamilNadu = ["Ariyalur","Chennai","Coimbatore","Cuddalore","Dharmapuri","Dindigul","Erode","Kanchipuram","Kanyakumari","Karur","Krishnagiri","Madurai","Nagapattinam","Namakkal","Nilgiris","Perambalur","Pudukkottai","Ramanathapuram","Salem","Sivaganga","Thanjavur","Theni","Thoothukudi","Tiruchirappalli","Tirunelveli","Tiruppur","Tiruvallur","Tiruvannamalai","Tiruvarur","Vellore","Viluppuram","Virudhunagar"];
// var Telangana = ["Adilabad","Bhadradri Kothagudem","Hyderabad","Jagtial","Jangaon","Jayashankar","Jogulamba","Kamareddy","Karimnagar","Khammam","Komaram Bheem","Mahabubabad","Mahbubnagar","Mancherial","Medak","Medchal","Nagarkurnool","Nalgonda","Nirmal","Nizamabad","Peddapalli","Rajanna Sircilla","Ranga Reddy","Sangareddy","Siddipet","Suryapet","Vikarabad","Wanaparthy","Warangal Rural","Warangal Urban","Yadadri Bhuvanagiri"];
// var Tripura = ["Dhalai","Gomati","Khowai","North Tripura","Sepahijala","South Tripura","Unakoti","West Tripura"];
// var UttarPradesh = ["Agra","Aligarh","Allahabad","Ambedkar Nagar","Amethi","Amroha","Auraiya","Azamgarh","Baghpat","Bahraich","Ballia","Balrampur","Banda","Barabanki","Bareilly","Basti","Bhadohi","Bijnor","Budaun","Bulandshahr","Chandauli","Chitrakoot","Deoria","Etah","Etawah","Faizabad","Farrukhabad","Fatehpur","Firozabad","Gautam Buddha Nagar","Ghaziabad","Ghazipur","Gonda","Gorakhpur","Hamirpur","Hapur","Hardoi","Hathras","Jalaun","Jaunpur","Jhansi","Kannauj","Kanpur Dehat","Kanpur Nagar","Kasganj","Kaushambi","Kheri","Kushinagar","Lalitpur","Lucknow","Maharajganj","Mahoba","Mainpuri","Mathura","Mau","Meerut","Mirzapur","Moradabad","Muzaffarnagar","Pilibhit","Pratapgarh","Raebareli","Rampur","Saharanpur","Sambhal","Sant Kabir Nagar","Shahjahanpur","Shamli","Shravasti","Siddharthnagar","Sitapur","Sonbhadra","Sultanpur","Unnao","Varanasi"];
// var Uttarakhand  = ["Almora","Bageshwar","Chamoli","Champawat","Dehradun","Haridwar","Nainital","Pauri","Pithoragarh","Rudraprayag","Tehri","Udham Singh Nagar","Uttarkashi"];
// var WestBengal = ["Alipurduar","Bankura","Birbhum","Cooch Behar","Dakshin Dinajpur","Darjeeling","Hooghly","Howrah","Jalpaiguri","Jhargram","Kalimpong","Kolkata","Malda","Murshidabad","Nadia","North 24 Parganas","Paschim Bardhaman","Paschim Medinipur","Purba Bardhaman","Purba Medinipur","Purulia","South 24 Parganas","Uttar Dinajpur"];
// var AndamanNicobar = ["Nicobar","North Middle Andaman","South Andaman"];
// var Chandigarh = ["Chandigarh"];
// var DadraHaveli = ["Dadra Nagar Haveli"];
// var DamanDiu = ["Daman","Diu"];
// var Delhi = ["Central Delhi","East Delhi","New Delhi","North Delhi","North East Delhi","North West Delhi","Shahdara","South Delhi","South East Delhi","South West Delhi","West Delhi"];
// var Lakshadweep = ["Lakshadweep"];
// var Puducherry = ["Karaikal","Mahe","Puducherry","Yanam"];


// $("#inputState").change(function(){
//   var StateSelected = $(this).val();
//   var optionsList;
//   var htmlString = "";

//   switch (StateSelected) {
//     case "Andra Pradesh":
//         optionsList = AndraPradesh;
//         break;
//     case "Arunachal Pradesh":
//         optionsList = ArunachalPradesh;
//         break;
//     case "Assam":
//         optionsList = Assam;
//         break;
//     case "Bihar":
//         optionsList = Bihar;
//         break;
//     case "Chhattisgarh":
//         optionsList = Chhattisgarh;
//         break;
//     case "Goa":
//         optionsList = Goa;
//         break;
//     case  "Gujarat":
//         optionsList = Gujarat;
//         break;
//     case "Haryana":
//         optionsList = Haryana;
//         break;
//     case "Himachal Pradesh":
//         optionsList = HimachalPradesh;
//         break;
//     case "Jammu and Kashmir":
//         optionsList = JammuKashmir;
//         break;
//     case "Jharkhand":
//         optionsList = Jharkhand;
//         break;
//     case  "Karnataka":
//         optionsList = Karnataka;
//         break;
//     case "Kerala":
//         optionsList = Kerala;
//         break;
//     case  "Madya Pradesh":
//         optionsList = MadhyaPradesh;
//         break;
//     case "Maharashtra":
//         optionsList = Maharashtra;
//         break;
//     case  "Manipur":
//         optionsList = Manipur;
//         break;
//     case "Meghalaya":
//         optionsList = Meghalaya ;
//         break;
//     case  "Mizoram":
//         optionsList = Mizoram;
//         break;
//     case "Nagaland":
//         optionsList = Nagaland;
//         break;
//     case  "Orissa":
//         optionsList = Orissa;
//         break;
//     case "Punjab":
//         optionsList = Punjab;
//         break;
//     case  "Rajasthan":
//         optionsList = Rajasthan;
//         break;
//     case "Sikkim":
//         optionsList = Sikkim;
//         break;
//     case  "Tamil Nadu":
//         optionsList = TamilNadu;
//         break;
//     case  "Telangana":
//         optionsList = Telangana;
//         break;
//     case "Tripura":
//         optionsList = Tripura ;
//         break;
//     case  "Uttaranchal":
//         optionsList = Uttaranchal;
//         break;
//     case  "Uttar Pradesh":
//         optionsList = UttarPradesh;
//         break;
//     case "West Bengal":
//         optionsList = WestBengal;
//         break;
//     case  "Andaman and Nicobar Islands":
//         optionsList = AndamanNicobar;
//         break;
//     case "Chandigarh":
//         optionsList = Chandigarh;
//         break;
//     case  "Dadar and Nagar Haveli":
//         optionsList = DadraHaveli;
//         break;
//     case "Daman and Diu":
//         optionsList = DamanDiu;
//         break;
//     case  "Delhi":
//         optionsList = Delhi;
//         break;
//     case "Lakshadeep":
//         optionsList = Lakshadeep ;
//         break;
//     case  "Pondicherry":
//         optionsList = Pondicherry;
//         break;
// }


//   for(var i = 0; i < optionsList.length; i++){
//     htmlString = htmlString+"<option value='"+ optionsList[i] +"'>"+ optionsList[i] +"</option>";
//   }
//   $("#inputDistrict").html(htmlString);

// });
//         </script>
@endsection
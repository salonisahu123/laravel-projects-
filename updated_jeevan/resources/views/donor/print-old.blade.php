<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Card</title>
   <style>
       body {
    font-family: Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    margin: 0;
    background-color: #f4f4f4; /* Light background for context */
}
/* Wrapper to hold the details and blood group in the same row */
.details-and-blood-group-wrapper {
    display: flex;
    justify-content: space-between; /* Pushes the blood group to the right */
    align-items: flex-start; /* Aligns content to the top */
    margin-bottom: 10px;
}

/* Adjust donor-details to take up most of the space */
.donor-details {
    /* Kept existing styles, but we need to set its width */
    width: 65%; 
    display: flex; /* Override grid to flex for simpler stacking */
    flex-direction: column; 
    gap: 2px;
    font-size: 12px;
    margin-bottom: 0; /* Remove bottom margin here since wrapper has it */
}

/* New box for the blood group with a solid border */
.blood-group-box {
    width: 30%; /* Allocate space for the box */
    border: 2px solid #000; /* Solid border */
    padding: 5px;
    text-align: center;
    box-sizing: border-box;
    display: flex;
    justify-content: center;
    align-items: center;
}



.blood-group-label {
    font-size: 28px; /* Slightly larger for visibility */
    line-height: 1;
    color: #c00; 
}

.blood-group-value {
    font-size: 14px; 
    line-height: 1;
    margin-top: -5px; /* Pull 'Pos' up closer to 'B' */
}
/* Container for the entire card */
.donor-card {
    width: 300px; /* Adjust size to resemble a standard card */
    padding: 15px;
    border: 1px solid #000;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    box-sizing: border-box; /* Include padding and border in the element's total width and height */
}

/* ----------------- Header Section ----------------- */
.blood-drop-container {
    text-align: center;
    margin-bottom: 10px;
}

/* Stylizing a div to represent the blood drop from the image (Best practice: use an actual image) */
.blood-drop-icon {
    /* This creates a rough approximation of the teardrop shape using CSS */
    width: 40px;
    height: 40px;
    background: #c00; /* Red color */
    margin: 0 auto;
    border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
    transform: rotate(180deg);
}

.center-text {
    text-align: center;
    margin: 2px 0;
    line-height: 1.2;
    font-size: 10px;
}

.organization-name {
    font-weight: bold;
    font-size: 11px;
    color: #c00; /* A touch of red for the main center name */
}

.lic-no, .address-line, .contact-line {
    font-size: 9px;
    color: #333;
}

.run-by {
    font-style: italic;
}

.separator {
    border: 51;
    border-top: 2px solid #000;
    margin: 14px -14px;
}

/* ----------------- Donor Details Section ----------------- */
.donor-details {
    display: grid;
    grid-template-columns: 1fr; /* Stacked layout for details */
    gap: 2px;
    font-size: 12px;
    margin-bottom: 10px;
}

.detail-row {
    display: flex;
    align-items: center;
}

.label {
    flex-basis: 70px; /* Allocate space for the label */
    font-weight: normal;
}

.colon {
    margin-right: 5px;
    font-weight: bold;
}

.value {
    font-weight: bold;
}


/* ----------------- Footer Section ----------------- */
.footer-info {
    display: flex;
    justify-content: space-between;
    align-items: flex-end; /* Align items to the bottom */
    margin-top: 5px;
    font-size: 11px;
}

.medical-officer-line {
    /* Placeholder for the line/signature area for the medical officer */
    display: flex;
    text-align: end;
    margin-left: 156px;
    padding-bottom: 5px;
    flex-grow: 1; /* Takes up available space */
    margin-right: 10px;
}

.blood-group-line {
    display: flex;
    flex-direction: column;
    text-align: center;
    font-weight: bold;
}

.blood-group-label {
    font-size: 24px; /* Large font for the main blood group letter 'B' */
    line-height: 1;
    color: #c00; /* Red color to highlight blood group */
}

.blood-group-value {
    font-size: 14px; /* Smaller font for 'Pos' */
    line-height: 1;
    margin-top: -3px; /* Slightly pull 'Pos' up closer to 'B' */
}
   </style>
</head>
<body>
  <div class="donor-card">
    
    <div class="header-info">
      <p class="center-text organization-name">{{ strtoupper($getBloodBank->blood_bank_name) }}</p>
        <p class="center-text organization-name">Lic. No.: {{ strtoupper($getBloodBank->licence_no) }}</p>
        <p class="center-text address-line">Karguawa Ji Road, Opp. Medical College, Jhansi, UP. <span class="run-by">(Run By- S.V.J.K.S.,Jhansi)</span></p>
        <p class="center-text contact-line">Ph. No: {{ $getBloodBank->mobile }}, Email ID: {{ $getBloodBank->email }}</p>
    </div>

    <hr class="separator">

    <div class="details-and-blood-group-wrapper"> 
        <div class="donor-details">
            <div class="detail-row">
                <span class="label">Name</span>
                <span class="colon">:</span>
                <span class="value">{{ $donor->prefix }} {{ $donor->first_name }} {{ $donor->middle_name }} {{ $donor->last_name }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Mobile</span>
                <span class="colon">:</span>
                <span class="value">{{ $donor->mobile }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Coll. Date</span>
                <span class="colon">:</span>
                <span class="value">{{ $donor->donation_date }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Unit No.</span>
                <span class="colon">:</span>
                <span class="value">{{ $donor->unique_number }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Type</span>
                <span class="colon">:</span>
                <span class="value">{{ $donor->donor_type }}</span>
            </div>
        </div>
        <div class="blood-group-box"> 
            <div class="blood-group-line">
               @php
    // Example: $donor->blood_group = "AB Rh Positive"
    $parts = explode(' ', $donor->blood_group);
    $firstPart = implode(' ', array_slice($parts, 0, -1)); // "AB Rh"
    $secondPart = end($parts); // "Positive"
@endphp

<span class="blood-group-label">{{ $firstPart }}</span>
<span class="blood-group-value">{{ $secondPart }}</span>

            </div>
        </div>
    </div> <hr class="separator">

    <div class="footer-info">
        <div class="medical-officer-line">
           <b>Medical Officer</b>
<img src="{{asset('images/blood-drop.png')}}" alt="Blood Drop Icon" width ="32px">
        </div>
        
    </div>

</div>
    <script>
    window.onload = function() {
        window.print();
    };
</script>
</body>
</html>
<?php 
include 'includes/header.php';
?>


<!-- ========================================
     STUDENT PORTAL FORM
     ======================================== -->
<main class="form-page">
    <form class="form-container" action="save_students.php" method="POST" enctype="multipart/form-data">

        <!-- Form title -->
        <h1 class="form-title">Student Portal Form</h1>

        <!-- Required fields notice -->
        <p class="required-note"><span class="required-star">*</span> <i>Please fill in all required information</i></p>

        <!-- ============================
             SECTION: PERSONAL INFORMATION
             ============================ -->
        <h2 class="section-header">Personal Information</h2>

        <!-- Image upload -->
        <div class="form-group">
            <label for="upload-image">Upload Image:</label>
            <input type="file" id="upload-image" name="upload_image" accept="image/*">
            
        </div>

        <!-- First Name / Middle Name -->
        <div class="form-row">
        <div class="form-group">
    <label for="first-name">First Name</label>
    <input type="text" id="first-name" name="first_name" 
           placeholder="Enter FirstName" 
           value="<?php echo htmlspecialchars($form_data['first_name'] ?? ''); ?>" 
           required>
</div>

            <div class="form-group">
                <label for="middle-name">Middle Name</label>
                <input type="text" id="middle-name" name="middle_name" placeholder="Enter MiddleName" maxlength="100" value="<?php echo htmlspecialchars($form_data['middle_name'] ?? ''); ?>">
            </div>
        </div>

        <!-- Last Name -->
<div class="form-group">
    <label for="last-name">Last Name</label>
    <input type="text" id="last-name" name="last_name" 
           placeholder="Enter LastName" 
           value="<?php echo htmlspecialchars($form_data['last_name'] ?? ''); ?>" 
           required>
</div>

    <!-- Email -->
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" 
              placeholder="Enter Email Address" 
              value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>" 
              required>
    </div>

        <!-- Date of Birth / Gender -->
        <div class="form-row">
            <div class="form-group">
                <label for="dob">Date Of Birth <span class="required-star">*</span></label>
                <input type="date" id="dob" name="dob" required>
            </div>

            <div class="form-group gender-group">
                <label>Gender <span class="required-star">*</span></label>
                <div class="gender-options">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Male" required> Male
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Female"> Female
                    </label>
                    
                </div>
            </div>
        </div>

        <!-- Phone Number / Address -->
        <!-- Phone -->
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" 
                      placeholder="Enter PhoneNumber" 
                      value="<?php echo htmlspecialchars($form_data['phone'] ?? ''); ?>" 
                      required>
            </div>

            <!-- Address -->
            <div class="form-group">
                <label for="address">Address</label>
                <textarea id="address" name="address" placeholder="Enter Address" rows="3"><?php echo htmlspecialchars($form_data['address'] ?? ''); ?></textarea>
            </div>
                    </div>

        <!-- State of Origin / Local Government -->
<div class="form-row">
    <div class="form-group">
        <label for="state_origin">State of Origin <span class="required-star">*</span></label>
        <select id="state_origin" name="state_origin" required>
            <option value="">Select State</option>
        </select>
    </div>

    <div class="form-group">
        <label for="local_gov">Local Government <span class="required-star">*</span></label>
        <select id="local_gov" name="local_gov" required>
            <option value="">Select Local Government</option>
        </select>
    </div>
</div>

      <!-- Next of Kin -->
      <div class="form-group">
          <label for="next-of-kin">Next Of Kin</label>
          <input type="text" id="next-of-kin" name="next_of_kin" 
                placeholder="Enter The Name Of Next Of Kin" 
                value="<?php echo htmlspecialchars($form_data['next_of_kin'] ?? ''); ?>" 
                required>
      </div>

<!-- ============================
     SECTION: ACADEMICS RELATED INFORMATION
     ============================ -->
<h2 class="section-header">Academics Related Information</h2>

<div class="form-row">
    <div class="form-group">
        <label for="jamb-score">JAMB Score (0-400)</label>
        <input type="number" id="jamb-score" name="jamb_score" placeholder="Enter JAMB Score" min="0" max="400"  value="<?php echo htmlspecialchars($form_data['jamb_score'] ?? ''); ?>">       
    </div>
</div>

<!-- Submit button -->
<div class="form-submit">
    <button type="submit" class="btn-submit"> Sumbit </button>
</div>
</main>

<?php
include 'includes/footer.php';
?>
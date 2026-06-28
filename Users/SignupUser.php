<?php

require('config.php');

// Import PHPMailer (not used directly here, but keep for future use)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require './PHPMailer/src/Exception.php';
require './PHPMailer/src/PHPMailer.php';
require './PHPMailer/src/SMTP.php';

// Function to generate a 6-digit user ID
function generateUserID($username) {
    return substr(md5($username), 0, 6);
}

// Function to generate random 6-digit verification code
function generateVerificationCode() {
    return rand(100000, 999999);
}

// Validate email function
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_type = $_POST['accountType'];
    $errors = [];

    if (empty($account_type)) {
        $errors[] = "Account type is required.";
    }

    // Determine which submit button was clicked
    if (isset($_POST['submit'])) {
        $account_type = 'single';
    } elseif (isset($_POST['submitcompany'])) {
        $account_type = 'company';
    }

    // Single user registration
    if ($account_type == 'single') {
        $singleusername = $_POST['username'];
        $singleemail = $_POST['email'];
        $singlecountry = $_POST['singlecountry'];
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm-password'];
        $business_type = $_POST['businessType'];
        $custom_business_type = $_POST['customBusinessType'];
        $phonenumber = $_POST['phonenumber'];

        // Validate passwords
        if (empty($password) || empty($confirm_password)) {
            $errors[] = "Password and Confirm Password must be filled.";
        } elseif ($password !== $confirm_password) {
            $errors[] = "Password and Confirm Password do not match.";
        } else {
            if (strlen($password) < 6) {
                $errors[] = "Password must be at least 6 characters long.";
            }
            if (!preg_match('/^[a-zA-Z0-9]+$/', $password)) {
                $errors[] = "Password must contain only letters and numbers.";
            }
        }

        // Validate email
        if (!validateEmail($singleemail)) {
            $errors[] = "Please enter a valid email address.";
        }

        // // Check if the username already exists in both tables
        // $checkUsernameQuery = "SELECT * FROM singleuserdetail WHERE username = '$singleusername'
        //                        UNION ALL
        //                        SELECT * FROM companyuserdetail WHERE username_company = '$singleusername'";
        // $resultUsername = mysqli_query($con, $checkUsernameQuery);

        // if (mysqli_num_rows($resultUsername) > 0) {
        //     $errors[] = "Username already exists!";
        // }

        // Check if the email already exists in both tables
        $checkEmailQuery = "SELECT * FROM singleuserdetail WHERE email = '$singleemail'
                            UNION ALL
                            SELECT * FROM companyuserdetail WHERE email_company = '$singleemail'";
        $resultEmail = mysqli_query($con, $checkEmailQuery);

        if (mysqli_num_rows($resultEmail) > 0) {
            $errors[] = "Email already exists!";
        }

        if (empty($errors)) {
            $userID = generateUserID($singleusername);
            $verificationCode = generateVerificationCode();
            date_default_timezone_set('Asia/Karachi');
            $codeGeneratedAt = date('Y-m-d H:i:s');

            $sql = "INSERT INTO singleuserdetail (
                username, user_id, email, singlecountry, phone, password, 
                businessType, customBusinessType, accountType, 
                verification_code, code_generated_at, is_verified
            ) 
            VALUES (
                '$singleusername', '$userID', '$singleemail', '$singlecountry', '$phonenumber', '$password', 
                '$business_type', '$custom_business_type', '$account_type', 
                '$verificationCode', '$codeGeneratedAt', 0
            )";
            if (mysqli_query($con, $sql)) {
                // Redirect immediately
                     // Send email in background
                echo "<script>
                        fetch('./sendmail_verificationcode.php?user_id=$userID&type=single');
                      </script>";
                echo "<script>
                        window.location.href = './verify.php?user_id=$userID&type=single';
                      </script>";
           
                exit;
            } else {
                $errors[] = "Error: " . $sql . "<br>" . mysqli_error($con);
            }
        }
    }

    // Company user registration
    if ($account_type == 'company') {
        $username_company = $_POST['username_company'];
        $email_company = $_POST['email_Company'];
        $company_country = $_POST['companycountry'];
        $company_password = $_POST['company-password'];
        $confirm_company_password = $_POST['company-confirm-password'];
        $company_business_type = $_POST['companyBusinessType'];
        $company_custom_business_type = $_POST['companyCustomBusinessType'];
        $companyphonenumber = $_POST['company-phonenumber']; 

        // Validate passwords
        if (empty($company_password) || empty($confirm_company_password)) {
            $errors[] = "Password and Confirm Password must be filled.";
        } elseif ($company_password !== $confirm_company_password) {
            $errors[] = "Password and Confirm Password do not match.";
        } else {
            if (strlen($company_password) < 6) {
                $errors[] = "Password must be at least 6 characters long.";
            }
            if (!preg_match('/^[a-zA-Z0-9]+$/', $company_password)) {
                $errors[] = "Password must contain only letters and numbers.";
            }
        }

        // Validate email
        if (!validateEmail($email_company)) {
            $errors[] = "Please enter a valid email address.";
        }

        // Check if the username already exists in both tables
        // $checkUsernameQuery = "SELECT * FROM singleuserdetail WHERE username = '$username_company'
        //                        UNION ALL
        //                        SELECT * FROM companyuserdetail WHERE username_company = '$username_company'";
        // $resultUsername = mysqli_query($con, $checkUsernameQuery);

        // if (mysqli_num_rows($resultUsername) > 0) {
        //     $errors[] = "Username already exists!";
        // }

        // Check if the email already exists in both tables
        $checkEmailQuery = "SELECT * FROM singleuserdetail WHERE email = '$email_company'
                            UNION ALL
                            SELECT * FROM companyuserdetail WHERE email_company = '$email_company'";
        $resultEmail = mysqli_query($con, $checkEmailQuery);

        if (mysqli_num_rows($resultEmail) > 0) {
            $errors[] = "Email already exists!"; 
        }

        if (empty($errors)) {
            $userID = generateUserID($username_company);
            $verificationCode = generateVerificationCode();
            date_default_timezone_set('Asia/Karachi');
            $codeGeneratedAt = date('Y-m-d H:i:s');

            $sql = "INSERT INTO companyuserdetail (
                        username_company, user_id, email_company, companycountry, company_phone, company_password,
                        companyBusinessType, companyCustomBusinessType, accountType,
                        verification_code, code_generated_at, is_verified
                    ) 
                    VALUES (
                        '$username_company', '$userID', '$email_company', '$company_country', '$companyphonenumber', '$company_password',
                        '$company_business_type', '$company_custom_business_type', '$account_type',
                        '$verificationCode', '$codeGeneratedAt', 0
                    )";
            if (mysqli_query($con, $sql)) {
                // Redirect immediately
                      // Send email in background
                echo "<script>
                        fetch('./sendmail_verificationcode.php?user_id=$userID&type=company');
                      </script>";
                echo "<script>
                        window.location.href = './verify.php?user_id=$userID&type=company';
                      </script>";
          
                exit;
            } else {
                $errors[] = "Error: " . $sql . "<br>" . mysqli_error($con);
            }
        }
    }

    mysqli_close($con);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
      <link
     rel="stylesheet"
     href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css"
   />
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>

<script src="signupcountries.js" defer></script>
 </head>
<style>
    <?php include("./CSS/SignupUser.css")?>
</style>
<style>
  #SingleSignupform,
  #CompanySignupform {
    display: none;
  }
.iti {
    display: block !important;
    width: 100% !important;
}
.iti input[type="tel"] {
    width: 100% !important;
}
  .iti--allow-dropdown .iti__flag-container, .iti--separate-dial-code .iti__flag-container {
    right: auto;
    left: 68px;
}
.iti input[type="tel"] {
    width: 75% !important;
    padding: 9px 93px !important;
    margin: 10px 0 !important;
    border: 2px solid #ddd !important;
    border-radius: 22px !important;
    font-size: 0.9rem !important;
    transition: all 0.3s ease !important;
    color: #fff !important;
    background: rgba(0, 0, 0, 0.1) !important;
}

/* Fix intl-tel-input dropdown text and background */
.iti__country-list {
    background: #222 !important;   /* dark background */
    color: #fff !important;        /* white text */
}

.iti__country {
    color: #fff !important;        /* white text for each country */
}

.iti__country.iti__highlight {
    background-color: #2575fc !important; /* highlight color */
    color: #fff !important;
}

.iti__country-name {
    color: #fff !important;
}
.iti input[type="tel"]::placeholder {
    color: #bbb;
    opacity: 1;
}
input[type="tel"]::placeholder,
.iti input[type="tel"]::placeholder {
    color: #bbb !important;
    opacity: 1 !important;
}
  .country-select-container {
      position: relative;
      width: 300px;
    }
    .country-dropdown {
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      border: 1px solid #ccc;
      background: #fff;
      max-height: 200px;
      overflow-y: auto;
      z-index: 1000;
      display: none;
    }
    .country-dropdown.show {
      display: block;
        margin-left: 73px;
        width: 135%;
    }
    .country-item {
      padding: 8px;
      cursor: pointer;
      display: flex;
      color: black;
      align-items: center;
    
    }
    .country-item:hover {
      background: #f0f0f0;
    }
    .country-flag {
      width: 24px;
      height: 18px;
      margin-right: 10px;
      object-fit: contain;
      border-radius: 2px;
      border: 1px solid #ddd;
    }
    #country {
    width: 135%;
    padding: 8px;
    box-sizing: border-box;
    margin-left: 73px;
}

#company-country {
    width: 135%;
    padding: 8px;
    box-sizing: border-box;
    margin-left: 73px;

}
</style>
</head>
<body>
<div class="MainDiv-Home" id="Radiobuttondiv"  style="visibility: hidden;">
  <div class="box" >
    <div class="login">
      <div class="loginBx">
        <h1><span id="Heading-back-arrow" style="cursor: pointer;">&#8592;</span>  OceanConsultancy </h1>
        <br>
        <form class="form" action="SignupUser.php" method="post" onsubmit="return validateForm()">
          <div class="input-container-radio">
            <input type="radio" name="accountType" value="single" id="single" onclick="toggleForm('single')"
              <?php echo isset($account_type) && $account_type == 'single' ? 'checked' : ''; ?>>
            <label for="single">Single</label>
            <input type="radio" name="accountType" value="company" id="company" onclick="toggleForm('company')"
              <?php echo isset($account_type) && $account_type == 'company' ? 'checked' : ''; ?>>
            <label for="company">Company</label>
          </div>
        </form> 
      </div>
    </div>
  </div>
</div>
</div>
  <!-- Single Signup Form -->
  <div class="SingleSignupform" id="SingleSignupform" style="display:none; <?php echo isset($account_type) && $account_type == 'single' ? 'active' : ''; ?>">
    <div class="singlebox">
    <div class="singlesignup">
    <div class="loginBx">
    <h3>
  <span id="back-arrow" style="cursor: pointer;">&#8592;</span> Single Signup
</h3>
          <?php if (!empty($errors)): ?>
    <script>
        window.onload = function () {
            alert(`<?php echo addslashes(implode("\n \n", $errors)); ?>`);
        };
    </script>
<?php endif; ?>

          <form class="form" action="Signupuser.php" method="post"> 
          <input type="hidden" name="form_type" value="single">
          <div style="display: flex; justify-content:center ;  align-items: center; width:100% ">
  <input type="radio" name="accountType" value="single" checked id="singlevalue" style=" cursor: pointer;font-size:25px ; width:10%; height:25px">
  <label for="singlevalue" style = "cursor: pointer;font-size:25px ; margin-top : -3px ; color :white">Single User</label>
</div>
<br>
          <input type="text" id="username" placeholder="Enter Your Username" name="username" value="<?php echo isset($username_company) ? $username_company : ''; ?>" required>
          <div class="email-input-container">
                        <input type="email" id="email" placeholder="Enter Your Email" name="email" value="<?php echo isset($email_company) ? $email_company : ''; ?>" required>
                        <i class="fas fa-question-circle help-icon" title="user@gmail.com"></i>
          </div>
          <input type="tel" id="phonenumber"  name="phonenumber" required>
          <!-- <input type="text" id="country" placeholder="Enter Country" name="singlecountry"> -->
            <div class="country-select-container">
    <input type="text" id="country" placeholder="Enter Country" name="singlecountry" autocomplete="off" required>
    <div class="country-dropdown" id="countryDropdown"></div>
  </div>
          <input type="password" placeholder="Enter Your Password" id="password" name="password" required>
          <input type="password" placeholder="Confirm Password" id="confirm-password" name="confirm-password" required>
          <div style="display:flex; flex-direction:column ; justify-content:center;width:100%">   
            <select id="businessTypeSelect" name="businessType" onchange="toggleCustomBusinessInput()" required>
                <option value="">Select a business type</option>
                <option value="Retail">Retail</option>
                <option value="Technology">Technology</option>
                <option value="Service">Service</option>
                <option value="Other">Other</option>
            </select>
            <input type="text"  id="customBusinessInput" name="customBusinessType" placeholder="Enter your business type" class="custom-business-input">
            <button type="submit" name="submit" value="single">Sign Up</button>
            <div style="text-align: center; margin-top: 20px;">
                <a href="http://localhost/project-oceanconsultancy/users/Home.php" 
                   style="text-decoration: none; 
                          font-size: 15px; 
                          color: #2575FC; 
                          font-weight: 600; 
                          transition: color 0.3s;">
                    Already have an account? <span style="text-decoration: underline;">Login</span>
                </a>
            </div>
          </div>
          <br><br>
          </form> 
        </div>
      </div>
    </div>
  </div>
</div>
  <!-- Company Signup Form -->
  <div class="CompanySignupform" id="CompanySignupform" style="display:none;">
  <div class="singlebox">
  <div class="singlesignup">
        <div class="loginBx">
        <h3 style="margin-top:-15px"> <span id="back-arrow-company" style="cursor: pointer;">&#8592;</span>  Company Signup</h3>
          <?php if (!empty($errors)): ?>
    <script>
        window.onload = function () {
            alert(`<?php echo addslashes(implode("\n \n", $errors)); ?>`);
        };
    </script>
<?php endif; ?>
          <form class="form" action="Signupuser.php" method="post"> 
          <input type="hidden" name="form_type" value="company">
          <div style="display: flex; justify-content:center ;  align-items: center; width:100% ">
  <input type="radio" name="accountType" value="single" checked id="singlevalue" style=" cursor: pointer;font-size:20px ; width:10%; height:25px">
  <label for="singlevalue" style = "cursor: pointer;font-size:20px ; margin-top : -3px ; color :white">Company User</label>
</div>
<br>
<input type="text" id="companyName" placeholder="Enter Company Name" name="username_company" value="<?php echo isset($username_company) ? $username_company : ''; ?>">
<div class="email-input-container">
    <input type="email" id="companyEmail" placeholder="Enter Company Email" name="email_Company" value="<?php echo isset($email_company) ? $email_company : ''; ?>">
    <i class="fas fa-question-circle help-icon" title="company@gmail.com"></i>
</div>
 <input type="tel" id="company-phonenumber"  name="company-phonenumber">
<!-- <input type="text" id="company-country" placeholder="Enter Country" name="companycountry"> -->

   <div class="country-select-container">
    <input type="text" id="company-country" placeholder="Enter Country" name="companycountry" autocomplete="off">
    <div class="country-dropdown" id="company-countryDropdown"></div>
  </div>


<input type="password" id="companyPassword" placeholder="Enter Password" name="company-password">
<input type="password" id="companyConfirmPassword" placeholder="Confirm Password" name="company-confirm-password">
<div style="display:flex; flex-direction:column ; justify-content:center;width:100%">   
    <select id="companyBusinessTypeSelect" name="companyBusinessType" onchange="toggleCompanyCustomBusinessInput()" required>
        <option value="">Select a business type</option>
        <option value="Retail">Retail</option>
        <option value="Technology">Technology</option>
        <option value="Service">Service</option>
        <option value="Other">Other</option>
    </select>
    <input type="text" id="companyCustomBusinessInput" name="companyCustomBusinessType" placeholder="Enter business type" class="custom-business-input">
    <button type="submit" name="submitcompany" value="company">Sign Up</button>
    <div style="text-align: center; margin-top: 20px;">
        <a href="http://localhost/project-oceanconsultancy/users/Home.php" 
           style="text-decoration: none; 
                  font-size: 15px; 
                  color: #2575FC; 
                  font-weight: 600; 
                  transition: color 0.3s;">
            Already have an account? <span style="text-decoration: underline;">Login</span>
        </a>
    </div>
</div>
<br><br>
          </form> 
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  document.getElementById("Heading-back-arrow").onclick = function() {
    window.location.href = "http://localhost/project-oceanconsultancy/users/Home.php";
  }; 
</script>

<script>
function handleBackClick(formId) {
  document.getElementById(formId).style.display = "none";
  document.getElementById("Radiobuttondiv").style.display = "block";
  sessionStorage.removeItem("selectedForm");
}

document.getElementById("back-arrow").addEventListener("click", function() {
  handleBackClick("SingleSignupform");
}); 

document.getElementById("back-arrow-company").addEventListener("click", function() {
  handleBackClick("CompanySignupform");
});

document.addEventListener("DOMContentLoaded", function () {
    const savedForm = sessionStorage.getItem("selectedForm");

    const radioDiv = document.getElementById("Radiobuttondiv");
    const singleForm = document.getElementById("SingleSignupform");
    const companyForm = document.getElementById("CompanySignupform");

    if (savedForm === "single") {
      singleForm.style.display = "block";
      radioDiv.style.display = "none";
    } else if (savedForm === "company") {
      companyForm.style.display = "block";
      radioDiv.style.display = "none";
    } else {
      radioDiv.style.visibility = "visible";
    }
  });

function toggleForm(type) {
    sessionStorage.setItem("selectedForm", type);
    document.getElementById("Radiobuttondiv").style.display = "none";
    document.getElementById("SingleSignupform").style.display = (type === "single") ? "block" : "none";
    document.getElementById("CompanySignupform").style.display = (type === "company") ? "block" : "none";
}
</script>
<!-- Javascript Links -->
<script src="Script.js"></script>
<script src="Country.js"></script>
<script src="./Javascript/FormOpening.js"></script>
<script src="./Javascript/ToggleBusinessInput.js"></script>
<script src="./Javascript/EmailValidation.js"></script>
<script src="./Javascript/PhoneNumberValidations.js" defer></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<script>
    // Resubmission of form
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
</script>
<script>
  function validatePhone(input) {
    const phonePattern = /^\+?\d{10,15}$/;
    if (!phonePattern.test(input.value)) {
      input.setCustomValidity("Please enter a valid phone number with 10 to 15 digits.");
    } else {
      input.setCustomValidity("");
    }
  }

  const phoneInputs = document.querySelectorAll('#company-phonenumber, #phonenumber');
  phoneInputs.forEach(input => {
    input.addEventListener('input', () => validatePhone(input));
  });
</script>
</body>
</html>




<script>
document.addEventListener("DOMContentLoaded", function() {
  // Initialize intl-tel-input for both fields and keep references
  var singleInput = document.querySelector("#phonenumber");
  var companyInput = document.querySelector("#company-phonenumber");
  var itiSingle = null;
  var itiCompany = null;

  if (singleInput) {
    itiSingle = window.intlTelInput(singleInput, {
      initialCountry: "us",
      utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
      nationalMode: false,
      separateDialCode: true,
      autoPlaceholder: "polite",
      placeholderNumberType: "MOBILE",
      geoIpLookup: function(callback) {
        fetch('https://ipinfo.io/json')
          .then(resp => resp.json())
          .then(resp => callback(resp.country ? resp.country : "us"))
          .catch(() => callback("us"));
      }
    });

    // Force placeholder update after utilsScript loads
    setTimeout(function() {
      itiSingle.setCountry(itiSingle.getSelectedCountryData().iso2);
      singleInput.value = '';
    }, 600);

    singleInput.addEventListener('countrychange', function() {
      setTimeout(function() {
        singleInput.value = '';
      }, 50);
    });

    // Make itiSingle globally accessible for form submit
    window.itiSingle = itiSingle;
  }

  if (companyInput) {
    itiCompany = window.intlTelInput(companyInput, {
      initialCountry: "auto",
      utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
      nationalMode: false,
      separateDialCode: true,
      autoPlaceholder: "polite",
      placeholderNumberType: "MOBILE",
      geoIpLookup: function(callback) {
        fetch('https://ipinfo.io/json')
          .then(resp => resp.json())
          .then(resp => callback(resp.country ? resp.country : "us"))
          .catch(() => callback("us"));
      }
    });

    setTimeout(function() {
      itiCompany.setCountry(itiCompany.getSelectedCountryData().iso2);
      companyInput.value = '';
    }, 600);

    companyInput.addEventListener('countrychange', function() {
      setTimeout(function() {
        companyInput.value = '';
      }, 50);
    });

    // Make itiCompany globally accessible for form submit
    window.itiCompany = itiCompany;
  }

  // Validation on form submit
  document.querySelectorAll('form').forEach(function(form) {
    form.addEventListener('submit', function(e) {
      let valid = true;
      // Single user form
      if (window.itiSingle && form.contains(document.querySelector("#phonenumber"))) {
        // Set full international number before submit
        document.querySelector("#phonenumber").value = window.itiSingle.getNumber();
        if (!itiSingle.isValidNumber()) {
          window.itiSingle.setCustomValidity("Please enter a valid phone number for the selected country.");
          valid = false;
        } else {
          singleInput.setCustomValidity("");
        }
      }
      // Company user form
      if (window.itiCompany && form.contains(document.querySelector("#company-phonenumber"))) {
        // Set full international number before submit
        document.querySelector("#company-phonenumber").value = window.itiCompany.getNumber();
        if (!itiCompany.isValidNumber()) {
          companyInput.setCustomValidity("Please enter a valid phone number for the selected country.");
          valid = false;
        } else {
          companyInput.setCustomValidity("");
        }
      }
      if (!valid) {
        e.preventDefault();
        e.stopPropagation();
      }
    });
  });

  // Optional: clear custom validity on input
  [singleInput, companyInput].forEach(function(input, idx) {
    if (input) {
      input.addEventListener('input', function() {
        input.setCustomValidity("");
      });
    }
  });
});
</script>
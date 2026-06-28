
// Slide Show Javascript
let slideIndex = 0;
showSlides();

function showSlides() {
  let slides = document.getElementsByClassName("slide");
  
  for (let i = 0; i < slides.length; i++) {
    slides[i].style.display = "none";  
  }
  
  slideIndex++;
  
  if (slideIndex > slides.length) {
    slideIndex = 1;
  }    
  
  slides[slideIndex - 1].style.display = "block";  
  setTimeout(showSlides, 10000); // Change image every 2 seconds
}


function togglePassword() {
  var passwordInput = document.getElementById('login-password');
  var icon = document.querySelector('.password-toggle i');

  if (passwordInput.type === 'password') {
      passwordInput.type = 'text';
      icon.classList.remove('bx-hide');
      icon.classList.add('bx-show');
  } else {
      passwordInput.type = 'password';
      icon.classList.remove('bx-show');
      icon.classList.add('bx-hide');
  } 
}

function confirmtogglepassword() {
  var ConfirmpasswordInput = document.getElementById('confirm-password');
  var icon = document.querySelector('.confirmpassword-toggle i');

  if (ConfirmpasswordInput.type === 'password') {
      ConfirmpasswordInput.type = 'text';
      icon.classList.remove('bx-hide');
      icon.classList.add('bx-show');
  } else {
      ConfirmpasswordInput.type = 'password';
      icon.classList.remove('bx-show');
      icon.classList.add('bx-hide');
  }
}




function clearErrorMessages() {
  document.getElementById('email-error').innerText = '';
  document.getElementById('password-error').innerText = '';
  document.getElementById('Confirmpassword-error').innerText = '';
}

function validateLogin() {
  var email = document.getElementById('emailcompany').value.trim();
  var password = document.getElementById('password').value.trim();
  var confirmPassword = document.getElementById('confirmpassword').value.trim();
  var username = document.getElementById('usercompany').value.trim(); 
  var Buisness_type = document.getElementById('businesstype').value.trim(); 
  var SingleAccount_type = document.getElementById('single').value.trim(); 
  var CompanyAccount_type = document.getElementById('company').value.trim(); 
  // Check if any of the fields are empty
  if ( email==="" || password===""  || confirmPassword===""  || username===""  || Buisness_type===""  || SingleAccount_type===""  || CompanyAccount_type==="" ) {
      document.getElementById('AllFieldErrror').innerText = 'All fields must be filled';
      return false;
  }

  // Validate email
  if (!validateEmail(email)) {
      document.getElementById('email-error').innerText = 'Invalid email address';
      return false;
  }

  // Validate password
  if (!validatePassword(password)) {
      document.getElementById('password-error').innerText = 'Password should have at least 8 letters including 1 symbol, 1 uppercase letter, and 1 number';
      return false;
  }

  // Check if password and confirm password match
  if (password !== confirmPassword) {
      document.getElementById('Confirmpassword-error').innerText = 'Confirm Password does not match with Password';
      return false;
  }

// Validate username
if (!validateUsername(username)) {
  document.getElementById('username-error').innerText = 'Username must contain at least one letter';
  return false;
}

  // Proceed with signup logic here
  return true;
}




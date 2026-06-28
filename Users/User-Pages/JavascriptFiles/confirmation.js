


// Toggle all service checkboxes based on secureToggle state
function toggleAllServices(checkbox) {
    const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
    serviceCheckboxes.forEach(serviceCheckbox => {
        serviceCheckbox.checked = checkbox.checked;
    });
}



// Function to show confirmation popup
function showConfirmationPopup() {
    const popup = document.getElementById('confirmationPopup');
    popup.style.display = 'block';
    
}

// Function to close the confirmation popup
function closePopup() {
    const popup = document.getElementById('confirmationPopup');
    popup.style.display = 'none';
     // Uncheck all checkboxes inside the securedServicesContainer
    const checkboxes = document.querySelectorAll('#securedServicesContainer .service-checkbox');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
    });
}

// Function to handle when OK button is clicked in the popup
function confirmServices() {
    // Handle confirmation logic here, e.g., proceed with service confirmation
    alert('Services confirmed!');
    closePopup();
}





function setSecure() {
    const loggedInUser = localStorage.getItem('loggedInUser');

    if (!loggedInUser) {
        alert('No user is logged in. Please log in to continue.');
        return;
    }

    let selectedServices = [];
    let isAnyServiceChecked = false;

    const checkboxes = document.querySelectorAll('.service-checkbox');

    checkboxes.forEach(function(checkbox) {
        if (checkbox.checked) {
            const serviceName = checkbox.nextElementSibling.textContent.trim();
            const cardName = checkbox.nextElementSibling.nextElementSibling.textContent.trim();

            selectedServices.push({
                service: serviceName,
                card: cardName
            });
            isAnyServiceChecked = true;
        }
    });

    if (!isAnyServiceChecked) {
        alert('Please select at least one service.');
    } else {
        localStorage.setItem(`selectedServices_${loggedInUser}`, JSON.stringify(selectedServices));
        localStorage.setItem(`FinalHiredServices_${loggedInUser}`, JSON.stringify(selectedServices));
        console.log(`Selected services for ${loggedInUser} saved to localStorage:`, selectedServices);
        showConfirmationPopup();

        // Update the displayed services immediately after saving
        displaySelectedServices()
       
    }
}

function HiredServices() {
    const loggedInUser = localStorage.getItem('loggedInUser');
    const hiredServices = JSON.parse(localStorage.getItem(`FinalHiredServices_${loggedInUser}`)) || [];

    const hiredServicesDiv = document.getElementById('HiredServices');
    hiredServicesDiv.innerHTML = '<h1>Hired Services</h1>'; // Reset the content
    
    if (hiredServices.length === 0) {
        hiredServicesDiv.innerHTML += '<p>No services hired yet.</p>';
    } else {
        const serviceList = document.createElement('ul');
        hiredServices.forEach(service => {
            const listItem = document.createElement('li');
            listItem.textContent = `${service.service} - ${service.card}`;
            serviceList.appendChild(listItem);
        });
        hiredServicesDiv.appendChild(serviceList);
    }
}

// Call this function to display services after they are saved
HiredServices();



function removeuncheckedservices() {
    const loggedInUser = localStorage.getItem('loggedInUser');

    if (!loggedInUser) {
        alert('No user is logged in. Please log in to continue.');
        return;
    }

    let selectedServices = []; // Array to store selected services
    let servicesContainer = document.getElementById('securedServicesContainer');

    // Get all service checkboxes in the container
    let checkboxes = servicesContainer.querySelectorAll('.service-checkbox');
    checkboxes.forEach((checkbox) => {
        const serviceDiv = checkbox.parentElement;
        const serviceName = checkbox.nextElementSibling.textContent.trim();
        const cardName = checkbox.nextElementSibling.nextElementSibling.textContent.trim();

        if (checkbox.checked) {
            // Add checked service details to selectedServices array
            selectedServices.push({
                service: serviceName,
                card: cardName
            });
            // Remove checked services using removeService function
            removeService(serviceDiv.querySelector('.remove-button'));
        } else {
            // Remove unchecked services using removeService function
            removeService(serviceDiv.querySelector('.remove-button'));
        }
    });

    // Save selected services for the logged-in user in localStorage
    localStorage.setItem(`selectedServices_${loggedInUser}`, JSON.stringify(selectedServices));

    // Update the display after services are saved
    HiredServices();

    // Create a hidden input to store selected services in the form
    let servicesInput = document.createElement('input');
    servicesInput.type = 'hidden';
    servicesInput.name = 'selectedServices[]';
    servicesInput.value = JSON.stringify(selectedServices);

    // Append hidden input to the email form
    document.getElementById('emailForm').appendChild(servicesInput);
}




function displaySelectedServices() {
    const loggedInUser = localStorage.getItem('loggedInUser');

    if (!loggedInUser) {
        alert('No user is logged in. Please log in to continue.');
        return;
    }

    const storedServices = localStorage.getItem(`selectedServices_${loggedInUser}`);
    const servicesContainer = document.getElementById('servicesContainer');
    
    servicesContainer.innerHTML = ''; // Clear the container

    if (storedServices) {
        const selectedServices = JSON.parse(storedServices);

        if (selectedServices.length === 0) {
            servicesContainer.innerHTML = '<p>No services found for the logged-in user.</p>';
        } else {
            // Hidden input to store selected services for form submission
            const hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'selectedServicesData';  // Name for the hidden input to access in PHP
            hiddenInput.value = JSON.stringify(selectedServices);  // Store the selected services as JSON

            // Append hidden input to the form
            document.getElementById('emailForm').appendChild(hiddenInput);

            // Displaying services
            selectedServices.forEach(service => {
                const serviceItem = document.createElement('div');
              
                // Create a checkbox for the service
                const checkbox = document.createElement('input');
                checkbox.type = 'checkbox';
                checkbox.disabled = true;
                checkbox.checked = true;
                checkbox.id = `service_${service.id}`;

                // Create a label for the checkbox
                const label = document.createElement('label');
                label.htmlFor = checkbox.id;
                label.innerHTML = `<strong>Service:</strong> ${service.service} <br><strong>Card:</strong> ${service.card}`;

                // Append checkbox and label to the service item
                serviceItem.appendChild(checkbox);
                serviceItem.appendChild(label);
                
                // Append the service item to the services container
                servicesContainer.appendChild(serviceItem);
            });
        }
    } else {
        servicesContainer.innerHTML = '<p>No services found for the logged-in user.</p>';
    }
    
}

// Call this function to display the selected services when the page loads
window.onload = displaySelectedServices;




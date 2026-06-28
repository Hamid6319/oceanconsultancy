function hiredadvisoryServices(serviceName, cardName) {
    if (!serviceName || !cardName) {
        console.error('Missing serviceName or cardName:', serviceName, cardName);
        return;  // Stop execution if the values are missing
    }

    let hiredServices = JSON.parse(localStorage.getItem(storageKey)) || [];

    const serviceEntry = { serviceName, cardName };
    // Check if the service already exists in the storage
    if (!hiredServices.some(entry => entry.serviceName === serviceName && entry.cardName === cardName)) {
        hiredServices.push(serviceEntry);
        localStorage.setItem(storageKey, JSON.stringify(hiredServices));
    }

    advisorydisplayService(serviceName, cardName);  // Display the service with the card name
    advisoryhideCardSection(serviceName);           // Hide the selected service section
}
// function  advisoryremoveService(button) {
//     const serviceName = button.parentElement.querySelector('.service-name').innerText;
//     const cardName = button.parentElement.querySelector('.card-name').innerText;

//     console.log('Removing service:', serviceName, 'from card:', cardName);

//     let hiredServices = JSON.parse(localStorage.getItem(storageKey)) || [];
//     // Filter out the removed service
//     hiredServices = hiredServices.filter(entry => entry.serviceName !== serviceName || entry.cardName !== cardName);
//     localStorage.setItem(storageKey, JSON.stringify(hiredServices));

//     const container = document.getElementById('securedServicesContainer');
//     container.removeChild(button.parentElement);

//     // If no more services are left, hide the container
//     if (hiredServices.length === 0) {
//         container.style.display = 'none';
//     }

//     advisoryshowCardSection(serviceName); // Restore the service section in the card
// }



function removeService(button) {
    const serviceName = button.parentElement.querySelector('.service-name').innerText;
    const cardName = button.parentElement.querySelector('.card-name').innerText;

    console.log('Removing service:', serviceName, 'from card:', cardName);

    let hiredServices = JSON.parse(localStorage.getItem(storageKey)) || [];
    // Filter out the removed service
    hiredServices = hiredServices.filter(entry => entry.serviceName !== serviceName || entry.cardName !== cardName);
    localStorage.setItem(storageKey, JSON.stringify(hiredServices));

    const container = document.getElementById('securedServicesContainer');
    container.removeChild(button.parentElement);

    // If no more services are left, hide the container
    if (hiredServices.length === 0) {
        container.style.display = 'none';
    }

   showCardSection(serviceName); // Restore the service section in the card
}

function advisorydisplayService(serviceName, cardName) {
    console.log('Displaying service:', serviceName, 'with card:', cardName);
    
    if (!serviceName || !cardName) {
        console.error('Missing serviceName or cardName in displayService:', serviceName, cardName);
        return;  // Stop execution if the values are missing
    }

    const container = document.getElementById('securedServicesContainer');
    container.style.display = 'block'; // Ensure container is visible

    const serviceDiv = document.createElement('div');
    serviceDiv.className = 'service-item'; // Add a class for styling
    serviceDiv.innerHTML = `
        <input type="checkbox" class="service-checkbox" />
        <span class="service-name">${serviceName}</span> - 
        <span class="card-name">${cardName}</span>
        <a href="javascript:void(0);" onclick="removeService(this)" class="remove-button">Cancel</a>
    `;
    container.appendChild(serviceDiv);
}
// Function to hide a specific service section in the card
function advisoryhideCardSection(serviceName) {
    const sections = document.querySelectorAll('.card > div');
    sections.forEach(section => {
        const p = section.querySelector('p');
        if (p && p.innerText === serviceName) {
            section.style.display = 'none'; // Hide the section
        }
    });
}

// Load services from localStorage when the page loads
function advisoryloadStoredServices() {
    const hiredServices = JSON.parse(localStorage.getItem(storageKey)) || [];

    // Clear the container first
    const container = document.getElementById('securedServicesContainer');
    container.innerHTML = '';

    if (hiredServices.length === 0) {
        // If no services are hired, ensure the container stays empty
        container.style.display = 'none'; // Hide the container
    } else {
        // Display the container and append the services
        container.style.display = 'block'; // Show the container
        hiredServices.forEach(({ serviceName, cardName }) => {
            advisorydisplayService(serviceName, cardName);   // Display service with card name
            advisoryhideCardSection(serviceName);            // Ensure service stays hidden in the card
        });
    }
}
// Toggle all service checkboxes based on secureToggle state

// Function to show a specific service section in the card
function showCardSection(serviceName) {
    const sections = document.querySelectorAll('.card > div');
    sections.forEach(section => {
        const p = section.querySelector('p');
        if (p && p.innerText === serviceName) {
            section.style.display = 'flex'; // Show the section
            section.style.flexDirection = 'row'; // Set flex direction to row
        }
    });
}

// Call this function when the page loads
document.addEventListener('DOMContentLoaded', loadStoredServices);















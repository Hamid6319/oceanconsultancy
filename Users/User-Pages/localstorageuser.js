// Get logged in username
function getLoggedInUsername() {
    return localStorage.getItem('loggedInUser');
}

const loggedInUser = getLoggedInUsername() || 'guest';
const storageKey = `hiredServices_${loggedInUser}`;

// Load all services for the user
function loadUserServices() {
    return JSON.parse(localStorage.getItem(storageKey)) || { advisory: [], erp: [] };
}

// Save all services for the user
function saveUserServices(data) {
    localStorage.setItem(storageKey, JSON.stringify(data));
}

// Add a service to Advisory or ERP
function hireService(type, serviceName, cardName) {
    let data = loadUserServices();

    if (!data[type].some(s => s.serviceName === serviceName && s.cardName === cardName)) {
        data[type].push({ serviceName, cardName });
        saveUserServices(data);
    }

    displayService(type, serviceName, cardName);
    hideCardSection(type, serviceName);
}

// Remove a service from Advisory or ERP
function removeService(type, serviceName, cardName) {
    let data = loadUserServices();
    data[type] = data[type].filter(s => s.serviceName !== serviceName || s.cardName !== cardName);
    saveUserServices(data);
    loadStoredServices(); // refresh display
}

// Display stored services for a type
function loadStoredServices() {
    let data = loadUserServices();

    // Clear both containers
    document.getElementById('securedServicesContainerAdvisory').innerHTML = '';
    document.getElementById('securedServicesContainerErp').innerHTML = '';

    // Display Advisory
    data.advisory.forEach(({ serviceName, cardName }) => {
        displayService('advisory', serviceName, cardName);
        hideCardSection('advisory', serviceName);
    });

    // Display ERP
    data.erp.forEach(({ serviceName, cardName }) => {
        displayService('erp', serviceName, cardName);
        hideCardSection('erp', serviceName);
    });
}

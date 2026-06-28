function toggleCustomBusinessInput() {
    const selectElement = document.getElementById('businessTypeSelect');
    const customInput = document.getElementById('customBusinessInput');
    if (selectElement.value === 'Other') {
        customInput.style.display = 'block';
    } else {
        customInput.style.display = 'none';
    }
}

function toggleCompanyCustomBusinessInput() {
    const selectElement = document.getElementById('companyBusinessTypeSelect');
    const customInput = document.getElementById('companyCustomBusinessInput');
    if (selectElement.value === 'Other') {
        customInput.style.display = 'block';
    } else {
        customInput.style.display = 'none';
    }
}


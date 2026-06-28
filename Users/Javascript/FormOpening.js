const singleRadio = document.getElementById('single');
const companyRadio = document.getElementById('company');
const singleForm = document.getElementById('singleForm');
const companyForm = document.getElementById('companyForm');

singleRadio.addEventListener('change', () => {
    if (singleRadio.checked) {
        singleForm.style.display = 'block';
        companyForm.style.display = 'none';
    }
});

companyRadio.addEventListener('change', () => {
    if (companyRadio.checked) {
        companyForm.style.display = 'block';
        singleForm.style.display = 'none';
    }
});


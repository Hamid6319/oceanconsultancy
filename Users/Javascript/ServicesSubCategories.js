const serviceData = {
  ERP: {
    "Quick Books": [
      "Full Implementation",
      "Book Keeping",
      "VAT Recording",
      "Accounts Preparation",
      "Daily Transaction Recording"
    ],
    "Oracle": [
      "Financial",
      "Procure To Pay",
      "Order to Cash",
      "Inventory",
      "Costing",
      "Daily Support",
      "Year End Closing",
      "Landed Cost Management"
    ],
    "Excel": [
      "Accounting",
      "Automation and Controls",
      "Excel Tranasaction Recording"
    ]
  },
  TAX: ["Sales Tax", "Income Tax", "Withholding Tax"],
  Advisory: ["Business Advisory", "Financial Planning"],
  Financial: ["Budgeting", "Forecasting", "Reporting"],
  CompanyFormation: ["LLC", "Sole Proprietorship", "Partnership"]
};

document.getElementById('main-category').addEventListener('change', function () {
  const selected = this.value;
  const container = document.getElementById('subcategories');
  container.innerHTML = '';

  if (selected === 'All') {
    container.innerHTML = '<p>Please select a specific service to view details.</p>';
    return;
  }

  const data = serviceData[selected];
  if (typeof data === 'object' && !Array.isArray(data)) {
    // For nested categories like ERP
    Object.entries(data).forEach(([subCat, services]) => {
      const subHeader = document.createElement('h3');
      subHeader.textContent = subCat;
      container.appendChild(subHeader);

      const ul = document.createElement('ul');
      services.forEach(service => {
        const li = document.createElement('li');
        li.textContent = service;
        ul.appendChild(li);
      });
      container.appendChild(ul);
    });
  } else if (Array.isArray(data)) {
    // For flat service lists like TAX
    const ul = document.createElement('ul');
    data.forEach(service => {
      const li = document.createElement('li');
      li.textContent = service;
      ul.appendChild(li);
    });
    container.appendChild(ul);
  }
});


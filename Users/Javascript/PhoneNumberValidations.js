    // Initialize intl-tel-input
    var input = document.querySelector("#phone");
    var countryData = window.intlTelInputGlobals.getCountryData();

    // Populate the country dropdown
    var countrySelect = document.querySelector("#country");
    countryData.forEach(function(country) {
        var option = document.createElement("option");
        option.value = country.iso2;
        option.text = country.name + " (+" + country.dialCode + ")";
        countrySelect.appendChild(option);
    });

    // Initialize the phone input
    var iti = window.intlTelInput(input, {
        initialCountry: "auto",
        geoIpLookup: function(callback) {
            $.get('https://ipinfo.io', function() {}, "jsonp").always(function(resp) {
                var countryCode = (resp && resp.country) ? resp.country : "";
                callback(countryCode);
            });
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
    });

    // Update the selected country in the phone input when the country dropdown changes
    countrySelect.addEventListener('change', function() {
        iti.setCountry(this.value);
    });

    function validateForm() {
        var errorMsg = document.querySelector("#phoneError");
        if (!iti.isValidNumber()) {
            errorMsg.innerHTML = "Invalid phone number.";
            errorMsg.style.display = "block";
            return false;
        } else {
            errorMsg.style.display = "none";
        }
        return true;
    }
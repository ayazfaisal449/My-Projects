
    //who get realestate validation
    // dropdown validation error
// Function to load options
function estateAssetsDropdown(select, type) {
    select.innerHTML = ''; // Clear the existing options
    let trustId = document.getElementById('trustId').value;

    // Fetch and load new options
    $.ajax({
        method: "get",
        url: "/estate/assets/dropdown/" + type,
        data: { trustId: trustId },
        success: function(data) {
            select.innerHTML = data; // Append the new options to the select element

            // If using a select picker, refresh it
            if ($(select).hasClass('selectpicker')) {
                $(select).selectpicker('refresh');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching options:', error);
        }
    });
}

// Event delegation for mousedown event to load options
document.addEventListener('mousedown', function(event) {
    if (event.target.matches('.realEstatePicker')) {
        estateAssetsDropdown(event.target, 1); // Pass the clicked element and type
    }
});

// Event delegation for change event to validate
document.addEventListener('change', function(event) {
    if (event.target.matches('.realEstatePicker')) {
        whoRealestateValidateDropdowns(); // Call the onchange validation function
    }
});

// Validation function
function whoRealestateValidateDropdowns() {
    var dropdowns = document.querySelectorAll("select[name='realestate_id[]']");
    var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
    var selectedValues = [];
    var validationMessage = '';

    dropdowns.forEach(function(dropdown) {
        var value = dropdown.value;
        if (value !== "") {
            if (selectedValues.includes(value)) {
                validationMessage = 'Selected property is already chosen in another dropdown.';
                return;
            }
            selectedValues.push(value);
        }
    });

    if (selectedValues.length < optionCount) {
        validationMessage = 'Not all real estate properties listed in dropdown are selected.';
    }

    var validationDiv = document.querySelector('.whoValidationMessage1');
    validationDiv.innerHTML = validationMessage;
}



    //gift validation
    function realestateGiftValidation(e) {
        var inputValue = $(e).val();
        // Validate input value
        if (inputValue < 100) {
            $(e).parent().next().html('Value must be at least 100');
        } else {
            $(e).parent().next().html('');
        }
    }
    //who get business validation
   // Function to load options for business assets
function businessAssetsDropdown(select, type) {
    console.log('onclick');

    select.innerHTML = ''; // Clear the existing options
    let trustId = document.getElementById('trustId').value;

    // Fetch and load new options
    $.ajax({
        method: "get",
        url: "/estate/assets/dropdown/" + type,
        data: { trustId: trustId },
        success: function(data) {
            select.innerHTML = data; // Append the new options to the select element

            // If using a select picker, refresh it
            if ($(select).hasClass('selectpicker')) {
                $(select).selectpicker('refresh');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching options:', error);
        }
    });
}

// Event delegation for mousedown event to load options
document.addEventListener('mousedown', function(event) {
    if (event.target.matches('.businessAssetPicker')) {
        businessAssetsDropdown(event.target, 2); // Pass the clicked element and type
    }
});

// Event delegation for change event to validate
document.addEventListener('change', function(event) {
    if (event.target.matches('.businessAssetPicker')) {
        whoBusinessValidateDropdowns(); // Call the onchange validation function
    }
});

// Validation function
function whoBusinessValidateDropdowns() {
    var dropdowns = document.querySelectorAll("select[name='business_intrest_id[]']");
    var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
    var selectedValues = [];
    var validationMessage = '';

    dropdowns.forEach(function(dropdown) {
        var value = dropdown.value;
        if (value !== "") {
            if (selectedValues.includes(value)) {
                validationMessage = 'Selected business is already chosen in another dropdown.';
                return;
            }
            selectedValues.push(value);
        }
    });

    if (selectedValues.length < optionCount) {
        validationMessage = 'Not all Business listed in dropdown are selected.';
    }

    var validationDiv = document.querySelector('.whoValidationMessage2');
    validationDiv.innerHTML = validationMessage;
}


    //business gift validation
    function businessGiftValidation(e) {
        var inputValue = $(e).val();
        // Validate input value
        if (inputValue < 100) {
            $(e).parent().next().html('Value must be at least 100');
        } else {
            $(e).parent().next().html('');
        }
    }

    //who get lifeinsurance validation

   // Function to load options for insurance assets
function insuranceAssetsDropdown(select, type) {
    console.log('onclick');

    select.innerHTML = ''; // Clear the existing options
    let trustId = document.getElementById('trustId').value;

    // Fetch and load new options
    $.ajax({
        method: "get",
        url: "/estate/assets/dropdown/" + type,
        data: { trustId: trustId },
        success: function(data) {
            select.innerHTML = data; // Append the new options to the select element

            // If using a select picker, refresh it
            if ($(select).hasClass('selectpicker')) {
                $(select).selectpicker('refresh');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching options:', error);
        }
    });
}

// Event delegation for mousedown event to load options
document.addEventListener('mousedown', function(event) {
    if (event.target.matches('.insuranceAssetPicker')) {
        insuranceAssetsDropdown(event.target, 3); // Pass the clicked element and type
    }
});

// Event delegation for change event to validate
document.addEventListener('change', function(event) {
    if (event.target.matches('.insuranceAssetPicker')) {
        whoInsurancesValidateDropdowns(); // Call the onchange validation function
    }
});

// Validation function
function whoInsurancesValidateDropdowns() {
    var dropdowns = document.querySelectorAll("select[name='insurance_company_id[]']");
    var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
    var selectedValues = [];
    var validationMessage = '';

    dropdowns.forEach(function(dropdown) {
        var value = dropdown.value;
        if (value !== "") {
            if (selectedValues.includes(value)) {
                validationMessage = 'Selected insurance company is already chosen in another dropdown.';
                return;
            }
            selectedValues.push(value);
        }
    });

    if (selectedValues.length < optionCount) {
        validationMessage = 'Not all insurance companies listed in dropdown are selected.';
    }

    var validationDiv = document.querySelector('.whoValidationMessage3');
    validationDiv.innerHTML = validationMessage;
}


    //life insurance gift validation
    function lifeinsuranceGiftValidation(e) {
        var inputValue = $(e).val();
        // Validate input value
        if (inputValue < 100) {
            $(e).parent().next().html('Value must be at least 100');
        } else {
            $(e).parent().next().html('');
        }
    }

    //who get financial Asset validation
    //who get financial Asset Dropdown validation
    // Function to load options for financial assets
function financialAssetsDropdown(select, type) {
    console.log('onclick');

    select.innerHTML = ''; // Clear the existing options
    let trustId = document.getElementById('trustId').value;

    // Fetch and load new options
    $.ajax({
        method: "get",
        url: "/estate/assets/dropdown/" + type,
        data: { trustId: trustId },
        success: function(data) {
            console.log(data); // Inspect the data structure

            // Append the new options to the select element
            select.innerHTML = data;

            // If using a select picker, refresh it
            if ($(select).hasClass('selectpicker')) {
                $(select).selectpicker('refresh');
            }
        },
        error: function(xhr, status, error) {
            console.error('Error fetching options:', error);
        }
    });
}

// Event delegation for mousedown event to load options
document.addEventListener('mousedown', function(event) {
    if (event.target.matches('.financialAssetPicker')) {
        financialAssetsDropdown(event.target, 4); // Pass the clicked element and type
    }
});

// Event delegation for change event to validate
document.addEventListener('change', function(event) {
    if (event.target.matches('.financialAssetPicker')) {
        whoFinancialsValidateDropdowns(); // Call the onchange validation function
    }
});

// Validation function
function whoFinancialsValidateDropdowns() {
    var dropdowns = document.querySelectorAll("select[name='financial_institute_id[]']");
    var optionCount = dropdowns[0].childElementCount - 1; // Initialize count
    var selectedValues = [];
    var validationMessage = '';

    dropdowns.forEach(function(dropdown) {
        var value = dropdown.value;
        if (value !== "") {
            if (selectedValues.includes(value)) {
                validationMessage = 'Selected financial institution is already chosen in another dropdown.';
                return;
            }
            selectedValues.push(value);
        }
    });

    if (selectedValues.length < optionCount) {
        validationMessage = 'Not all financial institutions listed in the dropdown have been selected.';
    }

    var validationDiv = document.querySelector('.whoValidationMessage4');
    validationDiv.innerHTML = validationMessage;
}



    //financial git validation
    function financialAssetGiftValidation(e) {
        var inputValue = $(e).val();
        // Validate input value
        if (inputValue < 100) {
            $(e).parent().next().html('Value must be at least 100');
        } else {
            $(e).parent().next().html('');
        }
    }
    //who get Automobiles validation
    function automobilesGiftValidation(e) {
        var inputValue = $(e).val();
        // Validate input value
        if (inputValue < 100) {
            $(e).parent().next().html('Value must be at least 100');
        } else {
            $(e).parent().next().html('');
        }
    }
    //who get Household validation
    function householdGiftValidation(e) {
        var inputValue = $(e).val();
        // Validate input value
        if (inputValue < 100) {
            $(e).parent().next().html('Value must be at least 100');
        } else {
            $(e).parent().next().html('');
        }
    }


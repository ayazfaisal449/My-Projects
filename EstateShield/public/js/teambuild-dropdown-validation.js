
    //trustee dropdown validation error
    function trusteeValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='trusrtee_backup[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage');
        validationDiv.innerHTML = validationMessage;
    }

     //EXECUTOR dropdown validation error
     function executorValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='executor_backup[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage1');
        validationDiv.innerHTML = validationMessage;
    }

     //EXECUTOR2 dropdown validation error
     function executor2ValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='executor2_backup[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage2');
        validationDiv.innerHTML = validationMessage;
    }
    //GUARDIAN dropdown validation error
    function guardianValidateDropdowns() {

        var dropdowns = document.querySelectorAll("select[name='guardian_backup[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {

                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage3');
        validationDiv.innerHTML = validationMessage;
    }
     //Healthcare dropdown validation error
     function healthcareValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='healthcare_agent_backup[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage4');
        validationDiv.innerHTML = validationMessage;
    }

     //Healthcare2 dropdown validation error
     function healthcare2ValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='healthcare_agent_backup2[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage5');
        validationDiv.innerHTML = validationMessage;
    }

         //Financial dropdown validation error
         function financialValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='financial_agent_backup[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage6');
        validationDiv.innerHTML = validationMessage;
    }

     //Financial2 dropdown validation error
     function financial2ValidateDropdowns() {
        var dropdowns = document.querySelectorAll("select[name='financial_agent_backup2[]']");
        var selectedValues = [];
        var validationMessage = '';

        dropdowns.forEach(function(dropdown) {
            var value = dropdown.value;
            if (value !== "") {
                if (selectedValues.includes(value)) {
                    validationMessage = 'Selected candidate already chosen in another dropdown.';
                    return;
                }
                selectedValues.push(value);
            }
        });

        if (validationMessage === '') {
            for (var i = 0; i < selectedValues.length; i++) {
                // if (selectedValues[i] === 'primary') {
                //     validationMessage = 'Primary candidate must be selected first.';
                //     break;
                // }
                if (selectedValues[i] === 'backup1' && !selectedValues.includes('primary')) {
                    validationMessage = 'Primary candidate must be selected before Back-up #1.';
                    break;
                }
                // if (selectedValues[i] === 'backup2' && !selectedValues.includes('backup1')) {
                //     validationMessage = 'Back-up #1 must be selected before Back-up #2.';
                //     break;
                // }
                // if (selectedValues[i] === 'backup3' && !selectedValues.includes('backup2')) {
                //     validationMessage = 'Back-up #2 must be selected before Back-up #3.';
                //     break;
                // }
            }
        }

        var validationDiv = document.getElementById('validationMessage7');
        validationDiv.innerHTML = validationMessage;
    }


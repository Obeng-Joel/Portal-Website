// ========================================
// STUDENT PORTAL - JAVASCRIPT
// ========================================

// Wait for the page to fully load
document.addEventListener('DOMContentLoaded', function() {
    
    // ========================================
    // STATE & LOCAL GOVERNMENT DROPDOWNS
    // ========================================
    
    // Get references to the dropdown elements
    const stateSelect = document.getElementById('state_origin');
    const localGovSelect = document.getElementById('local_gov');
    
    // Check if we're on the form page (these elements exist)
    if (stateSelect && localGovSelect) {
        
        // ========================================
        // LOAD STATES FROM JSON FILE
        // ========================================
        
        // Fetch the states.json file
        fetch('states.json')
            .then(function(response) {
                // Check if the response is successful
                if (!response.ok) {
                    throw new Error('Could not load states.json');
                }
                // Convert the response to JSON
                return response.json();
            })
            .then(function(data) {
                // Data contains our states array
                const states = data.states;
                
                // Populate the state dropdown
                populateStates(stateSelect, states);
                
                // Store states data for later use (when selecting LGA)
                window.statesData = states;
                
                // Add event listener for state change
                stateSelect.addEventListener('change', function() {
                    // Get the selected state name
                    const selectedState = this.value;
                    
                    // Find the state in our data
                    const stateData = states.find(function(s) {
                        return s.state === selectedState;
                    });
                    
                    // If state found, populate LGAs
                    if (stateData) {
                        populateLocalGovernments(localGovSelect, stateData.local);
                    } else {
                        // If no state selected, clear LGAs
                        populateLocalGovernments(localGovSelect, []);
                    }
                });
            })
            .catch(function(error) {
                // If there's an error loading the file
                console.error('Error loading states:', error);
                // Show a message in the state dropdown
                stateSelect.innerHTML = '<option value="">Error loading states</option>';
            });
    }
    
    // ========================================
    // HELPER FUNCTIONS
    // ========================================
    
    /**
     * Populate the state dropdown with options
     * @param {HTMLElement} selectElement - The select element
     * @param {Array} states - Array of state objects
     */
    function populateStates(selectElement, states) {
        // Clear existing options (except the first one)
        selectElement.innerHTML = '<option value="">Select State</option>';
        
        // Loop through each state and add as an option
        states.forEach(function(state) {
            const option = document.createElement('option');
            option.value = state.state;
            option.textContent = state.state;
            selectElement.appendChild(option);
        });
    }
    
    /**
     * Populate the local government dropdown with options
     * @param {HTMLElement} selectElement - The select element
     * @param {Array} locals - Array of local government names
     */
    function populateLocalGovernments(selectElement, locals) {
        // Clear existing options (except the first one)
        selectElement.innerHTML = '<option value="">Select Local Government</option>';
        
        // If no locals provided, just show the default option
        if (!locals || locals.length === 0) {
            return;
        }
        
        // Loop through each LGA and add as an option
        locals.forEach(function(local) {
            const option = document.createElement('option');
            option.value = local;
            option.textContent = local;
            selectElement.appendChild(option);
        });
    }
    
    // ========================================
    // FORM VALIDATION (Optional)
    // ========================================
    
    // Get the form
    const form = document.querySelector('.form-container');
    
    if (form) {
        // Add submit event listener
        form.addEventListener('submit', function(event) {
            // Get all required fields
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            // Check each required field
            requiredFields.forEach(function(field) {
                // Remove existing error class
                field.classList.remove('error');
                
                // Check if field is empty
                if (field.value.trim() === '') {
                    isValid = false;
                    field.classList.add('error');
                }
            });
            
            // If form is invalid, prevent submission
            if (!isValid) {
                event.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    };
    
}); 
// End DOMContentLoaded
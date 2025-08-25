/**
 * Remove Dropdown Arrows Script
 * 
 * This script removes dropdown arrows from search input fields
 * by replacing them with custom styled inputs.
 */
document.addEventListener('DOMContentLoaded', function() {
    function removeDropdownArrows() {
        const searchInputs = document.querySelectorAll('input[placeholder="Enter Rego or VIN"]');
        
        searchInputs.forEach(function(input) {
            let wrapper = input.parentElement;
            if (!wrapper.classList.contains('custom-input-wrapper')) {
                wrapper = document.createElement('div');
                wrapper.className = 'custom-input-wrapper';
                input.parentNode.insertBefore(wrapper, input);
                wrapper.appendChild(input);
            }
            
            input.style.appearance = 'none';
            input.style.webkitAppearance = 'none';
            input.style.mozAppearance = 'none';
            input.style.msAppearance = 'none';
            input.style.backgroundImage = 'none';
            input.style.backgroundColor = 'white';
            input.style.paddingLeft = '55px';
            input.style.paddingRight = '15px';
            input.style.height = '50px';
            input.style.width = '100%';
            input.style.border = '1px solid #ddd';
            input.style.borderRadius = '5px';
            input.style.fontSize = '1rem';
            
            input.setAttribute('autocomplete', 'off');
            input.setAttribute('list', 'off');
            input.setAttribute('data-lpignore', 'true');
            
            input.type = 'text';
        });
        
        const style = document.createElement('style');
        style.textContent = `
            input[placeholder="Enter Rego or VIN"] {
                -webkit-appearance: none !important;
                -moz-appearance: none !important;
                appearance: none !important;
                background-image: none !important;
            }
            
            input[placeholder="Enter Rego or VIN"]::-webkit-calendar-picker-indicator,
            input[placeholder="Enter Rego or VIN"]::-webkit-list-button,
            input[placeholder="Enter Rego or VIN"]::-webkit-clear-button,
            input[placeholder="Enter Rego or VIN"]::-webkit-search-cancel-button,
            input[placeholder="Enter Rego or VIN"]::-webkit-search-decoration,
            input[placeholder="Enter Rego or VIN"]::-webkit-inner-spin-button,
            input[placeholder="Enter Rego or VIN"]::-webkit-outer-spin-button {
                display: none !important;
                opacity: 0 !important;
                -webkit-appearance: none !important;
                appearance: none !important;
                width: 0 !important;
                height: 0 !important;
            }
        `;
        document.head.appendChild(style);
    }
    
    removeDropdownArrows();
    
    setTimeout(removeDropdownArrows, 500);
});

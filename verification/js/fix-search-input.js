/**
 * Fix Search Input Script
 * 
 * This script completely replaces the search input fields with custom elements
 * to eliminate the dropdown arrow issue.
 */
document.addEventListener('DOMContentLoaded', function() {
    function fixSearchInputs() {
        const searchInputIds = [7, 9, 11]; // These are the devinid values from the HTML
        
        searchInputIds.forEach(function(id) {
            const input = document.querySelector(`[devinid="${id}"]`);
            
            if (input) {
                const form = input.closest('form');
                
                if (form) {
                    const customInputContainer = document.createElement('div');
                    customInputContainer.className = 'custom-search-container';
                    customInputContainer.style.position = 'relative';
                    customInputContainer.style.width = '100%';
                    
                    const iconElement = document.createElement('i');
                    iconElement.className = 'fas fa-car';
                    iconElement.style.position = 'absolute';
                    iconElement.style.left = '15px';
                    iconElement.style.top = '50%';
                    iconElement.style.transform = 'translateY(-50%)';
                    iconElement.style.color = '#007bff';
                    iconElement.style.fontSize = '18px';
                    iconElement.style.zIndex = '2';
                    
                    const customInput = document.createElement('input');
                    customInput.type = 'text';
                    customInput.name = 'identifier';
                    customInput.placeholder = 'Enter Rego or VIN';
                    customInput.required = true;
                    customInput.style.width = '100%';
                    customInput.style.height = '50px';
                    customInput.style.paddingLeft = '55px';
                    customInput.style.paddingRight = '15px';
                    customInput.style.border = '1px solid #ddd';
                    customInput.style.borderRadius = '5px';
                    customInput.style.fontSize = '1rem';
                    customInput.style.backgroundColor = 'white';
                    customInput.style.appearance = 'none';
                    customInput.style.webkitAppearance = 'none';
                    customInput.style.mozAppearance = 'none';
                    customInput.style.backgroundImage = 'none';
                    
                    customInput.setAttribute('autocomplete', 'off');
                    customInput.setAttribute('list', 'off');
                    customInput.setAttribute('data-lpignore', 'true');
                    
                    customInput.addEventListener('input', function() {
                        const value = this.value.trim();
                        const stateContainer = form.querySelector('.state-select');
                        
                        if (stateContainer) {
                            if (value.length > 0 && value.length < 10 && !/^[A-HJ-NPR-Z0-9]{17}$/i.test(value)) {
                                stateContainer.style.display = 'block';
                            } else {
                                stateContainer.style.display = 'none';
                            }
                        }
                        
                        document.querySelectorAll('.custom-search-container input').forEach(function(otherInput) {
                            if (otherInput !== customInput) {
                                otherInput.value = value;
                            }
                        });
                    });
                    
                    customInputContainer.appendChild(iconElement);
                    customInputContainer.appendChild(customInput);
                    
                    input.parentNode.replaceChild(customInputContainer, input);
                }
            }
        });
    }
    
    fixSearchInputs();
    
    setTimeout(fixSearchInputs, 500);
});

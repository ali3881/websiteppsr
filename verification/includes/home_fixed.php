<div class="hero-slider">
    <!-- Fixed Search Panel -->
    <div class="fixed-search-panel">
        <div class="container">
            <div class="search-panel">
                <h2>Verify Before You Buy – Get Your PPSR Report!</h2>
                <form action="index.php?page=search" method="post" class="search-form">
                    <div class="form-group">
                        <div class="input-with-icon">
                            <i class="fas fa-car"></i>
                            <div class="custom-input-wrapper">
                                <div class="custom-input">
                                    <input type="text" name="identifier" id="identifier" placeholder="Enter Rego or VIN" required autocomplete="off" list="off" style="appearance: none !important; -webkit-appearance: none !important; -moz-appearance: none !important; background-image: none !important; border: none; outline: none; width: 100%; height: 100%; padding-left: 55px; padding-right: 15px; background-color: transparent;">
                                </div>
                            </div>
                            <div class="validation-message"></div>
                        </div>
                    </div>
                    <div class="state-select" id="stateSelectContainer" style="display: none;">
                        <div class="select-wrapper">
                            <select name="state" id="stateSelect" class="styled-select">
                                <option value="">Select State</option>
                                <option value="NSW">New South Wales</option>
                                <option value="VIC">Victoria</option>
                                <option value="QLD">Queensland</option>
                                <option value="WA">Western Australia</option>
                                <option value="SA">South Australia</option>
                                <option value="TAS">Tasmania</option>
                                <option value="ACT">Australian Capital Territory</option>
                                <option value="NT">Northern Territory</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary search-btn">Get report</button>
                </form>
            </div>
        </div>
    </div>

    <div class="slides">
        <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1583121274602-3e2820c69888?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <div class="container">
                    <div class="hero-content-wrapper">
                        <div class="hero-text">
                            <h1>Unlock Vehicle History with a PPSR Check</h1>
                            <p>Know before you buy—get crucial details on any vehicle or valuable asset in seconds.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <div class="container">
                    <div class="hero-content-wrapper">
                        <div class="hero-text">
                            <h1>Avoid Buying Stolen Vehicles</h1>
                            <p>Check if a vehicle has been reported stolen before making your purchase decision.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <div class="container">
                    <div class="hero-content-wrapper">
                        <div class="hero-text">
                            <h1>Check for Outstanding Finance</h1>
                            <p>Discover if a vehicle has money owing on it before you commit to buying.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="slider-controls">
        <div class="slider-dots">
            <span class="dot active" data-slide="0"></span>
            <span class="dot" data-slide="1"></span>
            <span class="dot" data-slide="2"></span>
        </div>
    </div>
</div>

<div class="features">
    <div class="feature">
        <div class="feature-icon">
            <i class="fas fa-search"></i>
        </div>
        <h3>Multiple Search Options</h3>
        <p>Search by Vehicle Identification Number (VIN) or Registration Number to get detailed information about a vehicle's history.</p>
    </div>
    
    <div class="feature">
        <div class="feature-icon">
            <i class="fas fa-file-pdf"></i>
        </div>
        <h3>Detailed Reports</h3>
        <p>Get comprehensive reports in PDF and HTML formats that you can download, print, or share.</p>
    </div>
    
    <div class="feature">
        <div class="feature-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Secure & Reliable</h3>
        <p>Our service uses secure connections and follows Australian data privacy regulations to protect your information.</p>
    </div>
</div>

<div class="about-section">
    <h2>About PPSR</h2>
    <p>The Personal Property Securities Register (PPSR) is the single, national online database of security interests in personal property in Australia.</p>
    <p>Personal property generally includes all forms of property other than land, buildings and fixtures. Searching the PPSR before you buy could save you from buying something that has money owing on it.</p>
    <p>Our service provides an easy-to-use interface for searching the PPSR database and getting detailed reports about vehicles.</p>
</div>

<div class="how-it-works">
    <h2>How It Works</h2>
    
    <div class="steps">
        <div class="step">
            <div class="step-number">1</div>
            <h3>Start a Search</h3>
            <p>Begin a PPSR search as a guest or create an account to save your search history.</p>
        </div>
        
        <div class="step">
            <div class="step-number">2</div>
            <h3>Enter Vehicle Details</h3>
            <p>Enter either the Vehicle Identification Number (VIN) or Registration Number of the vehicle you want to check.</p>
        </div>
        
        <div class="step">
            <div class="step-number">3</div>
            <h3>Make Payment</h3>
            <p>Pay the search fee using our secure payment gateway.</p>
        </div>
        
        <div class="step">
            <div class="step-number">4</div>
            <h3>Get Your Report</h3>
            <p>View and download your detailed PPSR report in PDF or HTML format.</p>
        </div>
    </div>
</div>

<style>
/* Fixed Search Panel Styles */
.fixed-search-panel {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 10;
    pointer-events: none;
}

.fixed-search-panel .container {
    height: 100%;
    display: flex;
    align-items: center;
}

.fixed-search-panel .search-panel {
    pointer-events: auto;
    flex: 0 0 40%;
    max-width: 450px;
    background-color: rgba(255, 255, 255, 0.9);
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    color: #333;
}

/* Adjust hero text positioning */
.hero-content-wrapper {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 2rem;
}

.hero-text {
    flex: 0 0 55%;
    text-align: right;
}

/* Hide dropdown arrows in all browsers */
input[placeholder="Enter Rego or VIN"] {
    appearance: none !important;
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    background-image: none !important;
    background-color: white !important;
    padding-left: 55px !important;
    padding-right: 15px !important;
    border-radius: 5px !important;
}

/* Hide all browser-specific dropdown indicators */
input[placeholder="Enter Rego or VIN"]::-webkit-calendar-picker-indicator,
input[placeholder="Enter Rego or VIN"]::-webkit-list-button,
input[placeholder="Enter Rego or VIN"]::-webkit-clear-button,
input[placeholder="Enter Rego or VIN"]::-webkit-search-cancel-button,
input[placeholder="Enter Rego or VIN"]::-webkit-search-decoration,
input[placeholder="Enter Rego or VIN"]::-webkit-inner-spin-button,
input[placeholder="Enter Rego or VIN"]::-webkit-outer-spin-button,
input[placeholder="Enter Rego or VIN"]::-webkit-textfield-decoration-container {
    display: none !important;
    opacity: 0 !important;
    -webkit-appearance: none !important;
    appearance: none !important;
    width: 0 !important;
    height: 0 !important;
    visibility: hidden !important;
    position: absolute !important;
    pointer-events: none !important;
}

/* Firefox specific */
input[placeholder="Enter Rego or VIN"]::-moz-calendar-picker-indicator,
input[placeholder="Enter Rego or VIN"]::-moz-list-button,
input[placeholder="Enter Rego or VIN"]::-moz-clear-button {
    display: none !important;
    opacity: 0 !important;
    -moz-appearance: none !important;
    appearance: none !important;
}

/* Edge/IE specific */
input[placeholder="Enter Rego or VIN"]::-ms-clear,
input[placeholder="Enter Rego or VIN"]::-ms-reveal {
    display: none !important;
    opacity: 0 !important;
}

/* Override any browser-specific styling */
input[placeholder="Enter Rego or VIN"] {
    background-position: 0 0 !important;
    background-repeat: no-repeat !important;
    background-size: 0 0 !important;
}

/* Responsive adjustments */
@media (max-width: 992px) {
    .fixed-search-panel .container {
        justify-content: center;
    }
    
    .fixed-search-panel .search-panel {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 2rem;
    }
    
    .hero-content-wrapper {
        justify-content: center;
    }
    
    .hero-text {
        flex: 0 0 100%;
        text-align: center;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.dot');
    const totalSlides = slides.length;
    
    const slideInterval = setInterval(nextSlide, 5000);
    
    function showSlide(index) {
        slides.forEach(slide => {
            slide.classList.remove('active');
        });
        
        dots.forEach(dot => {
            dot.classList.remove('active');
        });
        
        slides[index].classList.add('active');
        dots[index].classList.add('active');
        
        currentSlide = index;
    }
    
    function nextSlide() {
        let nextIndex = currentSlide + 1;
        if (nextIndex >= totalSlides) {
            nextIndex = 0;
        }
        showSlide(nextIndex);
    }
    
    function prevSlide() {
        let prevIndex = currentSlide - 1;
        if (prevIndex < 0) {
            prevIndex = totalSlides - 1;
        }
        showSlide(prevIndex);
    }
    
    dots.forEach(dot => {
        dot.addEventListener('click', function() {
            const slideIndex = parseInt(this.getAttribute('data-slide'));
            showSlide(slideIndex);
            clearInterval(slideInterval); // Stop auto-advance when user interacts
        });
    });
    
    const identifierInput = document.getElementById('identifier');
    const stateContainer = document.getElementById('stateSelectContainer');
    
    function removeDropdownArrows() {
        const searchInputs = document.querySelectorAll('input[placeholder="Enter Rego or VIN"]');
        
        searchInputs.forEach(input => {
            const newInput = input.cloneNode(true);
            
            newInput.style.appearance = 'none';
            newInput.style.webkitAppearance = 'none';
            newInput.style.mozAppearance = 'none';
            newInput.style.msAppearance = 'none';
            newInput.style.backgroundImage = 'none';
            newInput.style.backgroundColor = 'white';
            newInput.style.paddingLeft = '55px';
            newInput.style.paddingRight = '15px';
            newInput.style.borderRadius = '5px';
            
            newInput.setAttribute('autocomplete', 'off');
            newInput.setAttribute('list', 'off');
            newInput.setAttribute('data-lpignore', 'true');
            
            if (input.parentNode) {
                input.parentNode.replaceChild(newInput, input);
            }
        });
    }
    
    removeDropdownArrows();
    
    setTimeout(removeDropdownArrows, 500);
    
    if (identifierInput) {
        identifierInput.addEventListener('input', function() {
            const value = this.value.trim();
            
            if (value.length > 0 && value.length < 10 && !/^[A-HJ-NPR-Z0-9]{17}$/i.test(value)) {
                stateContainer.style.display = 'block';
            } else {
                stateContainer.style.display = 'none';
            }
        });
    }
});
</script>

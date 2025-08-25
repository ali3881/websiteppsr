<div class="hero-slider">
    <div class="slides">
        <div class="slide active" style="background-image: url('https://images.unsplash.com/photo-1583121274602-3e2820c69888?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Search panel will be positioned here -->
                        </div>
                        <div class="col-md-6">
                            <div class="hero-text">
                                <h1>Unlock Vehicle History with a PPSR Check</h1>
                                <p>Know before you buy—get crucial details on any vehicle or valuable asset in seconds.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1552519507-da3b142c6e3d?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Search panel will be positioned here -->
                        </div>
                        <div class="col-md-6">
                            <div class="hero-text">
                                <h1>Avoid Buying Stolen Vehicles</h1>
                                <p>Check if a vehicle has been reported stolen before making your purchase decision.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="slide" style="background-image: url('https://images.unsplash.com/photo-1494976388531-d1058494cdd8?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1920&q=80');">
            <div class="slide-content">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Search panel will be positioned here -->
                        </div>
                        <div class="col-md-6">
                            <div class="hero-text">
                                <h1>Check for Outstanding Finance</h1>
                                <p>Discover if a vehicle has money owing on it before you commit to buying.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Fixed Search Panel -->
    <div class="search-panel-container">
        <div class="search-panel">
            <h2>Verify Before You Buy – Get Your PPSR Report!</h2>
            <form action="index.php?page=search" method="post" class="search-form">
                <div class="form-group">
                    <div class="input-with-icon">
                        <i class="fas fa-car"></i>
                        <input type="text" name="identifier" id="identifier" placeholder="Enter Rego or VIN" required>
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
/* Hero Slider Styles */
.hero-slider {
    position: relative;
    width: 100%;
    height: 600px;
    overflow: hidden;
}

.slides {
    width: 100%;
    height: 100%;
    position: relative;
}

.slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    opacity: 0;
    transition: opacity 1s ease-in-out;
    display: flex;
    align-items: center;
}

.slide.active {
    opacity: 1;
    z-index: 1;
}

.slide::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 0;
}

.slide-content {
    position: relative;
    z-index: 2;
    width: 100%;
    color: white;
}

.row {
    display: flex;
    flex-wrap: wrap;
}

.col-md-6 {
    flex: 0 0 50%;
    max-width: 50%;
}

/* Search Panel Styles */
.search-panel-container {
    position: absolute;
    top: 0;
    left: 0;
    width: 50%;
    height: 100%;
    z-index: 10;
    display: flex;
    align-items: center;
    padding-left: 15px;
    padding-right: 15px;
}

.search-panel {
    width: 100%;
    max-width: 450px;
    background-color: rgba(255, 255, 255, 0.9);
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    color: #333;
    margin-left: auto;
    margin-right: auto;
}

.search-panel h2 {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    color: #007bff;
    font-weight: 600;
}

.hero-text {
    padding-left: 15px;
    padding-right: 15px;
    text-align: left;
}

.hero-text h1 {
    font-size: 2.5rem;
    margin-bottom: 1rem;
    font-weight: 700;
}

.hero-text p {
    font-size: 1.25rem;
    margin-bottom: 2rem;
}

.search-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #007bff;
    font-size: 18px;
    z-index: 2;
}

.input-with-icon input {
    width: 100%;
    height: 50px;
    padding-left: 55px;
    padding-right: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 1rem;
    
    /* Remove dropdown arrow in all browsers */
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-image: none !important;
}

/* Hide all browser-specific elements */
.input-with-icon input::-webkit-calendar-picker-indicator,
.input-with-icon input::-webkit-list-button,
.input-with-icon input::-webkit-clear-button,
.input-with-icon input::-webkit-inner-spin-button,
.input-with-icon input::-webkit-outer-spin-button,
.input-with-icon input::-webkit-search-cancel-button,
.input-with-icon input::-webkit-search-decoration,
.input-with-icon input::-webkit-search-results-button,
.input-with-icon input::-webkit-search-results-decoration {
    display: none !important;
    opacity: 0 !important;
    -webkit-appearance: none !important;
    appearance: none !important;
    width: 0 !important;
    height: 0 !important;
}

/* Firefox specific */
.input-with-icon input::-moz-calendar-picker-indicator {
    display: none !important;
}

/* Edge/IE specific */
.input-with-icon input::-ms-clear,
.input-with-icon input::-ms-reveal {
    display: none !important;
}

.search-btn {
    height: 50px;
    font-size: 1.1rem;
    font-weight: 600;
    width: 100%;
    margin-top: 1rem;
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

.search-btn:hover {
    background-color: #0069d9;
    border-color: #0062cc;
}

.slider-controls {
    position: absolute;
    bottom: 30px;
    left: 0;
    width: 100%;
    z-index: 10;
    display: flex;
    justify-content: center;
}

.slider-dots {
    display: flex;
    gap: 10px;
}

.dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    background-color: rgba(255, 255, 255, 0.5);
    cursor: pointer;
    transition: all 0.3s ease;
}

.dot.active {
    background-color: white;
    transform: scale(1.2);
}

/* State select styling */
.state-select {
    margin-top: 1rem;
}

.select-wrapper {
    position: relative;
}

.styled-select {
    width: 100%;
    height: 50px;
    padding: 0 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: white;
    font-size: 1rem;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    cursor: pointer;
}

.select-wrapper::after {
    content: '\f078';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #007bff;
}

/* Features section */
.features {
    display: flex;
    justify-content: space-between;
    padding: 4rem 0;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
}

.feature {
    flex: 0 0 30%;
    text-align: center;
    padding: 2rem;
    background-color: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    margin-bottom: 2rem;
}

.feature-icon {
    font-size: 3rem;
    color: #007bff;
    margin-bottom: 1.5rem;
}

.feature h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
}

.feature p {
    color: #6c757d;
}

/* About section */
.about-section {
    background-color: #f8f9fa;
    padding: 4rem 0;
    text-align: center;
}

.about-section h2 {
    font-size: 2.5rem;
    margin-bottom: 2rem;
    color: #343a40;
}

.about-section p {
    max-width: 800px;
    margin: 0 auto 1.5rem;
    color: #6c757d;
    font-size: 1.1rem;
    line-height: 1.6;
}

/* How it works section */
.how-it-works {
    padding: 4rem 0;
    text-align: center;
}

.how-it-works h2 {
    font-size: 2.5rem;
    margin-bottom: 3rem;
    color: #343a40;
}

.steps {
    display: flex;
    justify-content: space-between;
    max-width: 1200px;
    margin: 0 auto;
    flex-wrap: wrap;
}

.step {
    flex: 0 0 22%;
    position: relative;
    padding: 2rem;
    background-color: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    margin-bottom: 2rem;
}

.step-number {
    position: absolute;
    top: -25px;
    left: 50%;
    transform: translateX(-50%);
    width: 50px;
    height: 50px;
    background-color: #007bff;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    font-weight: 700;
}

.step h3 {
    margin-top: 1rem;
    margin-bottom: 1rem;
    font-size: 1.3rem;
}

.step p {
    color: #6c757d;
}

/* Responsive Styles */
@media (max-width: 992px) {
    .hero-slider {
        height: 800px;
    }
    
    .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .search-panel-container {
        width: 100%;
        height: auto;
        position: relative;
        padding: 2rem 15px;
    }
    
    .search-panel {
        max-width: 100%;
    }
    
    .hero-text {
        text-align: center;
        padding-top: 2rem;
    }
    
    .feature, .step {
        flex: 0 0 45%;
    }
}

@media (max-width: 768px) {
    .hero-slider {
        height: 900px;
    }
    
    .hero-text h1 {
        font-size: 2rem;
    }
    
    .feature, .step {
        flex: 0 0 100%;
    }
}

@media (max-width: 576px) {
    .search-panel {
        padding: 1.5rem;
    }
    
    .hero-text h1 {
        font-size: 1.75rem;
    }
    
    .hero-text p {
        font-size: 1rem;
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

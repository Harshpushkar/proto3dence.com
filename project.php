<meta charset="UTF-8">
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />
<!-- feacting the header -->
<?php include 'header.php'; ?>


<?php include 'popup.php'; ?>


<section class="services-banner text-center text-white position-relative overflow-hidden">
    <div class="container position-relative z-2 py-5">
        <header class="py-5" data-aos="fade-down">
            <h2 class="fw-bold text-uppercase mb-3">Our Projects</h2>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="150">
                Innovative 3D Solutions Crafted with Precision
            </p>
        </header>
    </div>
</section>


<!-- fetching the projet section -->
<?php include 'project-section.php'; ?>



<script>
document.addEventListener('DOMContentLoaded', function() {
    // Select all Read More buttons inside project section
    const buttons = document.querySelectorAll('#project-section button');

    buttons.forEach(btn => {
        // Change text to 'Get a Quote'
        btn.textContent = 'Get a Quote';

        // Remove any parent <a> if exists
        if (btn.parentElement.tagName === 'A') {
            const wrapper = btn.parentElement;
            wrapper.replaceWith(btn);
        }

        // Add class to trigger popup
        btn.classList.add('open-quote');

        // Click event to show offcanvas
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const offcanvasEl = document.getElementById('quoteOffcanvas');
            const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
            offcanvasInstance.show();
        });
    });
});
</script>





<div class="container py-5 testimonials-section">
    <div class="row">
        <!-- Left Side Image -->
        <div class="col-md-4 d-flex justify-content-center align-items-center">
            <img src="https://i.pinimg.com/736x/f6/3f/6d/f63f6d842209c7a8ea52700ffe1d870a.jpg"
                class="img-fluid rounded testimonial-img" alt="Testimonial">
        </div>

        <!-- Right Side Content -->
        <div class="col-md-8">
            <div class="row mb-2">
                <div class="col-12">
                    <span class="text-primary">Testimonials</span>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <h1 class="fw-bold">Proven Results Backed by Real Feedback</h1>
                </div>
            </div>

            <div class="row align-items-center mb-3">
                <div class="col-auto">
                    <span class="display-4 fw-bold">0.71</span>
                </div>
                <div class="col-auto px-0">
                    <span class="bg-primary rounded px-2 py-1 text-white">★★★★★</span>
                </div>
                <div class="col-auto align-self-end text-muted">
                    <span>8,993 Reviews</span>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-12">
                    <p class="testimonial-intro">
                        We take pride in consistently exceeding expectations with expert support, reliable service,
                        and high-performance 3D solutions every time.
                    </p>
                </div>
            </div>

            <div class="row">
                <!-- Testimonial 1 -->
                <div class="col-md-6 mb-3">
                    <div class="testimonial-card border rounded p-3 h-100">
                        <em>
                            We rely on your precision printing for turbine prototypes.
                            The parts are consistently flawless and delivered within our tight deadlines.
                        </em>
                        <div class="mt-3 d-flex align-items-center">
                            <img src="https://i.pinimg.com/1200x/c5/37/a9/c537a9b083bf01d5de78b145828b7b33.jpg"
                                alt="Marcus Tran" class="rounded-circle me-2 testimonial-avatar">
                            <div>
                                <div class="fw-bold">Marcus Tran</div>
                                <small class="text-primary">Lead Mechanical Engineer</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="col-md-6 mb-3">
                    <div class="testimonial-card border rounded p-3 h-100">
                        <em>
                            Your 3D prints exceeded expectations with incredible detail and durability.
                            Fast delivery and professional support made the process seamless.
                        </em>
                        <div class="mt-3 d-flex align-items-center">
                            <img src="https://i.pinimg.com/1200x/c5/37/a9/c537a9b083bf01d5de78b145828b7b33.jpg"
                                alt="James Ellison" class="rounded-circle me-2 testimonial-avatar">
                            <div>
                                <div class="fw-bold">James Ellison</div>
                                <small class="text-primary">Product Designer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<!-- HOME PAGE FEATURE CARDS AND SAME CARDS USED IN PROJECT SECTION -->
<div class="container py-5">
    <div class="row align-items-center gx-4 gy-4">
        <!-- Features Cards -->
        <div class="col-12 col-lg-9">
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-12 col-md-4">
                    <div class="feature-card rounded-4 py-4 px-4 h-100 d-flex flex-column justify-content-center">
                        <div class="mb-3">
                            <div class="icon-wrap rounded-3 d-inline-block p-3">
                                <i class="bi bi-cash-stack icon-lg"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 fs-4">Transparent Pricing</h4>
                        <p class="mb-0 fs-6">Clear and honest pricing from the start so you always know exactly what you
                            will pay.</p>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-12 col-md-4">
                    <div class="feature-card rounded-4 py-4 px-4 h-100 d-flex flex-column justify-content-center">
                        <div class="mb-3">
                            <div class="icon-wrap rounded-3 d-inline-block p-3">
                                <i class="bi bi-box-seam icon-lg"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 fs-4">No Minimum Order</h4>
                        <p class="mb-0 fs-6">Whether one piece or one hundred we serve every order with equal precision
                            and care.</p>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-12 col-md-4">
                    <div class="feature-card rounded-4 py-4 px-4 h-100 d-flex flex-column justify-content-center">
                        <div class="mb-3">
                            <div class="icon-wrap rounded-3 d-inline-block p-3">
                                <i class="bi bi-bullseye icon-lg"></i>
                            </div>
                        </div>
                        <h4 class="fw-bold mb-3 fs-4">Accurate Prototyping</h4>
                        <p class="mb-0 fs-6">Get prototypes that match your vision with professional-grade precision and
                            dimensional accuracy every time.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Clients and Trust Statement -->
        <div class="col-12 col-lg-3 d-flex flex-column align-items-start justify-content-center">
            <h2 class="fw-bold display-6" style="line-height:1.05;">Trusted by<br>Professionals <br>Worldwide</h2>

            <div class="mt-4 mb-2 d-flex align-items-center w-100">
                <span class="me-2 fs-6">
                    <span class="text-primary fs-3">&bull;</span> Satisfied Client
                </span>
            </div>

            <div class="d-flex align-items-center mb-2 avatars-wrap">
                <span class="fw-bold text-primary fs-1-5 me-3">98%</span>

                <div class="avatars">
                    <img src="https://i.pinimg.com/736x/df/26/29/df2629099446e19945caf61fa04e96a7.jpg"
                        class="rounded-circle avatar" alt="client1">
                    <img src="https://i.pinimg.com/736x/bc/a2/d6/bca2d6d69e094f0506d60ac3bdf75ec9.jpg"
                        class="rounded-circle avatar" alt="client2">
                    <img src="https://i.pinimg.com/736x/28/a2/00/28a200a3534677a0671105c52ca6160d.jpg"
                        class="rounded-circle avatar" alt="client3">
                </div>
            </div>
        </div>
    </div>
</div>





<!-- Parallax Banner -->
<section class="banner-section py-5">
    <div class="container">
        <div class="row align-items-center">

            <!-- Image Column -->
            <div class="col-lg-6 col-md-6 col-12 mb-4 mb-md-0 text-center">
                <img src="assets/image/Untitled_design__3_-removebg-preview.png" class="img-fluid" alt="Banner Image">
            </div>

            <!-- Content Column -->
            <div class="col-lg-6 col-md-6 col-12 text-center text-md-start">
                <h2 style="font-weight: 300px" ;>Start Your Custom Project with Us Now</h2>
                <p class="mt-3">Our team delivers tailored 3D solutions with fast turnaround, professional results, and
                    dependable service.</p>
                <button class="btn btn-primary mt-3 open-quote">Get a Free Quote</button>
            </div>

        </div>
    </div>
</section>



<!-- Pricing -->
<section class="container py-5" style="max-width:1120px;">
    <div class="row g-4 justify-content-center">
        <!-- Card 1 -->
        <div class="col-md-4">
            <div class="pricing-card glass h-100">
                <div class="pricing-label">Starter Print</div>
                <div class="pricing-price"><span>$15</span> <small>/ print</small></div>
                <div class="pricing-desc">Perfect for simple prototypes and hobbyist projects. Quick turnaround with
                    essential quality.</div>
                <ul>
                    <li class="check">Up to 100g filament</li>
                    <li class="check">Standard PLA material</li>
                    <li class="check">Basic finishing</li>
                    <li class="check">Support for small parts</li>
                    <li class="cross">Premium materials</li>
                    <li class="cross">Custom painting</li>
                    <li class="cross">Rush delivery</li>
                    <li class="cross">Large-scale prints</li>
                </ul>
                <button class="btn-main cancel-btn open-quote">Select Plan</button>
            </div>
        </div>

        <!-- Card 2 (featured) -->
        <div class="col-md-4">
            <div class="pricing-card glass featured h-100">
                <div class="pricing-label">Professional Print</div>
                <div class="pricing-price"><del>$25</del> <span>$20</span> <small>/ print</small></div>
                <div class="pricing-save">Save 20%</div>
                <div class="pricing-desc">Ideal for detailed models and functional parts. Enhanced quality and material
                    options for professionals.</div>
                <ul>
                    <li class="check">Up to 500g filament</li>
                    <li class="check">PLA, PETG, ABS options</li>
                    <li class="check">Sanded & polished finishing</li>
                    <li class="check">Supports medium-sized prints</li>
                    <li class="check">Rush delivery available</li>
                    <li class="cross">Custom painting</li>
                    <li class="cross">Very large prints</li>
                </ul>
                <button class="btn-main open-quote">Order Now</button>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-md-4">
            <div class="pricing-card glass h-100">
                <div class="pricing-label">Premium Print</div>
                <div class="pricing-price"><span>$40</span> <small>/ print</small></div>
                <div class="pricing-desc">For high-end prototypes and complex models. Full customization with premium
                    materials and finishes.</div>
                <ul>
                    <li class="check">Up to 1kg filament</li>
                    <li class="check">PLA, PETG, ABS, Nylon</li>
                    <li class="check">Custom finishing & painting</li>
                    <li class="check">Supports large parts</li>
                    <li class="check">Rush delivery included</li>
                    <li class="check">3D model consultation</li>
                    <li class="check">Quality assurance check</li>
                </ul>
                <button class="btn-main open-quote">Order Now</button>
            </div>
        </div>
    </div>
</section>


<div class="container py-5 faq-section">
    <div class="row">
        <!-- Left Column: FAQ -->
        <div class="col-lg-8">
            <span class="text-primary">FAQ</span>
            <h1 class="fw-bold mb-4">Quick Help for Every<br>3D Question</h1>

            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne">
                            What file formats do you accept for 3D printing?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            We accept STL, OBJ, STEP, and IGES files. If you are unsure which file format is best for
                            your project, our team can help convert or optimize your file. We also provide basic design
                            checking to ensure your file is printable and meets our quality and tolerance standards.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo">
                            What materials do you offer for 3D printing?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            We offer a wide range of materials including PLA, ABS, PETG, Resin, Nylon, and metal
                            composites. The material choice depends on the strength, flexibility, and finish you
                            require.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree">
                            How accurate are your 3D prints?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Our 3D printers achieve tolerances as low as ±0.1mm depending on the model size, material,
                            and printing technology used.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour">
                            Do you offer design support or file repair?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes, our design experts can assist with model optimization, file repair, and preparing your
                            3D file for printing to ensure best results.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFive">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFive">
                            How long does it take to complete a 3D printing order?
                        </button>
                    </h2>
                    <div id="collapseFive" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Production time varies based on complexity and material, but most orders are completed
                            within 2–5 business days.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSix">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSix">
                            Is there a minimum order quantity?
                        </button>
                    </h2>
                    <div id="collapseSix" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            No minimum order is required — we can handle one-off prototypes or large batch production
                            depending on your needs.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingSeven">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSeven">
                            Can you ship the printed parts to my location?
                        </button>
                    </h2>
                    <div id="collapseSeven" class="accordion-collapse collapse">
                        <div class="accordion-body">
                            Yes, we provide worldwide shipping with secure packaging to ensure your printed parts arrive
                            safely and on time.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Contact & Image -->
        <div class="col-lg-4 text-center mt-5 mt-lg-0">
            <a href="contact.php"><button class="btn btn-primary rounded-pill fw-bold mb-3">Contact Us</button></a>
            <img src="https://i.pinimg.com/1200x/61/ec/dc/61ecdc1cef01ca2d57c7ce986be759a1.jpg"
                class="img-fluid rounded mb-3 faq-image" alt="Machines">
            <h4 class="fw-bold mt-2 mb-1">Still Don't Have an Answer?<br>Wanna Talk?</h4>
            <p class="text-muted">
                Our team is ready to assist you with expert support and quick answers for any challenge you are facing
                today.
            </p>
        </div>
    </div>
</div>




<?php include 'footer.php'; ?>





<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>
</body>

</html>
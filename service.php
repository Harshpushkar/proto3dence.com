<meta charset="UTF-8">
<script src="accets/script.js"></script>
<link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />


<?php include 'header.php'; ?>


<?php include 'popup.php'; ?>


<!-- ===== Services Banner ===== -->
<section class="services-banner text-center text-white position-relative overflow-hidden">
    <div class="container position-relative z-2 py-5">
        <header class="py-5" data-aos="fade-down">
            <h2 class="fw-bold text-uppercase mb-3">Our Services</h2>
            <p class="lead mb-0" data-aos="fade-up" data-aos-delay="150">
                Innovative 3D Solutions Crafted with Precision
            </p>
        </header>
    </div>
</section>


<!-- Services -->
<section class="container py-5">
    <h3 class="section-title text-center mb-3" data-aos="fade-up">
        Precision Engineering, Infinite Possibilities
    </h3>
    <p class="sub-title text-center mb-5" data-aos="fade-up" data-aos-delay="100">
        From concept to creation — 3DPlex delivers next-generation 3D solutions for every stage of product development.
    </p>

    <div class="row g-4">
        <!-- Service 1 -->
        <div class="col-md-4" data-aos="zoom-in">
            <div class="service-card text-center p-4 shadow-sm rounded-4">
                <i class="bi bi-box-seam-fill fs-1 mb-3 text-primary"></i>
                <h5>Rapid 3D Prototyping</h5>
                <p>
                    Turn your ideas into reality within hours. We produce high-precision prototypes in multiple
                    materials to help you test and refine designs faster.
                </p>
            </div>
        </div>

        <!-- Service 2 -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="service-card text-center p-4 shadow-sm rounded-4">
                <i class="bi bi-printer-fill fs-1 mb-3 text-primary"></i>
                <h5>Industrial 3D Printing</h5>
                <p>
                    Advanced additive manufacturing with metal, resin, and polymer printing — perfect for end-use parts
                    and small-batch production.
                </p>
            </div>
        </div>

        <!-- Service 3 -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-card text-center p-4 shadow-sm rounded-4">
                <i class="bi bi-brush-fill fs-1 mb-3 text-primary"></i>
                <h5>Post-Processing & Finishing</h5>
                <p>
                    From surface smoothing to painting and coating, our finishing services ensure every part looks
                    professional and performs perfectly.
                </p>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <!-- Service 4 -->
        <div class="col-md-4" data-aos="zoom-in">
            <div class="service-card text-center p-4 shadow-sm rounded-4">
                <i class="bi bi-upc-scan fs-1 mb-3 text-primary"></i>
                <h5>3D Scanning & Reverse Engineering</h5>
                <p>
                    Capture detailed 3D data from real-world objects for redesign, modification, or reproduction using
                    our advanced scanning technology.
                </p>
            </div>
        </div>

        <!-- Service 5 -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="service-card text-center p-4 shadow-sm rounded-4">
                <i class="bi bi-gear-wide-connected fs-1 mb-3 text-primary"></i>
                <h5>CAD Design & Modeling</h5>
                <p>
                    Our design experts transform sketches or ideas into optimized, manufacturable CAD models ready for
                    printing or production.
                </p>
            </div>
        </div>

        <!-- Service 6 -->
        <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-card text-center p-4 shadow-sm rounded-4">
                <i class="bi bi-recycle fs-1 mb-3 text-primary"></i>
                <h5>Casting & Molding Solutions</h5>
                <p>
                    We create durable silicone and metal molds from 3D prints — ideal for batch manufacturing and
                    product testing.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- PRICE CARDS -->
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




<!-- Our Process -->
<section class="container py-5">
    <h3 class="section-title" data-aos="fade-up">Our Process</h3>
    <p class="sub-title" data-aos="fade-up">From idea to finished product — precision at every step.</p>
    <div class="row text-center align-items-center">
        <div class="col-md-3 process-step" data-aos="fade-up"><i class="bi bi-lightbulb"></i>
            <h6>Concept</h6>
        </div>
        <div class="col-md-3 process-step" data-aos="fade-up"><i class="bi bi-vector-pen"></i>
            <h6>Design</h6>
        </div>
        <div class="col-md-3 process-step" data-aos="fade-up"><i class="bi bi-printer"></i>
            <h6>Printing</h6>
        </div>
        <div class="col-md-3 process-step" data-aos="fade-up"><i class="bi bi-box"></i>
            <h6>Delivery</h6>
        </div>
        <div class="process-line mt-3"></div>
    </div>
</section>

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



<!-- feacting the project section  -->
<?php include 'project-section.php'; ?>



<!-- featching contact section  -->
<?php include 'contact-section.php'; ?>



<!-- footer -->
<?php include 'footer.php'; ?>



<!-- Scripts -->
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
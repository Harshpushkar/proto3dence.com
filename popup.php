<!-- OFFCANVAS: pop up (with close button) -->
<div class="offcanvas offcanvas-top" tabindex="-1" id="quoteOffcanvas" aria-labelledby="quoteOffcanvasLabel"
    data-bs-backdrop="true" data-bs-scroll="false">



    <div class="offcanvas-body p-0">
        <div class="booking-container d-flex flex-wrap">

            <!-- LEFT: Promo Section -->
            <div
                class="promo-section d-flex flex-column justify-content-center align-items-center text-center pt-2 px-4">
                <div>
                    <div class="badge-offer mb-3">Get Instant quote</div>
                    <h2 class="intro-text mb-1">Introducing</h2>
                    <h1 class="main-heading mb-2"><span>Fastest printing</span></h1>
                    <p class="sub-text"><strong>Book Now</strong></p>
                </div>
            </div>

            <!-- RIGHT: Form Section -->
            <div class="form-section p-4">
                <!-- Header with close button on the RIGHT -->
                <div class="offcanvas-header justify-content-end">
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>

                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark">Let us Help!</h3>
                    <p class="text-muted small">We make sure you get your perfect design with minimal efforts.</p>
                </div>

                <form id="quoteForm" class="row g-3" novalidate>
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Name" required>
                    </div>
                    <div class="col-md-6">
                        <input type="tel" class="form-control" placeholder="Phone" required>
                    </div>
                    <div class="col-md-6">
                        <input type="email" class="form-control" placeholder="Email Address" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Subject" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Your Message" required>
                    </div>
                    <div class="col-md-6">
                        <input type="date" class="form-control" required>
                    </div>

                    <div class="col-12 text-center mt-3">
                        <button type="submit" class="btn send-btn w-100 py-2">Send Enquiry</button>
                        <small class="text-muted d-block mt-2">We Are Safe And Secure</small>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1085;">
    <div id="successToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="polite"
        aria-atomic="true" data-bs-delay="2500">
        <div class="d-flex">
            <div class="toast-body">
                Enquiry sent — we’ll contact you shortly!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                aria-label="Close"></button>
        </div>
    </div>
</div>


<script>
(function() {
    const form = document.getElementById('quoteForm');
    const offcanvasEl = document.getElementById('quoteOffcanvas');
    const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(offcanvasEl);
    const toastEl = document.getElementById('successToast');
    const toast = new bootstrap.Toast(toastEl);

    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const btn = form.querySelector('button[type="submit"]');
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Sending...';

        setTimeout(() => {
            btn.disabled = false;
            btn.textContent = originalText;
            form.reset();
            offcanvasInstance.hide();
            toast.show();
        }, 900);
    });

    document.addEventListener('click', function(e) {
        const btn = e.target.closest('.open-quote');
        if (btn) offcanvasInstance.show();
    });
})();
</script>
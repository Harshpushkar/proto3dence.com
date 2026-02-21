<div class="container my-5">
    <div class="row align-items-start">
        <!-- changed to start for stable vertical flow -->
        <!-- Left Side: Address & Support in glassy boxes -->
        <div class="col-md-6 mb-4 mb-md-0">
            <img src="https://i.pinimg.com/736x/b5/87/66/b5876617ab1ca0d46ec3a8c375626e20.jpg" alt="Contact"
                class="img-fluid rounded mb-3">
            <div class="d-flex flex-column flex-md-row justify-content-between gap-3">
                <div class="info-box p-3">
                    <small class="text-secondary">Address:</small>
                    <div class="fw-bold mt-1">
                        <a href="https://www.google.com/maps?q=GF+121,+Gaur+City+Centre,+Sector+4,+Greater+Noida+West,+Noida"
                            target="_blank" style="text-decoration: none; color: inherit;">
                            <i class="bi bi-geo-alt-fill"></i> GF 121, Gaur City Centre, Sector 4, Greater Noida West,
                            Noida
                        </a>
                    </div>
                </div>

                <div class="info-box p-3">
                    <small class="text-secondary">Support:</small>
                    <div class="mt-1">
                        <span class="text-primary">+91 78383 89339 </span><br>
                        <span class="fw-bold">sales@proto3dence.com </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Contact Form in glassy box -->
        <div class="col-md-6">
            <div class="info-box p-4">
                <div class="row">
                    <div class="col-12 px-0">
                        <div class="mb-3" style="color:#3761F9;font-size:18px;">Contact</div>
                        <h2 class="fw-bold" style="font-size:2.5rem;line-height:1.1;">
                            Precision Help Just<br>a Message Away
                        </h2>
                    </div>
                </div>

                <form id="contactForm" class="mt-4">
                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="Your Real Name" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label">Phone <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" placeholder="Phone Number" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control w-100" placeholder="Email Address" required>
                        </div>
                    </div>


                    <div class="row g-3 mb-3">
                        <div class="col-12">
                            <label class="form-label">Your Message </label>
                            <textarea class="form-control" rows="4" placeholder="Write your message..."
                                required></textarea>
                        </div>
                    </div>


                    <div class="d-flex justify-content-start">
                        <button type="submit" class="btn btn-dark rounded-pill px-4 py-2"
                            style="font-weight:bold;font-size:1.2rem;">
                            Send Message
                        </button>
                    </div>
                </form>

                <!-- Success Message -->
                <div id="successMessage"
                    class="alert alert-success mt-3 d-none text-center fw-bold rounded-pill py-2 mx-auto"
                    style="max-width:420px;">
                    ✅ Message submitted successfully!
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* safer, deterministic info-box */
.info-box {
    background: rgba(220, 220, 220, 0.35);
    backdrop-filter: blur(8px);
    border-radius: 12px;
    border: 1px solid rgba(255, 255, 255, 0.6);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);

    /* removed flex:1 and min-width to avoid unexpected sizing */
    width: 100%;
    box-sizing: border-box;
    /* important so padding doesn't expand the box */
    padding: 30px;
}

/* optional: keep form inputs aligned nicely with heading */
.info-box .row>.col-12.px-0 {
    padding-left: 0;
    padding-right: 0;
}

/* small responsive tweak so the left info boxes don't overflow on very narrow screens */
@media (max-width: 575.98px) {
    .d-flex.flex-column.flex-md-row.justify-content-between.gap-3 {
        gap: 1rem;
    }
}
</style>

<script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = e.target;
    if (!form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const button = form.querySelector("button");
    button.disabled = true;
    button.innerText = "Sending...";

    setTimeout(() => {
        button.disabled = false;
        button.innerText = "Send Message";
        form.reset();

        const msg = document.getElementById("successMessage");
        msg.classList.remove("d-none");

        setTimeout(() => msg.classList.add("d-none"), 3000);
    }, 1000);
});
</script>
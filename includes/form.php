    <div class="contact-form-box">
                        <!-- section title -->
                        <div class="sec-title">
                            <div class="section-sub-title">
                                <h5 class="sub-title"><img src="images/environment/sub-title-icon.png" alt="sub-icon">Free Quote
                                </h5>
                            </div>
                            <div class="section-title">
                                <h1 class="title title-anim">Get Your Free Solar Quote</h1>
                            </div>
                        </div>
                        <form id="free-quote-form" action="phpmailer/sendmail.php" method="POST">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box position-relative">
                                        <input type="text" name="Name" placeholder="Your Name" required="">
                                        <i class="fa-regular fa-circle-user position-absolute"></i>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box position-relative">
                                        <input type="text" name="phone" placeholder="Phone No.">
                                        <i class="fa-solid fa-circle-phone position-absolute"></i>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box position-relative">
                                        <input type="email" name="email" placeholder="Enter E-Mail">
                                        <i class="fa-solid fa-envelope position-absolute"></i>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="form-box position-relative">
                                        <div class="option-box">
                                            <select class="wide" name="service">
                                                <option value="residential">Residential Solar</option>
                                                <option value="commercial">Commercial Solar</option>
                                                <option value="battery">Solar Battery Systems</option>
                                                <option value="cleaning">Panel Cleaning</option>
                                                <option value="maintenance">System Maintenance</option>
                                                <option value="ev">EV Charger Installation</option>
                                                <option value="other">Other Inquiry</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="form-box position-relative message">
                                        <textarea name="message" id="message" class="form-control" rows="5"
                                                placeholder="Tell us about your property, current electricity usage, or specific solar requirements..."></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12">
                                    <div class="d-flex align-items-start gap-3 justify-content-start mb-3 agree-wrapper">
                                        <input type="checkbox" id="agree" name="agree" required>
                                        <p class="mb-0">By submitting this form, you consent to our <a target="_blank" class="text-decoration-underline fw-medium" rel="noopener" href="privacy">Privacy Policy</a> and <a target="_blank" class="text-decoration-underline fw-medium" rel="noopener" href="terms">Terms & Conditions</a>, and agree to receive communications from Sunny Day Solar regarding your solar inquiry.</p>
                                    </div>
                                </div>
                                <div class="contact-form">
                                    <button type="submit" id="quote-submit-btn">Submit<i class="fa-solid fa-arrow-right"></i></button>
                                </div>
                            </div>
                        </form>
                        <div class="status-wrapper mt-4" id="status">
                            <div class="alert alert-success d-none" role="alert" id="status-success">Thank you for contacting us! We will be in touch with you shortly.</div>
                            <div class="alert alert-danger d-none" role="alert" id="status-error">Something went wrong. Please try again later.</div>
                        </div>
                        <script>
                        (function() {
                            const form = document.getElementById('free-quote-form');
                            const statusWrapper = document.getElementById('status');
                            const statusSuccess = document.getElementById('status-success');
                            const statusError = document.getElementById('status-error');
                            const submitBtn = document.getElementById('quote-submit-btn');
                            if (!form || !statusWrapper || !submitBtn) return;

                            form.addEventListener('submit', async function(e) {
                                e.preventDefault();
                                // Hide any previous messages
                                if (statusSuccess) statusSuccess.classList.add('d-none');
                                if (statusError) statusError.classList.add('d-none');

                                // Button spinner + text
                                const originalBtnHTML = submitBtn.innerHTML;
                                submitBtn.disabled = true;
                                submitBtn.classList.add('is-submitting');
                                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Submitting...';

                                try {
                                    const response = await fetch(form.getAttribute('action') || 'phpmailer/sendmail.php', {
                                        method: 'POST',
                                        body: new FormData(form)
                                    });

                                const data = await response.json().catch(() => ({ success: false, message: 'Error' }));
                                if (response.ok && data.success) {
                                    if (statusSuccess) statusSuccess.classList.remove('d-none');
                                    if (statusError) statusError.classList.add('d-none');
                                    form.reset();
                                } else {
                                    if (statusError) statusError.classList.remove('d-none');
                                    if (statusSuccess) statusSuccess.classList.add('d-none');
                                }
                                } catch (err) {
                                if (statusError) statusError.classList.remove('d-none');
                                if (statusSuccess) statusSuccess.classList.add('d-none');
                                } finally {
                                submitBtn.disabled = false;
                                submitBtn.innerHTML = originalBtnHTML;
                                submitBtn.classList.remove('is-submitting');
                                }
                            });
                        })();
                        </script>
                    </div>
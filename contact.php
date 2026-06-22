<?php include 'header.php'; ?>

<section class="page-header">
    <div class="page-header__bg" style="background-image: url('images/page-header-bg-1-1.png');"></div>
    <div class="container">
        <h2 class="page-header__title">Contact us</h2>
        <ul class="floens-breadcrumb list-unstyled">
            <li><i class="icon-home"></i> <a href="index.php">Home</a></li>
            <li><span>Contact us</span></li>
        </ul>
    </div>
</section>

<section class="contact-one section-space">
    <div class="contact-one__bg" style="background-image: url('assets/contact-bg-1.png');"></div>
    <div class="container">
        <div class="row gutter-y-40">
            <div class="col-lg-6">
                <div class="contact-one__content">
                    <div class="sec-title sec-title--border">
                        <h6 class="sec-title__tagline">contact</h6>
                        <h3 class="sec-title__title">Reach out & <br> Connect with Us</h3>
                    </div>
                    <p class="contact-one__text">Our vision is to provide innovative, durable outdoor solutions that enhance the beauty and security of your property.</p>
                    <div class="contact-one__info">
                        <div class="contact-one__info__item"><p class="contact-one__info__text"><a href="tel:+61420204727">+61420204727</a></p></div>
                        <div class="contact-one__info__item"><p class="contact-one__info__text"><a href="mailto:info@contourexteriors.com.au">info@contourexteriors.com.au</a></p></div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <form class="contact-one__form form-one" id="contactForm" enctype="multipart/form-data">
                    <div class="contact-one__form__bg" style="background-image: url('assets/images/shapes/contact-info-form-bg.png');"></div>
                    <div class="contact-one__form__top">
                        <h2 class="contact-one__form__title">Request a Free Quote</h2>
                    </div>

                    <div class="form-one__group form-one__group--grid">
                        <div class="form-one__control form-one__control--full">
                            <input type="text" name="name" placeholder="Your name" required>
                        </div>
                        <div class="form-one__control form-one__control--full">
                            <input type="email" name="email" placeholder="Your email" required>
                        </div>
                        <div class="form-one__control form-one__control--full">
                            <input type="text" name="phone" placeholder="Your phone" required>
                        </div>

                        <div class="form-one__control form-one__control--full">
                            <div class="gate-toggle-container">
                                <label class="gate-label">Do you require gates?</label>
                                <div class="gate-switch-wrapper">
                                    <span class="switch-text">No</span>
                                    <label class="switch">
                                        <input type="checkbox" name="require_gates" id="requireGates">
                                        <span class="slider round"></span>
                                    </label>
                                    <span class="switch-text">Yes</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-one__control form-one__control--full" id="gateCountField" style="display:none;">
                            <input type="number" name="gate_count" placeholder="How many gates?" min="1">
                        </div>
                        
                        <div class="form-one__control form-one__control--full">
                            <input type="text" name="project_address" placeholder="Project Address" required>
                        </div>

                        <div class="form-one__control form-one__control--full">
                            <label style="font-size: 13px; color: #777; margin-bottom: 10px; display: block;">Upload Requirements:</label>
                            <input type="file" name="fileUpload" style="padding-top: 10px;">
                        </div>

                        <div class="form-one__control form-one__control--full">
                            <select class="selectpicker" name="service" data-live-search="true">
                                <option selected disabled>Choose service</option>
                                <option value="Palings Fence">Palings Fence</option>
                                <option value="Aluminum Fencing">Aluminum Fencing</option>
                                <option value="Feature Fence">Feature Fence</option>
                                <option value="Colourbond Fence">Colourbond Fence</option>
                                <option value="Retaining Wall">Retaining Wall</option>
                                <option value="Merbau Decking">Merbau Decking</option>
                                <option value="Composite Decking">Composite Decking</option>
                                <option value="Pergola">Pergola</option>
                                <option value="Landscaping">Landscaping</option>
                                <option value="Artificial Grass">Artificial Grass</option>
                                <option value="Natural Grass">Natural Grass</option>
                                <option value="Planters Boxes">Planters Boxes</option>
                                <option value="Pavers">Pavers</option>
                                <option value="Treated Pine Gate">Treated Pine Gate</option>
                                <option value="Colourbond Gate">Colourbond Gate</option>
                                <option value="Tubular Security Gate">Tubular Security Gate</option>
                                <option value="Merbau Gate">Merbau Gate</option>
                                <option value="Timber Fence Picket Gate">Timber Fence Picket Gate</option>
                                <option value="Others">Others</option>
                            </select>
                        </div>

                        <div class="form-one__control form-one__control--full">
                            <textarea name="message" placeholder="Message"></textarea>
                        </div>

                        <div class="col-12 mt-2" id="responseMessage"></div>

                        <div class="form-one__control form-one__control--full">
                            <button type="submit" class="floens-btn" id="submitBtn">
                                <span id="btnText">send message</span>
                                <div id="btnLoader" style="display:none;" class="small-spinner"></div>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<style>
    /* Ensure the Number input matches the text inputs in your theme */
    .form-one__control input[type="number"] {
        display: block;
        width: 100%;
        height: 60px; /* Standard height for Floens theme inputs */
        outline: none;
        border: 1px solid #ececec;
        background-color: #fff;
        padding-left: 30px;
        padding-right: 30px;
        color: #777;
        font-size: 16px;
        font-weight: 400;
        border-radius: 5px;
        transition: all 500ms ease;
    }

    .form-one__control input[type="number"]:focus {
        border-color: var(--floens-base, #ff5e14);
    }

    /* Gate Toggle Container Styling */
    .gate-toggle-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        background-color: #f7f7f7;
        padding: 12px 20px;
        border-radius: 5px;
        border: 1px solid #ececec;
        margin-bottom: 5px;
    }
    .gate-label {
        font-size: 15px;
        color: #777;
        margin-bottom: 0;
        font-weight: 500;
    }
    .gate-switch-wrapper {
        display: flex;
        align-items: center;
    }
    .switch-text {
        font-size: 13px;
        color: #999;
        margin: 0 10px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .small-spinner {
        width: 20px; height: 20px;
        border: 3px solid rgba(255,255,255,0.3);
        border-top: 3px solid #fff;
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
        display: inline-block;
        margin-left: 10px;
        vertical-align: middle;
    }
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    
    .floens-btn:disabled { opacity: 0.7; cursor: not-allowed; }

    /* Toggle Switch Appearance */
    .switch {
        position: relative;
        display: inline-block;
        width: 46px;
        height: 22px;
    }
    .switch input { display: none; }
    .slider {
        position: absolute;
        cursor: pointer;
        background-color: #ccc;
        border-radius: 24px;
        top: 0; left: 0; right: 0; bottom: 0;
        transition: .4s;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        border-radius: 50%;
        transition: .4s;
    }
    input:checked + .slider { background-color: #28a745; }
    input:checked + .slider:before { transform: translateX(24px); }
</style>

<script>
// Toggle logic for gate count field
document.getElementById('requireGates').addEventListener('change', function() {
    const gateField = document.getElementById('gateCountField');
    if (this.checked) {
        gateField.style.display = 'block';
        gateField.querySelector('input').setAttribute('required', 'required');
    } else {
        gateField.style.display = 'none';
        gateField.querySelector('input').removeAttribute('required');
        gateField.querySelector('input').value = ""; // Clear value if unchecked
    }
});

// AJAX Form Submission
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = this;
    const btn = document.getElementById('submitBtn');
    const btnText = document.getElementById('btnText');
    const btnLoader = document.getElementById('btnLoader');
    const responseMsg = document.getElementById('responseMessage');

    btn.disabled = true;
    btnText.innerText = "Sending...";
    btnLoader.style.display = "inline-block";
    responseMsg.innerHTML = "";

    const formData = new FormData(form);

    fetch('send_mail.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            responseMsg.innerHTML = `<div class='alert alert-success'>${data.message}</div>`;
            form.reset();
            // Hide the gate field again after reset
            document.getElementById('gateCountField').style.display = 'none';
        } else {
            responseMsg.innerHTML = `<div class='alert alert-danger'>${data.message}</div>`;
        }
    })
    .catch(error => {
        responseMsg.innerHTML = `<div class='alert alert-danger'>Something went wrong. Please try again.</div>`;
    })
    .finally(() => {
        btn.disabled = false;
        btnText.innerText = "send message";
        btnLoader.style.display = "none";
    });
});
</script>

<?php include 'footer.php'; ?>
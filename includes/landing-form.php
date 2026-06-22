<?php
/**
 * Reusable landing quote form (same fields & names as contact.php)
 * @var string $form_suffix Unique suffix for IDs: 'Top' or 'Bottom'
 */
$suffix = $form_suffix ?? 'Top';
$formId = 'contactForm' . $suffix;
$gatesId = 'requireGates' . $suffix;
$gateFieldId = 'gateCountField' . $suffix;
$responseId = 'responseMessage' . $suffix;
$submitId = 'submitBtn' . $suffix;
$btnTextId = 'btnText' . $suffix;
$btnLoaderId = 'btnLoader' . $suffix;
?>
<form class="contact-one__form form-one lp-quote-form" id="<?php echo $formId; ?>" enctype="multipart/form-data" data-form-suffix="<?php echo $suffix; ?>">
    <div class="contact-one__form__top mb-4">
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
                        <input type="checkbox" name="require_gates" id="<?php echo $gatesId; ?>">
                        <span class="slider round"></span>
                    </label>
                    <span class="switch-text">Yes</span>
                </div>
            </div>
        </div>
        <div class="form-one__control form-one__control--full gate-count-field" id="<?php echo $gateFieldId; ?>" style="display:none;">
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
            <select class="form-one__select" name="service">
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
        <div class="col-12 mt-2 lp-form-response" id="<?php echo $responseId; ?>"></div>
        <div class="form-one__control form-one__control--full">
            <button type="submit" class="floens-btn" id="<?php echo $submitId; ?>">
                <span id="<?php echo $btnTextId; ?>">send message</span>
                <div id="<?php echo $btnLoaderId; ?>" style="display:none;" class="small-spinner"></div>
            </button>
        </div>
    </div>
</form>

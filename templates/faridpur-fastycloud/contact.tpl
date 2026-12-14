<!-- ==========================================================================
     FARIDPUR FASTYCLOUD WHMCS THEME - CONTACT US TEMPLATE
     ========================================================================== -->

<div class="row">
    <!-- Contact Form Column -->
    <div class="col-lg-7 mb-4">
        <div class="whmcs-card p-4 p-md-5" style="border-radius: var(--radius-lg);">
            <h3 class="font-weight-bold mb-2" style="font-size: 22px; color: var(--dark);">
                Send Us a Message
            </h3>
            <p class="text-muted mb-4" style="font-size: 14px;">
                Have questions about our web hosting plans or custom configurations? Fill out the form and we will respond promptly.
            </p>

            {if $sent}
                <div class="alert alert-success d-flex align-items-start mb-4" style="border-radius: var(--radius-sm); padding: 18px 22px; border-left: 4px solid #059669; background: #ecfdf5;">
                    <i class="fas fa-check-circle mt-1 mr-3" style="font-size: 22px; color: #059669; flex-shrink: 0;"></i>
                    <div>
                        <strong style="display:block; font-size: 16px; color: #065f46; margin-bottom: 4px;">Message Sent Successfully!</strong>
                        <span style="font-size: 13.5px; color: #047857;">{if $LANG.contactsent}{$LANG.contactsent}{elseif $LANG.contactmessagesent}{$LANG.contactmessagesent}{else}Thank you for contacting us. We have received your message and our team will respond within 24 hours.{/if}</span>
                    </div>
                </div>
            {/if}

            {if $errormessage}
                <div class="alert alert-danger d-flex align-items-start mb-4" style="border-radius: var(--radius-sm); padding: 18px 22px; border-left: 4px solid #dc2626; background: #fef2f2;">
                    <i class="fas fa-exclamation-circle mt-1 mr-3" style="font-size: 22px; color: #dc2626; flex-shrink: 0;"></i>
                    <div>
                        <strong style="display:block; font-size: 16px; color: #991b1b; margin-bottom: 4px;">Submission Failed</strong>
                        <span style="font-size: 13.5px; color: #b91c1c;">{$errormessage}</span>
                    </div>
                </div>
            {/if}

            <form method="post" action="contact.php" role="form">
                <input type="hidden" name="action" value="send" />
                <input type="hidden" name="token" value="{$token}" />

                <div class="form-row">
                    <div class="form-group col-md-6 mb-3">
                        <label for="inputName" class="font-weight-bold text-dark" style="font-size: 13px;">{$LANG.supportticketsclientname}</label>
                        <input type="text" name="name" value="{$name}" class="form-control" id="inputName" placeholder="Your Name" required />
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label for="inputEmail" class="font-weight-bold text-dark" style="font-size: 13px;">{$LANG.supportticketsclientemail}</label>
                        <input type="email" name="email" value="{$email}" class="form-control" id="inputEmail" placeholder="yourname@domain.com" required />
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="inputSubject" class="font-weight-bold text-dark" style="font-size: 13px;">{$LANG.supportticketsticketsubject}</label>
                    <input type="text" name="subject" value="{$subject}" class="form-control" id="inputSubject" placeholder="Subject of your inquiry" required />
                </div>

                <div class="form-group mb-4">
                    <label for="inputMessage" class="font-weight-bold text-dark" style="font-size: 13px;">{$LANG.contactmessage}</label>
                    <textarea name="message" id="inputMessage" rows="6" class="form-control" placeholder="Write your message here..." required>{$message}</textarea>
                </div>

                <div class="text-center margin-bottom mb-3">
                    {include file="$template/includes/captcha.tpl"}
                </div>

                <button type="submit" class="btn btn-primary py-2 px-4 font-weight-bold" style="border-radius: var(--radius-sm);">
                    <i class="fas fa-paper-plane mr-2"></i> {$LANG.contactsend}
                </button>
            </form>
        </div>
    </div>

    <!-- Contact Details & WhatsApp Quick Card -->
    <div class="col-lg-5">
        <!-- WhatsApp Help Card -->
        <div class="whmcs-card p-4 mb-4 text-white" style="background: linear-gradient(135deg, #128c7e 0%, #25d366 100%); border: none; border-radius: var(--radius-lg);">
            <div class="d-flex align-items-center mb-3">
                <i class="fab fa-whatsapp fa-3x mr-3"></i>
                <div>
                    <h4 class="font-weight-bold text-white mb-0" style="font-size: 20px;">Instant WhatsApp Help</h4>
                    <p class="text-white-50 mb-0" style="font-size: 13px;">Direct line to our server engineers</p>
                </div>
            </div>
            <p style="font-size: 14px; line-height: 1.5; color: #ffffff;">
                Need an immediate server deployment or custom quotation? Send us a quick text on WhatsApp.
            </p>
            <a href="https://wa.me/8801796382854?text=Hello%20Faridpur%20Web%20Host" target="_blank" class="btn btn-light btn-block font-weight-bold text-success" style="border-radius: var(--radius-full); padding: 10px;">
                <i class="fab fa-whatsapp mr-1"></i> Start WhatsApp Chat
            </a>
        </div>

        <!-- Office Information -->
        <div class="whmcs-card p-4" style="border-radius: var(--radius-lg);">
            <h4 class="font-weight-bold mb-3" style="font-size: 18px; color: var(--dark);">
                Office Headquarters
            </h4>
            <ul class="list-unstyled mb-0" style="font-size: 14px; color: var(--text-main);">
                <li class="d-flex align-items-start mb-3">
                    <i class="fas fa-map-marker-alt text-primary mt-1 mr-3"></i>
                    <div>
                        <strong>Faridpur Web Host</strong><br />
                        Faridpur Sadar, Dhaka Division, Bangladesh
                    </div>
                </li>
                <li class="d-flex align-items-start mb-3">
                    <i class="fas fa-phone-alt text-primary mt-1 mr-3"></i>
                    <div>
                        <strong>Telephone:</strong><br />
                        +880 1796-382854
                    </div>
                </li>
                <li class="d-flex align-items-start mb-3">
                    <i class="far fa-envelope text-primary mt-1 mr-3"></i>
                    <div>
                        <strong>Support Email:</strong><br />
                        support@faridpurwebhost.com
                    </div>
                </li>
                <li class="d-flex align-items-start">
                    <i class="far fa-clock text-primary mt-1 mr-3"></i>
                    <div>
                        <strong>Support Hours:</strong><br />
                        24 Hours / 7 Days a Week
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>

<link rel="stylesheet" type="text/css" href="{$WEB_ROOT}/templates/{$template}/css/kyc.css?v={$versionHash}" />

<div class="kyc-container">
    {if $showNewForm}
        <!-- ==========================================================================
             KYC APPLICATION WIZARD (Images 3, 4, 5)
             ========================================================================== -->
        <div class="kyc-wizard-wrapper">
            <!-- Wizard Teal Banner Header -->
            <div class="kyc-wizard-header" style="background: #005f59; color: #ffffff !important;">
                <h1 class="kyc-wizard-title" style="color: #ffffff !important;">
                    <i class="fas fa-shield-alt" style="color: #ffffff !important;"></i> KYC Verification
                </h1>
                <p class="kyc-wizard-subtitle" style="color: #ffffff !important; opacity: 0.95;">Complete your Know Your Customer verification to comply with IPTSP regulations</p>
            </div>

            <!-- 5-Step Stepper Progress Bar -->
            <div class="kyc-stepper-container">
                <div class="kyc-stepper">
                    <div class="kyc-stepper-line"></div>
                    <div class="kyc-stepper-line-progress" id="kycProgressLine" style="width: 0%;"></div>

                    <div class="kyc-step-item active" data-step="1" onclick="goToStep(1)">
                        <div class="kyc-step-circle">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="kyc-step-label">Contact Info</div>
                    </div>

                    <div class="kyc-step-item" data-step="2" onclick="goToStep(2)">
                        <div class="kyc-step-circle">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="kyc-step-label">Personal Details</div>
                    </div>

                    <div class="kyc-step-item" data-step="3" onclick="goToStep(3)">
                        <div class="kyc-step-circle">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="kyc-step-label">Address Info</div>
                    </div>

                    <div class="kyc-step-item" data-step="4" onclick="goToStep(4)">
                        <div class="kyc-step-circle">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="kyc-step-label">Document Upload</div>
                    </div>

                    <div class="kyc-step-item" data-step="5" onclick="goToStep(5)">
                        <div class="kyc-step-circle">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="kyc-step-label">Review & Submit</div>
                    </div>
                </div>
            </div>

            <!-- Submission Status Banner -->
            <div class="kyc-notice-box">
                <i class="fas fa-info-circle kyc-notice-icon"></i>
                <div>
                    <div class="kyc-notice-title">Submission Status:</div>
                    <p class="kyc-notice-text">
                        You have submitted <strong>{$totalSubmissions}</strong> out of <strong>10</strong> allowed KYC applications.
                        You can submit <strong>{$remainingAllowed}</strong> more applications.
                    </p>
                </div>
            </div>

            <!-- Form Container -->
            <form id="kycSubmissionForm" enctype="multipart/form-data">
                <input type="hidden" name="action" value="submit_kyc" />

                <div class="kyc-form-body">
                    <!-- ==============================================
                         STEP 1: Contact Info (Image 3)
                         ============================================== -->
                    <div class="kyc-step-pane active" id="stepPane1">
                        <div class="kyc-form-grid-2">
                            <div class="kyc-form-field">
                                <label><i class="fas fa-user text-muted"></i> নাম (বাংলা)</label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="name_bn" id="inputNameBn" class="kyc-form-control" placeholder="আপনার পূর্ণ নাম বাংলায় লিখুন" />
                                </div>
                            </div>
                            <div class="kyc-form-field">
                                <label><i class="fas fa-user text-muted"></i> Name (English) <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-user"></i>
                                    <input type="text" name="name_en" id="inputNameEn" class="kyc-form-control" value="{$client->firstname} {$client->lastname}" placeholder="Enter full name in English" required />
                                </div>
                            </div>
                        </div>

                        <div class="kyc-form-grid-2">
                            <div class="kyc-form-field">
                                <label><i class="fas fa-envelope text-muted"></i> Email Address <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" name="email" id="inputEmail" class="kyc-form-control" value="{$client->email}" placeholder="yourname@domain.com" required />
                                </div>
                            </div>
                            <div class="kyc-form-field">
                                <label><i class="fas fa-phone text-muted"></i> Phone Number <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" name="phone" id="inputPhone" class="kyc-form-control" value="{$client->phonenumber}" placeholder="01XXXXXXXXX" required />
                                </div>
                            </div>
                        </div>

                        <div class="kyc-form-grid-2">
                            <div class="kyc-form-field">
                                <label><i class="fas fa-phone-square text-muted"></i> IP Phone Type <span class="text-muted font-weight-normal">(Optional)</span></label>
                                <select name="ip_phone_type" id="inputIpPhoneType" class="kyc-form-control no-icon">
                                    <option value="None">-- None --</option>
                                    <option value="Personal">Personal</option>
                                    <option value="Business">Business</option>
                                </select>
                            </div>
                            <div class="kyc-form-field">
                                <label><i class="fas fa-hashtag text-muted"></i> IP Phone Number <span class="text-muted font-weight-normal">(Optional)</span></label>
                                <input type="text" name="ip_phone_number" id="inputIpPhoneNumber" class="kyc-form-control no-icon" placeholder="-- None / Optional --" />
                            </div>
                        </div>
                    </div>

                    <!-- ==============================================
                         STEP 2: Personal Details (Image 4)
                         ============================================== -->
                    <div class="kyc-step-pane" id="stepPane2">
                        <div class="kyc-form-grid-2">
                            <div class="kyc-form-field">
                                <label><i class="fas fa-id-badge text-muted"></i> Document Type <span class="text-danger">*</span></label>
                                <select name="document_type" id="inputDocType" class="kyc-form-control no-icon" required>
                                    <option value="National ID (NID)" selected>National ID (NID)</option>
                                    <option value="Passport">Passport</option>
                                    <option value="Driving License">Driving License</option>
                                    <option value="Birth Certificate">Birth Certificate</option>
                                    <option value="Trade License">Trade License</option>
                                </select>
                            </div>
                            <div class="kyc-form-field">
                                <label><i class="fas fa-id-card text-muted"></i> National ID / Doc Number <span class="text-danger">*</span></label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-id-card"></i>
                                    <input type="text" name="nid_number" id="inputNidNumber" class="kyc-form-control" placeholder="Enter document number" required />
                                </div>
                            </div>
                        </div>

                        <div class="kyc-form-grid-2">
                            <div class="kyc-form-field">
                                <label><i class="fas fa-users text-muted"></i> Father's Name</label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-user-friends"></i>
                                    <input type="text" name="father_name" id="inputFatherName" class="kyc-form-control" placeholder="Enter father's full name" />
                                </div>
                            </div>
                            <div class="kyc-form-field">
                                <label><i class="fas fa-users text-muted"></i> Mother's Name</label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-user-friends"></i>
                                    <input type="text" name="mother_name" id="inputMotherName" class="kyc-form-control" placeholder="Enter mother's full name" />
                                </div>
                            </div>
                        </div>

                        <div class="kyc-form-grid-2">
                            <div class="kyc-form-field">
                                <label><i class="fas fa-calendar-alt text-muted"></i> Date of Birth</label>
                                <div class="kyc-input-wrapper">
                                    <i class="fas fa-calendar-day"></i>
                                    <input type="date" name="dob" id="inputDob" class="kyc-form-control" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==============================================
                         STEP 3: Address Info (Image 5)
                         ============================================== -->
                    <div class="kyc-step-pane" id="stepPane3">
                        <!-- Present Address -->
                        <div class="kyc-address-card">
                            <div class="kyc-address-header">
                                <i class="fas fa-map-marker-alt text-danger"></i> Present Address
                            </div>
                            <div class="kyc-address-sub">As per NID or Passport (In English)</div>

                            <div class="kyc-form-grid-2">
                                <div class="kyc-form-field">
                                    <label>Village/Area</label>
                                    <input type="text" name="present_village" id="inputPresVillage" class="kyc-form-control no-icon" value="{$client->address1}" placeholder="Enter village or area" />
                                </div>
                                <div class="kyc-form-field">
                                    <label>Upazila/Thana</label>
                                    <input type="text" name="present_thana" id="inputPresThana" class="kyc-form-control no-icon" value="{$client->address2}" placeholder="Enter upazila or thana" />
                                </div>
                            </div>

                            <div class="kyc-form-grid-2">
                                <div class="kyc-form-field">
                                    <label>District</label>
                                    <input type="text" name="present_district" id="inputPresDistrict" class="kyc-form-control no-icon" value="{$client->city}" placeholder="Enter district" />
                                </div>
                                <div class="kyc-form-field">
                                    <label>Post Code</label>
                                    <input type="text" name="present_postcode" id="inputPresPostcode" class="kyc-form-control no-icon" value="{$client->postcode}" placeholder="Enter post code" />
                                </div>
                            </div>
                        </div>

                        <!-- Same as Present Checkbox -->
                        <div style="margin: 14px 0 20px 4px; display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" id="checkSameAddress" name="same_as_present" value="1" onchange="toggleSameAddress(this)" style="width: 18px; height: 18px; cursor: pointer;" />
                            <label for="checkSameAddress" style="cursor: pointer; font-weight: 600; font-size: 13.5px; margin: 0; color: #1e293b;">
                                <i class="fas fa-copy text-muted"></i> Same as Present Address
                            </label>
                        </div>

                        <!-- Permanent Address -->
                        <div class="kyc-address-card" id="permAddressBox">
                            <div class="kyc-address-header">
                                <i class="fas fa-home text-info"></i> Permanent Address
                            </div>
                            <div class="kyc-address-sub">As per NID or Passport (In English)</div>

                            <div class="kyc-form-grid-2">
                                <div class="kyc-form-field">
                                    <label>Village/Area</label>
                                    <input type="text" name="permanent_village" id="inputPermVillage" class="kyc-form-control no-icon" placeholder="Enter village or area name" />
                                </div>
                                <div class="kyc-form-field">
                                    <label>Upazila/Thana</label>
                                    <input type="text" name="permanent_thana" id="inputPermThana" class="kyc-form-control no-icon" placeholder="Enter upazila or thana name" />
                                </div>
                            </div>

                            <div class="kyc-form-grid-2">
                                <div class="kyc-form-field">
                                    <label>District</label>
                                    <input type="text" name="permanent_district" id="inputPermDistrict" class="kyc-form-control no-icon" placeholder="Enter district name" />
                                </div>
                                <div class="kyc-form-field">
                                    <label>Post Code</label>
                                    <input type="text" name="permanent_postcode" id="inputPermPostcode" class="kyc-form-control no-icon" placeholder="Enter post code" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==============================================
                         STEP 4: Document Upload
                         ============================================== -->
                    <div class="kyc-step-pane" id="stepPane4">
                        <div class="kyc-form-grid-2">
                            <!-- Document Front -->
                            <div class="kyc-upload-box" onclick="document.getElementById('fileDocFront').click()">
                                <input type="file" name="doc_front" id="fileDocFront" accept=".jpg,.jpeg,.png,.pdf,.webp" style="display:none;" onchange="previewFileName(this, 'prevFront')" />
                                <i class="fas fa-id-card kyc-upload-icon"></i>
                                <div class="kyc-upload-title">Document Front Side <span class="text-danger">*</span></div>
                                <div class="kyc-upload-hint">Upload NID / Passport Front (JPG, PNG, PDF max 6MB)</div>
                                <div class="kyc-file-preview" id="prevFront"></div>
                            </div>

                            <!-- Document Back -->
                            <div class="kyc-upload-box" onclick="document.getElementById('fileDocBack').click()">
                                <input type="file" name="doc_back" id="fileDocBack" accept=".jpg,.jpeg,.png,.pdf,.webp" style="display:none;" onchange="previewFileName(this, 'prevBack')" />
                                <i class="fas fa-id-card kyc-upload-icon"></i>
                                <div class="kyc-upload-title">Document Back Side <span class="text-danger">*</span></div>
                                <div class="kyc-upload-hint">Upload NID Back / Page 2 (JPG, PNG, PDF max 6MB)</div>
                                <div class="kyc-file-preview" id="prevBack"></div>
                            </div>
                        </div>

                        <div class="kyc-form-grid-2" style="margin-top: 16px;">
                            <!-- Applicant Photo -->
                            <div class="kyc-upload-box" onclick="document.getElementById('filePhoto').click()">
                                <input type="file" name="applicant_photo" id="filePhoto" accept=".jpg,.jpeg,.png,.webp" style="display:none;" onchange="previewFileName(this, 'prevPhoto')" />
                                <i class="fas fa-camera kyc-upload-icon"></i>
                                <div class="kyc-upload-title">Applicant Photo / Selfie</div>
                                <div class="kyc-upload-hint">Upload clear passport size photo or selfie (JPG, PNG max 6MB)</div>
                                <div class="kyc-file-preview" id="prevPhoto"></div>
                            </div>

                            <!-- Trade License / Business Doc -->
                            <div class="kyc-upload-box" onclick="document.getElementById('fileTrade').click()">
                                <input type="file" name="doc_trade_license" id="fileTrade" accept=".jpg,.jpeg,.png,.pdf,.webp" style="display:none;" onchange="previewFileName(this, 'prevTrade')" />
                                <i class="fas fa-file-contract kyc-upload-icon"></i>
                                <div class="kyc-upload-title">Trade License / Business Doc <span class="text-muted font-weight-normal">(Optional)</span></div>
                                <div class="kyc-upload-hint">Required for Business IP phone / domain registration</div>
                                <div class="kyc-file-preview" id="prevTrade"></div>
                            </div>
                        </div>
                    </div>

                    <!-- ==============================================
                         STEP 5: Review & Submit
                         ============================================== -->
                    <div class="kyc-step-pane" id="stepPane5">
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:22px; margin-bottom:20px;">
                            <h4 style="font-weight:700; color:#0f172a; margin:0 0 14px 0; font-size:16px;">
                                <i class="fas fa-check-circle text-success mr-2"></i> Application Summary
                            </h4>
                            <div class="row" style="font-size:13.5px;">
                                <div class="col-md-6">
                                    <p><strong>English Name:</strong> <span id="revNameEn"></span></p>
                                    <p><strong>Bangla Name:</strong> <span id="revNameBn"></span></p>
                                    <p><strong>Email:</strong> <span id="revEmail"></span></p>
                                    <p><strong>Phone:</strong> <span id="revPhone"></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Document Type:</strong> <span id="revDocType"></span></p>
                                    <p><strong>Document Number:</strong> <span id="revNid"></span></p>
                                    <p><strong>IP Phone:</strong> <span id="revIpPhone"></span></p>
                                    <p><strong>Present Address:</strong> <span id="revAddress"></span></p>
                                </div>
                            </div>
                        </div>

                        <!-- Declaration Checkbox -->
                        <div style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px 18px; background: #fff; margin-bottom: 20px;">
                            <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer; font-size: 13.5px; margin: 0; color: #1e293b;">
                                <input type="checkbox" id="checkDeclaration" required style="width: 18px; height: 18px; margin-top: 2px; cursor: pointer;" />
                                <span>I hereby solemnly declare that all the information and uploaded documents provided above are genuine, true, and correct to the best of my knowledge, and comply with BTRC / IPTSP regulations.</span>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Wizard Navigation Buttons -->
                <div class="kyc-wizard-actions">
                    <button type="button" class="kyc-btn-cancel" id="btnCancel" onclick="window.location.href='kyc.php'">
                        <i class="fas fa-arrow-left"></i> CANCEL
                    </button>
                    <button type="button" class="kyc-btn-prev" id="btnPrev" onclick="prevStep()" style="display: none;">
                        <i class="fas fa-arrow-left"></i> PREVIOUS
                    </button>
                    <button type="button" class="kyc-btn-next" id="btnNext" onclick="nextStep()">
                        NEXT STEP <i class="fas fa-arrow-right"></i>
                    </button>
                    <button type="submit" class="kyc-btn-next" id="btnSubmit" style="display: none; background: #16a34a;">
                        <i class="fas fa-paper-plane mr-1"></i> SUBMIT APPLICATION
                    </button>
                </div>
            </form>
        </div>

    {else}
        <!-- ==========================================================================
             KYC DASHBOARD VIEW (Image 2)
             ========================================================================== -->
        <!-- Top Toolbar with New Submission Button -->
        <div style="display: flex; justify-content: flex-end; margin-bottom: 24px;">
            <a href="kyc.php?new=1" class="btn btn-primary" style="background: #005f59; border-color: #005f59; font-weight: 700; padding: 10px 22px; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(0, 95, 89, 0.2);">
                <i class="fas fa-plus"></i> New Submission
            </a>
        </div>

        <!-- 4 Metric Cards (Image 2) -->
        <div class="kyc-stats-grid">
            <div class="kyc-stat-box">
                <div class="kyc-stat-icon-wrapper icon-total">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="kyc-stat-val val-total">{$totalSubmissions}</div>
                <div class="kyc-stat-title">Total Submissions</div>
            </div>

            <div class="kyc-stat-box">
                <div class="kyc-stat-icon-wrapper icon-pending">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="kyc-stat-val val-pending">{$pendingReview}</div>
                <div class="kyc-stat-title">Pending Review</div>
            </div>

            <div class="kyc-stat-box">
                <div class="kyc-stat-icon-wrapper icon-approved">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="kyc-stat-val val-approved">{$approvedSubmissions}</div>
                <div class="kyc-stat-title">Approved</div>
            </div>

            <div class="kyc-stat-box">
                <div class="kyc-stat-icon-wrapper icon-remaining">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="kyc-stat-val val-remaining">{$remainingAllowed}</div>
                <div class="kyc-stat-title">Remaining</div>
            </div>
        </div>

        <!-- Search Submissions & Filter Bar (Image 2) -->
        <div class="kyc-filter-card">
            <form method="get" action="kyc.php" class="kyc-filter-grid">
                <div class="kyc-input-group">
                    <label>Search Submissions</label>
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 14px; top: 15px; color: #94a3b8;"></i>
                        <input type="text" name="search" class="kyc-filter-input" placeholder="Search by IP Phone, Type..." value="{$searchQuery|escape}" style="padding-left: 38px;" />
                    </div>
                </div>

                <div class="kyc-input-group">
                    <label>Filter by Type</label>
                    <select name="type" class="kyc-filter-input">
                        <option value="">All Types</option>
                        <option value="Personal" {if $filterType == 'Personal'}selected{/if}>Personal</option>
                        <option value="Business" {if $filterType == 'Business'}selected{/if}>Business</option>
                    </select>
                </div>

                <div class="kyc-input-group">
                    <label>Filter by Status</label>
                    <select name="status" class="kyc-filter-input">
                        <option value="">All Status</option>
                        <option value="Pending" {if $filterStatus == 'Pending'}selected{/if}>Pending</option>
                        <option value="Approved" {if $filterStatus == 'Approved'}selected{/if}>Approved</option>
                        <option value="Rejected" {if $filterStatus == 'Rejected'}selected{/if}>Rejected</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="kyc-btn-search">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        </div>

        <!-- Submissions Table (Image 2) -->
        <div class="kyc-table-card">
            <div class="kyc-table-header">
                <h3 class="kyc-table-title">
                    <i class="fas fa-list-ul" style="color: #005f59;"></i> Your KYC Submissions
                </h3>
                <span class="kyc-count-pill">{count($submissions)} submissions</span>
            </div>

            <div class="kyc-table-responsive">
                <table class="kyc-custom-table">
                    <thead>
                        <tr>
                            <th>IP Phone</th>
                            <th>Type</th>
                            <th>Document Type</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th>Documents</th>
                            <th style="text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {if count($submissions) == 0}
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 40px; color: #64748b;">
                                    <i class="fas fa-id-card fa-2x" style="color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                                    No KYC submissions found. Click <strong>+ New Submission</strong> to submit your application.
                                </td>
                            </tr>
                        {else}
                            {foreach $submissions as $sub}
                                <tr>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <div style="width: 34px; height: 34px; border-radius: 50%; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; font-size: 14px;">
                                                <i class="fas fa-phone-alt"></i>
                                            </div>
                                            <div>
                                                <div style="font-weight: 700; color: #0f172a;">{if $sub->ip_phone_number}{$sub->ip_phone_number}{else}{$sub->phone}{/if}</div>
                                                <div style="font-size: 12px; color: #64748b;">ID: #{$sub->id}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        {if $sub->ip_phone_type == 'Business'}
                                            <span class="kyc-pill-business"><i class="fas fa-briefcase"></i> Business</span>
                                        {else}
                                            <span class="kyc-pill-personal"><i class="fas fa-user"></i> Personal</span>
                                        {/if}
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 6px; font-weight: 600;">
                                            <i class="fas fa-id-card text-muted"></i>
                                            {if $sub->document_type == 'National ID (NID)'}NID{else}{$sub->document_type}{/if}
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 13px; font-weight: 600;"><i class="far fa-calendar-alt text-muted mr-1"></i> {$sub->created_at|date_format:"%d %b %Y"}</div>
                                        <div style="font-size: 11.5px; color: #64748b;"><i class="far fa-clock text-muted mr-1"></i> {$sub->created_at|date_format:"%H:%M"}</div>
                                    </td>
                                    <td>
                                        {if $sub->status == 'Approved'}
                                            <span class="kyc-badge-status status-approved"><i class="fas fa-check-circle"></i> Approved</span>
                                        {elseif $sub->status == 'Rejected'}
                                            <span class="kyc-badge-status status-rejected"><i class="fas fa-times-circle"></i> Rejected</span>
                                        {else}
                                            <span class="kyc-badge-status status-pending"><i class="fas fa-clock"></i> Pending</span>
                                        {/if}
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center;">
                                            {if $sub->doc_front}
                                                <a href="kyc.php?action=view_doc&id={$sub->id}&file=doc_front" target="_blank" class="kyc-doc-icon" title="View Document Front">
                                                    <i class="fas fa-camera"></i>
                                                </a>
                                            {/if}
                                            {if $sub->applicant_photo}
                                                <a href="kyc.php?action=view_doc&id={$sub->id}&file=applicant_photo" target="_blank" class="kyc-doc-icon" title="View Photo">
                                                    <i class="fas fa-user-circle"></i>
                                                </a>
                                            {/if}
                                        </div>
                                    </td>
                                    <td style="text-align: right;">
                                        <button type="button" class="kyc-btn-action" data-toggle="modal" data-target="#clientModal{$sub->id}" title="View Details">
                                            <i class="far fa-edit"></i>
                                        </button>
                                    </td>
                                </tr>

                                <!-- Client Detail Modal -->
                                <div class="modal fade" id="clientModal{$sub->id}" tabindex="-1" role="dialog">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                                            <div class="modal-header" style="background: #005f59; color: #fff; padding: 14px 20px;">
                                                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                                                <h5 class="modal-title font-weight-bold">KYC Submission #{$sub->id} Details</h5>
                                            </div>
                                            <div class="modal-body" style="padding: 20px;">
                                                <p><strong>Name:</strong> {$sub->name_en} {if $sub->name_bn}({$sub->name_bn}){/if}</p>
                                                <p><strong>Status:</strong> 
                                                    {if $sub->status == 'Approved'}
                                                        <span class="badge badge-success">Approved</span>
                                                    {elseif $sub->status == 'Rejected'}
                                                        <span class="badge badge-danger">Rejected</span>
                                                    {else}
                                                        <span class="badge badge-warning">Pending Review</span>
                                                    {/if}
                                                </p>
                                                {if $sub->admin_notes}
                                                    <div class="alert alert-info" style="font-size: 13px;">
                                                        <strong>Admin Note:</strong> {$sub->admin_notes}
                                                    </div>
                                                {/if}
                                                <p><strong>Document:</strong> {$sub->document_type} ({$sub->nid_number})</p>
                                                <p><strong>Present Address:</strong> {$sub->present_village}, {$sub->present_thana}, {$sub->present_district} - {$sub->present_postcode}</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {/foreach}
                        {/if}
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Need Help? Section (Image 2) -->
        <div class="kyc-help-card">
            <div class="kyc-help-content">
                <i class="fas fa-question-circle kyc-help-icon"></i>
                <div>
                    <div class="kyc-help-title">Need Help?</div>
                    <div class="kyc-help-desc">Having trouble with your KYC submission? Check our FAQ or contact support for assistance.</div>
                </div>
            </div>
            <div class="kyc-help-actions">
                <a href="submitticket.php" class="btn-help-support"><i class="fas fa-life-ring"></i> Get Support</a>
                <a href="index.php?rp=/knowledgebase" class="btn-help-faq"><i class="fas fa-book"></i> FAQ</a>
            </div>
        </div>
    {/if}
</div>

{literal}
<script>
var currentStep = 1;
var totalSteps = 5;

function updateWizardUI() {
    // Hide all panes
    for (var i = 1; i <= totalSteps; i++) {
        var pane = document.getElementById('stepPane' + i);
        if (pane) pane.classList.remove('active');

        var stepItem = document.querySelector('.kyc-step-item[data-step="' + i + '"]');
        if (stepItem) {
            stepItem.classList.remove('active');
            if (i < currentStep) {
                stepItem.classList.add('completed');
            } else {
                stepItem.classList.remove('completed');
            }
        }
    }

    // Show current pane
    var activePane = document.getElementById('stepPane' + currentStep);
    if (activePane) activePane.classList.add('active');

    var currentItem = document.querySelector('.kyc-step-item[data-step="' + currentStep + '"]');
    if (currentItem) currentItem.classList.add('active');

    // Update progress bar width
    var progressPct = ((currentStep - 1) / (totalSteps - 1)) * 100;
    var line = document.getElementById('kycProgressLine');
    if (line) line.style.width = progressPct + '%';

    // Buttons
    var btnCancel = document.getElementById('btnCancel');
    var btnPrev = document.getElementById('btnPrev');
    var btnNext = document.getElementById('btnNext');
    var btnSubmit = document.getElementById('btnSubmit');

    if (currentStep === 1) {
        if (btnCancel) btnCancel.style.display = 'inline-flex';
        if (btnPrev) btnPrev.style.display = 'none';
    } else {
        if (btnCancel) btnCancel.style.display = 'none';
        if (btnPrev) btnPrev.style.display = 'inline-flex';
    }

    if (currentStep === totalSteps) {
        if (btnNext) btnNext.style.display = 'none';
        if (btnSubmit) btnSubmit.style.display = 'inline-flex';
        populateReview();
    } else {
        if (btnNext) btnNext.style.display = 'inline-flex';
        if (btnSubmit) btnSubmit.style.display = 'none';
    }
}

function nextStep() {
    if (validateStep(currentStep)) {
        if (currentStep < totalSteps) {
            currentStep++;
            updateWizardUI();
            window.scrollTo({ top: 120, behavior: 'smooth' });
        }
    }
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        updateWizardUI();
        window.scrollTo({ top: 120, behavior: 'smooth' });
    }
}

function goToStep(step) {
    if (step < currentStep || validateStep(currentStep)) {
        currentStep = step;
        updateWizardUI();
    }
}

function validateStep(step) {
    if (step === 1) {
        var nameEn = document.getElementById('inputNameEn');
        var email = document.getElementById('inputEmail');
        var phone = document.getElementById('inputPhone');

        if (!nameEn || !nameEn.value.trim()) {
            alert('Please enter your full Name in English.');
            if (nameEn) nameEn.focus();
            return false;
        }
        if (!email || !email.value.trim()) {
            alert('Please enter your email address.');
            if (email) email.focus();
            return false;
        }
        if (!phone || !phone.value.trim()) {
            alert('Please enter your phone number.');
            if (phone) phone.focus();
            return false;
        }
    }

    if (step === 2) {
        var nid = document.getElementById('inputNidNumber');
        if (!nid || !nid.value.trim()) {
            alert('Please enter your National ID / Document Number.');
            if (nid) nid.focus();
            return false;
        }
    }

    if (step === 4) {
        var front = document.getElementById('fileDocFront');
        if (!front || !front.files.length) {
            alert('Please select and upload the Document Front Side.');
            return false;
        }
    }

    return true;
}

function toggleSameAddress(cb) {
    var permBox = document.getElementById('permAddressBox');
    if (cb.checked) {
        if (permBox) permBox.style.opacity = '0.4';
        document.getElementById('inputPermVillage').value = document.getElementById('inputPresVillage').value;
        document.getElementById('inputPermThana').value = document.getElementById('inputPresThana').value;
        document.getElementById('inputPermDistrict').value = document.getElementById('inputPresDistrict').value;
        document.getElementById('inputPermPostcode').value = document.getElementById('inputPresPostcode').value;
    } else {
        if (permBox) permBox.style.opacity = '1';
    }
}

function previewFileName(input, previewId) {
    var prev = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        if (prev) {
            prev.innerText = 'Selected: ' + input.files[0].name;
            prev.style.display = 'block';
        }
    }
}

function populateReview() {
    var revNameEn = document.getElementById('revNameEn');
    var revNameBn = document.getElementById('revNameBn');
    var revEmail = document.getElementById('revEmail');
    var revPhone = document.getElementById('revPhone');
    var revDocType = document.getElementById('revDocType');
    var revNid = document.getElementById('revNid');
    var revIpPhone = document.getElementById('revIpPhone');
    var revAddress = document.getElementById('revAddress');

    if (revNameEn) revNameEn.innerText = document.getElementById('inputNameEn').value;
    if (revNameBn) revNameBn.innerText = document.getElementById('inputNameBn').value || 'N/A';
    if (revEmail) revEmail.innerText = document.getElementById('inputEmail').value;
    if (revPhone) revPhone.innerText = document.getElementById('inputPhone').value;
    if (revDocType) revDocType.innerText = document.getElementById('inputDocType').value;
    if (revNid) revNid.innerText = document.getElementById('inputNidNumber').value;
    if (revIpPhone) revIpPhone.innerText = (document.getElementById('inputIpPhoneNumber').value || 'None') + ' (' + document.getElementById('inputIpPhoneType').value + ')';
    if (revAddress) revAddress.innerText = (document.getElementById('inputPresVillage').value || '') + ', ' + (document.getElementById('inputPresDistrict').value || '');
}

// Form Submission via AJAX
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('kycSubmissionForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            var dec = document.getElementById('checkDeclaration');
            if (!dec || !dec.checked) {
                alert('Please check the declaration box before submitting.');
                return;
            }

            var btnSubmit = document.getElementById('btnSubmit');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i> Submitting...';
            }

            var formData = new FormData(form);

            fetch('kyc.php', {
                method: 'POST',
                body: formData
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                if (data.status === 'success') {
                    alert(data.message || 'Application submitted successfully!');
                    window.location.href = 'kyc.php';
                } else {
                    alert(data.message || 'Error occurred while submitting.');
                    if (btnSubmit) {
                        btnSubmit.disabled = false;
                        btnSubmit.innerHTML = '<i class="fas fa-paper-plane mr-1"></i> SUBMIT APPLICATION';
                    }
                }
            })
            .catch(function(err) {
                alert('Network or server error: ' + err);
                if (btnSubmit) {
                    btnSubmit.disabled = false;
                    btnSubmit.innerHTML = '<i class="fas fa-paper-plane mr-1"></i> SUBMIT APPLICATION';
                }
            });
        });
    }
});
</script>
{/literal}

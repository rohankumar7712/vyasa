<?php
// ========================================================
// VYASA CMS - SCHEMA-DRIVEN FORM RENDERER ENGINE
// Dynamically renders sections, groups, images, buttons, and repeaters
// Structured according to the Innovative Minds declarative specification
// ========================================================

/**
 * Determine whether a URL/link field represents a downloadable document (PDF/DOC/Prospectus/Brochure)
 * rather than a navigation/CTA button (e.g. "Apply Now", "Schedule a Campus Visit").
 */
function is_document_upload_field(string $fieldName, string $label = '', string $btnText = '', string $value = ''): bool
{
    $haystackName = strtolower($fieldName);
    foreach (['file', 'doc', 'pdf', 'prospectus', 'brochure', 'attachment', 'download', 'gazette'] as $kw) {
        if (str_contains($haystackName, $kw)) {
            return true;
        }
    }

    $haystackText = strtolower($label . ' ' . $btnText);
    foreach (['download', 'pdf', 'prospectus', 'brochure', 'gazette', 'document', 'syllabus', 'handbook', 'consent form', 'application form'] as $kw) {
        if (str_contains($haystackText, $kw)) {
            return true;
        }
    }

    return false;
}

/**
 * Render a URL / Page Link / Google Drive URL field, and optionally a Document (PDF/DOC) uploader
 * when the field is for a downloadable document.
 */
function render_url_with_doc_upload(string $textName, string $docFileName, string $value, string $placeholder = '', bool $compact = false, bool $showDocUpload = false): void
{
    $maxDocBytes = defined('MAX_DOC_UPLOAD_SIZE') ? (int)MAX_DOC_UPLOAD_SIZE : (5 * 1024 * 1024);
    $maxDocMb = round($maxDocBytes / (1024 * 1024), 1);
    $pad = $compact ? '7px 10px' : '10px 14px';
    $font = $compact ? '0.82rem' : '0.9rem';
    $isUploadedDoc = ($value !== '' && str_starts_with($value, 'uploads/'));
    ?>
    <div style="display: flex; flex-direction: column; gap: 6px;">
        <input
            type="text"
            name="<?php echo e($textName); ?>"
            value="<?php echo e($value); ?>"
            list="site-pages-preset-list"
            placeholder="<?php echo e($placeholder !== '' ? $placeholder : 'e.g. admissions.php or Google Drive URL'); ?>"
            style="width: 100%; padding: <?php echo $pad; ?>; border: 1px solid #cbd5e1; border-radius: 6px; font-size: <?php echo $font; ?>; box-sizing: border-box;">
        <?php if ($showDocUpload): ?>
        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 6px; padding: 6px 10px;">
            <label style="font-size: 11px; font-weight: 600; color: #334155; white-space: nowrap; margin: 0;">
                <i class="fa-solid fa-file-arrow-up" style="color: #0284c7; margin-right: 4px;"></i>Upload Doc (Max <?php echo $maxDocMb; ?> MB):
            </label>
            <input
                type="file"
                name="<?php echo e($docFileName); ?>"
                accept=".pdf,.doc,.docx"
                onchange="validatePageEditorFile(this, <?php echo $maxDocBytes; ?>, 'document')"
                style="font-size: 11px; flex: 1; min-width: 160px;">
            <?php if ($isUploadedDoc): ?>
                <a href="<?php echo BASE_URL . '/download.php?file=' . urlencode($value); ?>" target="_blank" download style="font-size: 11px; font-weight: 600; color: #0284c7; text-decoration: none; white-space: nowrap;">
                    <i class="fa-solid fa-file-pdf"></i> View File
                </a>
            <?php endif; ?>
        </div>
        <span style="font-size: 10.5px; color: #64748b; line-height: 1.3;">
            Upload PDF/DOC/DOCX (max <?php echo $maxDocMb; ?> MB), or paste a Google Drive / video / external URL above for larger files.
        </span>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Render the full schema form with jump navigation and repeaters
 *
 * @param array  $schema       The page sections schema array
 * @param array  $savedData    Existing saved values from page_sections
 * @param string $pageSlug     The current page slug (e.g. 'home')
 */
function render_schema_form(array $schema, array $savedData, string $pageSlug): void
{
    if (empty($schema)) {
        ?>
        <div class="card" style="background: white; border-radius: 12px; padding: 48px; text-align: center; border: 1px solid var(--border-color); color: #64748b;">
            <i class="fa-solid fa-layer-group" style="font-size: 36px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
            <h3 style="margin: 0 0 8px 0; color: #1e293b; font-size: 1.1rem;">No Schema Defined For This Page</h3>
            <p style="margin: 0; font-size: 0.9rem;">Add sections to <code>config/page_schemas.json</code> for <code><?php echo e($pageSlug); ?></code> to generate this editor form automatically.</p>
        </div>
        <?php
        return;
    }
    ?>
    <!-- PRESET SITE PAGES DATALIST (AUTO-SUGGEST FOR URL / LINK INPUTS) -->
    <datalist id="site-pages-preset-list">
        <option value="index.php">Home Page (index.php)</option>
        <option value="about-us.php">About Us (about-us.php)</option>
        <option value="academics.php">Academics Overview (academics.php)</option>
        <option value="cbse-curriculum.php">CBSE Curriculum (cbse-curriculum.php)</option>
        <option value="cambridge-curriculum.php">Cambridge Curriculum (cambridge-curriculum.php)</option>
        <option value="integrated-coaching-programs.php">Integrated Coaching Programs (integrated-coaching-programs.php)</option>
        <option value="admissions.php">Admissions Portal (admissions.php)</option>
        <option value="campuslife.php">Campus Life & Activities (campuslife.php)</option>
        <option value="vyasa-achievements.php">Achievements & Landmarks (vyasa-achievements.php)</option>
        <option value="results.php">Academic Results (results.php)</option>
        <option value="mun.php">Model United Nations - MUN (mun.php)</option>
        <option value="resources.php">Monthly Newsletters & Publications (resources.php)</option>
        <option value="circulars.php">Circulars & Announcements (circulars.php)</option>
        <option value="vyasa-facilities.php">Campus Facilities (vyasa-facilities.php)</option>
        <option value="vyasa-gallery.php">Campus Photo Gallery (vyasa-gallery.php)</option>
        <option value="vyasa-news-and-events.php">News & Events (vyasa-news-and-events.php)</option>
        <option value="careers.php">Careers & Opportunities (careers.php)</option>
        <option value="contact-us.php">Contact Us & Campus Tour (contact-us.php)</option>
        <option value="vyasa-international-school.php">Vyasa International School (vyasa-international-school.php)</option>
        <option value="vyasa-pu-college.php">Vyasa PU College (vyasa-pu-college.php)</option>
        <option value="privacy-policy.php">Privacy Policy (privacy-policy.php)</option>
        <option value="terms-of-service.php">Terms of Service (terms-of-service.php)</option>
        <option value="#tour">#tour (Book a Tour Anchor)</option>
        <option value="#enquiry">#enquiry (Quick Enquiry Anchor)</option>
    </datalist>

    <!-- SECTION CARDS -->
    <?php foreach ($schema as $secKey => $sec): 
        // Load saved values, checking both $secKey and shortened key
        $oldKey = str_replace('_section', '', $secKey);
        $secValues = $savedData[$secKey] ?? ($savedData[$oldKey] ?? []);
        $fields = $sec['fields'] ?? [];
    ?>
        <div id="sec-<?php echo e($secKey); ?>" class="card" style="background: white; border-radius: 12px; padding: 28px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid var(--border-color); margin-bottom: 28px;">
            <!-- Section Header -->
            <div style="display: flex; align-items: flex-start; justify-content: space-between; border-bottom: 1px solid #f1f5f9; padding-bottom: 16px; margin-bottom: 22px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <span style="background: <?php echo e($sec['badge_bg'] ?? '#e0e7ff'); ?>; color: <?php echo e($sec['badge_color'] ?? '#1e40af'); ?>; width: 38px; height: 38px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: 700; box-shadow: 0 2px 4px rgba(0,0,0,0.04);">
                        <?php echo e($sec['badge'] ?? '•'); ?>
                    </span>
                    <div>
                        <h3 style="margin: 0; font-size: 1.18rem; color: #0f172a; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                            <?php echo e($sec['label'] ?? $sec['title'] ?? $secKey); ?>
                        </h3>
                        <?php if (!empty($sec['description'])): ?>
                            <p style="margin: 4px 0 0 0; font-size: 0.85rem; color: #64748b; line-height: 1.4;"><?php echo e($sec['description']); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <a href="#pageEditorForm" style="font-size: 12px; color: #94a3b8; text-decoration: none; padding: 4px 10px; border-radius: 6px; background: #f8fafc; border: 1px solid #e2e8f0;" title="Back to top">
                    <i class="fa-solid fa-arrow-up"></i> Top
                </a>
            </div>

            <!-- Fields Grid -->
            <div class="schema-fields-grid" style="display: flex; flex-wrap: wrap; margin: -10px;">
                <?php 
                foreach ($fields as $fieldKey => $field): 
                    $fName = is_string($fieldKey) ? $fieldKey : ($field['name'] ?? 'field_' . $fieldKey);
                    $fType = $field['type'] ?? 'text';
                    $val   = $secValues[$fName] ?? ($field['default'] ?? null);

                    // Determine layout width based on type
                    $flexBasis = '100%';
                    if ($fType === 'text' || $fType === 'url' || $fType === 'number') {
                        $flexBasis = 'calc(50% - 20px)';
                        if (str_contains($fName, 'badge') || str_contains($fName, 'tag') || str_contains($fName, 'author')) {
                            $flexBasis = 'calc(50% - 20px)';
                        }
                    } elseif ($fType === 'group' || $fType === 'button') {
                        $flexBasis = 'calc(50% - 20px)';
                    }
                ?>

                    <?php if ($fType === 'repeater'): ?>
                        <!-- REPEATER FIELD (FULL WIDTH) -->
                        <div style="flex: 0 0 100%; max-width: 100%; box-sizing: border-box; padding: 10px;">
                            <?php render_repeater_field($secKey, $fName, $field, $val); ?>
                        </div>

                    <?php elseif ($fType === 'group' || $fType === 'button'): ?>
                        <!-- GROUP FIELD (IMAGE, BUTTON, OR CUSTOM OBJECT) -->
                        <div style="flex: 0 0 <?php echo $flexBasis; ?>; max-width: <?php echo $flexBasis; ?>; box-sizing: border-box; padding: 10px;">
                            <?php render_group_field($secKey, $fName, $field, $val); ?>
                        </div>

                    <?php elseif ($fType === 'select'): ?>
                        <!-- SELECT DROPDOWN -->
                        <div style="flex: 0 0 <?php echo $flexBasis; ?>; max-width: <?php echo $flexBasis; ?>; box-sizing: border-box; padding: 10px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                <?php echo e($field['label'] ?? ucfirst(str_replace('_', ' ', $fName))); ?>
                            </label>
                            <select 
                                name="sections[<?php echo e($secKey); ?>][<?php echo e($fName); ?>]" 
                                style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box; background: white;">
                                <?php foreach (($field['options'] ?? []) as $opt): 
                                    $optVal = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                                    $optLabel = is_array($opt) ? ($opt['label'] ?? $optVal) : $opt;
                                ?>
                                    <option value="<?php echo e($optVal); ?>" <?php echo ((string)$val === (string)$optVal) ? 'selected' : ''; ?>>
                                        <?php echo e($optLabel); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                    <?php elseif ($fType === 'textarea'): ?>
                        <!-- TEXTAREA (FULL WIDTH) -->
                        <div style="flex: 0 0 100%; max-width: 100%; box-sizing: border-box; padding: 10px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                <?php echo e($field['label'] ?? ucfirst(str_replace('_', ' ', $fName))); ?>
                            </label>
                            <textarea 
                                name="sections[<?php echo e($secKey); ?>][<?php echo e($fName); ?>]" 
                                rows="<?php echo (int)($field['rows'] ?? 3); ?>" 
                                style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; font-size: 0.9rem; line-height: 1.5; box-sizing: border-box; transition: border-color 0.2s;"
                                placeholder="<?php echo e($field['label'] ?? ''); ?>"><?php echo e(is_string($val) ? $val : ''); ?></textarea>
                        </div>

                    <?php elseif ($fType === 'image'): ?>
                        <!-- STANDALONE IMAGE -->
                        <div style="flex: 0 0 100%; max-width: 100%; box-sizing: border-box; padding: 10px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                <?php echo e($field['label'] ?? 'Image'); ?>
                            </label>
                            <div class="image-uploader-card" style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px; display: flex; gap: 14px; align-items: center;">
                                <div id="preview-box-<?php echo e($secKey); ?>-<?php echo e($fName); ?>" style="width: 120px; height: 72px; border-radius: 6px; overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                    <?php if (!empty($val)): ?>
                                        <img src="<?php echo asset_url($val); ?>" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <span style="font-size: 11px; color: #94a3b8; text-align: center;">
                                            <i class="fa-regular fa-image" style="font-size: 16px; display: block; margin-bottom: 2px;"></i> No Image
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div style="flex: 1;">
                                    <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;">Choose Image File</label>
                                    <input 
                                        type="file" 
                                        name="sections_file__<?php echo e($secKey); ?>__<?php echo e($fName); ?>" 
                                        accept="image/*"
                                        onchange="handleImagePreview(this, 'preview-box-<?php echo e($secKey); ?>-<?php echo e($fName); ?>')"
                                        style="font-size: 0.85rem; width: 100%;">
                                    <input type="hidden" name="sections[<?php echo e($secKey); ?>][<?php echo e($fName); ?>]" value="<?php echo e(is_string($val) ? $val : ''); ?>">
                                    <span style="font-size: 11px; color: #94a3b8; display: block; margin-top: 4px;">Path: <code><?php echo e(is_string($val) ? $val : 'None'); ?></code></span>
                                </div>
                            </div>
                        </div>

                    <?php else: // text, number, url ?>
                        <div style="flex: 0 0 <?php echo $flexBasis; ?>; max-width: <?php echo $flexBasis; ?>; box-sizing: border-box; padding: 10px;">
                            <label style="display: block; font-weight: 600; font-size: 0.85rem; color: #334155; margin-bottom: 6px;">
                                <?php echo e($field['label'] ?? ucfirst(str_replace('_', ' ', $fName))); ?>
                            </label>
                            <?php 
                            $isUrlField = ($fType === 'url' || str_contains($fName, 'url') || str_contains($fName, 'link') || str_contains($fName, 'page'));
                            $strVal = is_string($val) || is_numeric($val) ? (string)$val : '';
                            if ($isUrlField):
                                $showDoc = is_document_upload_field($fName, (string)($field['label'] ?? ''), '', $strVal);
                                render_url_with_doc_upload(
                                    "sections[{$secKey}][{$fName}]",
                                    "sections_doc__{$secKey}__{$fName}",
                                    $strVal,
                                    ($field['label'] ?? '') . ' (e.g. admissions.php or Google Drive URL)',
                                    false,
                                    $showDoc
                                );
                            else: ?>
                            <input 
                                type="<?php echo e($fType); ?>" 
                                name="sections[<?php echo e($secKey); ?>][<?php echo e($fName); ?>]" 
                                value="<?php echo e($strVal); ?>" 
                                style="width: 100%; padding: 10px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.9rem; box-sizing: border-box; transition: border-color 0.2s;"
                                placeholder="<?php echo e($field['label'] ?? ''); ?>">
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- 3. REPEATER & PREVIEW JAVASCRIPT CONTROLLER -->
    <script>
    function addRepeaterRow(secKey, fieldName) {
        const container = document.getElementById(`repeater-container-${secKey}-${fieldName}`);
        const template = document.getElementById(`tmpl-${secKey}-${fieldName}`);
        if (!container || !template) return;

        const newIndex = 'idx_' + Date.now();
        const html = template.innerHTML.replaceAll('__INDEX__', newIndex);

        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = html.trim();
        const newRow = tempDiv.firstElementChild || tempDiv.querySelector('.repeater-item-card') || tempDiv.firstChild;

        if (newRow) {
            container.appendChild(newRow);
        }
    }

    function removeRepeaterRow(button) {
        const row = button.closest('.repeater-item-card');
        if (row && confirm('Are you sure you want to remove this item?')) {
            row.style.opacity = '0.4';
            row.style.transform = 'scale(0.98)';
            setTimeout(() => row.remove(), 160);
        }
    }

    function validatePageEditorFile(input, maxBytes, kind) {
        if (!input || !input.files || !input.files[0]) return true;
        const file = input.files[0];
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        const allowed = kind === 'document'
            ? ['pdf', 'doc', 'docx']
            : ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];
        if (!allowed.includes(ext)) {
            alert('Invalid ' + kind + ' file type. Allowed: ' + allowed.join(', ').toUpperCase());
            input.value = '';
            return false;
        }
        if (file.size > maxBytes) {
            const maxMb = (maxBytes / (1024 * 1024)).toFixed(1).replace(/\.0$/, '');
            const extra = kind === 'document'
                ? ' For larger PDFs or videos, please paste a Google Drive or external URL in the link field above.'
                : ' Please compress/resize the image before uploading.';
            alert('File "' + file.name + '" exceeds the maximum ' + maxMb + ' MB limit.' + extra);
            input.value = '';
            return false;
        }
        return true;
    }

    function handleImagePreview(input, previewBoxId) {
        const maxImgBytes = <?php echo defined('MAX_IMG_UPLOAD_SIZE') ? (int)MAX_IMG_UPLOAD_SIZE : (2 * 1024 * 1024); ?>;
        if (!validatePageEditorFile(input, maxImgBytes, 'image')) return;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const box = document.getElementById(previewBoxId);
                if (box) {
                    box.innerHTML = `<img src="${e.target.result}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">`;
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
    </script>
    <?php
}

/**
 * Render a Group field (e.g. Button with text + link, or Image with src + alt)
 */
function render_group_field(string $secKey, string $fieldName, array $field, mixed $val): void
{
    $subfields = $field['fields'] ?? [];
    $groupLabel = $field['label'] ?? ucfirst(str_replace('_', ' ', $fieldName));
    $val = is_array($val) ? $val : [];

    $isImageGroup = isset($subfields['src']) && isset($subfields['alt']);
    $isButtonGroup = isset($subfields['text']) && isset($subfields['link']);
    ?>
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; height: 100%; box-sizing: border-box;">
        <label style="display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 0.88rem; color: #1e293b; margin-bottom: 12px; border-bottom: 1px solid #e2e8f0; padding-bottom: 8px;">
            <?php if ($isImageGroup): ?>
                <i class="fa-regular fa-image" style="color: #0284c7;"></i>
            <?php elseif ($isButtonGroup): ?>
                <i class="fa-solid fa-arrow-pointer" style="color: #002b7f;"></i>
            <?php else: ?>
                <i class="fa-solid fa-folder-tree" style="color: #475569;"></i>
            <?php endif; ?>
            <?php echo e($groupLabel); ?>
        </label>

        <?php if ($isImageGroup): 
            $imgSrc = $val['src'] ?? ($subfields['src']['default'] ?? '');
            $imgAlt = $val['alt'] ?? ($subfields['alt']['default'] ?? '');
            $previewId = "preview-box-{$secKey}-{$fieldName}-src";
        ?>
            <!-- Image with Alt Text -->
            <div style="display: flex; gap: 14px; align-items: flex-start; margin-bottom: 12px;">
                <div id="<?php echo e($previewId); ?>" style="width: 90px; height: 60px; border-radius: 6px; overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center; border: 1px solid #cbd5e1; flex-shrink: 0;">
                    <?php if (!empty($imgSrc)): ?>
                        <img src="<?php echo asset_url($imgSrc); ?>" alt="<?php echo e($imgAlt); ?>" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/90x60?text=IMG'">
                    <?php else: ?>
                        <i class="fa-regular fa-image" style="font-size: 16px; color: #94a3b8;"></i>
                    <?php endif; ?>
                </div>
                <div style="flex: 1;">
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;">Upload Image File</label>
                    <input 
                        type="file" 
                        name="sections_file__<?php echo e($secKey); ?>__<?php echo e($fieldName); ?>__src" 
                        accept="image/*"
                        onchange="handleImagePreview(this, '<?php echo e($previewId); ?>')"
                        style="font-size: 0.8rem; width: 100%;">
                    <input type="hidden" name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][src]" value="<?php echo e($imgSrc); ?>">
                    <span style="font-size: 10px; color: #94a3b8; display: block; margin-top: 3px;">Path: <code><?php echo e($imgSrc ?: 'None'); ?></code></span>
                </div>
            </div>

            <div>
                <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;">Image Alt Text (SEO & Accessibility)</label>
                <input 
                    type="text" 
                    name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][alt]" 
                    value="<?php echo e($imgAlt); ?>" 
                    placeholder="Descriptive alt tag"
                    style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box;">
            </div>

        <?php elseif ($isButtonGroup): 
            $btnText = $val['text'] ?? ($subfields['text']['default'] ?? '');
            $btnLink = $val['link'] ?? ($subfields['link']['default'] ?? '');
        ?>
            <!-- Button with Text & URL -->
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div>
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;">Button Label / Text</label>
                    <input 
                        type="text" 
                        name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][text]" 
                        value="<?php echo e($btnText); ?>" 
                        placeholder="e.g. Apply Now"
                        style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box;">
                </div>
                <div>
                    <?php $showBtnDoc = is_document_upload_field($fieldName, $groupLabel, (string)$btnText, (string)$btnLink); ?>
                    <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;"><?php echo $showBtnDoc ? 'Target URL / Document' : 'Target URL / Link (Presets available)'; ?></label>
                    <?php render_url_with_doc_upload(
                        "sections[{$secKey}][{$fieldName}][link]",
                        "sections_doc__{$secKey}__{$fieldName}__link",
                        (string)$btnLink,
                        'e.g. admissions.php or Google Drive URL',
                        true,
                        $showBtnDoc
                    ); ?>
                </div>
            </div>

        <?php else: ?>
            <!-- General Subfields -->
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <?php foreach ($subfields as $subKey => $subF): 
                    $subVal = $val[$subKey] ?? ($subF['default'] ?? '');
                    $sfType = $subF['type'] ?? 'text';
                ?>
                    <div>
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;">
                            <?php echo e($subF['label'] ?? ucfirst($subKey)); ?>
                        </label>
                        <?php if ($sfType === 'textarea'): ?>
                            <textarea 
                                name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e($subKey); ?>]" 
                                rows="<?php echo (int)($subF['rows'] ?? 2); ?>"
                                style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; font-family: inherit; box-sizing: border-box;"><?php echo e(is_string($subVal) ? $subVal : ''); ?></textarea>
                        <?php elseif ($sfType === 'url' || str_contains($subKey, 'url') || str_contains($subKey, 'link')): ?>
                            <?php render_url_with_doc_upload(
                                "sections[{$secKey}][{$fieldName}][{$subKey}]",
                                "sections_doc__{$secKey}__{$fieldName}__{$subKey}",
                                is_string($subVal) ? $subVal : '',
                                ($subF['label'] ?? ucfirst($subKey)) . ' (or Google Drive URL)',
                                true,
                                is_document_upload_field($subKey, (string)($subF['label'] ?? ''), '', is_string($subVal) ? $subVal : '')
                            ); ?>
                        <?php else: ?>
                            <input 
                                type="<?php echo e($sfType); ?>" 
                                name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e($subKey); ?>]" 
                                value="<?php echo e(is_string($subVal) ? $subVal : ''); ?>" 
                                style="width: 100%; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box;">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Render a Repeater Field with + Add and Delete buttons
 */
function render_repeater_field(string $secKey, string $fieldName, array $field, mixed $savedRows): void
{
    $subfields = $field['fields'] ?? ($field['subfields'] ?? []);
    $itemLabel = $field['item_label'] ?? 'Item';
    $rows      = is_array($savedRows) && !empty($savedRows) ? $savedRows : ($field['default'] ?? []);
    ?>
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 20px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <div>
                <h4 style="margin: 0; font-size: 0.98rem; color: #002b7f; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-layer-group"></i> <?php echo e($field['label'] ?? ucfirst(str_replace('_', ' ', $fieldName))); ?>
                </h4>
                <p style="margin: 3px 0 0 0; font-size: 12px; color: #64748b;">Add, edit, or remove repetitive cards freely.</p>
            </div>
            <button type="button" class="btn btn-outline" onclick="addRepeaterRow('<?php echo e($secKey); ?>', '<?php echo e($fieldName); ?>')" style="padding: 6px 14px; font-size: 12px; font-weight: 700; background: white; border-color: #cbd5e1; color: #002b7f; cursor: pointer; border-radius: 6px;">
                <i class="fa-solid fa-plus"></i> Add <?php echo e($itemLabel); ?>
            </button>
        </div>

        <!-- Rows Container -->
        <div id="repeater-container-<?php echo e($secKey); ?>-<?php echo e($fieldName); ?>" style="display: flex; flex-direction: column; gap: 12px;">
            <?php foreach ($rows as $index => $rowValues): ?>
                <?php render_single_repeater_row($secKey, $fieldName, $index, $subfields, $rowValues, $itemLabel); ?>
            <?php endforeach; ?>
        </div>

        <!-- Add Button Bottom -->
        <div style="margin-top: 14px; text-align: left;">
            <button type="button" class="btn btn-outline" onclick="addRepeaterRow('<?php echo e($secKey); ?>', '<?php echo e($fieldName); ?>')" style="padding: 7px 16px; font-size: 12px; font-weight: 600; background: white; border: 1px dashed #94a3b8; color: #475569; border-radius: 6px; cursor: pointer;">
                <i class="fa-solid fa-plus"></i> Add another <?php echo e($itemLabel); ?>
            </button>
        </div>
    </div>

    <!-- Hidden Template for JS Cloning -->
    <template id="tmpl-<?php echo e($secKey); ?>-<?php echo e($fieldName); ?>">
        <?php render_single_repeater_row($secKey, $fieldName, '__INDEX__', $subfields, [], $itemLabel); ?>
    </template>
    <?php
}

/**
 * Render a single row of a repeater
 */
function render_single_repeater_row(string $secKey, string $fieldName, string|int $index, array $subfields, array $values, string $itemLabel): void
{
    ?>
    <div class="repeater-item-card" style="background: white; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; position: relative; transition: all 0.2s;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; border-bottom: 1px dashed #f1f5f9; padding-bottom: 8px;">
            <span style="font-size: 11px; font-weight: 700; color: #0284c7; text-transform: uppercase; letter-spacing: 0.5px; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fa-solid fa-grip-lines"></i> <?php echo e($itemLabel); ?>
            </span>
            <button type="button" onclick="removeRepeaterRow(this)" style="background: none; border: none; color: #ef4444; font-size: 12px; cursor: pointer; padding: 4px 8px; border-radius: 4px; display: inline-flex; align-items: center; gap: 4px;" title="Remove this item">
                <i class="fa-regular fa-trash-can"></i> Remove
            </button>
        </div>

        <div style="display: flex; flex-wrap: wrap; margin: -6px;">
            <?php 
            foreach ($subfields as $subKey => $sub): 
                $subName = is_string($subKey) ? $subKey : ($sub['name'] ?? 'sub_' . $subKey);
                $subType = $sub['type'] ?? 'text';
                $subVal  = $values[$subName] ?? ($sub['default'] ?? '');

                // Sizing
                $subBasis = '100%';
                if ($subType === 'text' || $subType === 'number' || $subType === 'url') {
                    $subBasis = count($subfields) > 2 ? 'calc(50% - 12px)' : '100%';
                }
            ?>

                <?php if ($subType === 'group'): 
                    $groupFields = $sub['fields'] ?? [];
                    $isImgGroup = isset($groupFields['src']) && isset($groupFields['alt']);
                    $isBtnGroup = isset($groupFields['text']) && isset($groupFields['link']);
                    $groupVal = is_array($subVal) ? $subVal : [];
                ?>
                    <div style="flex: 0 0 100%; max-width: 100%; box-sizing: border-box; padding: 6px;">
                        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px 12px;">
                            <label style="display: block; font-size: 11px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                                <?php echo e($sub['label'] ?? ucfirst($subName)); ?>
                            </label>

                            <?php if ($isImgGroup): 
                                $srcVal = $groupVal['src'] ?? ($groupFields['src']['default'] ?? '');
                                $altVal = $groupVal['alt'] ?? ($groupFields['alt']['default'] ?? '');
                                $previewId = "preview-box-{$secKey}-{$fieldName}-{$index}-{$subName}-src";
                            ?>
                                <div style="display: flex; gap: 12px; align-items: center; margin-bottom: 8px; background: white; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 10px;">
                                    <div id="<?php echo e($previewId); ?>" style="width: 52px; height: 52px; border-radius: 6px; overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                        <?php if (!empty($srcVal)): ?>
                                            <img src="<?php echo asset_url($srcVal); ?>" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/52x52?text=IMG'">
                                        <?php else: ?>
                                            <i class="fa-regular fa-image" style="font-size: 16px; color: #94a3b8;"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div style="flex: 1;">
                                        <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 3px;">Upload Image File</label>
                                        <input 
                                            type="file" 
                                            name="sections_file__<?php echo e($secKey); ?>__<?php echo e($fieldName); ?>__<?php echo e((string)$index); ?>__<?php echo e($subName); ?>__src" 
                                            accept="image/*"
                                            onchange="handleImagePreview(this, '<?php echo e($previewId); ?>')"
                                            style="font-size: 0.8rem; width: 100%;">
                                        <input 
                                            type="hidden" 
                                            name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>][src]" 
                                            value="<?php echo e($srcVal); ?>">
                                        <span style="font-size: 10px; color: #94a3b8; display: block; margin-top: 2px;">Current: <code><?php echo e($srcVal ?: 'None'); ?></code></span>
                                    </div>
                                </div>
                                <input 
                                    type="text" 
                                    name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>][alt]" 
                                    value="<?php echo e($altVal); ?>" 
                                    placeholder="Image Alt Text (SEO & Accessibility)"
                                    style="width: 100%; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.82rem; box-sizing: border-box;">

                            <?php elseif ($isBtnGroup): 
                                $tVal = $groupVal['text'] ?? ($groupFields['text']['default'] ?? '');
                                $lVal = $groupVal['link'] ?? ($groupFields['link']['default'] ?? '');
                            ?>
                                <div style="display: flex; gap: 8px;">
                                    <input 
                                        type="text" 
                                        name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>][text]" 
                                        value="<?php echo e($tVal); ?>" 
                                        placeholder="Button Text"
                                        style="flex: 1; padding: 7px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.82rem; box-sizing: border-box;">
                                    <div style="flex: 1;">
                                        <?php render_url_with_doc_upload(
                                            "sections[{$secKey}][{$fieldName}][{$index}][{$subName}][link]",
                                            "sections_doc__{$secKey}__{$fieldName}__{$index}__{$subName}__link",
                                            (string)$lVal,
                                            'Target URL (e.g. admissions.php or Drive URL)',
                                            true,
                                            is_document_upload_field($subName, (string)($sub['label'] ?? ''), (string)$tVal, (string)$lVal)
                                        ); ?>
                                    </div>
                                </div>
                            <?php elseif ($sfType === 'url' || str_contains($subKey, 'url') || str_contains($subKey, 'link')): ?>
                            <?php render_url_with_doc_upload(
                                "sections[{$secKey}][{$fieldName}][{$subKey}]",
                                "sections_doc__{$secKey}__{$fieldName}__{$subKey}",
                                is_string($subVal) ? $subVal : '',
                                ($subF['label'] ?? ucfirst($subKey)) . ' (or Google Drive URL)',
                                true,
                                is_document_upload_field($subKey, (string)($subF['label'] ?? ''), '', is_string($subVal) ? $subVal : '')
                            ); ?>
                        <?php else: ?>
                                <div style="display: flex; flex-direction: column; gap: 6px;">
                                    <?php foreach ($groupFields as $gk => $gf): 
                                        $gVal = $groupVal[$gk] ?? ($gf['default'] ?? '');
                                        $gType = $gf['type'] ?? 'text';
                                    ?>
                                        <div>
                                            <label style="display: block; font-size: 10px; font-weight: 600; color: #64748b; margin-bottom: 2px;">
                                                <?php echo e($gf['label'] ?? ucfirst($gk)); ?>
                                            </label>
                                            <input 
                                                type="<?php echo e($gType); ?>" 
                                                name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>][<?php echo e($gk); ?>]" 
                                                value="<?php echo e(is_string($gVal) ? $gVal : ''); ?>" 
                                                placeholder="<?php echo e($gf['label'] ?? ''); ?>"
                                                style="width: 100%; padding: 6px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.82rem; box-sizing: border-box;">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                <?php elseif ($subType === 'select'): ?>
                    <div style="flex: 0 0 <?php echo $subBasis; ?>; max-width: <?php echo $subBasis; ?>; box-sizing: border-box; padding: 6px;">
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 4px;">
                            <?php echo e($sub['label'] ?? ucfirst($subName)); ?>
                        </label>
                        <select 
                            name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>]" 
                            style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box; background: white;">
                            <?php foreach (($sub['options'] ?? []) as $opt): 
                                $optVal = is_array($opt) ? ($opt['value'] ?? '') : $opt;
                                $optLabel = is_array($opt) ? ($opt['label'] ?? $optVal) : $opt;
                            ?>
                                <option value="<?php echo e($optVal); ?>" <?php echo ((string)$subVal === (string)$optVal) ? 'selected' : ''; ?>>
                                    <?php echo e($optLabel); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                <?php elseif ($subType === 'textarea'): ?>
                    <div style="flex: 0 0 100%; max-width: 100%; box-sizing: border-box; padding: 6px;">
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 4px;">
                            <?php echo e($sub['label'] ?? ucfirst($subName)); ?>
                        </label>
                        <textarea 
                            name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>]" 
                            rows="<?php echo (int)($sub['rows'] ?? 2); ?>"
                            style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-family: inherit; font-size: 0.85rem; box-sizing: border-box;"><?php echo e(is_string($subVal) ? $subVal : ''); ?></textarea>
                    </div>

                <?php elseif ($subType === 'image' || $subName === 'image' || $subName === 'thumbnail'): 
                    $previewId = "preview-box-{$secKey}-{$fieldName}-{$index}-{$subName}";
                    $imgSrcVal = is_array($subVal) ? ($subVal['src'] ?? '') : (string)$subVal;
                ?>
                    <div style="flex: 0 0 100%; max-width: 100%; box-sizing: border-box; padding: 6px;">
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 4px;">
                            <i class="fa-regular fa-image" style="color: #0284c7;"></i> <?php echo e($sub['label'] ?? ucfirst($subName)); ?>
                        </label>
                        <div style="display: flex; gap: 12px; align-items: center; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 8px 10px;">
                            <div id="<?php echo e($previewId); ?>" style="width: 52px; height: 52px; border-radius: 6px; overflow: hidden; background: #e2e8f0; display: flex; align-items: center; justify-content: center; border: 1px solid #cbd5e1; flex-shrink: 0;">
                                <?php if (!empty($imgSrcVal)): ?>
                                    <img src="<?php echo asset_url($imgSrcVal); ?>" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;" onerror="this.src='https://placehold.co/52x52?text=IMG'">
                                <?php else: ?>
                                    <i class="fa-regular fa-image" style="font-size: 16px; color: #94a3b8;"></i>
                                <?php endif; ?>
                            </div>
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 11px; font-weight: 600; color: #475569; margin-bottom: 3px;">Upload Image File</label>
                                <input 
                                    type="file" 
                                    name="sections_file__<?php echo e($secKey); ?>__<?php echo e($fieldName); ?>__<?php echo e((string)$index); ?>__<?php echo e($subName); ?>" 
                                    accept="image/*"
                                    onchange="handleImagePreview(this, '<?php echo e($previewId); ?>')"
                                    style="font-size: 0.8rem; width: 100%;">
                                <input 
                                    type="hidden" 
                                    name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>]" 
                                    value="<?php echo e($imgSrcVal); ?>">
                                <span style="font-size: 10px; color: #94a3b8; display: block; margin-top: 2px;">Path: <code><?php echo e(!empty($imgSrcVal) ? $imgSrcVal : 'None'); ?></code></span>
                            </div>
                        </div>
                    </div>

                <?php else: 
                    $isSubUrl = ($subType === 'url' || str_contains($subName, 'url') || str_contains($subName, 'link') || str_contains($subName, 'page'));
                    $subStrVal = is_string($subVal) || is_numeric($subVal) ? (string)$subVal : '';
                ?>
                    <div style="flex: 0 0 <?php echo $subBasis; ?>; max-width: <?php echo $subBasis; ?>; box-sizing: border-box; padding: 6px;">
                        <label style="display: block; font-size: 11px; font-weight: 600; color: #64748b; margin-bottom: 4px;">
                            <?php echo e($sub['label'] ?? ucfirst($subName)); ?>
                        </label>
                        <?php if ($isSubUrl): ?>
                            <?php render_url_with_doc_upload(
                                "sections[{$secKey}][{$fieldName}][{$index}][{$subName}]",
                                "sections_doc__{$secKey}__{$fieldName}__{$index}__{$subName}",
                                $subStrVal,
                                ($sub['label'] ?? '') . ' (e.g. admissions.php or Drive URL)',
                                true,
                                is_document_upload_field($subName, (string)($sub['label'] ?? ''), '', $subStrVal)
                            ); ?>
                        <?php else: ?>
                        <input 
                            type="<?php echo e($subType); ?>" 
                            name="sections[<?php echo e($secKey); ?>][<?php echo e($fieldName); ?>][<?php echo e((string)$index); ?>][<?php echo e($subName); ?>]" 
                            value="<?php echo e($subStrVal); ?>" 
                            placeholder="<?php echo e($sub['label'] ?? ''); ?>"
                            style="width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.85rem; box-sizing: border-box;">
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

            <?php endforeach; ?>
        </div>
    </div>
    <?php
}

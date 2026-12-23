/**
 * VYASA - CLIENT TO PHP BACKEND FORM BRIDGE
 * Intercepts public forms and submits directly to PHP REST endpoints
 */

document.addEventListener('DOMContentLoaded', function () {
    const config = window.VYASA_CONFIG || { baseUrl: '', csrfToken: '' };

    function attachJsonForm(form, endpoint, options) {
        if (!form || form.getAttribute('data-bridge-attached')) return;
        form.setAttribute('data-bridge-attached', 'true');

        form.addEventListener('submit', function (e) {
            e.stopImmediatePropagation();
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalHtml = submitBtn ? submitBtn.innerHTML : 'Submit';
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = (options.loadingText || 'Sending...') + ' <i class="fa-solid fa-spinner fa-spin"></i>';
            }

            const formData = options.buildFormData ? options.buildFormData(form) : new FormData(form);
            if (!formData.has('csrf_token') && config.csrfToken) {
                formData.append('csrf_token', config.csrfToken);
            }

            fetch(config.baseUrl + endpoint, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
                if (data && data.success) {
                    if (options.onSuccess) {
                        options.onSuccess(data, form);
                    } else {
                        if (typeof window.vyasaAlert === 'function') {
                            window.vyasaAlert(data.message || 'Submitted successfully.', 'success');
                        } else {
                            alert(data.message || 'Submitted successfully.');
                        }
                        form.reset();
                    }
                } else {
                    const errMsg = (data && data.message) || options.errorFallback || 'Submission failed. Please try again.';
                    if (typeof window.vyasaAlert === 'function') {
                        window.vyasaAlert(errMsg, 'error');
                    } else {
                        alert(errMsg);
                    }
                }
            })
            .catch(err => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalHtml;
                }
                const netErr = 'Network error. Please try again.';
                if (typeof window.vyasaAlert === 'function') {
                    window.vyasaAlert(netErr, 'error');
                } else {
                    alert(netErr);
                }
                console.error(err);
            });
        }, true);
    }

    // Function to hook into dynamically created and static forms
    function setupFormInterceptors() {
        // 1. Hook Enquiry Forms (modal #enquiryModalForm and parent.php .enquiry-form)
        // Explicitly exclude #visitForm, #resumeModalForm, and #homepageEnquiryForm (which have dedicated handlers)
        const enquiryForms = document.querySelectorAll('.enquiry-form:not(#visitForm):not(#resumeModalForm):not(#homepageEnquiryForm):not([data-bridge-attached])');
        enquiryForms.forEach(function (enquiryForm) {
            attachJsonForm(enquiryForm, '/api/submit-enquiry.php', {
                loadingText: 'Sending...',
                errorFallback: 'Submission failed. Please try again.',
                onSuccess: function (data, form) {
                    form.reset();
                    if (form.id === 'enquiryModalForm') {
                        const formContainer = document.getElementById('enquiryFormContainer');
                        const successContainer = document.getElementById('enquirySuccessContainer');
                        if (formContainer && successContainer) {
                            formContainer.style.display = 'none';
                            successContainer.style.display = 'block';
                            return;
                        }
                        const modal = document.getElementById('enquiryModal');
                        if (modal) {
                            modal.classList.remove('active');
                            document.body.style.overflow = '';
                        }
                    }
                    (window.vyasaAlert || alert)(data.message, 'success');
                }
            });
        });

        // 2. Hook Campus Visit Form
        const visitForm = document.getElementById('visitForm');
        attachJsonForm(visitForm, '/api/book-visit.php', {
            loadingText: 'Booking Slot...',
            errorFallback: 'Visit booking failed. Please try again.',
            buildFormData: function (form) {
                const fd = new FormData();
                fd.append('firstName', form.querySelector('[name="FirstName"]')?.value || '');
                fd.append('lastName', form.querySelector('[name="LastName"]')?.value || '');
                fd.append('EmailAddress', form.querySelector('[name="EmailAddress"]')?.value || '');
                fd.append('PhoneNumber', form.querySelector('[name="PhoneNumber"]')?.value || '');
                fd.append('studentName', form.querySelector('[name="StudentName"]')?.value || '');
                fd.append('grade', form.querySelector('[name="Grade"]')?.value || '');
                fd.append('preferredDate', form.querySelector('[name="VisitDate"]')?.value || '');
                fd.append('preferredTime', form.querySelector('[name="VisitTime"]')?.value || '');
                fd.append('visitorsCount', form.querySelector('[name="VisitorCount"]')?.value || '2');
                fd.append('specialNotes', form.querySelector('[name="SpecialRequirements"]')?.value || '');
                return fd;
            },
            onSuccess: function (data, form) {
                const formContainer = document.getElementById('visitFormContainer');
                const successContainer = document.getElementById('visitSuccessContainer');
                if (formContainer && successContainer) {
                    formContainer.style.display = 'none';
                    successContainer.style.display = 'block';
                } else {
                    (window.vyasaAlert || alert)(data.message, 'success');
                }
                form.reset();
            }
        });

        // 3. Hook Newsletter Subscription Forms (resources.php & footer)
        const newsletterForms = document.querySelectorAll('.newsletter-form:not([data-bridge-attached]), .footer-subscribe-form:not([data-bridge-attached])');
        newsletterForms.forEach(function (newsForm) {
            attachJsonForm(newsForm, '/api/subscribe-newsletter.php', {
                loadingText: 'Subscribing...',
                errorFallback: 'Subscription failed. Please enter a valid email address.',
                onSuccess: function (data, form) {
                    (window.vyasaAlert || alert)(data.message, 'success');
                    form.reset();
                }
            });
        });
    }

    // Set up interceptors after short delay (once main.js injects modals)
    setTimeout(setupFormInterceptors, 500);
    // Periodically re-check in case modal is created on button click
    document.addEventListener('click', function () {
        setTimeout(setupFormInterceptors, 200);
    });
});

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Form</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f5f7fa;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 20px;
        }

        .widget-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.1);
            padding: 32px;
            width: 100%;
            max-width: 480px;
        }

        .widget-card h2 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .widget-card p.subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        input, textarea {
            width: 100%;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            color: #1a1a2e;
            transition: border-color 0.2s;
            outline: none;
            font-family: inherit;
        }

        input:focus, textarea:focus {
            border-color: #6366f1;
        }

        textarea { resize: vertical; min-height: 100px; }

        .error-msg {
            font-size: 12px;
            color: #ef4444;
            margin-top: 4px;
        }

        .btn-submit {
            width: 100%;
            background: #6366f1;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 8px;
        }

        .btn-submit:hover { background: #4f46e5; }
        .btn-submit:disabled { background: #a5b4fc; cursor: not-allowed; }

        .file-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            background: #f3f4f6;
            border: 1.5px dashed #d1d5db;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            color: #6b7280;
            transition: border-color 0.2s;
        }

        .file-label:hover { border-color: #6366f1; }

        #files { display: none; }

        .file-names {
            font-size: 12px;
            color: #6b7280;
            margin-top: 6px;
        }

        .alert {
            border-radius: 8px;
            padding: 14px 16px;
            font-size: 14px;
            margin-bottom: 20px;
            display: none;
        }

        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    </style>
</head>
<body>
<div class="widget-card">
    <h2>Send us a message</h2>
    <p class="subtitle">We'll get back to you as soon as possible.</p>

    <div id="alert-success" class="alert alert-success">
        ✓ Your request has been submitted successfully! We'll contact you soon.
    </div>
    <div id="alert-error" class="alert alert-error" id="alert-error"></div>

    <form id="ticket-form" novalidate>
        @csrf
        <div class="form-group">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" placeholder="John Doe" required>
            <div class="error-msg" id="err-name"></div>
        </div>

        <div class="form-group">
            <label for="phone">Phone (E.164 format) *</label>
            <input type="tel" id="phone" name="phone" placeholder="+79001234567" required>
            <div class="error-msg" id="err-phone"></div>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" placeholder="you@example.com" required>
            <div class="error-msg" id="err-email"></div>
        </div>

        <div class="form-group">
            <label for="subject">Subject *</label>
            <input type="text" id="subject" name="subject" placeholder="How can we help?" required>
            <div class="error-msg" id="err-subject"></div>
        </div>

        <div class="form-group">
            <label for="text">Message *</label>
            <textarea id="text" name="text" placeholder="Describe your issue..." required></textarea>
            <div class="error-msg" id="err-text"></div>
        </div>

        <div class="form-group">
            <label>Attachments (optional, max 5 files, 10MB each)</label>
            <label class="file-label" for="files">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/></svg>
                Choose files
            </label>
            <input type="file" id="files" name="files[]" multiple accept=".jpg,.jpeg,.png,.gif,.pdf,.doc,.docx,.txt,.zip">
            <div class="file-names" id="file-names"></div>
            <div class="error-msg" id="err-files"></div>
        </div>

        <button type="submit" class="btn-submit" id="btn-submit">Send Message</button>
    </form>
</div>

<script>
    const form       = document.getElementById('ticket-form');
    const btnSubmit  = document.getElementById('btn-submit');
    const fileInput  = document.getElementById('files');
    const fileNames  = document.getElementById('file-names');
    const alertOk    = document.getElementById('alert-success');
    const alertErr   = document.getElementById('alert-error');

    fileInput.addEventListener('change', () => {
        const names = Array.from(fileInput.files).map(f => f.name).join(', ');
        fileNames.textContent = names || '';
    });

    function clearErrors() {
        document.querySelectorAll('.error-msg').forEach(el => el.textContent = '');
        alertOk.style.display = 'none';
        alertErr.style.display = 'none';
    }

    function showFieldError(field, message) {
        const el = document.getElementById('err-' + field);
        if (el) el.textContent = message;
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();

        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Sending...';

        const formData = new FormData(form);

        try {
            const response = await fetch('/api/tickets', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                body: formData,
            });

            const json = await response.json();

            if (response.ok) {
                form.reset();
                fileNames.textContent = '';
                alertOk.style.display = 'block';
            } else if (response.status === 422) {
                const errors = json.errors || {};
                for (const [field, messages] of Object.entries(errors)) {
                    showFieldError(field, messages[0]);
                }
                if (json.message && !Object.keys(json.errors || {}).length) {
                    alertErr.textContent = json.message;
                    alertErr.style.display = 'block';
                }
            } else if (response.status === 429) {
                alertErr.textContent = 'You have already submitted a request today. Please try again tomorrow.';
                alertErr.style.display = 'block';
            } else {
                alertErr.textContent = json.message || 'Something went wrong. Please try again.';
                alertErr.style.display = 'block';
            }
        } catch (err) {
            alertErr.textContent = 'Network error. Please check your connection and try again.';
            alertErr.style.display = 'block';
        } finally {
            btnSubmit.disabled = false;
            btnSubmit.textContent = 'Send Message';
        }
    });
</script>
</body>
</html>

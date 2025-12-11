// Form Surat Penjajakan - Client Side Logic
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formSuratPenjajakan');
    if (!form) return;
    
    const elements = {
        btnSubmit: document.getElementById('btnSubmit'),
        btnText: document.getElementById('btnText'),
        btnLoader: document.getElementById('btnLoader'),
        tglPklMulai: document.getElementById('tgl_pkl_mulai'),
        tglPklSelesai: document.getElementById('tgl_pkl_selesai'),
        lamaPklDisplay: document.getElementById('lama_pkl_display'),
        toast: document.getElementById('toast'),
        toastMessage: document.getElementById('toastMessage')
    };

    // ==========================================
    // 1. Calculate PKL Duration
    // ==========================================
    function calculateDuration() {
        if (elements.tglPklMulai.value && elements.tglPklSelesai.value) {
            const start = new Date(elements.tglPklMulai.value);
            const end = new Date(elements.tglPklSelesai.value);
            
            if (end < start) {
                showToast('Tanggal selesai tidak boleh lebih awal dari tanggal mulai!', 'error');
                elements.tglPklSelesai.value = '';
                return;
            }
            
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            const months = Math.round(diffDays / 30);
            const weeks = Math.round(diffDays / 7);
            
            elements.lamaPklDisplay.innerHTML = `
                <span class="text-2xl font-bold">${months}</span> bulan 
                <span class="text-sm text-blue-500">(${weeks} minggu / ${diffDays} hari)</span>
            `;
        }
    }

    elements.tglPklMulai.addEventListener('change', calculateDuration);
    elements.tglPklSelesai.addEventListener('change', calculateDuration);

    // ==========================================
    // 2. Auto-fill Related Dates
    // ==========================================
    
    // Auto-fill pembekalan dates (5 days before PKL start)
    elements.tglPklMulai.addEventListener('change', function() {
        if (this.value) {
            const pklStart = new Date(this.value);
            
            // Pembekalan ends 1 day before PKL starts
            const pembekalanEnd = new Date(pklStart);
            pembekalanEnd.setDate(pembekalanEnd.getDate() - 1);
            
            // Pembekalan starts 5 days before PKL starts
            const pembekalanStart = new Date(pklStart);
            pembekalanStart.setDate(pembekalanStart.getDate() - 5);
            
            document.getElementById('tgl_pembekalan_mulai').value = 
                pembekalanStart.toISOString().split('T')[0];
            document.getElementById('tgl_pembekalan_selesai').value = 
                pembekalanEnd.toISOString().split('T')[0];
            
            showToast('Tanggal pembekalan otomatis diisi', 'success');
        }
    });

    // Auto-fill pengujian dates (2 weeks after PKL end)
    elements.tglPklSelesai.addEventListener('change', function() {
        if (this.value) {
            const pklEnd = new Date(this.value);
            
            // Pengujian starts 16 days after PKL ends
            const pengujianStart = new Date(pklEnd);
            pengujianStart.setDate(pengujianStart.getDate() + 16);
            
            // Pengujian lasts 5 days
            const pengujianEnd = new Date(pengujianStart);
            pengujianEnd.setDate(pengujianEnd.getDate() + 4);
            
            document.getElementById('tgl_pengujian_mulai').value = 
                pengujianStart.toISOString().split('T')[0];
            document.getElementById('tgl_pengujian_selesai').value = 
                pengujianEnd.toISOString().split('T')[0];
            
            showToast('Tanggal pengujian otomatis diisi', 'success');
        }
    });

    // ==========================================
    // 3. Form Validation
    // ==========================================
    function validateField(field) {
        const errorMsg = document.getElementById(`error-${field.id}`);
        
        if (!field.value || !field.value.trim()) {
            field.classList.add('error');
            if (errorMsg) errorMsg.classList.remove('hidden');
            return false;
        } else {
            field.classList.remove('error');
            if (errorMsg) errorMsg.classList.add('hidden');
            return true;
        }
    }

    // Real-time validation on blur
    const requiredFields = form.querySelectorAll('[required]');
    requiredFields.forEach(field => {
        field.addEventListener('blur', () => validateField(field));
        
        // Remove error on input
        field.addEventListener('input', () => {
            if (field.value && field.value.trim()) {
                field.classList.remove('error');
                const errorMsg = document.getElementById(`error-${field.id}`);
                if (errorMsg) errorMsg.classList.add('hidden');
            }
        });
    });

    // ==========================================
    // 4. Toast Notification
    // ==========================================
    function showToast(message, type = 'error') {
        const bgColor = {
            error: 'bg-red-500',
            success: 'bg-green-500',
            warning: 'bg-yellow-500',
            info: 'bg-blue-500'
        };

        const icon = {
            error: 'fa-exclamation-circle',
            success: 'fa-check-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };

        elements.toast.className = `fixed top-24 right-4 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 z-50 ${bgColor[type]} text-white`;
        
        elements.toastMessage.innerHTML = `
            <i class="fa-solid ${icon[type]} mr-2"></i>
            ${message}
        `;
        
        elements.toast.classList.remove('hidden', 'translate-x-full');
        
        setTimeout(() => {
            elements.toast.classList.add('translate-x-full');
            setTimeout(() => {
                elements.toast.classList.add('hidden');
            }, 300);
        }, 3000);
    }

    // ==========================================
    // 5. Form Submission
    // ==========================================
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate all required fields
        let isValid = true;
        let firstInvalidField = null;
        
        requiredFields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
                if (!firstInvalidField) {
                    firstInvalidField = field;
                }
            }
        });
        
        if (!isValid) {
            showToast('Mohon lengkapi semua field yang wajib diisi!', 'error');
            
            // Scroll to first invalid field
            if (firstInvalidField) {
                firstInvalidField.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'center' 
                });
                firstInvalidField.focus();
            }
            return;
        }
        
        // Additional date validation
        const tglMulai = new Date(elements.tglPklMulai.value);
        const tglSelesai = new Date(elements.tglPklSelesai.value);
        
        if (tglSelesai <= tglMulai) {
            showToast('Tanggal selesai PKL harus lebih besar dari tanggal mulai!', 'error');
            return;
        }
        
        // Show loading state
        elements.btnSubmit.disabled = true;
        elements.btnText.textContent = 'Membuat Surat...';
        elements.btnLoader.classList.remove('hidden');
        
        // Submit form
        showToast('Sedang memproses pembuatan surat...', 'info');
        this.submit();
    });

    // ==========================================
    // 6. Initialize Default Values
    // ==========================================
    
    // Set default date to today
    const today = new Date().toISOString().split('T')[0];
    const tanggalSurat = document.getElementById('tanggal_surat');
    if (tanggalSurat && !tanggalSurat.value) {
        tanggalSurat.value = today;
    }
    
    // Set min date for date inputs (today)
    document.querySelectorAll('input[type="date"]').forEach(input => {
        input.setAttribute('min', today);
    });

    // ==========================================
    // 7. Character Counter for Textarea
    // ==========================================
    const alamatDudi = document.getElementById('alamat_dudi');
    if (alamatDudi) {
        const maxLength = 200;
        const counter = document.createElement('div');
        counter.className = 'text-sm text-gray-500 mt-1 text-right';
        counter.id = 'alamat-counter';
        alamatDudi.parentNode.appendChild(counter);
        
        function updateCounter() {
            const remaining = maxLength - alamatDudi.value.length;
            counter.textContent = `${alamatDudi.value.length}/${maxLength} karakter`;
            
            if (remaining < 20) {
                counter.classList.add('text-red-500');
            } else {
                counter.classList.remove('text-red-500');
            }
        }
        
        alamatDudi.setAttribute('maxlength', maxLength);
        alamatDudi.addEventListener('input', updateCounter);
        updateCounter();
    }

    // ==========================================
    // 8. Keyboard Shortcuts
    // ==========================================
    document.addEventListener('keydown', function(e) {
        // Ctrl + Enter to submit
        if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
            e.preventDefault();
            form.dispatchEvent(new Event('submit'));
        }
        
        // Escape to clear form
        if (e.key === 'Escape') {
            if (confirm('Apakah Anda yakin ingin membatalkan dan menghapus semua input?')) {
                form.reset();
                elements.lamaPklDisplay.textContent = '- bulan';
            }
        }
    });

    console.log('✅ Form Surat Penjajakan initialized');
});
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat Surat Penjajakan PKL</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    @vite(['resources/css/app.css'])
    
    <style>
        .input-field {
            @apply w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200;
        }
        .label-field {
            @apply block text-sm font-semibold text-gray-700 mb-2;
        }
        .form-section {
            @apply bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100;
        }
        .required-star {
            @apply text-red-500;
        }
        .error-message {
            @apply text-red-500 text-sm mt-1 hidden;
        }
        .input-field.error {
            @apply border-red-500 focus:ring-red-500 focus:border-red-500;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- NAVBAR -->
    <nav class="bg-white shadow-lg fixed top-0 left-0 right-0 px-6 py-4 flex items-center justify-between z-30">
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard.pkl') }}" class="text-gray-700 text-2xl hover:text-indigo-600 transition">
                <i class="fa-solid fa-arrow-left"></i>
            </a>
            <div class="flex items-center gap-3">
                <img src="{{ asset('logo-smk.webp') }}" alt="Logo SMK" class="w-10 h-10">
                <h2 class="text-xl font-bold text-gray-700">Buat Surat Penjajakan PKL</h2>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <span class="text-sm text-gray-600">Admin</span>
            <img src="https://ui-avatars.com/api/?name=Admin" class="w-10 h-10 rounded-full shadow">
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto px-4 py-8 pt-28">
        
        <!-- Header Info -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-xl shadow-lg p-8 mb-8 text-white">
            <div class="flex items-center gap-4 mb-4">
                <div class="bg-white bg-opacity-20 p-4 rounded-lg">
                    <i class="fa-solid fa-file-signature text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">Form Surat Penjajakan</h1>
                    <p class="text-indigo-100 mt-1">Isi formulir berikut untuk membuat surat penjajakan PKL</p>
                </div>
            </div>
            <div class="flex items-center gap-2 text-sm text-indigo-100">
                <i class="fa-solid fa-info-circle"></i>
                <span>Pastikan semua data yang diisi sudah benar sebelum membuat surat</span>
            </div>
        </div>

        <!-- FORM -->
        <form id="formSuratPenjajakan" action="{{ route('proses.cetak.penjajakan') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Section 1: Informasi Surat -->
            <div class="form-section">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                    <div class="bg-indigo-100 p-3 rounded-lg">
                        <i class="fa-solid fa-file-lines text-indigo-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Informasi Surat</h3>
                        <p class="text-sm text-gray-500">Data dasar surat penjajakan</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nomor Surat -->
                    <div>
                        <label for="nomor_surat" class="label-field">
                            Nomor Surat <span class="required-star">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nomor_surat" 
                            name="nomor_surat" 
                            class="input-field" 
                            placeholder="Contoh: 098888"
                            required
                        >
                        <p class="error-message" id="error-nomor_surat">Nomor surat harus diisi</p>
                    </div>

                    <!-- Tanggal Surat -->
                    <div>
                        <label for="tanggal_surat" class="label-field">
                            Tanggal Surat <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tanggal_surat" 
                            name="tanggal_surat" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tanggal_surat">Tanggal surat harus diisi</p>
                    </div>
                </div>
            </div>

            <!-- Section 2: Informasi DUDI -->
            <div class="form-section">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="fa-solid fa-building text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Informasi DUDI/Perusahaan</h3>
                        <p class="text-sm text-gray-500">Data perusahaan/instansi tujuan</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <!-- Nama DUDI -->
                    <div>
                        <label for="nama_dudi" class="label-field">
                            Nama Perusahaan/Instansi <span class="required-star">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="nama_dudi" 
                            name="nama_dudi" 
                            class="input-field" 
                            placeholder="Contoh: PT. Teknologi Indonesia"
                            required
                        >
                        <p class="error-message" id="error-nama_dudi">Nama perusahaan harus diisi</p>
                    </div>

                    <!-- Alamat DUDI -->
                    <div>
                        <label for="alamat_dudi" class="label-field">
                            Alamat Lengkap <span class="required-star">*</span>
                        </label>
                        <textarea 
                            id="alamat_dudi" 
                            name="alamat_dudi" 
                            rows="3" 
                            class="input-field resize-none" 
                            placeholder="Contoh: Jl. Sudirman No. 123, Jakarta Pusat"
                            required
                        ></textarea>
                        <p class="error-message" id="error-alamat_dudi">Alamat harus diisi</p>
                    </div>
                </div>
            </div>

            <!-- Section 3: Detail PKL -->
            <div class="form-section">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-200">
                    <div class="bg-amber-100 p-3 rounded-lg">
                        <i class="fa-solid fa-calendar-days text-amber-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Detail Pelaksanaan PKL</h3>
                        <p class="text-sm text-gray-500">Waktu dan jurusan PKL</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Jurusan -->
                    <div>
                        <label for="jurusan" class="label-field">
                            Konsentrasi Keahlian <span class="required-star">*</span>
                        </label>
                        <select id="jurusan" name="jurusan" class="input-field" required>
                            <option value="">-- Pilih Jurusan --</option>
                            <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak (RPL)</option>
                            <option value="Teknik Komputer dan Jaringan">Teknik Komputer dan Jaringan (TKJ)</option>
                        </select>
                        <p class="error-message" id="error-jurusan">Jurusan harus dipilih</p>
                    </div>

                    <!-- Tingkat -->
                    <div>
                        <label for="tingkat" class="label-field">
                            Tingkat <span class="required-star">*</span>
                        </label>
                        <select id="tingkat" name="tingkat" class="input-field" required>
                            <option value="X">X (Sepuluh)</option>
                            <option value="XI">XI (Sebelas)</option>
                            <option value="XII" selected>XII (Dua Belas)</option>
                        </select>
                        <p class="error-message" id="error-tingkat">Tingkat harus dipilih</p>
                    </div>

                    <!-- Tanggal Mulai Pembekalan -->
                    <div>
                        <label for="tgl_pembekalan_mulai" class="label-field">
                            Pembekalan Mulai <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tgl_pembekalan_mulai" 
                            name="tgl_pembekalan_mulai" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tgl_pembekalan_mulai">Tanggal mulai pembekalan harus diisi</p>
                    </div>

                    <!-- Tanggal Selesai Pembekalan -->
                    <div>
                        <label for="tgl_pembekalan_selesai" class="label-field">
                            Pembekalan Selesai <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tgl_pembekalan_selesai" 
                            name="tgl_pembekalan_selesai" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tgl_pembekalan_selesai">Tanggal selesai pembekalan harus diisi</p>
                    </div>

                    <!-- Tanggal Mulai PKL -->
                    <div>
                        <label for="tgl_pkl_mulai" class="label-field">
                            PKL Mulai <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tgl_pkl_mulai" 
                            name="tgl_pkl_mulai" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tgl_pkl_mulai">Tanggal mulai PKL harus diisi</p>
                    </div>

                    <!-- Tanggal Selesai PKL -->
                    <div>
                        <label for="tgl_pkl_selesai" class="label-field">
                            PKL Selesai <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tgl_pkl_selesai" 
                            name="tgl_pkl_selesai" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tgl_pkl_selesai">Tanggal selesai PKL harus diisi</p>
                    </div>

                    <!-- Tanggal Mulai Pengujian -->
                    <div>
                        <label for="tgl_pengujian_mulai" class="label-field">
                            Pengujian Mulai <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tgl_pengujian_mulai" 
                            name="tgl_pengujian_mulai" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tgl_pengujian_mulai">Tanggal mulai pengujian harus diisi</p>
                    </div>

                    <!-- Tanggal Selesai Pengujian -->
                    <div>
                        <label for="tgl_pengujian_selesai" class="label-field">
                            Pengujian Selesai <span class="required-star">*</span>
                        </label>
                        <input 
                            type="date" 
                            id="tgl_pengujian_selesai" 
                            name="tgl_pengujian_selesai" 
                            class="input-field"
                            required
                        >
                        <p class="error-message" id="error-tgl_pengujian_selesai">Tanggal selesai pengujian harus diisi</p>
                    </div>
                </div>

                <!-- Info Lama PKL (Auto Calculate) -->
                <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-clock text-blue-600"></i>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Lama Pelaksanaan PKL</p>
                            <p class="text-2xl font-bold text-blue-600 mt-1" id="lama_pkl_display">- bulan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-4 justify-end pt-4">
                <a 
                    href="{{ route('dashboard.pkl') }}" 
                    class="px-8 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition duration-200 flex items-center gap-2"
                >
                    <i class="fa-solid fa-times"></i>
                    Batal
                </a>
                
                <button 
                    type="submit" 
                    id="btnSubmit"
                    class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition duration-200 flex items-center gap-2 shadow-lg hover:shadow-xl"
                >
                    <i class="fa-solid fa-file-pdf"></i>
                    <span id="btnText">Buat Surat PDF</span>
                    <i class="fa-solid fa-spinner fa-spin hidden" id="btnLoader"></i>
                </button>
            </div>
        </form>
    </main>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-24 right-4 bg-red-500 text-white px-6 py-4 rounded-lg shadow-lg hidden transform transition-all duration-300 z-50">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-exclamation-circle text-xl"></i>
            <span id="toastMessage">Pesan error</span>
        </div>
    </div>

    <script>
        // Form validation and calculation
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('formSuratPenjajakan');
            const btnSubmit = document.getElementById('btnSubmit');
            const btnText = document.getElementById('btnText');
            const btnLoader = document.getElementById('btnLoader');
            
            // Calculate PKL duration
            const tglPklMulai = document.getElementById('tgl_pkl_mulai');
            const tglPklSelesai = document.getElementById('tgl_pkl_selesai');
            const lamaPklDisplay = document.getElementById('lama_pkl_display');
            
            function calculateDuration() {
                if (tglPklMulai.value && tglPklSelesai.value) {
                    const start = new Date(tglPklMulai.value);
                    const end = new Date(tglPklSelesai.value);
                    
                    const diffTime = Math.abs(end - start);
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    const months = Math.round(diffDays / 30);
                    
                    lamaPklDisplay.textContent = `${months} bulan (${diffDays} hari)`;
                }
            }
            
            tglPklMulai.addEventListener('change', calculateDuration);
            tglPklSelesai.addEventListener('change', calculateDuration);
            
            // Auto-fill pembekalan dates (1 week before PKL start)
            tglPklMulai.addEventListener('change', function() {
                if (this.value) {
                    const pklStart = new Date(this.value);
                    const pembekalanEnd = new Date(pklStart);
                    pembekalanEnd.setDate(pembekalanEnd.getDate() - 1);
                    
                    const pembekalanStart = new Date(pembekalanEnd);
                    pembekalanStart.setDate(pembekalanStart.getDate() - 4);
                    
                    document.getElementById('tgl_pembekalan_mulai').value = pembekalanStart.toISOString().split('T')[0];
                    document.getElementById('tgl_pembekalan_selesai').value = pembekalanEnd.toISOString().split('T')[0];
                }
            });
            
            // Auto-fill pengujian dates (2 weeks after PKL end)
            tglPklSelesai.addEventListener('change', function() {
                if (this.value) {
                    const pklEnd = new Date(this.value);
                    const pengujianStart = new Date(pklEnd);
                    pengujianStart.setDate(pengujianStart.getDate() + 16);
                    
                    const pengujianEnd = new Date(pengujianStart);
                    pengujianEnd.setDate(pengujianEnd.getDate() + 4);
                    
                    document.getElementById('tgl_pengujian_mulai').value = pengujianStart.toISOString().split('T')[0];
                    document.getElementById('tgl_pengujian_selesai').value = pengujianEnd.toISOString().split('T')[0];
                }
            });
            
            // Form validation
            function validateField(field) {
                const errorMsg = document.getElementById(`error-${field.id}`);
                
                if (!field.value.trim()) {
                    field.classList.add('error');
                    errorMsg.classList.remove('hidden');
                    return false;
                } else {
                    field.classList.remove('error');
                    errorMsg.classList.add('hidden');
                    return true;
                }
            }
            
            // Real-time validation
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                field.addEventListener('blur', () => validateField(field));
                field.addEventListener('input', () => {
                    if (field.value.trim()) {
                        field.classList.remove('error');
                        document.getElementById(`error-${field.id}`).classList.add('hidden');
                    }
                });
            });
            
            // Show toast notification
            function showToast(message, type = 'error') {
                const toast = document.getElementById('toast');
                const toastMessage = document.getElementById('toastMessage');
                
                toast.className = `fixed top-24 right-4 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 z-50 ${
                    type === 'error' ? 'bg-red-500' : 'bg-green-500'
                } text-white`;
                
                toastMessage.textContent = message;
                toast.classList.remove('hidden');
                
                setTimeout(() => {
                    toast.classList.add('hidden');
                }, 5000);
            }
            
            // Form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                let isValid = true;
                requiredFields.forEach(field => {
                    if (!validateField(field)) {
                        isValid = false;
                    }
                });
                
                if (!isValid) {
                    showToast('Mohon lengkapi semua field yang wajib diisi!', 'error');
                    return;
                }
                
                // Show loading state
                btnSubmit.disabled = true;
                btnText.textContent = 'Membuat Surat...';
                btnLoader.classList.remove('hidden');
                
                // Submit form
                this.submit();
            });
            
            // Set default date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal_surat').value = today;
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Preview Surat Penjajakan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .pdf-container {
            height: calc(100vh - 180px);
            background: #525659;
            border-radius: 8px;
            overflow: hidden;
        }
        
        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        .action-btn {
            transition: all 0.3s ease;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .pdf-container {
                height: auto;
            }
        }
    </style>
</head>

<body>
    <div class="container mx-auto px-4 py-8">
        
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-2xl p-6 mb-6 no-print">
            <div class="flex items-center justify-between flex-wrap gap-4">
                
                <!-- Left: Info -->
                <div class="flex items-center gap-4">
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 p-4 rounded-lg">
                        <i class="fas fa-file-pdf text-white text-3xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Preview Surat Penjajakan</h1>
                        <p class="text-gray-600 mt-1">
                            <i class="fas fa-building text-indigo-600"></i>
                            <span class="font-semibold">{{ $data['nama_dudi'] }}</span>
                        </p>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="far fa-calendar text-indigo-600"></i>
                            Nomor: {{ $data['nomor_surat'] }} | Tanggal: {{ date('d/m/Y', strtotime($data['tanggal_surat'])) }}
                        </p>
                    </div>
                </div>
                
                <!-- Right: Actions -->
                <div class="flex gap-3 flex-wrap">
                    
                    <!-- Back Button -->
                    <a href="{{ route('cetak.surat.penjajakan') }}" 
                       class="action-btn px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg flex items-center gap-2 shadow-lg">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    
                    <!-- Print Button -->
                    <button onclick="printPDF()" 
                            class="action-btn px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg flex items-center gap-2 shadow-lg">
                        <i class="fas fa-print"></i>
                        Cetak
                    </button>
                    
                    <!-- Download Button -->
                    <a href="{{ route('download.surat.penjajakan') }}" 
                       class="action-btn px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg flex items-center gap-2 shadow-lg">
                        <i class="fas fa-download"></i>
                        Download PDF
                    </a>
                    
                </div>
                
            </div>
        </div>
        
        <!-- PDF Viewer Container -->
        <div class="bg-white rounded-xl shadow-2xl p-4 no-print">
            <div class="pdf-container">
                <iframe 
                    id="pdfViewer"
                    src="{{ route('view.pdf.surat.penjajakan') }}"
                    title="Preview PDF Surat Penjajakan"
                    allow="fullscreen"
                ></iframe>
            </div>
        </div>
        
        <!-- Info Card -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6 no-print">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Info 1 -->
                <div class="flex items-start gap-4">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <i class="fas fa-info-circle text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Informasi</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Preview surat sebelum dicetak atau diunduh
                        </p>
                    </div>
                </div>
                
                <!-- Info 2 -->
                <div class="flex items-start gap-4">
                    <div class="bg-green-100 p-3 rounded-lg">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Status</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Surat siap untuk dicetak atau diunduh
                        </p>
                    </div>
                </div>
                
                <!-- Info 3 -->
                <div class="flex items-start gap-4">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <i class="fas fa-calendar-check text-purple-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-800">Periode PKL</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            {{ date('d/m/Y', strtotime($data['tgl_pkl_mulai'])) }} - 
                            {{ date('d/m/Y', strtotime($data['tgl_pkl_selesai'])) }}
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
        
        <!-- Detail Info (Collapsible) -->
        <div class="bg-white rounded-xl shadow-lg p-6 mt-6 no-print">
            <button onclick="toggleDetails()" class="w-full flex items-center justify-between text-left">
                <h3 class="text-lg font-bold text-gray-800">
                    <i class="fas fa-list-ul text-indigo-600 mr-2"></i>
                    Detail Informasi Surat
                </h3>
                <i id="toggleIcon" class="fas fa-chevron-down text-gray-600 transition-transform"></i>
            </button>
            
            <div id="detailContent" class="hidden mt-4 pt-4 border-t border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    
                    <div class="space-y-3">
                        <div class="flex">
                            <span class="text-gray-600 w-40">Nomor Surat:</span>
                            <span class="font-semibold text-gray-800">{{ $data['nomor_surat'] }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-600 w-40">Tanggal Surat:</span>
                            <span class="font-semibold text-gray-800">{{ date('d F Y', strtotime($data['tanggal_surat'])) }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-600 w-40">Nama DUDI:</span>
                            <span class="font-semibold text-gray-800">{{ $data['nama_dudi'] }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-600 w-40">Alamat:</span>
                            <span class="font-semibold text-gray-800">{{ $data['alamat_dudi'] }}</span>
                        </div>
                    </div>
                    
                    <div class="space-y-3">
                        <div class="flex">
                            <span class="text-gray-600 w-40">Jurusan:</span>
                            <span class="font-semibold text-gray-800">{{ $data['jurusan'] }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-600 w-40">Tingkat:</span>
                            <span class="font-semibold text-gray-800">{{ $data['tingkat'] }}</span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-600 w-40">Pembekalan:</span>
                            <span class="font-semibold text-gray-800">
                                {{ date('d/m/Y', strtotime($data['tgl_pembekalan_mulai'])) }} - 
                                {{ date('d/m/Y', strtotime($data['tgl_pembekalan_selesai'])) }}
                            </span>
                        </div>
                        <div class="flex">
                            <span class="text-gray-600 w-40">Pengujian:</span>
                            <span class="font-semibold text-gray-800">
                                {{ date('d/m/Y', strtotime($data['tgl_pengujian_mulai'])) }} - 
                                {{ date('d/m/Y', strtotime($data['tgl_pengujian_selesai'])) }}
                            </span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        
    </div>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
        <div class="bg-white rounded-xl p-8 shadow-2xl text-center">
            <div class="animate-spin rounded-full h-16 w-16 border-b-4 border-indigo-600 mx-auto"></div>
            <p class="mt-4 text-gray-700 font-semibold">Memproses...</p>
        </div>
    </div>
    
    <!-- Toast Notification -->
    <div id="toast" class="hidden fixed top-4 right-4 bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 z-50">
        <div class="flex items-center gap-3">
            <i class="fas fa-check-circle text-xl"></i>
            <span id="toastMessage">Berhasil!</span>
        </div>
    </div>

    <script>
        // Print PDF
        function printPDF() {
            const iframe = document.getElementById('pdfViewer');
            
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch (e) {
                // Fallback: open in new window
                window.open('{{ route("view.pdf.surat.penjajakan") }}', '_blank');
            }
        }
        
        // Toggle detail info
        function toggleDetails() {
            const content = document.getElementById('detailContent');
            const icon = document.getElementById('toggleIcon');
            
            content.classList.toggle('hidden');
            icon.classList.toggle('rotate-180');
        }
        
        // Show toast
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMessage = document.getElementById('toastMessage');
            
            toast.className = `fixed top-4 right-4 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 z-50 ${
                type === 'success' ? 'bg-green-500' : 'bg-red-500'
            } text-white`;
            
            toastMessage.textContent = message;
            toast.classList.remove('hidden');
            
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }
        
        // Show loading
        function showLoading() {
            document.getElementById('loadingOverlay').classList.remove('hidden');
        }
        
        function hideLoading() {
            document.getElementById('loadingOverlay').classList.add('hidden');
        }
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+P for print
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                printPDF();
            }
            
            // Ctrl+D for download
            if ((e.ctrlKey || e.metaKey) && e.key === 'd') {
                e.preventDefault();
                window.location.href = '{{ route("download.surat.penjajakan") }}';
            }
        });
        
        // Check if PDF loaded successfully
        document.getElementById('pdfViewer').addEventListener('load', function() {
            console.log('PDF loaded successfully');
        });
        
        document.getElementById('pdfViewer').addEventListener('error', function() {
            showToast('Gagal memuat PDF. Silakan refresh halaman.', 'error');
        });
    </script>
</body>
</html>
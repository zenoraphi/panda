<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class Dashboard_Controller extends Controller
{
    public function index()
    {
        return view('dashboard-pkl');
    }

    public function cetakPenjajakan()
    {
        return view('cetak-surat-penjajakan');
    }

    public function cetakPenempatan()
    {
        return view('cetak-surat-penempatan');
    }

    public function prosesCetakPenjajakan(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:50',
            'tanggal_surat' => 'required|date',
            'nama_dudi' => 'required|string|max:200',
            'alamat_dudi' => 'required|string|max:500',
            'jurusan' => 'required|string',
            'tingkat' => 'required|string',
            'tgl_pembekalan_mulai' => 'required|date',
            'tgl_pembekalan_selesai' => 'required|date',
            'tgl_pkl_mulai' => 'required|date',
            'tgl_pkl_selesai' => 'required|date',
            'tgl_pengujian_mulai' => 'required|date',
            'tgl_pengujian_selesai' => 'required|date',
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi',
            'nama_dudi.required' => 'Nama perusahaan/instansi wajib diisi',
            'alamat_dudi.required' => 'Alamat wajib diisi',
            'jurusan.required' => 'Jurusan wajib dipilih',
            'tingkat.required' => 'Tingkat wajib dipilih',
        ]);

        try {
            // Konversi data ke JSON untuk Python
            $jsonData = json_encode($validated);
            
            // Path ke Python script
            $pythonScript = storage_path('app/python_scripts/generate_surat.py');
            $pythonExecutable = 'python3'; // atau 'python' tergantung sistem
            
            // Eksekusi Python script
            $command = sprintf(
                '%s %s %s 2>&1',
                escapeshellcmd($pythonExecutable),
                escapeshellarg($pythonScript),
                escapeshellarg($jsonData)
            );
            
            $output = shell_exec($command);
            $result = json_decode($output, true);
            
            if (!$result || !isset($result['success']) || !$result['success']) {
                throw new \Exception($result['message'] ?? 'Gagal generate PDF');
            }
            
            // Simpan info file ke session untuk preview
            $request->session()->put('generated_pdf', [
                'filename' => $result['filename'],
                'path' => $result['path'],
                'data' => $validated
            ]);
            
            // Redirect ke preview
            return redirect()->route('preview.surat.penjajakan');
            
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->withErrors(['error' => 'Gagal membuat surat: ' . $e->getMessage()]);
        }
    }
    
    public function previewSuratPenjajakan(Request $request)
    {
        $pdfInfo = $request->session()->get('generated_pdf');
        
        if (!$pdfInfo) {
            return redirect()->route('cetak.surat.penjajakan')
                ->withErrors(['error' => 'Tidak ada file untuk di-preview']);
        }
        
        return view('preview-surat-penjajakan', [
            'filename' => $pdfInfo['filename'],
            'data' => $pdfInfo['data']
        ]);
    }
    
    public function downloadSuratPenjajakan(Request $request)
    {
        $pdfInfo = $request->session()->get('generated_pdf');
        
        if (!$pdfInfo || !file_exists($pdfInfo['path'])) {
            return redirect()->route('cetak.surat.penjajakan')
                ->withErrors(['error' => 'File tidak ditemukan']);
        }
        
        return response()->download($pdfInfo['path'], $pdfInfo['filename'])->deleteFileAfterSend(true);
    }
    
    public function viewPdfSuratPenjajakan(Request $request)
    {
        $pdfInfo = $request->session()->get('generated_pdf');
        
        if (!$pdfInfo || !file_exists($pdfInfo['path'])) {
            abort(404, 'File tidak ditemukan');
        }
        
        return response()->file($pdfInfo['path']);
    }

    public function prosesCetakPenempatan(Request $request)
    {
        $data = $request->all();

        // Generate PDF using DomPDF
        $pdf = Pdf::loadView('surat-penempatan-template', $data);

        return $pdf->download('surat-penempatan.pdf');
    }
}
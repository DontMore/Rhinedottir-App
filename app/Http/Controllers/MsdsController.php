<?php

namespace App\Http\Controllers;

use App\Models\Reagen;
use App\Models\MsdsDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;

class MsdsController extends Controller
{
    /**
     * Tampilkan daftar semua reagen dengan status MSDS
     * ✅ FILTER: Hanya reagen milik organisasi user yang login
     */
    public function index()
    {
        $user = auth()->user();

        // ✅ withCount akan menghitung jumlah msdsDocuments per reagen
        $reagens = Reagen::where('organization_guid', $user->organization_guid)
            ->withCount('msdsDocuments')
            ->with('latestMsds')
            ->orderBy('nameReagen')
            ->paginate(12);

        return view('msds.react', compact('reagens'));
    }

    /**
     * Form upload MSDS untuk reagen tertentu
     * ✅ SECURITY: Cek apakah reagen milik organisasi user
     */
    public function create(Reagen $reagen)
    {
        $user = auth()->user();

        if ($reagen->organization_guid !== $user->organization_guid) {
            abort(403, 'Anda tidak memiliki akses ke reagen ini.');
        }

        $reagen->load('msdsDocuments');
        return view('msds.react-upload', compact('reagen'));
    }

    /**
     * Simpan file MSDS (PDF/PPT/PPTX)
     * ✅ SECURITY: Validasi reagen_guid milik organisasi user
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'reagen_guid'    => 'required|exists:reagens,guid',
            'msds_file'      => 'required|file|mimes:pdf,ppt,pptx|max:20480',
            'document_title' => 'nullable|string|max:255',
            'trainers'       => 'nullable|array',
            'trainers.*'     => 'nullable|string|max:255',
        ]);

        // ✅ Cek apakah reagen yang dipilih milik organisasi user yang login
        $reagen = Reagen::where('guid', $request->reagen_guid)
            ->where('organization_guid', $user->organization_guid)
            ->first();

        if (!$reagen) {
            abort(403, 'Anda tidak memiliki akses untuk mengunggah MSDS ke reagen ini.');
        }

        $file = $request->file('msds_file');
        $path = $file->store('msds/' . $request->reagen_guid, 'public');

        // Filter empty trainer values
        $trainers = collect($request->input('trainers', []))
            ->filter(fn($t) => !empty(trim($t)))
            ->values()
            ->toArray();

        MsdsDocument::create([
            'reagen_guid' => $request->reagen_guid,
            'file_path'   => $path,
            'file_name'   => $file->getClientOriginalName(),
            'file_size'   => $file->getSize(),
            'file_type'   => strtolower($file->getClientOriginalExtension()),
            'title'       => $request->document_title ?? $file->getClientOriginalName(),
            'trainers'    => $trainers, // ✅ Simpan trainers sebagai JSON
            'uploaded_by' => $user->id,
        ]);

        Alert::success('Success', 'Materi training berhasil diunggah!');
        return redirect()->route('msds.index');
    }

    /**
     * Lihat / Download file MSDS
     * ✅ SECURITY: Cek apakah dokumen milik organisasi user
     */
    public function show(MsdsDocument $document)
    {
        $user = auth()->user();

        // ✅ Cek apakah dokumen ini terkait dengan reagen di organisasi user
        $isAuthorized = Reagen::where('guid', $document->reagen_guid)
            ->where('organization_guid', $user->organization_guid)
            ->exists();

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
        }

        if (!Storage::disk('public')->exists($document->file_path)) {
            abort(404, 'Dokumen MSDS tidak ditemukan.');
        }

        return response()->file(Storage::disk('public')->path($document->file_path));
    }

    /**
     * Menampilkan daftar SEMUA materi training untuk 1 reagen
     * ✅ SECURITY: Cek apakah reagen milik organisasi user
     */
    public function manage(Reagen $reagen)
    {
        $user = auth()->user();

        if ($reagen->organization_guid !== $user->organization_guid) {
            abort(403, 'Anda tidak memiliki akses ke reagen ini.');
        }

        // Ambil semua dokumen MSDS untuk reagen ini, diurutkan dari yang terbaru
        $documents = $reagen->msdsDocuments()->latest()->get();
        
        return view('msds.react-manage', compact('reagen', 'documents'));
    }

    /**
     * Hapus 1 file dokumen spesifik
     * ✅ SECURITY: Cek apakah dokumen milik organisasi user
     */
    public function destroy(MsdsDocument $document)
    {
        $user = auth()->user();

        // ✅ Cek apakah dokumen ini terkait dengan reagen di organisasi user
        $isAuthorized = Reagen::where('guid', $document->reagen_guid)
            ->where('organization_guid', $user->organization_guid)
            ->exists();

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus dokumen ini.');
        }

        // Hapus file fisik
        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Hapus record dari database
        $document->delete();

        Alert::success('Success', 'Materi training berhasil dihapus.');
        return back();
    }
}
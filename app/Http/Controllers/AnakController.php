<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use App\Models\Anak;
use App\Models\Game;

class AnakController extends Controller
{
    //data anak milik user
    public function index()
        {
            $anaks = Auth::user()->anaks;
            return view('anak.index', compact('anaks'));
        }

    //saat membuka halaman tambah anak
    public function create()
        {
            $karakterOptions = $this->karakterOptions();

            return view('anak.create', compact('karakterOptions'));
        }

    //form tambah anak dikirim
    public function store(Request $request)
        {
            $karakterOptions = $this->karakterOptions();
            $karakterFiles = $karakterOptions->pluck('file')->all();

            $request->validate([
                'nama' => 'required|string|max:255',
                'usia' => 'required|integer|min:1',
                'karakter' => ['required', Rule::in($karakterFiles)],
            ], [
                'nama.required' => 'Nama anak wajib diisi.',
                'usia.required' => 'Usia anak wajib diisi.',
                'usia.integer' => 'Usia anak harus berupa angka.',
                'usia.min' => 'Usia anak minimal 1 tahun.',
                'karakter.required' => 'Avatar anak wajib dipilih.',
                'karakter.in' => 'Avatar yang dipilih tidak valid.',
            ]);

            Anak::create([
                'user_id' => Auth::id(),
                'nama' => $request->nama,
                'usia' => $request->usia,
                'karakter' => $request->karakter,
            ]);

            return redirect()->route('anak.index');
        }
    //memilih anak untuk bermain
    public function bermain($id)
        {
            $anak = Anak::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $games = Game::whereIn('slug', [
                'antar-si-domba',
                'pasang-kartu',
                'urutkan-angka',
            ])->get();

            return view('anak.bermain', compact('anak', 'games'));
        }
        
    //menghapus profil anak
    public function destroy($id)
        {
            $anak = Anak::where('user_id', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $anak->delete();

            return redirect()->route('dashboard')
                ->with('success', 'Profil anak dan seluruh data permainannya berhasil dihapus.');
        }

    private function karakterOptions()
        {
            $path = public_path('images/karakter');
            $excludedFiles = [
                'karakter_anak.png',
                'karakter_orangtua.png',
            ];

            if (! File::isDirectory($path)) {
                return collect();
            }

            return collect(File::files($path))
                ->filter(fn ($file) => in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp']))
                ->reject(fn ($file) => in_array(strtolower($file->getFilename()), $excludedFiles, true))
                ->sortBy(fn ($file) => $file->getFilename())
                ->values()
                ->map(fn ($file) => [
                    'file' => $file->getFilename(),
                    'label' => Str::of($file->getFilenameWithoutExtension())
                        ->replace(['karakter_', '_', '-'], ['', ' ', ' '])
                        ->title(),
                ]);
        }
}
<?php

namespace App\Http\Controllers;

use App\Models\CatatBarang;
use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function dashboard(Request $request)
    {
        $search = $request->input('search');

        $products = Product::when($search, function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->latest()
            ->get();

        $allProducts = Product::all();
        $totalProducts = $allProducts->count();
        $totalStockValue = $allProducts->sum(fn ($item) => (int) $item->price * (int) $item->stock);

        $expenses = Report::where('type', 'expense')->orderByDesc('report_date')->orderByDesc('id')->get();
        $incomes = Report::where('type', 'income')->orderByDesc('report_date')->orderByDesc('id')->get();

        $totalExpense = $expenses->sum('amount');
        $totalIncome = $incomes->sum('amount');

        $catatBarangs = CatatBarang::orderBy('id')->get();

        return view('dashboard', compact(
            'products',
            'allProducts',
            'search',
            'totalProducts',
            'totalStockValue',
            'expenses',
            'incomes',
            'totalExpense',
            'totalIncome',
            'catatBarangs'
        ));
    }

    public function updateAvatar(Request $request)
    {
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'avatar.required' => 'Pilih foto dari galeri atau ambil foto dari kamera terlebih dahulu.',
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'avatar.max' => 'Ukuran foto maksimal 3 MB.',
        ]);

        $user = $request->user();

        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $validated['avatar']->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return redirect()->route('dashboard')
            ->with('status', 'Foto profil berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama barang wajib diisi.',
            'price.required' => 'Harga barang wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
        ]);

        $nextNumber = (Product::max('id') ?? 0) + 1;
        $generatedCode = 'BRG-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        Product::create([
            'code' => $generatedCode,
            'name' => $validated['name'],
            'category' => $validated['category'] ?? 'Umum',
            'price' => (int) $validated['price'],
            'stock' => (int) ($validated['stock'] ?? 0),
        ]);

        return redirect()->route('dashboard', ['section' => 'crud'])
            ->with('status', 'Barang "' . $validated['name'] . '" berhasil ditambahkan.');
    }

    public function recordStock(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama barang wajib diisi.',
        ]);

        $cleanName = trim($validated['name']);

        CatatBarang::create([
            'name' => $cleanName,
        ]);

        return redirect()->route('dashboard', ['section' => 'catat-barang'])
            ->with('status', 'Nama barang "' . $cleanName . '" berhasil disimpan ke Catat Barang.');
    }

    public function updateCatatBarang(Request $request, CatatBarang $catatBarang)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ], [
            'name.required' => 'Nama barang wajib diisi.',
        ]);

        $catatBarang->update([
            'name' => trim($validated['name']),
        ]);

        return redirect()->route('dashboard', ['section' => 'catat-barang'])
            ->with('status', 'Nama barang "' . $catatBarang->name . '" berhasil diperbarui.');
    }

    public function destroyCatatBarang(CatatBarang $catatBarang)
    {
        $deletedName = $catatBarang->name;
        $catatBarang->delete();

        return redirect()->route('dashboard', ['section' => 'catat-barang'])
            ->with('status', 'Catatan barang "' . $deletedName . '" berhasil dihapus.');
    }

    public function exportCatatBarangPdf()
    {
        $items = CatatBarang::orderBy('id')->get();

        return view('catat-barang-pdf', compact('items'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama barang wajib diisi.',
            'price.required' => 'Harga barang wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
        ]);

        $product->update([
            'name' => $validated['name'],
            'category' => $validated['category'] ?? ($product->category ?: 'Umum'),
            'price' => (int) $validated['price'],
            'stock' => (int) ($validated['stock'] ?? $product->stock),
        ]);

        return redirect()->route('dashboard', ['section' => 'crud'])
            ->with('status', 'Data barang "' . $product->name . '" berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $deletedName = $product->name;
        $product->delete();

        return redirect()->route('dashboard', ['section' => 'crud'])
            ->with('status', 'Barang "' . $deletedName . '" berhasil dihapus.');
    }

    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'type' => ['required', 'in:expense,income'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'report_date' => ['required', 'date'],
        ], [
            'title.required' => 'Keterangan laporan wajib diisi.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'report_date.required' => 'Tanggal wajib diisi.',
        ]);

        Report::create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'amount' => (int) $validated['amount'],
            'report_date' => $validated['report_date'],
        ]);

        $section = $validated['type'] === 'expense' ? 'pengeluaran' : 'pemasukan';
        $label = $validated['type'] === 'expense' ? 'Pengeluaran' : 'Pemasukan';

        return redirect()->route('dashboard', ['section' => $section])
            ->with('status', 'Data ' . $label . ' "' . $validated['title'] . '" berhasil disimpan.');
    }

    public function destroyReport(Report $report)
    {
        $section = $report->type === 'expense' ? 'pengeluaran' : 'pemasukan';
        $label = $report->type === 'expense' ? 'Pengeluaran' : 'Pemasukan';
        $report->delete();

        return redirect()->route('dashboard', ['section' => $section])
            ->with('status', 'Data ' . $label . ' berhasil dihapus.');
    }
}
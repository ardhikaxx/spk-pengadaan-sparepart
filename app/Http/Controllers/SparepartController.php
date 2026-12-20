<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSparepartRequest;
use App\Http\Requests\UpdateSparepartRequest;
use App\Models\Sparepart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SparepartController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('manage-procurement');

        $search = trim($request->string('q')->toString());

        $spareparts = Sparepart::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($nested) use ($search): void {
                    $nested->where('material_number', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderBy('id')
            ->get();

        $totalSpareparts = Sparepart::query()->count();
        $belowRopCount = Sparepart::query()->whereColumn('current_stock', '<=', 'rop')->count();

        return view('spareparts.index', [
            'spareparts' => $spareparts,
            'search' => $search,
            'totalSpareparts' => $totalSpareparts,
            'belowRopCount' => $belowRopCount,
        ]);
    }

    public function store(StoreSparepartRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['criticality'] = (int) ($data['criticality'] ?? 3);

        Sparepart::query()->create($data);

        return redirect()
            ->route('spareparts.index')
            ->with('success', 'Data sparepart berhasil ditambahkan.');
    }

    public function update(UpdateSparepartRequest $request, Sparepart $sparepart): RedirectResponse
    {
        $data = $request->validated();
        if (! array_key_exists('criticality', $data) || $data['criticality'] === null) {
            unset($data['criticality']);
        }

        $sparepart->update($data);

        return redirect()
            ->route('spareparts.index')
            ->with('success', "Data sparepart \"{$sparepart->description}\" berhasil diperbarui.");
    }

    public function destroy(Sparepart $sparepart): RedirectResponse
    {
        Gate::authorize('manage-procurement');

        $name = $sparepart->description;
        $sparepart->delete();

        return redirect()
            ->route('spareparts.index')
            ->with('success', "Data sparepart \"{$name}\" berhasil dihapus.");
    }
}

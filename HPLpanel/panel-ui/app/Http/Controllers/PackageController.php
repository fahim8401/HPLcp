<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    protected function packagesPath(): string
    {
        return storage_path('app/packages.json');
    }

    protected function loadPackages(): array
    {
        $path = $this->packagesPath();
        if (!File::exists($path)) {
            return [];
        }
        $data = json_decode(File::get($path), true);
        return is_array($data) ? $data : [];
    }

    protected function savePackages(array $packages): void
    {
        $path = $this->packagesPath();
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode(array_values($packages), JSON_PRETTY_PRINT));
    }

    public function index()
    {
        $packages = $this->loadPackages();
        return view('packages.index', compact('packages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'cpu' => 'required|integer|min:1',
            'ram' => 'required|integer|min:256',
            'storage' => 'required|integer|min:1',
            'websites' => 'required|integer|min:1',
            'databases' => 'required|integer|min:0',
            'bandwidth' => 'required|integer|min:1'
        ]);

        $packages = $this->loadPackages();
        $packages[] = array_merge($validated, [
            'id' => (string) Str::uuid()
        ]);

        $this->savePackages($packages);

        return back()->with('success', 'Package created');
    }

    public function update(Request $request, $package)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'cpu' => 'required|integer|min:1',
            'ram' => 'required|integer|min:256',
            'storage' => 'required|integer|min:1',
            'websites' => 'required|integer|min:1',
            'databases' => 'required|integer|min:0',
            'bandwidth' => 'required|integer|min:1'
        ]);

        $packages = $this->loadPackages();
        $updated = false;
        foreach ($packages as $index => $pkg) {
            if (($pkg['id'] ?? '') === $package) {
                $packages[$index] = array_merge($pkg, $validated);
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            return back()->withErrors(['error' => 'Package not found']);
        }

        $this->savePackages($packages);

        return back()->with('success', 'Package updated');
    }

    public function destroy($package)
    {
        $packages = $this->loadPackages();
        $packages = array_values(array_filter($packages, fn ($pkg) => ($pkg['id'] ?? '') !== $package));
        $this->savePackages($packages);
        return back()->with('success', 'Package deleted');
    }
}

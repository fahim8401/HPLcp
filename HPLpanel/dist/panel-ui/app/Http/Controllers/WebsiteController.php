<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $websites = $this->daemon->execute('website.list', []);
            if (!$websites) $websites = [];
            return view('website.index', compact('websites'));
        } catch (\Exception $e) {
            return view('website.index', ['websites' => []])->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create()
    {
        return view('website.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'domain' => 'required|string', // Validation will also happen in wizard via JS/AJAX, but good to have here
            'tenant' => 'required|string',
            'root_path' => 'nullable|string',
            'php_version' => 'nullable|string',
            'pool_name' => 'nullable|string',
            'nginx_config' => 'nullable|string',
            'php_config' => 'nullable|string',
        ]);

        try {
            $this->daemon->execute('website.create', $validated);
            return redirect()->route('website.index')->with('success', 'Website created successfully');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        try {
            $website = $this->daemon->execute('website.get', ['id' => $id]);
            return view('website.show', compact('website'));
        } catch (\Exception $e) {
            return redirect()->route('website.index')->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy($id)
    {
        try {
            $this->daemon->execute('website.delete', ['id' => $id]);
            return redirect()->route('website.index')->with('success', 'Website deleted successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function validateDomain(Request $request)
    {
        $domain = $request->input('domain');
        try {
            $result = $this->daemon->execute('website.validate_domain', ['domain' => $domain]);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['valid' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function detectWordPress(Request $request, $id)
    {
        try {
            $result = $this->daemon->execute('wordpress.detect', ['website_id' => $id]);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function installWordPress(Request $request, $id)
    {
        // Placeholder for install action
        try {
            $result = $this->daemon->execute('wordpress.install', array_merge(['website_id' => $id], $request->all()));
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

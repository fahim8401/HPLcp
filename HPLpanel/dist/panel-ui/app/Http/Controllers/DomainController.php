<?php

namespace App\Http\Controllers;

use App\Services\PanelDaemon;
use Illuminate\Http\Request;

class DomainController extends Controller
{
    protected $daemon;

    public function __construct(PanelDaemon $daemon)
    {
        $this->daemon = $daemon;
    }

    public function index()
    {
        try {
            $domains = $this->daemon->execute('domain.list', []);
            return view('domains.index', compact('domains'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function create()
    {
        return view('domains.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|regex:/^(?!-)[A-Za-z0-9-]{1,63}(?<!-)(\.[A-Za-z0-9-]{1,63})+$/',
            'mode' => 'required|in:managed,external',
        ]);

        try {
            $this->daemon->execute('domain.create', [
                'name' => $request->name,
                'tenant' => 'admin', // Placeholder for current tenant
                'mode' => $request->mode,
            ]);
            return redirect()->route('domains.index')->with('success', 'Domain created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        try {
            // Need to fetch domain details manually from list or get endpoint (mocking get by list for now or assuming we pass domain object)
            // Let's just fetch all and filter for now as we don't have domain.get yet, or use list
            $domains = $this->daemon->execute('domain.list', []);
            $domain = null;
            foreach ($domains as $d) {
                if ($d['id'] == $id) {
                    $domain = $d;
                    break;
                }
            }
            
            if (!$domain) {
                return redirect()->route('domains.index')->withErrors(['error' => 'Domain not found']);
            }

            $zone = $this->daemon->execute('dns.zone.get', ['domain_id' => $id]);
            $health = $this->daemon->execute('domain.health', ['domain_id' => $id]);

            return view('domains.show', compact('domain', 'zone', 'health'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function updateZone(Request $request, $id)
    {
        $request->validate([
            'records' => 'required|array',
            'records.*.type' => 'required|string',
            'records.*.name' => 'required|string',
            'records.*.value' => 'required|string',
            'records.*.ttl' => 'required|integer',
        ]);

        try {
            $this->daemon->execute('dns.zone.update', [
                'domain_id' => $id,
                'records' => $request->records,
            ]);
            return back()->with('success', 'DNS Zone updated successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function bindWebsite(Request $request, $id)
    {
        $request->validate(['website_id' => 'required|string']);

        try {
            $this->daemon->execute('domain.bind', [
                'domain_id' => $id,
                'website_id' => $request->website_id,
            ]);
            return back()->with('success', 'Domain linked to website.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TeamMemberController extends Controller
{
    public function index()
    {
        $members = TeamMember::orderBy('order', 'asc')->orderBy('created_at', 'desc')->get();
        return view('admin.teams.index', compact('members'));
    }

    public function create()
    {
        return view('admin.teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'avatar' => 'nullable|string',
            'avatar_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'bio' => 'nullable|string',
            'specializations' => 'nullable|string',
            'cv_url' => 'nullable|string',
            'linkedin_url' => 'nullable|string',
            'github_url' => 'nullable|string',
            'whatsapp_number' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $avatarPath = $request->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=400&auto=format&fit=crop';
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/teams'), $filename);
            $avatarPath = 'uploads/teams/' . $filename;
        }

        // Process Certificates Array
        $certificates = [];
        if ($request->has('cert_title')) {
            foreach ($request->cert_title as $i => $title) {
                if (!empty(trim($title))) {
                    $certificates[] = [
                        'title' => trim($title),
                        'year' => $request->cert_year[$i] ?? date('Y'),
                        'issuer' => $request->cert_issuer[$i] ?? 'KlikWeb Academy',
                    ];
                }
            }
        }

        // Process Projects Array
        $projectsHandled = [];
        if ($request->has('project_title')) {
            foreach ($request->project_title as $i => $title) {
                if (!empty(trim($title))) {
                    $projectsHandled[] = [
                        'title' => trim($title),
                        'role' => $request->project_role[$i] ?? 'Developer',
                        'desc' => $request->project_desc[$i] ?? '',
                    ];
                }
            }
        }

        TeamMember::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . rand(100, 999),
            'role' => $request->role,
            'avatar' => $avatarPath,
            'bio' => $request->bio,
            'specializations' => $request->specializations,
            'certificates' => $certificates,
            'projects_handled' => $projectsHandled,
            'cv_url' => $request->cv_url,
            'linkedin_url' => $request->linkedin_url,
            'github_url' => $request->github_url,
            'whatsapp_number' => $request->whatsapp_number,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim developer berhasil ditambahkan.');
    }

    public function edit(TeamMember $team)
    {
        return view('admin.teams.edit', ['member' => $team]);
    }

    public function update(Request $request, TeamMember $team)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'bio' => 'nullable|string',
            'specializations' => 'nullable|string',
            'cv_url' => 'nullable|string',
            'linkedin_url' => 'nullable|string',
            'github_url' => 'nullable|string',
            'whatsapp_number' => 'nullable|string',
            'order' => 'nullable|integer',
        ]);

        $avatarPath = $team->avatar;
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $filename = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/teams'), $filename);
            $avatarPath = 'uploads/teams/' . $filename;
        } elseif ($request->filled('avatar')) {
            $avatarPath = $request->avatar;
        }

        // Process Certificates Array
        $certificates = [];
        if ($request->has('cert_title')) {
            foreach ($request->cert_title as $i => $title) {
                if (!empty(trim($title))) {
                    $certificates[] = [
                        'title' => trim($title),
                        'year' => $request->cert_year[$i] ?? date('Y'),
                        'issuer' => $request->cert_issuer[$i] ?? 'KlikWeb Academy',
                    ];
                }
            }
        }

        // Process Projects Array
        $projectsHandled = [];
        if ($request->has('project_title')) {
            foreach ($request->project_title as $i => $title) {
                if (!empty(trim($title))) {
                    $projectsHandled[] = [
                        'title' => trim($title),
                        'role' => $request->project_role[$i] ?? 'Developer',
                        'desc' => $request->project_desc[$i] ?? '',
                    ];
                }
            }
        }

        $team->update([
            'name' => $request->name,
            'role' => $request->role,
            'avatar' => $avatarPath,
            'bio' => $request->bio,
            'specializations' => $request->specializations,
            'certificates' => $certificates,
            'projects_handled' => $projectsHandled,
            'cv_url' => $request->cv_url,
            'linkedin_url' => $request->linkedin_url,
            'github_url' => $request->github_url,
            'whatsapp_number' => $request->whatsapp_number,
            'order' => $request->order ?? 0,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.teams.index')->with('success', 'Data anggota tim developer berhasil diperbarui.');
    }

    public function destroy(TeamMember $team)
    {
        $team->delete();
        return redirect()->route('admin.teams.index')->with('success', 'Anggota tim developer berhasil dihapus.');
    }
}

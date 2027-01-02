<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class OrganizationController extends Controller
{
    public function create()
    {
        return view('organization.react-form', ['formMode' => 'create']);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string'
        ]);

        Organization::create($validated);

        Alert::success('Success', 'Organization created successfully');
        return redirect()->route('superadmin.index');
    }

    public function show($id)
    {
        $organization = Organization::findOrFail($id);
        $usersCount = User::where('organization_guid', $id)->count();

        return view('organization.react-detail', compact('organization', 'usersCount'));
    }

    public function edit($id)
    {
        $organization = Organization::findOrFail($id);
        return view('organization.react-form', ['formMode' => 'edit', 'organization' => $organization]);
    }

    public function update(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'note' => 'nullable|string'
        ]);

        $organization->update($validated);

        Alert::success('Success', 'Organization updated successfully');
        return redirect()->route('superadmin.index');
    }

    public function destroy($id)
    {
        $organization = Organization::findOrFail($id);
        $organization->delete();

        Alert::success('Success', 'Organization deleted successfully');
        return redirect()->route('superadmin.index');
    }

    /**
     * ✅ PERBAIKAN: Ganti 'organization_id' menjadi 'organization_guid'
     */
    public function settings($id)
    {
        $organization = Organization::findOrFail($id);

        // ✅ PERBAIKAN: organization_id → organization_guid
        $users = User::where('organization_guid', $id)->get();

        return view('organization.react-settings', compact('organization', 'users'));
    }

    public function addUser($id)
    {
        $organization = Organization::findOrFail($id);
        return view('organization.react-form', ['formMode' => 'user', 'organization' => $organization]);
    }

    /**
     * ✅ PERBAIKAN: Ganti 'organization_id' menjadi 'organization_guid'
     */
    public function storeUser(Request $request, $id)
    {
        $organization = Organization::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|string',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        // ✅ PERBAIKAN: organization_id → organization_guid
        $validated['organization_guid'] = $id;

        User::create($validated);

        Alert::success('Success', 'User added successfully');
        return redirect()->route('organization.settings', $id);
    }
}
<?php

namespace App\Http\Controllers;

// use App\Models\Role;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends Controller
{
    // Display a paginated list of all roles
    public function index(): Response
    {
        $roles = Role::paginate(15);

        return Inertia::render('Roles/Index', [
            'roles' => $roles,
        ]);
    }

    // Show the form for creating a new role
    public function create(): Response
    {
        return Inertia::render('Roles/Create');
    }

    // Store a newly created role in the database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
        ]);

        Role::create($validated);

        return redirect()->route('roles.index')
            ->with('success', 'Role created successfully.');
    }

    // Show the form for editing an existing role
    public function edit(Role $role): Response
    {
        return Inertia::render('Roles/Edit', [
            'role' => $role,
        ]);
    }

    // Update an existing role record
    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name,' . $role->id,
        ]);

        $role->update($validated);

        return redirect()->route('roles.index')
            ->with('success', 'Role updated successfully.');
    }

    // Delete a role record safely
    public function destroy(Role $role)
    {
        // Optional constraint: Prevent deletion of core roles like 'admin'
        if (strtolower($role->name) === 'admin') {
            return redirect()->back()->withErrors(['error' => 'Cannot delete the core admin role.']);
        }

        $role->delete();

        return redirect()->route('roles.index')
            ->with('success', 'Role deleted successfully.');
    }
}

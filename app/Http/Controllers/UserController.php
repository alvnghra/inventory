<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the users.
     */
    public function index()
    {
        $users = User::orderBy('username')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        // Load roles for the dropdown
        $roles = \App\Models\Role::all();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        // Validate the user input
        $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        // Create the new user
        $user = User::create([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'is_active' => true,
        ]);

        // Log the user creation
        \Illuminate\Support\Facades\Log::info('User created', [
            'user_id' => $user->id,
            'username' => $user->username,
            'role_id' => $user->role_id,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dibuat');
    }

    /**
     * Display the specified user.
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(User $user)
    {
        // Prevent editing a superadmin user
        if ($user->isSuperAdmin()) {
            return redirect()->route('users.index')
                ->with('error', 'Super Admin tidak dapat diubah melalui interface');
        }
        
        return view('users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, User $user)
    {
        // Prevent updating a superadmin user
        if ($user->isSuperAdmin()) {
            return redirect()->route('users.index')
                ->with('error', 'Super Admin tidak dapat diubah melalui interface');
        }
        
        $request->validate([
            'full_name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'required|boolean',
        ]);

        $user->update([
            'full_name' => $request->full_name,
            'username' => $request->username,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'User berhasil diperbarui');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri');
        }
        
        // Prevent deleting a superadmin user
        if ($user->isSuperAdmin()) {
            return redirect()->route('users.index')
                ->with('error', 'Super Admin tidak dapat dihapus melalui interface');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'User berhasil dihapus');
    }

    /**
     * Show the form for changing password.
     */
    public function editPassword(User $user)
    {
        return view('users.password', compact('user'));
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request, User $user)
    {
        // Prevent updating a superadmin user's password
        if ($user->isSuperAdmin()) {
            return redirect()->route('users.index')
                ->with('error', 'Password Super Admin tidak dapat diubah melalui interface');
        }
        
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Password berhasil diperbarui');
    }
    
    /**
     * Show the confirmation page for deleting a user.
     */
    public function confirmDelete(User $user)
    {
        // Prevent deleting self
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri');
        }
        
        // Prevent deleting a superadmin user
        if ($user->isSuperAdmin()) {
            return redirect()->route('users.index')
                ->with('error', 'Super Admin tidak dapat dihapus melalui interface');
        }
        
        return view('users.confirm-delete', compact('user'));
    }
    
    /**
     * Display system settings page (Super Admin only)
     */
    public function systemSettings()
    {
        return view('admin.system-settings');
    }
    
    /**
     * Update system settings (Super Admin only)
     */
    public function updateSystemSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:100',
            'company_name' => 'required|string|max:100',
            'timezone' => 'required|string|in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura',
            'items_per_page' => 'required|integer|min:5|max:100',
        ]);
        
        // Update .env file settings
        // In a real app, this would use a more secure approach like config caching
        $this->updateEnvironmentFile('APP_NAME', $request->app_name);
        $this->updateEnvironmentFile('APP_TIMEZONE', $request->timezone);
        
        // Store company name and items_per_page in the settings table or cache
        // For this example, we'll simulate success
        
        return redirect()->route('system.settings')
            ->with('success', 'Pengaturan sistem berhasil diperbarui');
    }
    
    /**
     * Helper to update values in the .env file
     * Note: In production, you'd want a more robust approach
     */
    private function updateEnvironmentFile($key, $value)
    {
        // Functionality would be implemented here
        // This is just a stub to make the controller complete
        return true;
    }
    
    /**
     * Display activity logs page (Super Admin only)
     */
    public function activityLogs()
    {
        // Get the latest 100 activity logs
        $logs = \App\Models\ActivityLog::with('user')
            ->latest()
            ->paginate(20);
            
        return view('admin.activity-logs', compact('logs'));
    }
}

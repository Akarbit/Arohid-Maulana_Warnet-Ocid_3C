<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Hapus akun memakai soft delete: riwayat penjualan & booking tetap ada.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Admin terakhir tidak boleh dihapus
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Akun tidak bisa dihapus karena ini satu-satunya admin.');
        }

        // Booking yang masih aktif harus diselesaikan / dibatalkan dulu
        $adaBookingAktif = Booking::where('user_id', $user->id)
            ->whereIn('status', ['menunggu', 'berjalan'])
            ->exists();

        if ($adaBookingAktif) {
            return back()->with('error', 'Selesaikan atau batalkan booking yang masih aktif sebelum menghapus akun.');
        }

        Auth::logout();

        // Email diganti supaya bisa dipakai mendaftar lagi
        $user->forceFill([
            'email' => "terhapus{$user->id}@akun.invalid",
            'no_hp' => null,
        ])->save();

        $user->delete(); // soft delete: hanya mengisi deleted_at

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

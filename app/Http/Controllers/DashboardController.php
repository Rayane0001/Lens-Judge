<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
  /**
   * Display the dashboard index view.
   *
   * Retrieves the authenticated user and passes it to the 'dashboard.index' view.
   *
   * @return View|Factory|Application The rendered view for the dashboard index.
   */
  public function index(): View|Factory|Application
  {
    $user = Auth::user();

    return view('dashboard.index', compact('user'));
  }

  /**
   * Displays the edit view for the authenticated user's dashboard.
   *
   * @return View|Factory|Application The view for editing the user's dashboard.
   */
  public function edit(): View|Factory|Application
  {
    $user = Auth::user();

    return view('dashboard.edit', compact('user'));
  }

  /**
   * Updates the authenticated user's profile information.
   *
   * Validates the request data for name, email, and password. Updates the user's
   * name and email, and optionally updates the password if provided. Redirects
   * to the dashboard with a success message upon successful update.
   *
   * @param Request $request The incoming request containing user data.
   * @return RedirectResponse Redirects to the dashboard with a success message.
   */
  public function update(Request $request): RedirectResponse
  {
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
        'password' => 'nullable|min:8|confirmed',
    ]);

    $user = Auth::user();
    $user->name = $request->input('name');
    $user->email = $request->input('email');

    if ($request->filled('password')) {
      $user->password = Hash::make($request->input('password'));
    }

    $user->save();

    return redirect()->route('dashboard.index')->with('success', 'Vos informations ont été mises à jour avec succès.');
  }
}

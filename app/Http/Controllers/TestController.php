<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    /**
     * Display a listing of the test files for a specific challenge.
     *
     * @param int $challengeId The ID of the challenge.
     * @return \Illuminate\View\View The view displaying the test files.
     */
    public function index($challengeId)
    {
        // Define the path to the "Exemples/challenge-X/tests" directory
        $challengePath = public_path("Exemples/Exemples/challenge-{$challengeId}/tests");

        // Check if the directory exists
        if (!is_dir($challengePath)) {
            return view('tests.index', [
                'inputFiles' => [],
                'outputFiles' => [],
            ])->with('warning', 'No tests found for this challenge.');
        }

        // List the files in the "tests" directory
        $files = scandir($challengePath);

        // Filter `.in` and `.ans` files
        $inputFiles = array_filter($files, fn($file) => str_ends_with($file, '.in'));
        $outputFiles = array_filter($files, fn($file) => str_ends_with($file, '.ans'));

        // Generate public access paths
        $inputFiles = array_map(fn($file) => asset("Exemples/Exemples/challenge-{$challengeId}/tests/{$file}"), $inputFiles);
        $outputFiles = array_map(fn($file) => asset("Exemples/Exemples/challenge-{$challengeId}/tests/{$file}"), $outputFiles);

        return view('tests.index', compact('inputFiles', 'outputFiles'));
    }

    /**
     * Show the form for creating a new test file for a specific challenge.
     *
     * @param int $challengeId The ID of the challenge.
     * @return \Illuminate\View\View The view displaying the form to create a new test file.
     */
    public function create($challengeId)
    {
        $challenge = Challenge::findOrFail($challengeId);
        return view('tests.create', compact('challenge'));
    }

    /**
     * Store a newly created test file in the database and file system.
     *
     * @param \Illuminate\Http\Request $request The HTTP request instance containing the test file data.
     * @param int $challengeId The ID of the challenge.
     * @return \Illuminate\Http\RedirectResponse Redirects to the test files index page with a success message.
     */
    public function store(Request $request, $challengeId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file_in' => 'required|file',
            'file_ans' => 'required|file',
        ]);

        // Define the path to the "Exemples/challenge-X/tests" directory
        $challengePath = public_path("Exemples/Exemples/challenge-{$challengeId}/tests");

        // Create the directory if it doesn't exist
        if (!is_dir($challengePath)) {
            mkdir($challengePath, 0755, true);
        }

        // Move the files to the public/Exemples directory
        $fileInPath = $request->file('file_in')->move($challengePath, $request->file('file_in')->getClientOriginalName());
        $fileAnsPath = $request->file('file_ans')->move($challengePath, $request->file('file_ans')->getClientOriginalName());

        // Add the information to the database
        Test::create([
            'challenge_id' => $challengeId,
            'name' => $request->name,
            'file_in' => str_replace(public_path(), '', $fileInPath), // Relative path
            'file_ans' => str_replace(public_path(), '', $fileAnsPath), // Relative path
        ]);

        return redirect()->route('tests.index', $challengeId)->with('success', 'Test created successfully.');
    }

    /**
     * Delete a test file from the database and file system.
     *
     * @param int $id The ID of the test file to be deleted.
     * @return \Illuminate\Http\RedirectResponse Redirects back with a success message.
     */
    public function destroy($id)
    {
        $test = Test::findOrFail($id);

        // Delete the associated files
        if ($test->file_in && file_exists(public_path($test->file_in))) {
            unlink(public_path($test->file_in));
        }
        if ($test->file_ans && file_exists(public_path($test->file_ans))) {
            unlink(public_path($test->file_ans));
        }

        // Delete the record from the database
        $test->delete();

        return back()->with('success', 'Test deleted successfully.');
    }
}

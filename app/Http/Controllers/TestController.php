<?php

namespace App\Http\Controllers;

use App\Models\Test;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index($challengeId)
    {
        // Définir le chemin du dossier "Exemples/challenge-X/tests"
        $challengePath = public_path("Exemples/Exemples/challenge-{$challengeId}/tests");

        // Vérifier que le dossier existe
        if (!is_dir($challengePath)) {
            return view('tests.index', [
                'inputFiles' => [],
                'outputFiles' => [],
            ])->with('warning', 'No tests found for this challenge.');
        }

        // Lister les fichiers dans le dossier "tests"
        $files = scandir($challengePath);

        // Filtrer les fichiers `.in` et `.ans`
        $inputFiles = array_filter($files, fn($file) => str_ends_with($file, '.in'));
        $outputFiles = array_filter($files, fn($file) => str_ends_with($file, '.ans'));

        // Générer les chemins d'accès publics
        $inputFiles = array_map(fn($file) => asset("Exemples/Exemples/challenge-{$challengeId}/tests/{$file}"), $inputFiles);
        $outputFiles = array_map(fn($file) => asset("Exemples/Exemples/challenge-{$challengeId}/tests/{$file}"), $outputFiles);

        return view('tests.index', compact('inputFiles', 'outputFiles'));
    }

    public function create($challengeId)
    {
        $challenge = Challenge::findOrFail($challengeId);
        return view('tests.create', compact('challenge'));
    }

    public function store(Request $request, $challengeId)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file_in' => 'required|file',
            'file_ans' => 'required|file',
        ]);

        // Définir le chemin du dossier "Exemples/challenge-X/tests"
        $challengePath = public_path("Exemples/Exemples/challenge-{$challengeId}/tests");

        // Créer le dossier s'il n'existe pas
        if (!is_dir($challengePath)) {
            mkdir($challengePath, 0755, true);
        }

        // Déplacer les fichiers dans le répertoire public/Exemples
        $fileInPath = $request->file('file_in')->move($challengePath, $request->file('file_in')->getClientOriginalName());
        $fileAnsPath = $request->file('file_ans')->move($challengePath, $request->file('file_ans')->getClientOriginalName());

        // Ajouter les informations dans la base de données
        Test::create([
            'challenge_id' => $challengeId,
            'name' => $request->name,
            'file_in' => str_replace(public_path(), '', $fileInPath), // Chemin relatif
            'file_ans' => str_replace(public_path(), '', $fileAnsPath), // Chemin relatif
        ]);

        return redirect()->route('tests.index', $challengeId)->with('success', 'Test created successfully.');
    }

    public function destroy($id)
    {
        $test = Test::findOrFail($id);

        // Supprimer les fichiers associés
        if ($test->file_in && file_exists(public_path($test->file_in))) {
            unlink(public_path($test->file_in));
        }
        if ($test->file_ans && file_exists(public_path($test->file_ans))) {
            unlink(public_path($test->file_ans));
        }

        // Supprimer l'enregistrement dans la base de données
        $test->delete();

        return back()->with('success', 'Test deleted successfully.');
    }
}

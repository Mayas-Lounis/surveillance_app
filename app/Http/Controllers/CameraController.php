<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use App\Models\Video;
use Illuminate\Http\Request;


class CameraController extends Controller
{
    /**
     * Enregistrement d'une nouvelle caméra
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'url' => 'required|url',
        ]);

        Camera::create([
            'name' => $request->name,
            'url' => $request->url,
        ]);

        return redirect()->route('dashboard')->with('success', 'Camera added successfully.');
    }

    /**
     * Affichage du flux en direct d'une caméra
     */
    public function live(Camera $camera)
    {
        return view('live', compact('camera'));
    }

    /**
     * Démarrage de l'enregistrement manuel du flux
     */
    public function startRecording(Camera $camera)
    {
        set_time_limit(300);
        $streamUrl = $camera->url;

        // Créer le nom de fichier
        $filename = 'camera_' . $camera->id . '_' . now()->format('Ymd_His') . '.mp4';
        $outputPath = storage_path("app/public/videos/{$filename}");

        // Lancer la commande FFmpeg pour enregistrer 10 secondes
        $command = "ffmpeg -i \"$streamUrl\" -t 00:00:5 -y \"$outputPath\"";
        exec($command);

        // Créer une entrée vidéo en base
        Video::create([
            'camera_id' => $camera->id,
            'file_path' => "videos/{$filename}",
            'recorded_at' => now(),
        ]);

        return back()->with('success', 'Enregistrement terminé.');
    }

    /**
     * Affichage des vidéos enregistrées
     */
    public function videos()
    {
        $videos = \App\Models\Video::with('camera')->latest()->get();
        return view('videos.index', compact('videos'));
    }


    public function update(Request $request, Camera $camera)
    {
        $camera->update($request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
        ]));

        return redirect()->route('dashboard')->with('success', 'Caméra mise à jour.');
    }

    public function destroy(Camera $camera)
    {
        $camera->delete();
        return redirect()->route('dashboard')->with('success', 'Caméra supprimée.');
    }



    
}

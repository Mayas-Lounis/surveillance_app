<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function destroy(Video $video)
    {
        // Supprimer le fichier vidéo du stockage
        Storage::disk('public')->delete($video->file_path);

        // Supprimer l'entrée en base
        $video->delete();

        return redirect()->back()->with('success', 'Vidéo supprimée avec succès.');
    }
}

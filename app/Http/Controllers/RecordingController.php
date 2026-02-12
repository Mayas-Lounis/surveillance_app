public function record(Camera $camera)
{
    set_time_limit(300);

    $timestamp = time();
    $filename = "video_{$timestamp}.mp4";
    $storagePath = storage_path("app/public/videos/{$filename}");

    $command = [
        'ffmpeg',
        '-y',
        '-i', $camera->url,
        '-t', '5',
        '-vcodec', 'copy',
        '-acodec', 'copy',
        $storagePath
    ];

    \Log::info("Commande FFmpeg : " . implode(' ', $command));

    $process = new Process($command);
    $process->setTimeout(null);  // Timeout FFmpeg à 120s

    try {
        $process->mustRun();

        \Log::info("✅ FFmpeg terminé pour {$filename}");
        \Log::info("Sortie FFmpeg : " . $process->getOutput());

        Video::create([
            'camera_id' => $camera->id,
            'file_path' => "videos/{$filename}",
            'recorded_at' => now(),
        ]);

        \Log::info("✅ Vidéo insérée dans la base : {$filename}");

        return redirect()->route('cameras.live', $camera->id)->with('success', 'Vidéo enregistrée avec succès.');
    } catch (ProcessFailedException $e) {
        \Log::error("❌ FFmpeg échoué : " . $e->getMessage());
        \Log::error("⛔ Erreur FFmpeg : " . $process->getErrorOutput());

        return redirect()->route('cameras.live', $camera->id)->with('error', 'Échec de l’enregistrement de la vidéo.');
    }
}

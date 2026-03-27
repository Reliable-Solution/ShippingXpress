<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemoVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DemoVideoController extends Controller
{
    public function index()
    {
        $videos = DemoVideo::orderBy('created_at', 'desc')->get();
        return view('admin.demo.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.demo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|mimes:mp4,ogv,webm|max:50480', // 50MB max
            'status' => 'required|in:0,1',
        ]);

        $videoPath = public_path('assets/demovideo');
        if (!File::exists($videoPath)) {
            File::makeDirectory($videoPath, 0755, true);
        }

        $fileName = time() . '_' . $request->file('video')->getClientOriginalName();
        $request->file('video')->move($videoPath, $fileName);

        DemoVideo::create([
            'title' => $request->title,
            'video_url' => 'assets/demovideo/' . $fileName,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.demo-videos.index')->with('success', 'Demo video uploaded successfully.');
    }

    public function edit($id)
    {
        $video = DemoVideo::findOrFail($id);
        return view('admin.demo.edit', compact('video'));
    }

    public function update(Request $request, $id)
    {
        $video = DemoVideo::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'nullable|mimes:mp4,ogv,webm|max:20480',
            'status' => 'required|in:0,1',
        ]);

        $data = [
            'title' => $request->title,
            'status' => $request->status,
        ];

        if ($request->hasFile('video')) {
            // Delete old video
            if ($video->video_url && File::exists(public_path($video->video_url))) {
                File::delete(public_path($video->video_url));
            }

            $videoPath = public_path('assets/demovideo');
            $fileName = time() . '_' . $request->file('video')->getClientOriginalName();
            $request->file('video')->move($videoPath, $fileName);
            $data['video_url'] = 'assets/demovideo/' . $fileName;
        }

        $video->update($data);

        return redirect()->route('admin.demo-videos.index')->with('success', 'Demo video updated successfully.');
    }

    public function destroy($id)
    {
        $video = DemoVideo::findOrFail($id);

        if ($video->video_url && File::exists(public_path($video->video_url))) {
            File::delete(public_path($video->video_url));
        }

        $video->delete();

        return redirect()->route('admin.demo-videos.index')->with('success', 'Demo video deleted successfully.');
    }
}

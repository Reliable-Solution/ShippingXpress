<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DemoVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DemoVideoController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = DemoVideo::latest();
            
            return \DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('video', function($row) {
                    return '<a href="' . asset($row->video_url) . '" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bx bx-play-circle me-1"></i> View Video
                            </a>';
                })
                ->addColumn('status', function($row) {
                    if($row->status == '1') {
                        return '<span class="badge bg-label-success">Active</span>';
                    }
                    return '<span class="badge bg-label-danger">Inactive</span>';
                })
                ->addColumn('action', function($row) {
                    $editUrl = route('admin.demo-videos.edit', $row->id);
                    $deleteUrl = route('admin.demo-videos.destroy', $row->id);
                    $csrf = csrf_field();
                    $method = method_field('DELETE');
                    
                    return '
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="'.$editUrl.'">
                                        <i class="bx bx-edit-alt me-1"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <form action="'.$deleteUrl.'" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this video?\')" style="display:inline;">
                                        ' . $csrf . '
                                        ' . $method . '
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bx bx-trash me-1"></i> Delete
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>';
                })
                ->rawColumns(['video', 'status', 'action'])
                ->make(true);
        }

        return view('admin.demo.index');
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

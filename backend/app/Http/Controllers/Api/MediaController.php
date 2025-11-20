<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller {
    public function upload(Request $request) {
        $request->validate(['file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048']);
        $path = $request->file('file')->store('media', 'public');
        return response()->json(['url' => asset('storage/' . $path)]);
    }
}

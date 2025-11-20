<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Http\Requests\PageRequest;
use App\Http\Resources\PageResource;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PageController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $pages = Page::with('user')->latest()->paginate(10);
        return PageResource::collection($pages);
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();

        // ⭐ Auto-generate slug
        $data['slug'] = Str::slug($data['title']);

        // ⭐ Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('images', 'public');
        }

        // ⭐ TEMPORARY: Only include existing fields until migration is run
        $filteredData = array_intersect_key($data, array_flip([
            'title', 'slug', 'content', 'featured_image', 'user_id'
        ]));

        // ⭐ FIX: Auth user
        $filteredData['user_id'] = $request->user()->id;

        $page = Page::create($filteredData);

        return new PageResource($page->load('user'));
    }

    public function show(Page $page)
    {
        $this->authorize('view', $page);
        return new PageResource($page->load('user'));
    }

    public function update(PageRequest $request, Page $page)
    {
        $this->authorize('update', $page);

        $data = $request->validated();

        // ⭐ Update slug only when title changes
        if (isset($data['title']) && $data['title'] !== $page->title) {
            $data['slug'] = Str::slug($data['title']);
        }

        // ⭐ Replace image
        if ($request->hasFile('featured_image')) {
            if ($page->featured_image) {
                Storage::disk('public')->delete($page->featured_image);
            }

            $data['featured_image'] = $request->file('featured_image')->store('images', 'public');
        }

        // ⭐ TEMPORARY: Only update existing fields
        $filteredData = array_intersect_key($data, array_flip([
            'title', 'slug', 'content', 'featured_image'
        ]));

        $page->update($filteredData);

        return new PageResource($page->load('user'));
    }

    public function destroy(Page $page)
    {
        $this->authorize('delete', $page);

        // delete old image
        if ($page->featured_image) {
            Storage::disk('public')->delete($page->featured_image);
        }

        $page->delete();

        return response()->json(['message' => 'Page deleted successfully'], 200);
    }

    /**
     * Get pages for menu (API endpoint for frontend)
     */
    public function menuPages()
    {
        try {
            // Check if new columns exist
            if (Schema::hasColumn('pages', 'published') && Schema::hasColumn('pages', 'show_in_menu')) {
                $pages = Page::where('published', true)
                            ->where('show_in_menu', true)
                            ->orderBy('menu_order', 'asc')
                            ->get(['id', 'title', 'slug', 'menu_order']);
            } else {
                // TEMPORARY: Return all pages with default menu_order
                $pages = Page::select('id', 'title', 'slug')
                            ->get()
                            ->map(function($page) {
                                return [
                                    'id' => $page->id,
                                    'title' => $page->title,
                                    'slug' => $page->slug,
                                    'menu_order' => 0
                                ];
                            });
            }

            return response()->json([
                'success' => true,
                'data' => $pages
            ]);
        } catch (\Exception $e) {
            // If error, return empty array
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    }

    /**
     * Get published pages for public access
     */
    public function publicPages()
    {
        try {
            // Check if published column exists
            if (Schema::hasColumn('pages', 'published')) {
                $pages = Page::where('published', true)
                            ->orderBy('created_at', 'desc')
                            ->get(['id', 'title', 'slug', 'created_at']);
            } else {
                // TEMPORARY: Return all pages
                $pages = Page::select('id', 'title', 'slug', 'created_at')
                            ->latest()
                            ->get();
            }

            return response()->json([
                'success' => true,
                'data' => $pages
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }
    }

    /**
     * Toggle page published status
     */
    public function togglePublish(Page $page)
    {
        $this->authorize('update', $page);

        try {
            // Check if published column exists
            if (Schema::hasColumn('pages', 'published')) {
                $page->update([
                    'published' => !$page->published
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Page status updated successfully',
                    'published' => $page->published
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Published column does not exist yet. Please run migration first.'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating page status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Toggle page menu visibility
     */
    public function toggleMenuVisibility(Page $page)
    {
        $this->authorize('update', $page);

        try {
            // Check if show_in_menu column exists
            if (Schema::hasColumn('pages', 'show_in_menu')) {
                $page->update([
                    'show_in_menu' => !$page->show_in_menu
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Menu visibility updated successfully',
                    'show_in_menu' => $page->show_in_menu
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Menu visibility column does not exist yet. Please run migration first.'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating menu visibility: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update page menu order
     */
    public function updateMenuOrder(Request $request, Page $page)
    {
        $this->authorize('update', $page);

        try {
            // Check if menu_order column exists
            if (Schema::hasColumn('pages', 'menu_order')) {
                $request->validate([
                    'menu_order' => 'required|integer|min:0'
                ]);

                $page->update([
                    'menu_order' => $request->menu_order
                ]);

                return response()->json([
                    'success' => true,
                    'message' => 'Menu order updated successfully'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Menu order column does not exist yet. Please run migration first.'
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating menu order: ' . $e->getMessage()
            ], 500);
        }
    }
}

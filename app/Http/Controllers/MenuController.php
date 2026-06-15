<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin.auth']);
    }

    
    // List all menus (for index page and dashboard widget)
    public function index(Request $request)
    {
        $menus = Menu::withCount('menuItems')->with('page:id,title,slug')->get();
        
        // If request is from dashboard widget
        if ($request->has('dashboard')) {
            return response()->json([
                'menus' => $menus->map(function ($menu) {
                    return [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'slug' => $menu->slug,
                        'kind' => $menu->kind,
                        'scope' => $menu->scope,
                        'page' => $menu->page?->only(['id', 'title', 'slug']),
                        'is_default' => (bool) $menu->is_default,
                        'item_count' => $menu->items_count,
                        'created_at' => $menu->created_at,
                    ];
                }),
            ]);
        }
        
        return view('admin.menus.index', compact('menus'));
    }
    
    // Show form to create new menu
    public function create()
    {
        return view('admin.menus.create', [
            'pages' => Page::orderBy('title')->get(['id', 'title', 'slug']),
            'menuItems' => [],
        ]);
    }
    
    // Store new menu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'kind' => 'required|in:navigation,breadcrumb',
            'scope' => 'required|in:static,dynamic',
            'page_id' => 'nullable|integer|exists:pages,id|required_if:scope,dynamic',
            'is_default' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['created_by'] = auth()->id();

        if ($validated['scope'] === 'static') {
            $validated['page_id'] = null;
        }

        if ($request->boolean('is_default')) {
            Menu::where('kind', $validated['kind'])->where('is_default', true)->update(['is_default' => false]);
        }

        $menu = Menu::create($validated);

        if ($request->filled('items')) {
            $this->syncMenuItems($menu, json_decode($request->input('items'), true) ?? []);
        }
        
        return redirect()->route('admin.menus.edit', $menu)
            ->with('success', 'Menu created successfully!');
    }
    
    // Show form to edit menu (Nav Bar Builder)
    public function edit(Menu $menu)
    {
        $menu->load(['menuItems' => function ($query) {
            $query->orderBy('sort_order');
        }, 'page']);
        
        // Build tree structure
        $menuItems = $this->buildTree($menu->menuItems);
        
        return view('admin.menus.create', [
            'menu' => $menu,
            'menuItems' => $menuItems,
            'pages' => Page::orderBy('title')->get(['id', 'title', 'slug']),
        ]);
    }
    
    // Update menu
    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'kind' => 'required|in:navigation,breadcrumb',
            'scope' => 'required|in:static,dynamic',
            'page_id' => 'nullable|integer|exists:pages,id|required_if:scope,dynamic',
            'is_default' => 'boolean',
        ]);

        if ($validated['scope'] === 'static') {
            $validated['page_id'] = null;
        }

        if ($request->boolean('is_default')) {
            Menu::where('kind', $validated['kind'])->where('is_default', true)->where('id', '!=', $menu->id)
                ->update(['is_default' => false]);
        }

        $menu->update($validated);
        
        // Update menu items if provided
        if ($request->has('items')) {
            $this->syncMenuItems($menu, json_decode($request->items, true) ?? []);
        }
        
        return redirect()->route('admin.menus.edit', $menu)
            ->with('success', 'Menu updated successfully!');
    }
    
    // Delete menu
    public function destroy(Menu $menu)
    {
        $menu->delete();
        return response()->json(['message' => 'Menu deleted successfully']);
    }
    
    // Set a menu as default
    public function setDefault(Menu $menu)
    {
        Menu::where('kind', $menu->kind)->where('is_default', true)->update(['is_default' => false]);
        $menu->update(['is_default' => true]);
        
        if (request()->wantsJson()) {
            return response()->json(['message' => 'Default menu updated']);
        }
        
        return back()->with('success', 'Default menu updated');
    }
    
    // Build hierarchical tree from flat items
    private function buildTree($items, $parentId = null)
    {
        $tree = [];
        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $children = $this->buildTree($items, $item->id);
                if ($children) {
                    $item->children = $children;
                }
                $tree[] = $item;
            }
        }
        return $tree;
    }
    
    // Sync menu items from JSON structure
    private function syncMenuItems(Menu $menu, array $items, $parentId = null, &$sortOrder = 0)
    {
        $existingIds = [];
        
        foreach ($items as $itemData) {
            $sortOrder++;
            
            // Handle new page creation if needed
            $pageId = $itemData['page_id'] ?? null;
            if (empty($pageId) && !empty($itemData['new_page_name'])) {
                // Auto-create page logic (can be expanded)
                $pageId = null;
            }
            
            $menuItem = null;
            $itemId = $itemData['id'] ?? null;
            $payload = [
                'menu_id' => $menu->id,
                'parent_id' => $parentId,
                'title' => $itemData['label'],
                'label' => $itemData['label'],
                'url' => $itemData['url'] ?? null,
                'page_id' => $pageId,
                'order' => $sortOrder,
                'sort_order' => $sortOrder,
            ];

            if (is_numeric($itemId)) {
                $existingItem = MenuItem::whereKey((int) $itemId)
                    ->where('menu_id', $menu->id)
                    ->first();

                if ($existingItem) {
                    $existingItem->update($payload);
                    $menuItem = $existingItem;
                }
            }

            if (! $menuItem) {
                $menuItem = MenuItem::create($payload);
            }
            
            $existingIds[] = $menuItem->id;
            
            // Process children recursively
            if (!empty($itemData['children'])) {
                $this->syncMenuItems($menu, $itemData['children'], $menuItem->id, $sortOrder);
            }
        }
        
        // Delete items that are no longer present
        MenuItem::where('menu_id', $menu->id)
            ->where('parent_id', $parentId)
            ->whereNotIn('id', $existingIds)
            ->delete();
    }
}

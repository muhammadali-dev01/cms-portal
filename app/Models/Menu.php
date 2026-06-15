<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'kind',
        'scope',
        'page_id',
        'is_default',
        'created_by',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order', 'asc');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function scopeNavigation($query)
    {
        return $query->where('kind', 'navigation');
    }

    public function scopeBreadcrumb($query)
    {
        return $query->where('kind', 'breadcrumb');
    }

    public function scopeStatic($query)
    {
        return $query->where('scope', 'static');
    }

    public function scopeDynamic($query)
    {
        return $query->where('scope', 'dynamic');
    }

    public function scopeForPage($query, ?int $pageId)
    {
        return $pageId ? $query->where('page_id', $pageId) : $query;
    }

    public function scopeDefaultKind($query, string $kind = 'navigation')
    {
        return $query->where('kind', $kind)->where('is_default', true);
    }

    public static function resolveForPage(?Page $page, string $kind = 'navigation'): ?self
    {
        $baseQuery = static::query()->where('kind', $kind);

        if ($page) {
            $dynamic = (clone $baseQuery)
                ->dynamic()
                ->where('page_id', $page->id)
                ->first();

            if ($dynamic) {
                return $dynamic;
            }
        }

        return (clone $baseQuery)
            ->static()
            ->where('is_default', true)
            ->first()
            ?? (clone $baseQuery)->static()->first();
    }

    public function topLevelItems()
    {
        return $this->menuItems()
            ->whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->orderBy('sort_order', 'asc');
            }])
            ->orderBy('sort_order', 'asc');
    }

    public function renderNavigation(?Page $currentPage = null): string
    {
        $items = $this->topLevelItems()->get();

        if ($items->isEmpty()) {
            return '';
        }

        return $this->renderMenuItems($items, $currentPage);
    }

    public function renderBreadcrumbs(?Page $currentPage = null): string
    {
        $items = $this->topLevelItems()->get();

        if ($items->isEmpty()) {
            return '';
        }

        $trail = $currentPage
            ? $this->findTrailForPage($items, (int) $currentPage->id)
            : $items->values()->all();

        if ($trail === []) {
            return '';
        }

        $html = '<nav aria-label="Breadcrumb" class="w-full">';
        $html .= '<ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">';

        foreach ($trail as $index => $item) {
            $isLast = $index === array_key_last($trail);
            $label = e($item->label ?? $item->title ?? 'Menu Item');
            $url = $item->url ?: ($item->page?->slug ? route('public.page', $item->page->slug) : '#');

            $html .= '<li class="flex items-center gap-2">';
            if ($index > 0) {
                $html .= '<span class="text-slate-300">/</span>';
            }

            if (! $isLast && $url !== '#') {
                $html .= '<a href="'.e($url).'" class="hover:text-slate-900 transition">'.$label.'</a>';
            } else {
                $html .= '<span class="font-medium text-slate-700">'.$label.'</span>';
            }

            $html .= '</li>';
        }

        $html .= '</ol></nav>';

        return $html;
    }

    public function render(): string
    {
        return $this->renderNavigation();
    }

    protected function renderMenuItems($items, ?Page $currentPage = null, int $depth = 0): string
    {
        if ($items->isEmpty()) {
            return '';
        }

        $isBreadcrumb = $this->kind === 'breadcrumb';
        $wrapperClass = $isBreadcrumb
            ? 'flex flex-wrap items-center gap-2'
            : ($depth === 0 ? 'flex flex-wrap items-center gap-1' : 'ml-4 mt-2 space-y-1');

        $html = $isBreadcrumb ? '<ol class="'.$wrapperClass.'">' : '<ul class="'.$wrapperClass.'">';

        foreach ($items as $item) {
            $hasChildren = $item->children->isNotEmpty();

            $itemUrl = $item->url ?: ($item->page?->slug ? route('public.page', $item->page->slug) : '#');
            $isActive = $currentPage && $item->page_id && (int) $item->page_id === (int) $currentPage->id;

            $html .= '<li class="relative">';
            $html .= '<a href="'.e($itemUrl).'" class="'.($isBreadcrumb
                ? 'inline-flex items-center rounded-full px-3 py-1 text-slate-600 hover:text-slate-900'
                : 'block rounded-full px-4 py-2 text-slate-700 transition hover:bg-slate-100').($isActive ? ' bg-slate-900 text-white hover:bg-slate-900 hover:text-white' : '').'">';
            $html .= e($item->label ?? $item->title ?? 'Menu Item');
            $html .= '</a>';

            if ($hasChildren) {
                $html .= $this->renderMenuItems($item->children, $currentPage, $depth + 1);
            }

            $html .= '</li>';
        }

        $html .= $isBreadcrumb ? '</ol>' : '</ul>';

        return $html;
    }

    /**
     * Find the breadcrumb trail for a page by walking the nested menu tree.
     *
     * @return array<int, \App\Models\MenuItem>
     */
    protected function findTrailForPage($items, int $pageId, array $trail = []): array
    {
        foreach ($items as $item) {
            $nextTrail = [...$trail, $item];

            if ($item->page_id && (int) $item->page_id === $pageId) {
                return $nextTrail;
            }

            if ($item->children->isNotEmpty()) {
                $found = $this->findTrailForPage($item->children, $pageId, $nextTrail);

                if ($found !== []) {
                    return $found;
                }
            }
        }

        return [];
    }
}

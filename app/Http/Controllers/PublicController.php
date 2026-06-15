<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Post;
use App\Models\Menu;
use App\Models\Setting;
use App\Models\Theme;
use App\Support\CmsUrl;
use App\Support\Installation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicController extends Controller
{
    public function home(): RedirectResponse|View
    {
        if ($redirect = $this->redirectToInstaller()) {
            return $redirect;
        }

        $homePage = $this->resolveHomePage();
        $viewData = $this->publicViewData([
            'currentPage' => $homePage,
            'navigationMenu' => $this->resolveNavigationMenu($homePage),
            'breadcrumbMenu' => $this->resolveBreadcrumbMenu($homePage),
        ]);

        if ($homePage) {
            return view('public.page', array_merge($viewData, [
                'page' => $homePage,
            ]));
        }

        $pages = Cache::remember('public.home.pages', now()->addMinutes(5), function () {
            return Page::published()->orderBy('title')->get();
        });

        return view('public.home', array_merge($viewData, [
            'pages' => $pages,
        ]));
    }

    public function blog(): RedirectResponse|View
    {
        if ($redirect = $this->redirectToInstaller()) {
            return $redirect;
        }

        $postsPerPage = (int) Setting::getValue('posts_per_page', 10);

        $posts = Post::with('user', 'category')
            ->where('status', 'published')
            ->when(request('search'), function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('title', 'like', '%'.$search.'%')
                        ->orWhere('excerpt', 'like', '%'.$search.'%')
                        ->orWhere('content', 'like', '%'.$search.'%');
                });
            })
            ->orderByDesc('published_at')
            ->paginate(max($postsPerPage, 1));

        return view('public.blog', $this->publicViewData([
            'navigationMenu' => $this->resolveNavigationMenu(null),
            'breadcrumbMenu' => $this->resolveBreadcrumbMenu(null),
            'posts' => $posts,
        ]));
    }

    public function showPost($slug): RedirectResponse|View
    {
        if ($redirect = $this->redirectToInstaller()) {
            return $redirect;
        }

        $post = Post::with('user', 'category', 'tags')
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        return view('public.post', $this->publicViewData([
            'navigationMenu' => $this->resolveNavigationMenu(null),
            'breadcrumbMenu' => $this->resolveBreadcrumbMenu(null),
            'post' => $post,
        ]));
    }

    public function showPage($slug): RedirectResponse|View
    {
        if ($redirect = $this->redirectToInstaller()) {
            return $redirect;
        }

        $page = Page::published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.page', $this->publicViewData([
            'currentPage' => $page,
            'navigationMenu' => $this->resolveNavigationMenu($page),
            'breadcrumbMenu' => $this->resolveBreadcrumbMenu($page),
            'page' => $page,
        ]));
    }

    public function serveMedia(string $path): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    private function redirectToInstaller(): ?RedirectResponse
    {
        if (Installation::complete()) {
            return null;
        }

        return redirect()->to(CmsUrl::path(request(), 'install'));
    }

    protected function resolveHomePage(): ?Page
    {
        $homePageId = Setting::getValue('home_page_id');

        if ($homePageId) {
            $homePage = Page::published()->find($homePageId);
            if ($homePage) {
                return $homePage;
            }
        }

        return Page::published()
            ->where('slug', 'home')
            ->first();
    }

    protected function publicViewData(array $data = []): array
    {
        $settings = Setting::allCached();
        $activeTheme = Theme::getActive();
        $themeSettings = $activeTheme ? $activeTheme->settings : [];
        $homePageId = $settings['home_page_id'] ?? $this->resolveHomePage()?->id;
        $headerPageId = $settings['header_page_id'] ?? null;
        $footerPageId = $settings['footer_page_id'] ?? null;

        $excludedIds = array_filter([$homePageId, $headerPageId, $footerPageId]);

        return array_merge($data, [
            'siteName' => $settings['site_name'] ?? config('app.name', 'CMS Portal'),
            'siteDescription' => $settings['site_description'] ?? '',
            'currentPage' => $data['currentPage'] ?? null,
            'navigationMenu' => $data['navigationMenu'] ?? null,
            'breadcrumbMenu' => $data['breadcrumbMenu'] ?? null,
            'navigationPages' => Cache::remember(
                'public.navigation.pages.'.md5(implode('|', $excludedIds)),
                now()->addMinutes(5),
                function () use ($excludedIds) {
                    return Page::published()
                        ->when($excludedIds, fn ($query) => $query->whereNotIn('id', $excludedIds))
                        ->orderBy('title')
                        ->get();
                }
            ),
            'headerPage' => $headerPageId ? Cache::remember('public.header.page.'.$headerPageId, now()->addMinutes(5), fn () => Page::published()->find($headerPageId)) : null,
            'footerPage' => $footerPageId ? Cache::remember('public.footer.page.'.$footerPageId, now()->addMinutes(5), fn () => Page::published()->find($footerPageId)) : null,
            'activeTheme' => $activeTheme,
            'themeSettings' => $themeSettings,
        ]);
    }

    private function resolveNavigationMenu(?Page $page): ?Menu
    {
        return Menu::resolveForPage($page, 'navigation');
    }

    private function resolveBreadcrumbMenu(?Page $page): ?Menu
    {
        return Menu::resolveForPage($page, 'breadcrumb');
    }
}

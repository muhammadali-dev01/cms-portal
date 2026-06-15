<?php

namespace App\Http\Controllers;

use App\Support\Installation;
use App\Support\CmsUrl;
use App\Services\Installer\AdminUserCreator;
use App\Services\Installer\DatabaseInstaller;
use App\Services\Installer\DatabaseVerifier;
use App\Services\Installer\DefaultContentSeeder;
use App\Services\Installer\EnvironmentWriter;
use App\Services\Installer\InstallationLocker;
use App\Services\Installer\RequirementChecker;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class InstallController extends Controller
{
    public function __construct(
        private readonly RequirementChecker $requirementChecker,
        private readonly DatabaseVerifier $databaseVerifier,
        private readonly DatabaseInstaller $databaseInstaller,
        private readonly AdminUserCreator $adminUserCreator,
        private readonly DefaultContentSeeder $defaultContentSeeder,
        private readonly EnvironmentWriter $environmentWriter,
        private readonly InstallationLocker $installationLocker,
    ) {
    }

    public function index(): View|RedirectResponse
    {
        if (Installation::complete()) {
            return redirect()->to(CmsUrl::path(request(), 'login'));
        }

        return view('install.index', [
            'defaults' => config('installer.defaults'),
            'requirements' => $this->requirementChecker->checks(),
            'requirementsReady' => $this->requirementChecker->allPass(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (Installation::complete()) {
            return redirect()->to(CmsUrl::path($request, 'login'));
        }

        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'admin_name' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255'],
            'admin_password' => ['required', 'string', 'min:8', 'confirmed'],
            'db_connection' => ['required', 'in:mysql,mariadb'],
            'db_host' => ['required', 'string', 'max:255'],
            'db_port' => ['required', 'integer', 'between:1,65535'],
            'db_database' => ['required', 'string', 'max:255'],
            'db_username' => ['required', 'string', 'max:255'],
            'db_password' => ['nullable', 'string', 'max:255'],
            'create_database' => ['nullable', 'boolean'],
        ]);

        try {
            if (! $this->requirementChecker->allPass()) {
                return back()
                    ->withInput($request->except(['admin_password', 'admin_password_confirmation', 'db_password']))
                    ->withErrors([
                        'installer' => $this->requirementChecker->failureMessage(),
                    ]);
            }

            $this->databaseVerifier->verify($data);
            $this->environmentWriter->write($data, false);

            $connection = $this->databaseInstaller->configure($data);
            $this->databaseInstaller->migrate($connection);
            $this->databaseInstaller->assertRequiredTables($connection);

            $user = null;

            DB::transaction(function () use ($data, &$user) {
                $user = $this->adminUserCreator->create($data);
                $this->defaultContentSeeder->seed($user);
            });

            if (! $user) {
                throw new \RuntimeException('Unable to create the administrator account.');
            }

            $this->installationLocker->lock($data);

            auth()->login($user);

            return redirect()->to(CmsUrl::path($request, 'admin/dashboard'))->with('success', 'CMS installed successfully.');
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput($request->except(['admin_password', 'admin_password_confirmation', 'db_password']))
                ->withErrors([
                    'installer' => 'Installation failed. Please review the logs and try again.',
                ]);
        }
    }
}

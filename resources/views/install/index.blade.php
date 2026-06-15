@extends('install.layout')

@section('title', 'Install CMS Portal')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-950">Install CMS Portal</h1>
        <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-600">
            The installer will check your server, collect database details, create the first administrator, seed the defaults, and then lock itself.
        </p>
    </div>

    @include('install.requirements', ['requirements' => $requirements, 'requirementsReady' => $requirementsReady])

    @if ($errors->has('installer'))
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ $errors->first('installer') }}
        </div>
    @endif

    <form method="POST" action="{{ route('install.store') }}" class="space-y-8">
        @csrf

        <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Site</h2>
                <p class="mt-1 text-sm text-gray-500">Set the public-facing name and description for the fresh install.</p>
            </div>

            <div>
                <x-input-label for="site_name" value="Site Name" />
                <x-text-input id="site_name" name="site_name" type="text" class="mt-1 block w-full" :value="old('site_name', $defaults['site_name'])" required autofocus />
                <x-input-error :messages="$errors->get('site_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="site_description" value="Site Description" />
                <textarea id="site_description" name="site_description" rows="3" class="mt-1 block w-full rounded-xl border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('site_description', $defaults['site_description']) }}</textarea>
                <x-input-error :messages="$errors->get('site_description')" class="mt-2" />
            </div>
        </section>

        <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Database</h2>
                <p class="mt-1 text-sm text-gray-500">Choose your database connection and credentials.</p>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="db_connection" value="Type" />
                    <select id="db_connection" name="db_connection" class="mt-1 block w-full rounded-xl border-gray-300 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option value="mysql" @selected(old('db_connection', $defaults['database_connection']) === 'mysql')>MySQL</option>
                        <option value="mariadb" @selected(old('db_connection', $defaults['database_connection']) === 'mariadb')>MariaDB</option>
                    </select>
                    <x-input-error :messages="$errors->get('db_connection')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="db_database" value="Database Name" />
                    <x-text-input id="db_database" name="db_database" type="text" class="mt-1 block w-full" :value="old('db_database', 'cms_portal')" required />
                    <x-input-error :messages="$errors->get('db_database')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="db_host" value="Host" />
                    <x-text-input id="db_host" name="db_host" type="text" class="mt-1 block w-full" :value="old('db_host', $defaults['database_host'])" required />
                    <x-input-error :messages="$errors->get('db_host')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="db_port" value="Port" />
                    <x-text-input id="db_port" name="db_port" type="number" class="mt-1 block w-full" :value="old('db_port', $defaults['database_port'])" required />
                    <x-input-error :messages="$errors->get('db_port')" class="mt-2" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="db_username" value="Username" />
                    <x-text-input id="db_username" name="db_username" type="text" class="mt-1 block w-full" :value="old('db_username')" required />
                    <x-input-error :messages="$errors->get('db_username')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="db_password" value="Password" />
                    <x-text-input id="db_password" name="db_password" type="password" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('db_password')" class="mt-2" />
                </div>
            </div>

            <label class="flex items-start gap-2 text-sm text-gray-600">
                <input type="checkbox" name="create_database" value="1" class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" @checked(old('create_database', true))>
                <span>Create the database if it does not already exist.</span>
            </label>
        </section>

        <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Administrator</h2>
                <p class="mt-1 text-sm text-gray-500">This account will be created as the first admin user.</p>
            </div>

            <div>
                <x-input-label for="admin_name" value="Name" />
                <x-text-input id="admin_name" name="admin_name" type="text" class="mt-1 block w-full" :value="old('admin_name')" required />
                <x-input-error :messages="$errors->get('admin_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="admin_email" value="Email" />
                <x-text-input id="admin_email" name="admin_email" type="email" class="mt-1 block w-full" :value="old('admin_email')" required />
                <x-input-error :messages="$errors->get('admin_email')" class="mt-2" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="admin_password" value="Password" />
                    <x-text-input id="admin_password" name="admin_password" type="password" class="mt-1 block w-full" required />
                    <x-input-error :messages="$errors->get('admin_password')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="admin_password_confirmation" value="Confirm Password" />
                    <x-text-input id="admin_password_confirmation" name="admin_password_confirmation" type="password" class="mt-1 block w-full" required />
                </div>
            </div>
        </section>

        <div class="flex justify-end">
            <x-primary-button :disabled="! $requirementsReady">
                Install CMS
            </x-primary-button>
        </div>
    </form>
@endsection

<nav aria-label="CMS navigation" class="space-y-6">
    <div>
        <p class="mb-2 px-3 text-xs font-semibold tracking-widest text-sea-mist/75 uppercase">Workspace</p>
        <a href="{{ route('cms.dashboard') }}" @if (request()->routeIs('cms.dashboard')) aria-current="page" @endif
            @class([
                'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-mist',
                'bg-sea-mist text-sea-navy' => request()->routeIs('cms.dashboard'),
                'text-sea-mist hover:bg-white/10' => ! request()->routeIs('cms.dashboard'),
            ])>
            <x-cms.icon name="dashboard" /> Dashboard
        </a>
        <a href="{{ route('cms.modules.index') }}" @if (request()->routeIs('cms.modules.*')) aria-current="page" @endif
            @class([
                'mt-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-mist',
                'bg-sea-mist text-sea-navy' => request()->routeIs('cms.modules.*'),
                'text-sea-mist hover:bg-white/10' => ! request()->routeIs('cms.modules.*'),
            ])>
            <x-cms.icon name="document" /> Modules
        </a>
    </div>
    @can('manage-users')
        <div>
            <p class="mb-2 px-3 text-xs font-semibold tracking-widest text-sea-mist/75 uppercase">Administration</p>
            <a href="{{ route('cms.users.index') }}" @if (request()->routeIs('cms.users.*')) aria-current="page" @endif
                @class([
                    'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-mist',
                    'bg-sea-mist text-sea-navy' => request()->routeIs('cms.users.*'),
                    'text-sea-mist hover:bg-white/10' => ! request()->routeIs('cms.users.*'),
                ])>
                <x-cms.icon name="users" /> Users
            </a>
        </div>
    @endcan
</nav>

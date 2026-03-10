<aside class="w-72 fixed h-100 bg-sidebar-dark text-slate-400 flex flex-col border-r border-slate-800">

    <div class="p-6 flex items-center gap-3 border-b border-slate-800 mx-4">

        <div>
            <h1 class="text-white font-bold text-lg">Super Admin</h1>
        </div>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2">

        <div class="{{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white rounded-xl' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-white">
                <span class="material-symbols-outlined">Dashboard</span>
                Dashboard
            </a>
        </div>
        <div class="{{ request()->routeIs('admin.categories.index') ? 'bg-primary text-white rounded-xl' : '' }}">
            <a href="{{ route('admin.categories.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white">
                <span class="material-symbols-outlined">Category</span>
                Category
            </a>
        </div>
        <div class="{{ request()->routeIs('admin.article.index') ? 'bg-primary text-white rounded-xl' : '' }}">
            <a href="{{ route('admin.article.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white">
                <span class="material-symbols-outlined">Article</span>
                Article
            </a>
        </div>
        <div class="{{ request()->routeIs('admin.tag.index') ? 'bg-primary text-white rounded-xl' : '' }}">
            <a href="{{ route('admin.tag.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white">
                <span class="material-symbols-outlined">tag</span>
                Tag
            </a>
        </div>
        <div class="{{ request()->routeIs('admin.user.index') ? 'bg-primary text-white rounded-xl' : '' }}">
            <a href="{{ route('admin.user.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-800 hover:text-white">
                <span class="material-symbols-outlined">person</span>
                User
            </a>
        </div>

    </nav>

    <div class="p-6 border-t border-slate-800">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-3 text-slate-400 hover:text-white">
                <span class="material-symbols-outlined">logout</span>
                Logout
            </button>
        </form>

    </div>

</aside>
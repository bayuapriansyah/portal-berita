<header
    class="h-20 flex items-center justify-between px-8 bg-white dark:bg-background-dark border-b border-slate-200 dark:border-slate-800">

    <div class="relative w-96">

        <span
            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
            search
        </span>

        <input
            type="text"
            placeholder="Search..."
            class="w-full pl-10 pr-4 py-2 bg-slate-100 dark:bg-slate-800 rounded-lg text-sm">

    </div>

    <div class="flex items-center gap-4">

        <div class="flex items-center gap-3">

            <div class="text-right">
                <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500">{{ auth()->user()->role }}</p>
            </div>

            <div class="size-10 rounded-full bg-blue-500">
                <img src="https://img.freepik.com/vektor-premium/ikon-profil-pengguna-dalam-lingkaran_1256048-12499.jpg?semt=ais_rp_progressive&w=740&q=80" alt="">
            </div>

        </div>

    </div>

</header>
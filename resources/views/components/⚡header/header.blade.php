<div
    class="fixed inset-x-0 top-0 z-50 transition-all duration-300"
    x-data="{ scrolled: false, updateScroll() { this.scrolled = window.scrollY >= window.innerHeight / 2 } }"
    x-init="updateScroll()"
    @scroll.window="updateScroll()"
    @resize.window="updateScroll()"
    :class="scrolled ? 'bg-white shadow-lg' : 'bg-transparent lg:shadow-none shadow-sm'">
    <div class="sm:flex flex-row justify-between items-center hidden bg-primary p-1">
        <div class="text-xs">
            <p class="text-white">Welcome to our website!</p>
        </div>
        <div class="text-xs">
            <p class="text-white">Contact us: info@example.com</p>
        </div>
    </div>
    <div class="navbar w-full max-w-7xl mx-auto">
        <div class="navbar-start" :class="scrolled ? 'text-primary' : ''">
            <a class="text-xl font-bold">daisyUI</a>
        </div>
        <div class="navbar-end hidden lg:flex">
            <ul class="menu menu-horizontal px-1">
                <li><a>Item 1</a></li>
                <li>
                    <details>
                        <summary>Parent</summary>
                        <ul class="p-2 bg-base-100 w-40 z-1">
                            <li><a>Submenu 1</a></li>
                            <li><a>Submenu 2</a></li>
                        </ul>
                    </details>
                </li>
                <li><a>Item 3</a></li>
            </ul>
        </div>

        <div class="drawer drawer-end navbar-end lg:hidden">
            <input id="my-drawer-5" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content">
                <!-- Page content here -->
                <label for="my-drawer-5" class="drawer-button" :class="scrolled ? 'text-primary' : ''">
                    <i class="fa-solid fa-bars text-xl hover:cursor-pointer hover:scale-110"></i>
                </label>
            </div>
            <div class="drawer-side">
                <label for="my-drawer-5" aria-label="close sidebar" class="drawer-overlay"></label>
                <ul class="menu bg-base-200 min-h-full w-80 p-4">
                    <!-- Sidebar content here -->
                    <li><a>Sidebar Item 1</a></li>
                    <li><a>Sidebar Item 2</a></li>
                </ul>
            </div>
        </div>
        <button
            type="button"
            class="btn btn-accent w-8 rounded-full btn-sm fixed bottom-4 right-4"
            aria-label="Back to top"
            x-show="scrolled"
            style="display: none"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })">
            <i class="fas fa-angles-up" aria-hidden="true"></i>
        </button>
    </div>
</div>
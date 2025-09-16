<style>
    :root {
        --bg-light: #F9FAFB;
        --text-primary: #374151;
        --text-secondary: #6B7280;
        --accent-bg: #E5E7EB;
        --active-bg: #E5F3FF;
        --active-border: #D1E9FF;
        --active-text: #1E40AF;
        --badge-bg: #3B82F6;
        --badge-text: #FFFFFF;
        --icon-stroke: #4B5563;
        --border-color: #D1D5DB;
        --white: #FFFFFF;
    }

    body {
        background-color: var(--bg-light);
        font-family: 'Inter', sans-serif;
    }

    .sidebar {
        width: 280px;
        height: 100vh;
        background-color: var(--white);
        padding: 24px 16px;
        display: flex;
        flex-direction: column;
        gap: 24px;
        border-right: 1px solid var(--border-color);
    }

    .profile-card {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background-color: var(--bg-light);
        border-radius: 12px;
        cursor: pointer;
        transition: background-color 0.2s ease;
        text-decoration: none;
    }

    .profile-card:hover {
        background-color: var(--accent-bg);
    }

    .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #CBD5E1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--text-primary);
        font-weight: 600;
        flex-shrink: 0;
    }

    .profile-info {
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .profile-name {
        font-weight: 600;
        color: var(--text-primary);
    }

    .profile-email {
        font-size: 0.875rem;
        color: var(--text-secondary);
    }

    .menu-list {
        list-style: none;
        padding: 0;
        margin: 0;
        /* flex-grow: 1; <-- DIHAPUS DARI SINI */
    }

    .menu-item {
        margin-bottom: 8px;
    }

    .menu-link {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s ease, color 0.2s ease;
        border-radius: 8px;
    }

    .menu-link.active {
        background-color: var(--active-bg);
        color: var(--active-text);
        font-weight: 600;
    }

    .menu-link.active svg {
        stroke: var(--active-text);
    }

    .menu-link:not(.active):hover {
        background-color: var(--accent-bg);
        color: var(--text-primary);
    }

    .menu-link:not(.active):hover svg {
        stroke: var(--text-primary);
    }

    .menu-link svg {
        width: 20px;
        height: 20px;
        stroke: var(--icon-stroke);
        stroke-width: 1.5;
        flex-shrink: 0;
    }

    /* == PERUBAHAN DI SINI == */
    .logout-form {
        margin-top: auto;
        /* Mendorong elemen ini ke bawah */
        margin-bottom: 36px;
        /* Memberi jarak 16px dari dasar */
    }

    .logout-form a {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 12px 16px;
        color: var(--text-secondary);
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s ease, color 0.2s ease;
        border-radius: 8px;
        width: 100%;
        box-sizing: border-box;
    }

    .logout-form a:hover {
        background-color: var(--accent-bg);
        color: var(--text-primary);
    }

    .logout-form a:hover svg {
        stroke: var(--text-primary);
    }
</style>

<aside class="sidebar">
    <a href="/profile" class="profile-card">
        <div class="avatar">{{ substr(Auth::user()->name, 0, 1) }}</div>
        <div class="profile-info">
            <span class="profile-name">{{ Auth::user()->name }}</span>
            <span class="profile-email">{{ Auth::user()->email }}</span>
        </div>
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            width="20" height="20">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
        </svg>
    </a>

    <ul class="menu-list">
        <li class="menu-item">
            <a href="{{ route('dashboard') }}" class="menu-link {{ request()->is('dashboard*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                    <rect x="7" y="7" width="3" height="9"></rect>
                    <rect x="14" y="7" width="3" height="5"></rect>
                </svg>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="menu-item">
            <a href="{{ route('production-orders.index') }}"
                class="menu-link {{ request()->is('production-orders*') ? 'active' : '' }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="12" y1="13" x2="12" y2="19"></line>
                    <line x1="15" y1="16" x2="9" y2="16"></line>
                </svg>
                <span>Manajemen Data</span>
            </a>
        </li>
    </ul>

    <div class="logout-form">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Logout</span>
            </a>
        </form>
    </div>
</aside>
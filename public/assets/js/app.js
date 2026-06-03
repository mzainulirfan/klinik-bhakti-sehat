const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
const sidebar = document.querySelector('[data-sidebar]');

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
        sidebar.classList.toggle('is-open');
    });
}

const accountMenu = document.querySelector('[data-account-menu]');
const accountToggle = document.querySelector('[data-account-toggle]');
const accountDropdown = document.querySelector('[data-account-dropdown]');
const notificationMenu = document.querySelector('[data-notification-menu]');
const notificationToggle = document.querySelector('[data-notification-toggle]');
const notificationDropdown = document.querySelector('[data-notification-dropdown]');
const notificationBadge = document.querySelector('[data-notification-badge]');
const notificationList = document.querySelector('[data-notification-list]');
const notificationSummary = document.querySelector('[data-notification-summary]');
const notificationAction = document.querySelector('[data-notification-action]');

if (accountMenu && accountToggle && accountDropdown) {
    accountToggle.addEventListener('click', () => {
        const isOpen = !accountDropdown.classList.contains('hidden');
        accountDropdown.classList.toggle('hidden', isOpen);
        accountToggle.setAttribute('aria-expanded', String(!isOpen));

        if (notificationDropdown && !isOpen) {
            notificationDropdown.classList.add('hidden');
            notificationToggle?.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('click', (event) => {
        if (!accountMenu.contains(event.target)) {
            accountDropdown.classList.add('hidden');
            accountToggle.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            accountDropdown.classList.add('hidden');
            accountToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

function escapeHtml(value) {
    const div = document.createElement('div');
    div.textContent = value ?? '';
    return div.innerHTML;
}

function formatNotificationTime(value) {
    if (!value) return '';
    const date = new Date(String(value).replace(' ', 'T'));
    if (Number.isNaN(date.getTime())) return value;

    return date.toLocaleString('id-ID', {
        day: '2-digit',
        month: 'short',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function renderNotifications(data) {
    if (!notificationBadge || !notificationList || !notificationSummary) return;

    const count = Number(data?.count || 0);
    const items = Array.isArray(data?.items) ? data.items : [];

    if (count > 0) {
        notificationBadge.textContent = count > 99 ? '99+' : String(count);
        notificationBadge.classList.remove('hidden');
        notificationSummary.textContent = `${count} notifikasi membutuhkan perhatian.`;
        notificationAction?.classList.remove('hidden');
    } else {
        notificationBadge.classList.add('hidden');
        notificationSummary.textContent = 'Tidak ada notifikasi baru.';
        notificationAction?.classList.add('hidden');
    }

    if (items.length === 0) {
        notificationList.innerHTML = `
            <div class="px-4 py-8 text-center text-sm text-gray-500">
                <i class="bx bx-bell-off mb-2 block text-2xl text-gray-300"></i>
                Belum ada notifikasi.
            </div>
        `;
        return;
    }

    notificationList.innerHTML = items.map((item) => {
        const iconClass = item.type === 'password_reset_canceled' ? 'bx-x-circle' : 'bx-key';
        const iconTone = item.type === 'password_reset_canceled' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-950 text-white';

        return `
        <a href="${escapeHtml(item.url || '#')}" class="flex gap-3 border-b border-gray-100 px-4 py-3 text-left transition last:border-b-0 hover:bg-gray-50">
            <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-lg ${iconTone}">
                <i class="bx ${iconClass} text-lg"></i>
            </span>
            <span class="min-w-0 flex-1">
                <span class="block text-sm font-semibold text-gray-950">${escapeHtml(item.title)}</span>
                <span class="mt-0.5 block text-xs leading-5 text-gray-500">${escapeHtml(item.message)}</span>
                <span class="mt-1 block text-[11px] font-medium text-gray-400">${escapeHtml(formatNotificationTime(item.time))}</span>
            </span>
        </a>
    `;
    }).join('');
}

async function fetchNotifications() {
    if (!notificationMenu) return;

    try {
        const response = await fetch('/notifications', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) return;
        renderNotifications(await response.json());
    } catch (error) {
        // Abaikan error polling agar UI utama tetap tenang.
    }
}

if (notificationMenu && notificationToggle && notificationDropdown) {
    notificationToggle.addEventListener('click', () => {
        const isOpen = !notificationDropdown.classList.contains('hidden');
        notificationDropdown.classList.toggle('hidden', isOpen);
        notificationToggle.setAttribute('aria-expanded', String(!isOpen));

        if (accountDropdown && !isOpen) {
            accountDropdown.classList.add('hidden');
            accountToggle?.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('click', (event) => {
        if (!notificationMenu.contains(event.target)) {
            notificationDropdown.classList.add('hidden');
            notificationToggle.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            notificationDropdown.classList.add('hidden');
            notificationToggle.setAttribute('aria-expanded', 'false');
        }
    });

    fetchNotifications();
    window.setInterval(fetchNotifications, 20000);
}

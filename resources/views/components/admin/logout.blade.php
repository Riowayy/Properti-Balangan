<form method="POST" action="{{ route('logout') }}" class="admin-logout">
    @csrf
    <x-button type="submit" label="Keluar" icon="o-arrow-right-start-on-rectangle" class="btn-ghost" aria-label="Keluar" />
</form>

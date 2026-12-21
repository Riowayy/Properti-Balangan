<script>
    (() => {
        const currentTheme = () => localStorage.getItem('mary-theme') === '"dark"' ? 'dark' : 'light';
        const theme = currentTheme();
        localStorage.setItem('mary-theme', JSON.stringify(theme));
        localStorage.setItem('mary-class', JSON.stringify(theme));
        document.documentElement.dataset.theme = theme;
        document.addEventListener('livewire:navigated', () => {
            document.documentElement.dataset.theme = currentTheme();
        });
    })();
</script>
@fonts('plus-jakarta-sans')

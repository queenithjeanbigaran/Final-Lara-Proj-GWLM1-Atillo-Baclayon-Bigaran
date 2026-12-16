<script>
    try {
        const savedTheme = localStorage.getItem('shelfwise-theme');
        document.documentElement.dataset.theme = savedTheme === 'light' || savedTheme === 'dark'
            ? savedTheme
            : (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    } catch {
        document.documentElement.dataset.theme = matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
</script>

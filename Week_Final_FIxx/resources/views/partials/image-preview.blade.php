<script>
    (function () {
        const input = document.getElementById('image');
        const preview = document.getElementById('image-preview');
        const name = document.getElementById('image-name');
        if (!input) return;

        input.addEventListener('change', function () {
            const file = input.files[0];

            if (!file) {
                preview.classList.add('hidden');
                name.classList.add('hidden');
                return;
            }

            name.textContent = file.name;
            name.classList.remove('hidden');
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
        });
    })();
</script>

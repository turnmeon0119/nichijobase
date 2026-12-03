<script>
    (() => {
        const maxImageBytes = 10 * 1024 * 1024;
        const allowedImageTypes = ['image/jpeg', 'image/png', 'image/webp'];

        document.addEventListener('change', (event) => {
            const input = event.target;

            if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.files?.length) {
                return;
            }

            const file = input.files[0];

            if (!allowedImageTypes.includes(file.type)) {
                input.value = '';
                window.alert('JPEG・PNG・WebP形式の画像を選択してください。');
                return;
            }

            if (file.size > maxImageBytes) {
                input.value = '';
                window.alert('画像は1枚10MB以内にしてください。');
            }
        });
    })();
</script>

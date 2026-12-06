<script>
    (() => {
        const maxImageBytes = 10 * 1024 * 1024;
        const allowedImageTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/heic',
            'image/heif',
            'image/heic-sequence',
            'image/heif-sequence',
        ];
        const allowedImageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'heic', 'heif'];

        document.addEventListener('change', (event) => {
            const input = event.target;

            if (!(input instanceof HTMLInputElement) || input.type !== 'file' || !input.files?.length) {
                return;
            }

            const file = input.files[0];

            const extension = file.name.split('.').pop()?.toLowerCase() ?? '';
            const hasAllowedType = allowedImageTypes.includes(file.type.toLowerCase());
            const hasAllowedExtension = allowedImageExtensions.includes(extension);

            if (!hasAllowedType && !hasAllowedExtension) {
                input.value = '';
                window.alert('JPEG・PNG・WebP・HEIC・HEIF形式の画像を選択してください。');
                return;
            }

            if (file.size > maxImageBytes) {
                input.value = '';
                window.alert('画像は1枚10MB以内にしてください。');
            }
        });
    })();
</script>

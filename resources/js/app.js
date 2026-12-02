document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-comment-toggle]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();

            const id = button.dataset.commentToggle;
            const panel = document.getElementById(`comments-${id}`);

            if (!panel) {
                return;
            }

            const isHidden = panel.classList.toggle('hidden');
            button.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    });

    document.querySelectorAll('[data-comment-edit-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.commentEditToggle;

            document.getElementById(`comment-view-${id}`)?.classList.toggle('hidden');
            document.getElementById(`comment-edit-${id}`)?.classList.toggle('hidden');
        });
    });

    document.querySelectorAll('[data-comment-edit-cancel]').forEach((button) => {
        button.addEventListener('click', () => {
            const id = button.dataset.commentEditCancel;

            document.getElementById(`comment-view-${id}`)?.classList.remove('hidden');
            document.getElementById(`comment-edit-${id}`)?.classList.add('hidden');
        });
    });

    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.querySelector('[data-image-preview]');

    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files?.[0];

            if (!file) {
                imagePreview.src = '';
                imagePreview.classList.add('hidden');
                return;
            }

            imagePreview.src = URL.createObjectURL(file);
            imagePreview.classList.remove('hidden');
        });
    }

    document.querySelectorAll('[data-flash]').forEach((flash) => {
        window.setTimeout(() => {
            flash.style.opacity = '0';
            flash.style.transform = 'translateY(-6px)';

            window.setTimeout(() => flash.remove(), 500);
        }, 4500);
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('[data-task-form]');

    forms.forEach(function (form) {
        const titleInput = form.querySelector('[name="title"]');

        const characterCount = form.querySelector(
            '#titleCharacterCount'
        );

        const submitButton = form.querySelector(
            '[data-submit-button]'
        );

        let isSubmitting = false;

        // Update the title character counter.
        function updateCharacterCount() {
            if (!titleInput || !characterCount) {
                return;
            }

            const currentLength = titleInput.value.length;
            const maximumLength = titleInput.maxLength;

            characterCount.textContent =
                `${currentLength}/${maximumLength}`;

            characterCount.classList.toggle(
                'character-count-warning',
                currentLength >= maximumLength * 0.9
            );

            characterCount.classList.toggle(
                'character-count-limit',
                currentLength >= maximumLength
            );
        }

        // Initialize the counter using the existing input.
        updateCharacterCount();

        // Update the counter whenever the title changes.
        if (titleInput) {
            titleInput.addEventListener(
                'input',
                updateCharacterCount
            );
        }

        // Prevent accidental duplicate submissions.
        form.addEventListener('submit', function (event) {
            if (isSubmitting) {
                event.preventDefault();
                return;
            }

            isSubmitting = true;

            if (submitButton) {
                submitButton.disabled = true;

                submitButton.textContent =
                    submitButton.dataset.loadingText ||
                    'Submitting...';
            }
        });

        // Restore the button when returning through browser history.
        const originalButtonText = submitButton
            ? submitButton.textContent.trim()
            : '';

        window.addEventListener('pageshow', function () {
            isSubmitting = false;

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }

            updateCharacterCount();
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('select[data-filter-by-side]').forEach(parent => {
        const side = parent.form?.elements.namedItem('sides_id');
        if (!side) return;

        function filterParents() {
            for (const option of parent.options) {
                const unavailable = option.value !== '' && (!side.value || option.dataset.side !== side.value);
                option.disabled = unavailable;
                option.hidden = unavailable;
                if (unavailable && option.selected) parent.value = '';
            }
        }

        side.addEventListener('change', filterParents);
        filterParents();
    });
});

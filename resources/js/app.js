import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('#bookSearch');
    const bookCards = document.querySelectorAll('[data-book-card]');

    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const searchValue = searchInput.value.toLowerCase().trim();

            bookCards.forEach((card) => {
                const title = card.dataset.title || '';
                const author = card.dataset.author || '';
                const cardColumn = card.closest('.col-md-4');

                const matches =
                    title.includes(searchValue) ||
                    author.includes(searchValue);

                cardColumn.style.display = matches ? '' : 'none';
            });
        });
    }

    const returnForms = document.querySelectorAll('[data-confirm-return]');

    returnForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const confirmed = confirm('Czy na pewno chcesz zwrócić tę książkę?');

            if (!confirmed) {
                event.preventDefault();
            }
        });
    });
});
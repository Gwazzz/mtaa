const search = document.getElementById('categorySearch');

if (search) {

    search.addEventListener('keyup', function () {

        const keyword = this.value.toLowerCase();

        document.querySelectorAll('.category-card').forEach(card => {

            const text = card.innerText.toLowerCase();

            card.parentElement.style.display =
                text.includes(keyword) ? '' : 'none';

        });

    });

}
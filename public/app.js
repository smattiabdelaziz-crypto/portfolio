const button = document.querySelector('.menu-toggle');
const navigation = document.querySelector('#navigation');

if (button && navigation) {
    button.hidden = false;
    navigation.classList.add('collapsible');

    button.addEventListener('click', () => {
        const expanded = button.getAttribute('aria-expanded') !== 'true';
        button.setAttribute('aria-expanded', String(expanded));
        navigation.classList.toggle('is-open', expanded);
        button.textContent = expanded ? 'Fermer' : 'Menu';
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
            button.click();
            button.focus();
        }
    });
}

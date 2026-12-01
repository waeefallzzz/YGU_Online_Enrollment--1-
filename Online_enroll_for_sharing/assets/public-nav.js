const publicNav = document.querySelector('.public-nav');
const headerSearch = document.querySelector('.header-search');

if (headerSearch) {
    headerSearch.addEventListener('toggle', () => {
        if (headerSearch.open) {
            headerSearch.querySelector('input').focus();
        }
    });

    headerSearch.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && headerSearch.open) {
            headerSearch.open = false;
            headerSearch.querySelector('summary').focus();
        }
    });
}

publicNav.querySelectorAll('details').forEach((menu) => {
    menu.addEventListener('pointerenter', (event) => {
        if (event.pointerType === 'mouse') {
            menu.open = true;
        }
    });

    menu.addEventListener('pointerleave', (event) => {
        if (event.pointerType === 'mouse' && !menu.querySelector('ul').contains(document.activeElement)) {
            menu.open = false;
        }
    });
});

document.addEventListener('click', (event) => {
    if (!publicNav.contains(event.target)) {
        publicNav.querySelector('details[open]')?.removeAttribute('open');
    }
    if (headerSearch?.open && !headerSearch.contains(event.target)) {
        headerSearch.open = false;
    }
});

publicNav.addEventListener('keydown', (event) => {
    const menu = publicNav.querySelector('details[open]');
    if (event.key === 'Escape' && menu) {
        menu.open = false;
        menu.querySelector('summary').focus();
    }
});

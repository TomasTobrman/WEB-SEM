const bmIconClosed = 'fa-bars';
const bmIconOpen = 'fa-xmark';

function open_bm(button) {
	const section = document.querySelector('.navbar__section.navbar__section--right');
	const icon = button.querySelector('.navbar__section--bm__icon');
	const isOpen = button.hasAttribute('data-open');

	if (isOpen) {
		delete button.dataset.open;
		icon.classList.remove(bmIconOpen);
		icon.classList.add(bmIconClosed);
		section.classList.remove('open');
	} else {
		button.dataset.open = '';
		icon.classList.remove(bmIconClosed);
		icon.classList.add(bmIconOpen);
		section.classList.add('open');
	}
}

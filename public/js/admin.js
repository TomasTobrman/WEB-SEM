function open_edit(field, type) {
	const edit_input = document.querySelector('#edit_input.form__input');

	if (document.selection && document.selection.empty) {
		document.selection.empty();
	} else if (window.getSelection) {
		const selection = window.getSelection();
		selection.removeAllRanges();
	}

	edit_input.type = field.dataset.type;
	edit_input.value = field.innerText;
	edit_input.dataset.column = field.dataset.column;
	edit_input.dataset.row = field.dataset.row;

	edit_input.classList.remove("hidden");
	edit_input.focus();
}

function process(row_id, column, value) { 
	const confirm_result = confirm(
		`Confirm edits\n` +
		`FOR:\t${row_id}\n` +
		`COL:\t${column}\n` +
		`VAL:\t${value}`
	);

	if (!confirm_result) { return; }

	$.ajax({
		type: 'POST',
		url: window.location.href,
		data: {
			action: 'update',
			row_id: row_id,
			column: column,
			value: value,
		},
		error: function(xhr, status, error) {
			alert(`${status} : ${error}`);
		},
		success: function(result, status, xhr) {
			const field = document.querySelector(`.userinfo__row__cell[data-column='${column}'][data-row='${row_id}']`);
			field.innerText = result;
		}
	});
}

function process_edit(event) {
	const edit_input = document.querySelector('#edit_input.form__input');
	if (event.key === 'Enter') {
		process(
			edit_input.dataset.row,
			edit_input.dataset.column,
			edit_input.value
		);
		close_edit();
	} else if (event.key === 'Escape') {
		close_edit();
	}
}

function close_edit() {
	const edit_input = document.querySelector('#edit_input.form__input');
	edit_input.classList.add('hidden');
	edit_input.value = '';
	edit_input.type = 'text';
	delete edit_input.dataset.column;
	delete edit_input.dataset.row;
	edit_input.blur();
}

function remove_row(row_id) {
	const confirm_result = confirm(`Do you really want to remove entry id = ${row_id}?`);
	if (!confirm_result) { return; }

	$.ajax({
		type: 'POST',
		url: window.location.href,
		data: {
			action: 'remove',
			row_id: row_id,
		},
		error: function(xhr, status, error) {
			alert(`${status} : ${error}`);
		},
		success: function(result, status, xhr) {
			const row = document.querySelector(`tr[data-row='${row_id}']`);
			row.remove();
		}
	});
}

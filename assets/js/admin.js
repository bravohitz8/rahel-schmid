/* Rahel Schmid – Bildauswahl in den Inhaltsfeldern */
jQuery(function ($) {
	$(document).on('click', '.rs-media__pick', function (e) {
		e.preventDefault();
		var box = $(this).closest('.rs-media');
		var multiple = box.data('multiple') === 1 || box.data('multiple') === '1';
		var input = box.find('input[type=hidden]');
		var frame = wp.media({ title: multiple ? 'Fotos auswählen' : 'Bild auswählen', multiple: multiple ? 'add' : false, library: { type: 'image' } });
		frame.on('open', function () {
			var sel = frame.state().get('selection');
			(input.val() || '').split(',').filter(Boolean).forEach(function (id) {
				var a = wp.media.attachment(id); a.fetch(); sel.add(a);
			});
		});
		frame.on('select', function () {
			var items = frame.state().get('selection').toJSON();
			input.val(items.map(function (i) { return i.id; }).join(','));
			var prev = box.find('.rs-media__preview').empty();
			items.forEach(function (i) {
				var url = (i.sizes && i.sizes.medium ? i.sizes.medium.url : i.url);
				prev.append($('<img>').attr('src', url));
			});
		});
		frame.open();
	});
	$(document).on('click', '.rs-media__clear', function (e) {
		e.preventDefault();
		var box = $(this).closest('.rs-media');
		box.find('input[type=hidden]').val('');
		box.find('.rs-media__preview').empty();
	});
});

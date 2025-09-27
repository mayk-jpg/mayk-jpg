(function() {
	$(function() {
		// DataTables
		$('table.datatable').each(function() {
			$(this).DataTable({
				language: {
					url: 'https://cdn.datatables.net/plug-ins/2.0.7/i18n/pt-BR.json'
				}
			});
		});

		// Select2
		$('.select2').select2({ width: '100%' });

		// DatePicker
		$('.datepicker').datepicker({ dateFormat: 'dd/mm/yy' });

		// Masks
		$('.mask-money').mask('#.##0,00', { reverse: true });
		$('.mask-number').mask('0000000000');
	});
})();
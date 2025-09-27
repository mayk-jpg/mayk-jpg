$(function () {
  // DataTables padrão em PT-BR
  if ($.fn.DataTable) {
    $('.datatable').DataTable({
      language: {
        url: 'https://cdn.datatables.net/plug-ins/2.1.6/i18n/pt-BR.json'
      },
      pageLength: 25,
      order: []
    });
  }

  // Select2
  if ($.fn.select2) {
    $('.select2').select2({
      width: '100%',
      language: 'pt-BR',
      theme: 'bootstrap-5',
      dropdownParent: $(document.body)
    });
  }

  // Datepicker
  if ($.fn.datepicker) {
    $('.datepicker').datepicker({
      format: 'dd/mm/yyyy',
      language: 'pt-BR',
      autoclose: true,
      todayHighlight: true
    });
  }

  // Máscaras
  if ($.fn.mask) {
    $('.money').mask('#.##0,00', { reverse: true });
    $('.date').mask('00/00/0000');
    $('.time').mask('00:00');
    $('.datetime').mask('00/00/0000 00:00');
    $('.cep').mask('00000-000');
    $('.phone').mask('(00) 00000-0000');
    $('.cpf').mask('000.000.000-00');
    $('.cnpj').mask('00.000.000/0000-00');
  }
});


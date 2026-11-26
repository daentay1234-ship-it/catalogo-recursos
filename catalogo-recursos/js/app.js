$(function () {
    const $filtros = $('#filtros');
    let espera;
    let peticion;

    function filtrar() {
        const consulta = $filtros.serialize();

        if (peticion) {
            peticion.abort();
        }

        peticion = $.get('index.php', consulta)
            .done(function (html) {
                const contenido = $('<div>').append($.parseHTML(html)).find('#resultados').html();
                $('#resultados').html(contenido);
                history.replaceState(null, '', 'index.php?' + consulta);
            })
            .fail(function (xhr, estado) {
                if (estado !== 'abort') {
                    $('#resultados').html('<div class="alert alert-danger">No se pudo realizar la búsqueda.</div>');
                }
            });
    }

    $filtros.on('submit', function (evento) {
        evento.preventDefault();
        filtrar();
    });

    $filtros.on('change', 'select', filtrar);

    $filtros.on('input', 'input[type="search"]', function () {
        clearTimeout(espera);
        espera = setTimeout(filtrar, 300);
    });

    $('#btnLimpiar').on('click', function () {
        $filtros.find('input, select').val('');
        filtrar();
    });

    const elementoRecurso = document.getElementById('modalRecurso');

    if (!elementoRecurso) {
        return;
    }

    const modalRecurso = new bootstrap.Modal(elementoRecurso);
    const modalEliminar = new bootstrap.Modal(document.getElementById('modalEliminar'));
    const $formulario = $('#formRecurso');

    function abrirFormulario(datos) {
        $formulario[0].reset();
        $('#id').val('');

        $.each(datos, function (campo, valor) {
            $formulario.find('[name="' + campo + '"]').val(valor);
        });

        $('#tituloModal').text(datos.id ? 'Editar recurso' : 'Agregar recurso');
        modalRecurso.show();
    }

    $('#btnNuevo').on('click', function () {
        $('#erroresServidor').remove();
        abrirFormulario({});
    });

    $(document).on('click', '.btn-editar', function () {
        $('#erroresServidor').remove();
        abrirFormulario($(this).data('recurso'));
    });

    $(document).on('click', '.btn-eliminar', function () {
        $('#idEliminar').val($(this).data('id'));
        $('#nombreEliminar').text($(this).attr('data-titulo'));
        modalEliminar.show();
    });

    const anterior = $formulario.data('anterior');

    if (anterior) {
        abrirFormulario(anterior);
    }
});
